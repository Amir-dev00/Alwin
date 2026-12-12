(() => {
  "use strict";

  const hero = document.querySelector("[data-motion-hero]");
  if (!hero) return;

  const stage = hero.parentElement;
  const track = stage.parentElement;
  const view = hero.querySelector(".hero-media");
  const photo = view.querySelector("img");
  const play = view.querySelector(".hero-fold-play");
  let canvas = view.querySelector("canvas");
  const reduce = matchMedia("(prefers-reduced-motion: reduce)");
  const wide = matchMedia("(min-width: 800px) and (min-height: 640px) and (pointer: fine)");
  const aperture = { left: 169 / 1536, right: 1367 / 1536, top: 164 / 676, bottom: 506 / 676 };
  const leafCount = 4;
  const railClearance = 104 / 676;
  const corners = [[0, 0], [1, 0], [1, 1], [0, 1]];
  const triangles = [0, 1, 2, 0, 2, 3];
  const pull = { u: .91, v: .58, halfLength: .062 };
  const clamp = value => Math.min(1, Math.max(0, value));
  const ease = value => value * value * (3 - 2 * value);
  const flatness = open => 1 - ease(clamp(open / .12));

  let renderer;
  let progress = 0;
  let target = 0;
  let frame = 0;
  let lastTime = 0;
  let manual = false;

  // Alternate track and floating hinges, folding the leaves toward the room.
  function leaves(open) {
    const angle = open * Math.PI * .454;
    const width = (aperture.right - aperture.left) / leafCount;
    const travel = Math.cos(angle) * width;
    const depth = -Math.sin(angle) * width;
    const hinge = index => [aperture.right - index * travel, index % 2 ? depth : 0];
    return Array.from({length: leafCount}, (_, offset) => {
      const index = leafCount - 1 - offset;
      const [right, far] = hinge(index);
      const [left, near] = hinge(index + 1);
      return {
        bearing: index % 2 ? angle : -angle,
        // The free leaf sits on the right after the scene is mirrored.
        hasPull: index === leafCount - 1,
        points: [
          [right, aperture.top, far], [left, aperture.top, near],
          [left, aperture.bottom, near], [right, aperture.bottom, far],
        ],
      };
    });
  }

  function project([x, y, depth], photoRect) {
    // Keep the inward fold shallow on screen while the leaves still stack at the jamb.
    const w = 1 + depth * .42;
    return [
      photoRect.x + (.505 + (x - .505) / w) * photoRect.width,
      photoRect.y + (.49 + (y - .49) / w) * photoRect.height,
      w,
    ];
  }

  function coverRect(element, width, height) {
    const scale = Math.max(width / element.naturalWidth, height / element.naturalHeight);
    const photoWidth = element.naturalWidth * scale;
    const photoHeight = element.naturalHeight * scale;
    const excessHeight = Math.max(0, photoHeight - height);
    // Leave room above the top rail for the inward-folded leaves.
    const cropTop = Math.min(excessHeight * .60, photoHeight * railClearance);
    const verticalPosition = excessHeight ? 100 * cropTop / excessHeight : 50;
    element.style.objectPosition = `50% ${verticalPosition}%`;
    return { x: (width - photoWidth) / 2, y: -cropTop, width: photoWidth, height: photoHeight };
  }

  function resize(surface) {
    const {width, height} = view.getBoundingClientRect();
    const scale = Math.min(
      devicePixelRatio || 1,
      3,
      Math.sqrt(7500000 / Math.max(1, width * height)),
      4096 / Math.max(1, width, height),
    );
    const pixelWidth = Math.max(1, Math.round(width * scale));
    const pixelHeight = Math.max(1, Math.round(height * scale));
    if (surface.width !== pixelWidth) surface.width = pixelWidth;
    if (surface.height !== pixelHeight) surface.height = pixelHeight;
    const rect = coverRect(photo, pixelWidth, pixelHeight);
    const [centerX, centerY] = project([
      (aperture.left + aperture.right) / 2,
      (aperture.top + aperture.bottom) / 2,
      0,
    ], rect);
    play.style.left = `${100 * centerX / pixelWidth}%`;
    play.style.top = `${100 * centerY / pixelHeight}%`;
    return rect;
  }

  const vertexSource = `
    attribute vec3 aPoint;
    attribute vec2 aUV;
    uniform vec2 uSize;
    varying mediump vec2 vUV;

    void main() {
      float w = aPoint.z;
      vec2 ndc = aPoint.xy / uSize * vec2(2.0, -2.0) + vec2(-1.0, 1.0);
      gl_Position = vec4(ndc * w, w - 1.0, w);
      vUV = aUV;
    }
  `;

  const fragmentSource = `
    #ifdef GL_FRAGMENT_PRECISION_HIGH
    precision highp float;
    #else
    precision mediump float;
    #endif
    uniform sampler2D uScene;
    uniform vec2 uRasterSize;
    uniform vec4 uPhoto;
    uniform float uAngle;
    uniform float uHasPull;
    uniform float uFlatness;
    varying mediump vec2 vUV;
    void main() {
      vec2 frag = vec2(gl_FragCoord.x, uRasterSize.y - gl_FragCoord.y);
      vec2 uv = (frag - uPhoto.xy) / uPhoto.zw;
      float side = min(vUV.x, 1.0 - vUV.x);
      float end = min(vUV.y, 1.0 - vUV.y);
      float upright = mix(smoothstep(.031, .055, side), smoothstep(.012, .019, side), uFlatness);
      float frame = 1.0 - min(upright, smoothstep(.012, .022, end));
      float glassEdge = max(1.0 - smoothstep(.052, .086, side), 1.0 - smoothstep(.023, .038, end));
      vec2 refraction = vec2(sin(uAngle) * .009, -.001);
      vec3 scene = texture2D(uScene, uv + refraction).rgb;
      vec3 glass = scene * vec3(.79, .86, .90) + vec3(.022, .042, .055);
      float reflection = smoothstep(.14, .18, vUV.x + vUV.y * .51) * (1.0 - smoothstep(.24, .46, vUV.x + vUV.y * .51));
      glass += reflection * vec3(.053, .074, .088) * (1.0 - uFlatness);
      glass = mix(glass, glass * .82, glassEdge * .47 * (1.0 - uFlatness));
      float bevel = smoothstep(.005, .014, side) * (1.0 - smoothstep(.022, .036, side));
      vec3 metal = vec3(.092, .087, .077) + bevel * vec3(.145, .124, .093) * (1.0 - uFlatness);
      float hinge = (1.0 - smoothstep(.012, .026, vUV.x)) *
        max(1.0 - smoothstep(.016, .025, abs(vUV.y - .19)), 1.0 - smoothstep(.016, .025, abs(vUV.y - .79)));
      metal = mix(metal, vec3(.43, .37, .30), hinge * .66 * (1.0 - uFlatness));
      float pullX = abs(vUV.x - ${pull.u});
      float pullY = abs(vUV.y - ${pull.v});
      float grip = (1.0 - smoothstep(.016, .025, pullX)) *
        (1.0 - smoothstep(${pull.halfLength}, ${pull.halfLength + .007}, pullY)) * uHasPull;
      vec3 gripMetal = mix(vec3(.09, .09, .085), vec3(.46, .43, .37), 1.0 - smoothstep(.003, .016, pullX));
      gl_FragColor = vec4(mix(mix(glass, metal, frame), gripMetal, grip), 1.0);
    }
  `;

  function createWebGL(surface) {
    const gl = surface.getContext("webgl", {alpha: true, antialias: true, powerPreference: "low-power"});
    if (!gl) return null;
    const program = gl.createProgram();

    for (const [type, source] of [[gl.VERTEX_SHADER, vertexSource], [gl.FRAGMENT_SHADER, fragmentSource]]) {
      const shader = gl.createShader(type);
      gl.shaderSource(shader, source);
      gl.compileShader(shader);
      if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) throw Error(gl.getShaderInfoLog(shader));
      gl.attachShader(program, shader);
      gl.deleteShader(shader);
    }
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) throw Error(gl.getProgramInfoLog(program));
    gl.useProgram(program);

    const size = gl.getUniformLocation(program, "uSize");
    const rasterSize = gl.getUniformLocation(program, "uRasterSize");
    const photoUniform = gl.getUniformLocation(program, "uPhoto");
    const angle = gl.getUniformLocation(program, "uAngle");
    const hasPull = gl.getUniformLocation(program, "uHasPull");
    const flat = gl.getUniformLocation(program, "uFlatness");
    gl.activeTexture(gl.TEXTURE0);
    gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    gl.uniform1i(gl.getUniformLocation(program, "uScene"), 0);

    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    const point = gl.getAttribLocation(program, "aPoint");
    const uv = gl.getAttribLocation(program, "aUV");
    gl.enableVertexAttribArray(point);
    gl.enableVertexAttribArray(uv);
    gl.vertexAttribPointer(point, 3, gl.FLOAT, false, 20, 0);
    gl.vertexAttribPointer(uv, 2, gl.FLOAT, false, 20, 12);
    gl.enable(gl.DEPTH_TEST);
    gl.depthFunc(gl.LEQUAL);

    let rect;
    const vertices = new Float32Array(30);
    surface.addEventListener("webglcontextlost", useCanvas, {once: true});

    return {
      uploadPhoto() {
        gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, photo);
      },
      resize() {
        rect = resize(surface);
        gl.viewport(0, 0, surface.width, surface.height);
        gl.uniform2f(size, surface.width, surface.height);
        gl.uniform2f(rasterSize, surface.width, surface.height);
        gl.uniform4f(photoUniform, rect.x, rect.y, rect.width, rect.height);
      },
      draw(open) {
        gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
        gl.uniform1f(flat, flatness(open));
        for (const leaf of leaves(open)) {
          const points = leaf.points.map(point => project(point, rect));
          triangles.forEach((index, offset) => {
            vertices.set(points[index], offset * 5);
            vertices.set(corners[index], offset * 5 + 3);
          });
          gl.uniform1f(angle, leaf.bearing);
          gl.uniform1f(hasPull, Number(leaf.hasPull));
          gl.bufferData(gl.ARRAY_BUFFER, vertices, gl.DYNAMIC_DRAW);
          gl.drawArrays(gl.TRIANGLES, 0, 6);
        }
      },
    };
  }

  function createCanvas(surface) {
    const ctx = surface.getContext("2d");
    if (!ctx) return null;

    let rect;

    function drawPull(leaf) {
      const [right, left] = leaf.points;
      const x = right[0] + (left[0] - right[0]) * pull.u;
      const depth = right[2] + (left[2] - right[2]) * pull.u;
      const y = v => aperture.top + (aperture.bottom - aperture.top) * v;
      const start = project([x, y(pull.v - pull.halfLength), depth], rect);
      const end = project([x, y(pull.v + pull.halfLength), depth], rect);
      ctx.beginPath();
      ctx.moveTo(start[0], start[1]);
      ctx.lineTo(end[0], end[1]);
      ctx.lineCap = "round";
      ctx.lineWidth = Math.max(2, rect.width * .004);
      ctx.strokeStyle = "#191817";
      ctx.stroke();
      ctx.lineWidth *= .38;
      ctx.strokeStyle = "#79746a";
      ctx.stroke();
      ctx.lineCap = "butt";
    }

    return {
      resize() {
        rect = resize(surface);
      },
      draw(open) {
        ctx.clearRect(0, 0, surface.width, surface.height);
        const panels = leaves(open);
        const flat = flatness(open);
        const seamWidth = Math.max(2, rect.width * .0045);

        if (open === 0) {
          // Paint the glass in one pass so subpixel edges cannot expose gaps between leaves.
          const [left, top] = project([aperture.left, aperture.top, 0], rect);
          const [right, bottom] = project([aperture.right, aperture.bottom, 0], rect);
          ctx.fillStyle = "rgba(27, 54, 67, .23)";
          ctx.fillRect(left, top, right - left, bottom - top);
          ctx.beginPath();
          for (const panel of panels.slice(0, -1)) {
            const [x] = project(panel.points[0], rect);
            ctx.moveTo(x, top);
            ctx.lineTo(x, bottom);
          }
          ctx.lineWidth = seamWidth;
          ctx.strokeStyle = "#18232a";
          ctx.stroke();
          drawPull(panels[0]);
          return;
        }

        // Paint from the fixed jamb to the free edge for the inward fold.
        for (const leaf of panels.reverse()) {
          const [[x, y], ...rest] = leaf.points.map(point => project(point, rect));
          const light = ctx.createLinearGradient(x, y, rest[1][0], rest[1][1]);
          light.addColorStop(0, `rgba(147, 195, 220, ${.16 * (1 - flat)})`);
          light.addColorStop(.4, `rgba(23, 50, 66, ${.22 * (1 - flat)})`);
          light.addColorStop(1, `rgba(13, 30, 42, ${.34 * (1 - flat)})`);
          ctx.beginPath();
          ctx.moveTo(x, y);
          for (const [nextX, nextY] of rest) ctx.lineTo(nextX, nextY);
          ctx.closePath();
          ctx.fillStyle = `rgba(27, 54, 67, ${.23 * flat})`;
          ctx.fill();
          ctx.fillStyle = light;
          ctx.fill();
          ctx.save();
          ctx.clip();
          ctx.lineWidth = seamWidth * flat + Math.max(3, rect.height * .009) * (1 - flat);
          ctx.strokeStyle = "#18232a";
          ctx.stroke();
          ctx.lineWidth *= .3;
          ctx.strokeStyle = `rgba(100, 115, 122, ${1 - flat})`;
          ctx.stroke();
          if (leaf.hasPull) drawPull(leaf);
          ctx.restore();
        }
      },
    };
  }

  function useCanvas() {
    const replacement = canvas.cloneNode(false);
    canvas.replaceWith(replacement);
    canvas = replacement;
    renderer = createCanvas(canvas);
    view.dataset.engine = renderer ? "canvas" : "photo";
    if (renderer) {
      renderer.resize();
      renderer.draw(progress);
    } else {
      hero.removeAttribute("data-fold-ready");
      track.removeAttribute("data-pinned");
      play.hidden = true;
    }
  }

  function tick(time) {
    const elapsed = lastTime ? Math.min(time - lastTime, 50) : 16;
    lastTime = time;
    const response = wide.matches ? 220 : 165;
    progress += (target - progress) * (1 - Math.exp(-elapsed / response));
    const settled = Math.abs(target - progress) < .001;
    if (settled) progress = target;
    renderer?.draw(progress);
    frame = settled ? 0 : requestAnimationFrame(tick);
    if (settled) lastTime = 0;
  }

  function goTo(open, immediate = false) {
    target = clamp(open);
    play.setAttribute("aria-label", target >= .5 ? play.dataset.closeLabel : play.dataset.openLabel);
    if (reduce.matches || immediate) {
      cancelAnimationFrame(frame);
      frame = 0;
      lastTime = 0;
      progress = target;
      renderer.draw(progress);
    } else if (!frame && progress !== target) {
      frame = requestAnimationFrame(tick);
    }
  }

  function syncScroll(force = false) {
    if (!renderer || reduce.matches || manual) return;
    // Map the full pinned scroll distance to opening the folding leaves.
    const distance = Math.max(1, track.offsetHeight - stage.offsetHeight - 16);
    const start = parseFloat(getComputedStyle(stage).top);
    const travelled = ease(clamp((start - track.getBoundingClientRect().top) / distance));
    if (force || travelled !== target) goTo(travelled, force);
  }

  function updateMode() {
    if (!renderer) return;
    track.toggleAttribute("data-pinned", !reduce.matches);
    if (reduce.matches) goTo(manual ? target : 0, true);
    else syncScroll(true);
  }

  function start() {
    try {
      renderer = createWebGL(canvas);
    } catch {
      renderer = null;
    }
    if (!renderer) useCanvas();
    else view.dataset.engine = "webgl";
    if (!renderer) return;

    hero.setAttribute("data-fold-ready", "");
    renderer.uploadPhoto?.();
    renderer.resize();
    updateMode();
    play.hidden = false;
    play.addEventListener("click", () => {
      manual = true;
      goTo(target >= .5 ? 0 : 1);
    });

    let scrollFrame = 0;
    window.addEventListener("scroll", () => {
      if (reduce.matches) return;
      manual = false;
      if (scrollFrame) return;
      scrollFrame = requestAnimationFrame(() => {
        scrollFrame = 0;
        syncScroll();
      });
    }, {passive: true});

    new ResizeObserver(() => {
      if (!renderer) return;
      renderer.resize();
      renderer.draw(progress);
      syncScroll();
    }).observe(view);
    reduce.addEventListener("change", updateMode);
  }

  photo.addEventListener("load", () => {
    if (!renderer) {
      start();
      return;
    }

    // A different responsive image may be selected after resizing or zooming.
    renderer.uploadPhoto?.();
    renderer.resize();
    renderer.draw(progress);
  });
  if (photo.complete && photo.naturalWidth) start();
})();
