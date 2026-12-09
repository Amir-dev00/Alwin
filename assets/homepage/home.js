(()=>{const foldOpening = { left: 259 / 1536, right: 1190 / 1536, top: 217 / 1024, bottom: 727 / 1024 };
const foldVanishingPoint = { x: .505, y: .49 };

function foldingLeaves(progress) {
  const angle = progress * Math.PI * .454;
  const leafWidth = (foldOpening.right - foldOpening.left) / 6;
  const step = Math.cos(angle) * leafWidth;
  const depth = Math.sin(angle) * leafWidth;
  const leaves = [];
  const project = (x, y, z) => {
    const w = 1 + z * 1.45;
    return [
      1 - (foldVanishingPoint.x + (x - foldVanishingPoint.x) / w),
      foldVanishingPoint.y + (y - foldVanishingPoint.y) / w,
      w,
    ];
  };

  // Every other hinge stays on the track. Fold the leaves towards the terrace.
  for (let index = 5; index >= 0; index--) {
    const x = foldOpening.right - index * step;
    const fromDepth = index % 2 ? depth : 0;
    const toDepth = index % 2 ? 0 : depth;
    leaves.push({
      angle: index % 2 ? -angle : angle,
      points: [
        project(x, foldOpening.top, fromDepth),
        project(x - step, foldOpening.top, toDepth),
        project(x - step, foldOpening.bottom, toDepth),
        project(x, foldOpening.bottom, fromDepth),
      ],
    });
  }
  return leaves;
}

function resizeFoldCanvas(canvas, view) {
  const ratio = Math.min(devicePixelRatio || 1, 1.65);
  const {width, height} = view.getBoundingClientRect();
  const pixelWidth = Math.max(1, Math.round(width * ratio));
  const pixelHeight = Math.max(1, Math.round(height * ratio));
  if (canvas.width !== pixelWidth) canvas.width = pixelWidth;
  if (canvas.height !== pixelHeight) canvas.height = pixelHeight;
}

const foldVertexShader = `
attribute vec3 aPoint;
attribute vec2 aUV;
varying vec2 vUV;
void main() {
  float w = aPoint.z;
  vUV = aUV;
  gl_Position = vec4((aPoint.x * 2.0 - 1.0) * w, (1.0 - aPoint.y * 2.0) * w, 0.0, w);
}`;

const foldGlassShader = `
precision mediump float;
uniform sampler2D uScene;
uniform vec2 uSize;
uniform float uAngle;
varying vec2 vUV;
void main() {
  vec2 uv = vec2(1.0 - gl_FragCoord.x / uSize.x, 1.0 - gl_FragCoord.y / uSize.y);
  float side = min(vUV.x, 1.0 - vUV.x);
  float end = min(vUV.y, 1.0 - vUV.y);
  float frame = 1.0 - min(smoothstep(.031, .055, side), smoothstep(.012, .022, end));
  float glassEdge = max(1.0 - smoothstep(.052, .086, side), 1.0 - smoothstep(.023, .038, end));
  vec2 refraction = vec2(sin(uAngle) * .009, -.001);
  vec3 scene = texture2D(uScene, uv + refraction).rgb;
  vec3 glass = scene * vec3(.79, .86, .90) + vec3(.022, .042, .055);
  float reflection = smoothstep(.14, .18, vUV.x + vUV.y * .51) * (1.0 - smoothstep(.24, .46, vUV.x + vUV.y * .51));
  glass += reflection * vec3(.053, .074, .088);
  glass = mix(glass, glass * .82, glassEdge * .47);
  float bevel = smoothstep(.005, .014, side) * (1.0 - smoothstep(.022, .036, side));
  vec3 metal = vec3(.092, .087, .077) + bevel * vec3(.145, .124, .093);
  float hinge = (1.0 - smoothstep(.012, .026, vUV.x)) *
    max(1.0 - smoothstep(.016, .025, abs(vUV.y - .19)), 1.0 - smoothstep(.016, .025, abs(vUV.y - .79)));
  metal = mix(metal, vec3(.43, .37, .30), hinge * .66);
  gl_FragColor = vec4(mix(glass, metal, frame), 1.0);
}`;

function createFoldProgram(gl) {
  const program = gl.createProgram();
  for (const [type, source] of [[gl.VERTEX_SHADER, foldVertexShader], [gl.FRAGMENT_SHADER, foldGlassShader]]) {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, source);
    gl.compileShader(shader);
    if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) throw Error(gl.getShaderInfoLog(shader));
    gl.attachShader(program, shader);
  }
  gl.linkProgram(program);
  if (!gl.getProgramParameter(program, gl.LINK_STATUS)) throw Error(gl.getProgramInfoLog(program));
  return program;
}

function createWebGLFold(canvas, view, scene, onLost) {
  const gl = canvas.getContext("webgl", {alpha: true, antialias: true, powerPreference: "low-power"});
  if (!gl) return null;
  const program = createFoldProgram(gl);
  gl.useProgram(program);
  const size = gl.getUniformLocation(program, "uSize");
  const angle = gl.getUniformLocation(program, "uAngle");
  const texture = gl.createTexture();
  gl.activeTexture(gl.TEXTURE0);
  gl.bindTexture(gl.TEXTURE_2D, texture);
  gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, scene);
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
  const coords = [[0, 0], [1, 0], [1, 1], [0, 1]];
  const vertices = new Float32Array(30);
  canvas.addEventListener("webglcontextlost", onLost, {once: true});

  return {
    resize() {
      resizeFoldCanvas(canvas, view);
      const {width, height} = canvas;
      gl.viewport(0, 0, width, height);
      gl.uniform2f(size, width, height);
      // Keep every animated pixel inside the opening; the photo beneath stays untouched.
      const x = Math.ceil((1 - foldOpening.right) * width);
      const y = Math.ceil((1 - foldOpening.bottom) * height);
      gl.scissor(x, y, Math.floor((1 - foldOpening.left) * width) - x,
        Math.floor((1 - foldOpening.top) * height) - y);
    },
    draw(progress) {
      gl.disable(gl.SCISSOR_TEST);
      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT);
      gl.enable(gl.SCISSOR_TEST);
      for (const leaf of foldingLeaves(progress)) {
        gl.uniform1f(angle, leaf.angle);
        [0, 1, 2, 0, 2, 3].forEach((index, offset) => {
          vertices.set([...leaf.points[index], ...coords[index]], offset * 5);
        });
        gl.bufferData(gl.ARRAY_BUFFER, vertices, gl.DYNAMIC_DRAW);
        gl.drawArrays(gl.TRIANGLES, 0, 6);
      }
    },
  };
}

function createCanvasFold(canvas, view) {
  const context = canvas.getContext("2d");
  if (!context) return null;
  return {
    resize() {
      resizeFoldCanvas(canvas, view);
    },
    draw(progress) {
      const {width, height} = canvas;
      context.clearRect(0, 0, width, height);
      context.save();
      context.beginPath();
      context.rect((1 - foldOpening.right) * width, foldOpening.top * height,
        (foldOpening.right - foldOpening.left) * width, (foldOpening.bottom - foldOpening.top) * height);
      context.clip();

      for (const leaf of foldingLeaves(progress)) {
        const points = leaf.points.map(([x, y]) => [x * width, y * height]);
        const gradient = context.createLinearGradient(...points[0], ...points[1]);
        gradient.addColorStop(0, "rgba(27, 60, 72, .30)");
        gradient.addColorStop(.63, "rgba(125, 169, 182, .17)");
        gradient.addColorStop(1, "rgba(37, 64, 71, .28)");
        context.beginPath();
        context.moveTo(...points[0]);
        for (const point of points.slice(1)) context.lineTo(...point);
        context.closePath();
        context.fillStyle = gradient;
        context.fill();
        context.lineJoin = "round";
        context.lineWidth = Math.max(2.2, height * .009);
        context.strokeStyle = "#242727";
        context.stroke();
        context.lineWidth = Math.max(1, height * .002);
        context.strokeStyle = "#716654";
        context.stroke();
      }
      context.restore();
    },
  };
}
(()=>{"use strict";let o={fold:["\u0633\u06CC\u0633\u062A\u0645 \u0622\u06A9\u0627\u0631\u062F\u0626\u0648\u0646\u06CC","\u0622\u06A9\u0627\u0631\u062F\u0626\u0648\u0646\u06CC","FOLDING","\u0644\u0646\u06AF\u0647\u200C\u0647\u0627\u06CC \u0645\u062A\u0635\u0644 \u0628\u0647 \u0647\u0645 \u06A9\u0646\u0627\u0631 \u062F\u0647\u0627\u0646\u0647 \u062C\u0645\u0639 \u0645\u06CC\u200C\u0634\u0648\u0646\u062F. \u0645\u0646\u0627\u0633\u0628 \u0641\u0636\u0627\u0647\u0627\u06CC\u06CC \u06A9\u0647 \u0628\u0647 \u0628\u0627\u0632\u0634\u0648\u06CC \u0648\u0633\u06CC\u0639 \u0646\u06CC\u0627\u0632 \u062F\u0627\u0631\u0646\u062F."],lift:["\u0644\u06CC\u0641\u062A\u200C\u0627\u0646\u062F\u200C\u0627\u0633\u0644\u0627\u06CC\u062F","\u0644\u06CC\u0641\u062A\u200C\u0627\u0646\u062F\u200C\u0627\u0633\u0644\u0627\u06CC\u062F","LIFT & SLIDE","\u0644\u0646\u06AF\u0647\u200C\u06CC \u0645\u062A\u062D\u0631\u06A9 \u0627\u0628\u062A\u062F\u0627 \u0627\u0632 \u062D\u0627\u0644\u062A \u0646\u0634\u0633\u062A\u0647 \u0628\u0627\u0644\u0627 \u0645\u06CC\u200C\u0622\u06CC\u062F \u0648 \u0628\u0639\u062F \u0631\u0648\u06CC \u0631\u06CC\u0644 \u062F\u0631 \u0627\u0645\u062A\u062F\u0627\u062F \u0644\u0646\u06AF\u0647\u200C\u06CC \u062B\u0627\u0628\u062A \u062D\u0631\u06A9\u062A \u0645\u06CC\u200C\u06A9\u0646\u062F."],volks:["\u0633\u06CC\u0633\u062A\u0645 \u0641\u0648\u0644\u06A9\u0633\u200C\u0648\u0627\u06AF\u0646\u06CC","\u0641\u0648\u0644\u06A9\u0633\u200C\u0648\u0627\u06AF\u0646\u06CC","PARALLEL SLIDE","\u0644\u0646\u06AF\u0647 \u0627\u0628\u062A\u062F\u0627 \u0627\u0632 \u0635\u0641\u062D\u0647\u200C\u06CC \u0642\u0627\u0628 \u0641\u0627\u0635\u0644\u0647 \u0645\u06CC\u200C\u06AF\u06CC\u0631\u062F \u0648 \u0633\u067E\u0633 \u0645\u0648\u0627\u0632\u06CC \u0628\u0627 \u0644\u0646\u06AF\u0647\u200C\u06CC \u062B\u0627\u0628\u062A \u0631\u0648\u06CC \u0631\u06CC\u0644 \u062D\u0631\u06A9\u062A \u0645\u06CC\u200C\u06A9\u0646\u062F."],french:["\u067E\u0646\u062C\u0631\u0647 \u0641\u0631\u0627\u0646\u0633\u0648\u06CC","\u0641\u0631\u0627\u0646\u0633\u0648\u06CC","FRENCH","\u062F\u0648 \u0644\u0646\u06AF\u0647 \u0628\u0627 \u0644\u0648\u0644\u0627\u0647\u0627\u06CC \u062C\u0627\u0646\u0628\u06CC \u0628\u0627\u0632 \u0645\u06CC\u200C\u0634\u0648\u0646\u062F \u0648 \u062F\u0647\u0627\u0646\u0647\u200C\u06CC \u0645\u06CC\u0627\u0646\u06CC \u0631\u0627 \u0622\u0632\u0627\u062F \u0645\u06CC\u200C\u06A9\u0646\u0646\u062F."],tilt:["\u067E\u0646\u062C\u0631\u0647 \u062F\u0648\u062D\u0627\u0644\u062A\u0647","\u062F\u0648\u062D\u0627\u0644\u062A\u0647","TILT & TURN","\u06CC\u06A9 \u0644\u0646\u06AF\u0647 \u0628\u0627 \u062A\u063A\u06CC\u06CC\u0631 \u0648\u0636\u0639\u06CC\u062A \u062F\u0633\u062A\u06AF\u06CC\u0631\u0647\u060C \u0627\u0632 \u0628\u0627\u0644\u0627 \u0628\u0631\u0627\u06CC \u062A\u0647\u0648\u06CC\u0647 \u06CC\u0627 \u0627\u0632 \u06A9\u0646\u0627\u0631 \u0628\u0631\u0627\u06CC \u0628\u0627\u0632\u0634\u062F\u0646 \u06A9\u0627\u0645\u0644 \u062D\u0631\u06A9\u062A \u0645\u06CC\u200C\u06A9\u0646\u062F."],slide:["\u067E\u0646\u062C\u0631\u0647 \u06A9\u0634\u0648\u06CC\u06CC","\u06A9\u0634\u0648\u06CC\u06CC","SLIDING","\u0644\u0646\u06AF\u0647\u200C\u06CC \u0645\u062A\u062D\u0631\u06A9 \u0631\u0648\u06CC \u0631\u06CC\u0644 \u0627\u0641\u0642\u06CC \u062C\u0627\u0628\u0647\u200C\u062C\u0627 \u0645\u06CC\u200C\u0634\u0648\u062F \u0648 \u062F\u0631 \u0627\u0645\u062A\u062F\u0627\u062F \u0644\u0646\u06AF\u0647\u200C\u06CC \u062B\u0627\u0628\u062A \u0642\u0631\u0627\u0631 \u0645\u06CC\u200C\u06AF\u06CC\u0631\u062F."],hinge:["\u067E\u0646\u062C\u0631\u0647 \u062A\u06A9\u200C\u062D\u0627\u0644\u062A\u0647","\u062A\u06A9\u200C\u062D\u0627\u0644\u062A\u0647","SIDE HUNG","\u06CC\u06A9 \u0644\u0646\u06AF\u0647 \u062D\u0648\u0644 \u0644\u0648\u0644\u0627\u06CC \u0639\u0645\u0648\u062F\u06CC \u06A9\u0646\u0627\u0631 \u0622\u0644\u0648\u06CC\u0646\u0648 \u0645\u06CC\u200C\u0686\u0631\u062E\u062F."],pivot:["\u067E\u0646\u062C\u0631\u0647 \u0645\u062D\u0648\u0631\u06CC","\u0645\u062D\u0648\u0631\u06CC","PIVOT","\u0644\u0646\u06AF\u0647 \u062D\u0648\u0644 \u0645\u062D\u0648\u0631\u06CC \u062F\u0631\u0648\u0646 \u0642\u0627\u0628 \u0645\u06CC\u200C\u0686\u0631\u062E\u062F. \u0627\u06CC\u0646 \u0646\u0645\u0627\u06CC\u0634\u060C \u06CC\u06A9 \u0646\u0645\u0648\u0646\u0647 \u0628\u0627 \u0645\u062D\u0648\u0631 \u0639\u0645\u0648\u062F\u06CC \u0631\u0627 \u0646\u0634\u0627\u0646 \u0645\u06CC\u200C\u062F\u0647\u062F."],curtain:["\u0646\u0645\u0627\u06CC \u06A9\u0631\u062A\u06CC\u0646\u200C\u0648\u0627\u0644","\u06A9\u0631\u062A\u06CC\u0646\u200C\u0648\u0627\u0644","CURTAIN WALL","\u0627\u0648\u0644 \u067E\u0631\u0648\u0641\u06CC\u0644\u200C\u0647\u0627\u06CC \u0639\u0645\u0648\u062F\u06CC \u0642\u0631\u0627\u0631 \u0645\u06CC\u200C\u06AF\u06CC\u0631\u0646\u062F\u060C \u0628\u0639\u062F \u0627\u0639\u0636\u0627\u06CC \u0627\u0641\u0642\u06CC \u0628\u0647 \u0622\u0646\u200C\u0647\u0627 \u0645\u062A\u0635\u0644 \u0645\u06CC\u200C\u0634\u0648\u0646\u062F \u0648 \u062F\u0631 \u067E\u0627\u06CC\u0627\u0646 \u0634\u06CC\u0634\u0647\u200C\u0647\u0627 \u062F\u0631 \u0642\u0627\u0628\u200C\u0647\u0627 \u0646\u0635\u0628 \u0645\u06CC\u200C\u0634\u0648\u0646\u062F."]},t=q=>document.getElementById(q),u=t("model-picker"),R=t("motion-canvas"),n=t("motion-play"),e=t("motion-steps"),S=t("motion-status"),Q=t("quote-dialog"),C=t("quote-model"),U=window.matchMedia("(prefers-reduced-motion: reduce)"),k=new Map,K=Array.from(e.children),H=["\u067E\u0631\u0648\u0641\u06CC\u0644\u200C\u0647\u0627\u06CC \u0639\u0645\u0648\u062F\u06CC","\u067E\u0631\u0648\u0641\u06CC\u0644\u200C\u0647\u0627\u06CC \u0627\u0641\u0642\u06CC","\u0646\u0635\u0628 \u0634\u06CC\u0634\u0647\u200C\u0647\u0627"],m="fold",W=0,b=0,Tq;function x(q,V,A,T=!1){let E=q.getContext("2d");if(!E)return;E.setTransform(q.width/720,0,0,q.height/330,0,0),E.clearRect(0,0,720,330),E.lineJoin="round",E.lineCap="round";let s="#204455",a="#177ea6",B=T?10:4,r=69,l=258,i=121,M=599,p=(i+M)/2;function F(h,c,g=s,w=B){E.beginPath(),E.moveTo(...h[0]);for(let Y of h.slice(1))E.lineTo(...Y);E.closePath(),c&&(E.fillStyle=c,E.fill()),g&&(E.strokeStyle=g,E.lineWidth=w,E.stroke())}function f(h,c,g,w,Y=s,X=B){E.beginPath(),E.moveTo(h,c),E.lineTo(g,w),E.strokeStyle=Y,E.lineWidth=X,E.stroke()}function Uq(h,c,g,w,Y="rgba(136,194,215,.46)",X=s){F([[h,c],[h+g,c],[h+g,c+w],[h,c+w]],Y,X)}function Eq(h,c,g){if(T||Math.abs(h-g)<14)return;let w=Math.sign(g-h);f(h,c,g,c,a,2.4),f(g,c,g-9*w,c-6,a,2.4),f(g,c,g-9*w,c+6,a,2.4)}if(!T){let h=E.createLinearGradient(0,258,0,302);h.addColorStop(0,"rgba(59,96,113,.20)"),h.addColorStop(1,"rgba(59,96,113,0)"),F([[i,258],[M,258],[645,300],[75,300]],h,null),f(85,277,635,277,"#9bb6bf",1.3)}if(V==="curtain"){let h=(M-i)/5,c=(l-r)/3,g=Math.min(1,A*3),w=Math.min(1,Math.max(0,A*3-1)),Y=Math.min(1,Math.max(0,A*3-2)),X=T?10:4.5;if(T||(E.setLineDash([6,7]),Uq(i,r,M-i,l-r,null,"#8ba9b6"),E.setLineDash([])),Y>0)for(let I=0;I<3;I+=1)for(let z=0;z<5;z+=1){let Aq=I*5+z,rV=Math.max(0,Math.min(1,Y*1.8-Aq*.051));if(rV<=0)continue;let Jq=i+z*h,Fq=r+I*c-(1-rV)*11,gA=`rgba(${I===1?"91,157,184":"125,183,204"},${rV*.67})`;F([[Jq+2,Fq+2],[Jq+h-2,Fq+2],[Jq+h-2,Fq+c-2],[Jq+2,Fq+c-2]],gA,null)}for(let I=0;I<=5&&g>0;I+=1){let z=i+I*h,Aq=Math.min(1,Math.max(0,g*1.65-I*.13));Aq>0&&f(z,l,z,l-(l-r)*Aq,s,X)}for(let I=0;I<=3&&w>0;I+=1){let z=r+I*c,Aq=Math.min(1,Math.max(0,w*1.6-I*.18));Aq>0&&f(i,z,i+(M-i)*Aq,z,s,X)}return}Uq(i,r,M-i,l-r,"rgba(252,255,255,.52)"),T||f(i,l+7,M,l+7,"#7898a4",2);let Bq="rgba(130,192,218,.47)",Zq="rgba(170,213,225,.42)",_=T?s:"#245267";if(V==="fold"){let h=(M-i)/5,c=M,g=0;for(let w=0;w<5;w+=1){let Y=c-h*(1-.77*A),X=w%2===0?29*A:0;F([[c,r+g],[Y,r+X],[Y,l-X*.45],[c,l-g*.45]],w%2===0?Bq:Zq,_),c=Y,g=X}Eq(T?i:i+67,170,i+67+125*A)}else if(V==="lift"||V==="slide"||V==="volks"){let h=(M-i)/2,c=V==="slide"?A:Math.min(1,Math.max(0,(A-.23)/.77)),g=V==="slide"?0:Math.min(1,A/.23)*(V==="lift"?-12:14);Uq(p,r,h,l-r,Zq,_),V==="volks"&&f(i+9,l+12,M-9,l+12,"#638c9c",T?7:2);let w=i+(h-15)*c;Uq(w,r+g,h,l-r,Bq,_),f(w+24,163+g,w+24,182+g,s,T?11:4),Eq(i+56,170,i+56+110*c),V==="lift"&&A>0&&A<.34&&!T&&(f(i-21,l,i-21,l-27,a,2.5),f(i-21,l-27,i-27,l-18,a,2.5),f(i-21,l-27,i-15,l-18,a,2.5))}else if(V==="french"||V==="hinge"){let h=V==="french",g=(h?(M-i)/2:M-i)*(1-.74*A),w=A*(h?30:43);F([[i,r],[i+g,r-w],[i+g,l+w],[i,l]],Bq,_),h&&F([[M,r],[M-g,r-w],[M-g,l+w],[M,l]],Zq,_),Eq(p-27,170,p-27-113*A),h&&Eq(p+27,170,p+27+113*A)}else if(V==="tilt"){let h=A<.5?2*A:0,c=A<.5?0:(A-.5)*2,g=p-i;Uq(p,r,M-p,l-r,Zq,_);let w=Math.sin(h*Math.PI)*34,Y=g*(1-.7*c);F([[i-w*.55,r+w],[i+Y+w*.55,r+w-c*32],[i+Y,l+c*30],[i,l]],Bq,_),Eq(p-24,170,p-24-108*c)}else if(V==="pivot"){let h=(M-i)*.5*(1-.68*A),c=A*38;F([[p-h,r-c],[p+h,r+c],[p+h,l-c],[p-h,l+c]],Bq,_),E.setLineDash([8,7]),f(p,r-15,p,l+15,a,T?7:2),E.setLineDash([]),Eq(p+32,174,p+32+105*A)}}function G(q){if(W=q,x(R,m,q),m!=="curtain")return;let V=q===0?-1:Math.min(2,Math.ceil(q*3)-1);K.forEach((A,T)=>{A.toggleAttribute("data-active",T===V),T===V?A.setAttribute("aria-current","step"):A.removeAttribute("aria-current")})}function D(){let q="\u067E\u062E\u0634 \u062D\u0631\u06A9\u062A";m==="curtain"?U.matches?q=W>=1?"\u0634\u0631\u0648\u0639 \u0627\u0632 \u0627\u0628\u062A\u062F\u0627":"\u0645\u0631\u062D\u0644\u0647 \u0628\u0639\u062F":q=W>=1?"\u062A\u06A9\u0631\u0627\u0631 \u0645\u0631\u0627\u062D\u0644 \u0646\u0635\u0628":"\u067E\u062E\u0634 \u0645\u0631\u0627\u062D\u0644 \u0646\u0635\u0628":U.matches?q=W>=1?"\u0646\u0645\u0627\u06CC\u0634 \u062D\u0627\u0644\u062A \u0628\u0633\u062A\u0647":"\u0646\u0645\u0627\u06CC\u0634 \u062D\u0627\u0644\u062A \u0628\u0627\u0632":W>=1&&(q="\u062A\u06A9\u0631\u0627\u0631 \u062D\u0631\u06A9\u062A"),t("motion-play-label").textContent=q}function oq(q,{focus:V=!1}={}){cancelAnimationFrame(b),b=0,m=q;let[A,,T,E]=o[q];t("model-title").textContent=A,t("model-en").textContent=T,t("model-description").textContent=E,t("motion-label").textContent=q==="curtain"?"\u0646\u0645\u0627\u06CC\u0634 \u0646\u0635\u0628":"\u0646\u0645\u0627\u06CC\u0634 \u0628\u0627\u0632\u0634\u0648",t("model-quote").dataset.model=q,e.hidden=q!=="curtain",R.setAttribute("aria-label",`\u0646\u0645\u0627\u06CC \u0634\u0645\u0627\u062A\u06CC\u06A9 ${q==="curtain"?"\u0646\u0635\u0628":"\u0628\u0627\u0632\u0634\u062F\u0646"} ${A}`),k.forEach((s,a)=>s.setAttribute("aria-pressed",String(a===q))),G(0),D(),V&&k.get(q).focus({preventScroll:!0})}Object.entries(o).forEach(([q,V])=>{let A=document.createElement("button"),T=document.createElement("canvas"),E=document.createElement("span");A.className="model-option",A.type="button",A.setAttribute("aria-controls","motion-stage"),T.width=108,T.height=68,T.setAttribute("aria-hidden","true"),E.textContent=V[1],A.append(T,E),u.append(A),x(T,q,q==="curtain"?1:q==="tilt"?.26:.74,!0),k.set(q,A),A.addEventListener("click",()=>oq(q)),C.add(new Option(document.documentElement.lang==="en"?V[2]:V[0],q))}),document.querySelectorAll("[data-show]").forEach(q=>{q.addEventListener("click",()=>oq(q.dataset.show,{focus:!0}))}),n.addEventListener("click",()=>{if(cancelAnimationFrame(b),b=0,S.textContent="",U.matches){let T=W>=1?0:m==="curtain"?Math.min(1,(Math.round(W*3)+1)/3):1;G(T),S.textContent=m==="curtain"&&T>0?H[Math.round(T*3)-1]:t("motion-play-label").textContent,D();return}let q=m==="curtain"?3500:m==="tilt"?2550:1850,V;G(0),t("motion-play-label").textContent="\u067E\u062E\u0634 \u0627\u0632 \u0627\u0628\u062A\u062F\u0627";function A(T){V===void 0&&(V=T);let E=Math.min(1,(T-V)/q);G(m==="curtain"||m==="tilt"?E:1-(1-E)**3),E<1?b=requestAnimationFrame(A):(b=0,D(),S.textContent=m==="curtain"?"\u0646\u0645\u0627\u06CC\u0634 \u0647\u0631 \u0633\u0647 \u0645\u0631\u062D\u0644\u0647\u200C\u06CC \u0646\u0635\u0628 \u06A9\u0627\u0645\u0644 \u0634\u062F.":"\u0646\u0645\u0627\u06CC\u0634 \u062D\u0631\u06A9\u062A \u0628\u0627\u0632\u0634\u0648 \u06A9\u0627\u0645\u0644 \u0634\u062F.")}b=requestAnimationFrame(A)}),U.addEventListener("change",()=>oq(m)),oq("fold");function sV(q,V){Tq=q,V&&(C.value=V),Q.showModal(),C.focus()}document.querySelectorAll(".quote-trigger").forEach(q=>{q.addEventListener("click",V=>{typeof Q.showModal!="function"||V.metaKey||V.ctrlKey||V.shiftKey||V.altKey||(V.preventDefault(),sV(q,q.dataset.model))})}),t("quote-close").addEventListener("click",()=>Q.close()),Q.addEventListener("close",()=>Tq?.focus({preventScroll:!0}));function OV(q){return q.trim().replace(/[۰-۹٠-٩]/g,V=>String(V.charCodeAt(0)&15)).replace("\u066B",".")}let Mq=[t("quote-width"),t("quote-height")];Mq.forEach(q=>q.addEventListener("input",()=>{Mq.forEach(V=>V.setCustomValidity(""))})),t("quote-form").addEventListener("submit",q=>{q.preventDefault();let V=Mq.map(i=>OV(i.value));if(Mq.forEach((i,M)=>{let p=V[M],F=p===""||/^\d+(?:\.\d+)?$/.test(p)&&Number(p)>0;i.setCustomValidity(F?"":"\u0627\u0628\u0639\u0627\u062F \u0631\u0627 \u0628\u0647\u200C\u0635\u0648\u0631\u062A \u0639\u062F\u062F \u0645\u062B\u0628\u062A \u0648\u0627\u0631\u062F \u06A9\u0646\u06CC\u062F.")}),!q.currentTarget.reportValidity())return;let A=C.value?o[C.value][0]:"\u0646\u06CC\u0627\u0632 \u0628\u0647 \u0645\u0634\u0627\u0648\u0631\u0647 \u0628\u0631\u0627\u06CC \u0627\u0646\u062A\u062E\u0627\u0628 \u0645\u062F\u0644",[T,E]=V,s=t("quote-notes").value.trim(),a=i=>i?`${Number(i).toLocaleString("fa-IR",{maximumFractionDigits:4})} \u0633\u0627\u0646\u062A\u06CC\u200C\u0645\u062A\u0631`:"\u0646\u0627\u0645\u0634\u062E\u0635",B=["\u0633\u0644\u0627\u0645\u060C \u0628\u0631\u0627\u06CC \u067E\u0631\u0648\u0698\u0647\u200C\u0627\u0645 \u062F\u0631\u062E\u0648\u0627\u0633\u062A \u0628\u0631\u0622\u0648\u0631\u062F \u0642\u06CC\u0645\u062A \u062F\u0627\u0631\u0645.","",`\u0633\u06CC\u0633\u062A\u0645: ${A}`,`\u0639\u0631\u0636: ${a(T)}`,`\u0627\u0631\u062A\u0641\u0627\u0639: ${a(E)}`,s?`\u062A\u0648\u0636\u06CC\u062D\u0627\u062A: ${s}`:"","","\u0628\u0627 \u062A\u0634\u06A9\u0631"],r=encodeURIComponent("\u0627\u0633\u062A\u0639\u0644\u0627\u0645 \u0642\u06CC\u0645\u062A \u067E\u0631\u0648\u0698\u0647 \u0622\u0644\u0648\u06CC\u0646"),l=encodeURIComponent(B.join(`\r
`));window.location.href=`mailto:info@alwinco.ir?subject=${r}&body=${l}`});let v=t("assistant-launch"),tq=t("assistant-panel"),nV=t("assistant-close"),HV=t("assistant-mode"),PV=t("assistant-disclosure"),lV=t("assistant-tools"),pq=t("assistant-web"),$V=t("assistant-tools-hint"),rq=t("assistant-thread"),Sq=t("assistant-status"),_V=t("assistant-form"),iq=t("assistant-input"),qA=t("assistant-send"),hV=Array.from(tq.querySelectorAll(".assistant-prompts button")),cV=t("hero-assistant-form"),Dq=t("hero-assistant-input"),VA=t("hero-assistant-send"),gV=t("hero-questions"),uV=Array.from(gV.querySelectorAll("button")),wV=[...hV,...uV,qA,VA],sq=[],Lq=/^https?:$/.test(location.protocol)?new URL(document.body.dataset.alvinoEndpoint,location.href):null,RV=!1,jq=!1,Cq,mq=!1,QV=null;function Nq(q){jq=q,pq.setAttribute("aria-pressed",String(q)),$V.textContent=q?"\u0628\u0631\u0627\u06CC \u067E\u0631\u0633\u0634 \u0628\u0639\u062F\u06CC\u060C \u062C\u0633\u062A\u200C\u0648\u062C\u0648\u06CC \u0648\u0628 \u062F\u0631\u062E\u0648\u0627\u0633\u062A \u0645\u06CC\u200C\u0634\u0648\u062F.":"\u062F\u0631 \u0635\u0648\u0631\u062A \u0646\u06CC\u0627\u0632\u060C \u0622\u0644\u0648\u06CC\u0646\u0648 \u0648\u0628 \u0631\u0627 \u0647\u0645 \u0628\u0631\u0631\u0633\u06CC \u0645\u06CC\u200C\u06A9\u0646\u062F."}pq.addEventListener("click",()=>Nq(!jq));function Xq(q,V=!1){RV=q,HV.textContent=q?"\u0645\u0634\u0627\u0648\u0631 \u0622\u0646\u0644\u0627\u06CC\u0646 \u0622\u0644\u0648\u06CC\u0646 \xB7 AvalAI":"\u0631\u0627\u0647\u0646\u0645\u0627\u06CC \u0622\u0641\u0644\u0627\u06CC\u0646 \u0645\u062D\u0635\u0648\u0644\u0627\u062A \u0648 \u0627\u0633\u062A\u0639\u0644\u0627\u0645",PV.hidden=!q,lV.hidden=!(q&&V),lV.hidden&&Nq(!1)}function UV(){return Cq||(Cq=(async()=>{if(!Lq){Xq(!1);return}try{let q=await fetch(Lq,{headers:{Accept:"application/json"},signal:AbortSignal.timeout(2500)});if(q.ok&&q.headers.get("content-type")?.includes("application/json")){let V=await q.json();Xq(V.live===!0,V.web===!0);return}}catch{}Xq(!1)})(),Cq)}function P(q,{moveFocus:V=!0}={}){tq.hidden=!q,v.setAttribute("aria-expanded",String(q)),v.setAttribute("aria-label",q?"\u0628\u0633\u062A\u0646 \u06AF\u0641\u062A\u200C\u0648\u06AF\u0648 \u0628\u0627 \u0622\u0644\u0648\u06CC\u0646\u0648":"\u0628\u0627\u0632 \u06A9\u0631\u062F\u0646 \u06AF\u0641\u062A\u200C\u0648\u06AF\u0648 \u0628\u0627 \u0622\u0644\u0648\u06CC\u0646\u0648"),q?(UV(),V&&(window.matchMedia("(pointer:coarse)").matches?nV:iq).focus({preventScroll:!0}),rq.scrollTop=rq.scrollHeight):V&&v.focus({preventScroll:!0})}v.hidden=!1,v.addEventListener("click",()=>P(tq.hidden)),nV.addEventListener("click",()=>P(!1)),document.addEventListener("keydown",q=>{q.key!=="Escape"||Q.open||tq.hidden||P(!1)});function AA(q){return q.toLowerCase().replace(/ي|ى/g,"\u06CC").replace(/ك/g,"\u06A9").replace(/[\u064B-\u065Fـ]/g,"").replace(/\u200c/g," ").replace(/\s+/g," ")}let tA={fold:/آکاردئون|اکاردئون|فولد|fold/,lift:/لیفت|lift(?: & | and |\s*)slide/,volks:/فولکس|volks|parallel/,french:/فرانسوی|french/,tilt:/دو\s*حالته|tilt/,slide:/کشویی|\bsliding\b|\bslide\b/,hinge:/تک\s*حالته|لولایی|side hung/,pivot:/محوری|پیوت|pivot/,curtain:/کرتین|curtain|نمای شیشه ای/},dq=q=>({label:"\u0645\u0634\u0627\u0647\u062F\u0647 \u0646\u0645\u0627\u06CC\u0634 \u0627\u06CC\u0646 \u0633\u06CC\u0633\u062A\u0645",href:"#operation",model:q}),eA=q=>({label:"\u0622\u0645\u0627\u062F\u0647\u200C\u06A9\u0631\u062F\u0646 \u0627\u0633\u062A\u0639\u0644\u0627\u0645",href:"/contact",quote:!0,model:q});function EA(q){let V=AA(q),A=Object.keys(o).filter(E=>tA[E].test(V));if(A.includes("lift")&&!/کشویی|\bsliding\b/.test(V)){let E=A.indexOf("slide");E>=0&&A.splice(E,1)}A.length===1&&(QV=A[0]);let T=A[0]??QV;return/قیمت|هزینه|استعلام|پیش فاکتور|سفارش|تعرفه/.test(V)?{text:"\u0647\u0632\u06CC\u0646\u0647 \u0628\u0647 \u0645\u062F\u0644\u060C \u0627\u0628\u0639\u0627\u062F \u062F\u0647\u0627\u0646\u0647\u060C \u062C\u0646\u0633 \u067E\u0631\u0648\u0641\u06CC\u0644\u060C \u0634\u06CC\u0634\u0647\u060C \u06CC\u0631\u0627\u0642 \u0648 \u0634\u0631\u0627\u06CC\u0637 \u0646\u0635\u0628 \u0628\u0633\u062A\u06AF\u06CC \u062F\u0627\u0631\u062F. \u0639\u0631\u0636 \u0648 \u0627\u0631\u062A\u0641\u0627\u0639 \u062A\u0642\u0631\u06CC\u0628\u06CC \u0648 \u0634\u0647\u0631 \u067E\u0631\u0648\u0698\u0647 \u0631\u0627 \u0628\u0641\u0631\u0633\u062A\u06CC\u062F \u062A\u0627 \u0622\u0644\u0648\u06CC\u0646 \u0628\u0631\u0622\u0648\u0631\u062F \u0628\u062F\u0647\u062F.",actions:[eA(T)]}:/تماس|تلفن|شماره|آدرس|کجاست|محل شرکت|بازدید/.test(V)?{text:"\u0628\u0631\u0627\u06CC \u0645\u0634\u0627\u0648\u0631\u0647 \u06CC\u0627 \u0647\u0645\u0627\u0647\u0646\u06AF\u06CC \u0628\u0627\u0632\u062F\u06CC\u062F \u0628\u0627 \u0622\u0644\u0648\u06CC\u0646 \u062A\u0645\u0627\u0633 \u0628\u06AF\u06CC\u0631\u06CC\u062F. \u062F\u0641\u062A\u0631 \u062A\u0647\u0631\u0627\u0646 \u062F\u0631 \u0628\u0632\u0631\u06AF\u0631\u0627\u0647 \u0627\u0634\u0631\u0641\u06CC \u0627\u0635\u0641\u0647\u0627\u0646\u06CC\u060C \u0627\u0628\u062A\u062F\u0627\u06CC \u062C\u0644\u0627\u0644 \u0622\u0644\u200C\u0627\u062D\u0645\u062F\u060C \u067E\u0644\u0627\u06A9 \u06F1\u06F8\u06F2\u060C \u0633\u0627\u062E\u062A\u0645\u0627\u0646 \u0622\u0648\u0646\u062F\u060C \u0637\u0628\u0642\u0647 \u06F5 \u0627\u0633\u062A.",actions:[{label:"\u062A\u0645\u0627\u0633 \u0628\u0627 \u06F0\u06F9\u06F9\u06F0\u06F9\u06F7\u06F7\u06F7\u06F0\u06F9\u06F0",href:"tel:+989909777090"}]}:/پروژه های اجرا|نمونه کار|رزومه|مشتریان/.test(V)?{text:"\u067E\u0631\u0648\u0698\u0647 \u0622\u0631\u06CC\u0648\u060C \u067E\u0631\u0648\u0698\u0647 \u062C\u0644\u0627\u0644 \u0622\u0644\u200C\u0627\u062D\u0645\u062F \u0648 \u067E\u0631\u0648\u0698\u0647 \u0634\u0647\u0631\u06A9 \u0698\u0627\u0646\u062F\u0627\u0631\u0645\u0631\u06CC \u0627\u0632 \u0646\u0645\u0648\u0646\u0647\u200C\u06A9\u0627\u0631\u0647\u0627\u06CC \u0622\u0644\u0648\u06CC\u0646 \u0647\u0633\u062A\u0646\u062F.",actions:[{label:"\u062F\u06CC\u062F\u0646 \u067E\u0631\u0648\u0698\u0647\u200C\u0647\u0627\u06CC \u0627\u062C\u0631\u0627\u0634\u062F\u0647",href:"#projects"}]}:A.length>=2?{text:A.slice(0,3).map(E=>`${o[E][0]}: ${o[E][3]}`).join(`

`),actions:A.slice(0,2).map(E=>({...dq(E),label:`\u0646\u0645\u0627\u06CC\u0634 ${o[E][1]}`}))}:A.length===1||T&&/چطور|نصب|باز می|کار می|چقدر|ابعاد|چند متر/.test(V)?{text:o[T][3],actions:[dq(T)]}:/عرض|ارتفاع|دهانه|انتخاب|بهتر|پیشنهاد|مناسب|تراس|بالکن|ویلا/.test(V)?{text:"\u0627\u06AF\u0631 \u0622\u0632\u0627\u062F\u0634\u062F\u0646 \u0628\u062E\u0634 \u0628\u0632\u0631\u06AF\u06CC \u0627\u0632 \u062F\u0647\u0627\u0646\u0647 \u0645\u0647\u0645 \u0627\u0633\u062A\u060C \u0622\u06A9\u0627\u0631\u062F\u0626\u0648\u0646\u06CC \u0631\u0627 \u0628\u0631\u0631\u0633\u06CC \u06A9\u0646\u06CC\u062F. \u0627\u06AF\u0631 \u0644\u0646\u06AF\u0647\u200C\u06CC \u0628\u0632\u0631\u06AF \u0634\u06CC\u0634\u0647\u200C\u0627\u06CC \u0648 \u062D\u0631\u06A9\u062A \u0631\u0648\u06CC \u0631\u06CC\u0644 \u0627\u0648\u0644\u0648\u06CC\u062A \u062F\u0627\u0631\u062F\u060C \u0644\u06CC\u0641\u062A\u200C\u0627\u0646\u062F\u200C\u0627\u0633\u0644\u0627\u06CC\u062F \u0631\u0627 \u0628\u0628\u06CC\u0646\u06CC\u062F. \u0639\u0631\u0636 \u0648 \u0627\u0631\u062A\u0641\u0627\u0639\u060C \u0646\u0648\u0639 \u0641\u0636\u0627 \u0648 \u0633\u0645\u062A \u0628\u0627\u0632\u0634\u0648 \u0628\u0647 \u062A\u0635\u0645\u06CC\u0645 \u06A9\u0645\u06A9 \u0645\u06CC\u200C\u06A9\u0646\u062F.",actions:[dq("fold"),{...dq("lift"),label:"\u0646\u0645\u0627\u06CC\u0634 \u0644\u06CC\u0641\u062A\u200C\u0627\u0646\u062F\u200C\u0627\u0633\u0644\u0627\u06CC\u062F"}]}:/توری|upvc|یو پی وی سی/.test(V)?{text:"\u0645\u062F\u0644\u200C\u0647\u0627\u06CC UPVC \u0648 \u062A\u0648\u0631\u06CC \u062F\u0631 \u06A9\u0627\u062A\u0627\u0644\u0648\u06AF \u0641\u0639\u0644\u06CC \u0622\u0644\u0648\u06CC\u0646 \u062F\u0631 \u062F\u0633\u062A\u0631\u0633\u200C\u0627\u0646\u062F.",actions:[{label:"\u06A9\u0627\u062A\u0627\u0644\u0648\u06AF \u0622\u0644\u0648\u06CC\u0646",href:"/products"}]}:{text:"\u0645\u06CC\u200C\u062A\u0648\u0627\u0646\u0645 \u062F\u0631\u0628\u0627\u0631\u0647\u200C\u06CC \u0645\u062F\u0644\u200C\u0647\u0627\u060C \u0646\u0648\u0639 \u0628\u0627\u0632\u0634\u0648\u060C \u0646\u0635\u0628 \u06A9\u0631\u062A\u06CC\u0646\u200C\u0648\u0627\u0644 \u0648 \u0645\u0633\u06CC\u0631 \u0627\u0633\u062A\u0639\u0644\u0627\u0645 \u0631\u0627\u0647\u0646\u0645\u0627\u06CC\u06CC \u06A9\u0646\u0645. \u06A9\u0627\u0631\u0628\u0631\u062F \u067E\u0631\u0648\u0698\u0647 \u06CC\u0627 \u0646\u0627\u0645 \u0645\u062F\u0644 \u0645\u062F\u0646\u0638\u0631\u062A\u0627\u0646 \u0631\u0627 \u0628\u0646\u0648\u06CC\u0633\u06CC\u062F.",actions:[]}}function TA(q,V){if(Array.isArray(V))for(let[A,T]of[["alwin","\u0627\u0637\u0644\u0627\u0639\u0627\u062A \u0645\u0631\u062A\u0628\u0637 \u0622\u0644\u0648\u06CC\u0646"],["web","\u0645\u0646\u0627\u0628\u0639 \u0648\u0628"]]){let E=document.createElement("section"),s=document.createElement("h3");s.textContent=T,E.className="assistant-sources",E.append(s);for(let a of V.slice(0,8)){if(a?.kind!==A||typeof a.title!="string"||typeof a.url!="string")continue;let B;try{B=new URL(a.url)}catch{continue}if(B.protocol!=="https:"||B.username||B.password||a.url.length>2e3)continue;let r=document.createElement("a");r.href=B.href,r.textContent=a.title.slice(0,180),r.target="_blank",r.rel="noopener noreferrer",E.append(r)}E.childElementCount>1&&q.append(E)}}function BV(q,V,A=[],T=[]){let E=document.createElement("div"),s=document.createElement("p");E.className=`message ${q}`,s.dir="auto",s.textContent=V,E.append(s),A.forEach(a=>{let B=document.createElement("a");B.className="message-action",B.href=a.href,B.textContent=a.label,a.quote?B.addEventListener("click",r=>{r.metaKey||r.ctrlKey||r.shiftKey||r.altKey||typeof Q.showModal!="function"||(r.preventDefault(),sV(B,a.model))}):a.href.startsWith("#")&&B.addEventListener("click",()=>{P(!1),a.model&&oq(a.model,{focus:!0})}),E.append(B)}),TA(E,T),rq.append(E),rq.scrollTop=rq.scrollHeight}async function zq(q){if(q=q.trim(),!q||mq)return;mq=!0,BV("user-message",q),iq.value="",wV.forEach(r=>{r.disabled=!0}),pq.disabled=!0;let V=jq;Nq(!1);let A=EA(q),T=A.text,E=[];await UV();let s=RV,a=!1;if(s){Sq.hidden=!1,Sq.textContent=V?"\u0622\u0644\u0648\u06CC\u0646\u0648 \u062F\u0631 \u062D\u0627\u0644 \u0628\u0631\u0631\u0633\u06CC \u0645\u0646\u0627\u0628\u0639 \u0648\u0628 \u0627\u0633\u062A\u2026":"\u0622\u0644\u0648\u06CC\u0646\u0648 \u062F\u0631 \u062D\u0627\u0644 \u0622\u0645\u0627\u062F\u0647\u200C\u06A9\u0631\u062F\u0646 \u067E\u0627\u0633\u062E \u0627\u0633\u062A\u2026";try{let r=await fetch(Lq,{method:"POST",headers:{"Content-Type":"application/json",Accept:"application/json"},body:JSON.stringify({question:q,history:sq.slice(-6),web:V?"required":"auto"}),signal:AbortSignal.timeout(27500)});if(!r.ok)throw new Error("Assistant unavailable");let l=await r.json();if(typeof l.answer!="string"||!l.answer.trim())throw new Error("Empty answer");T=l.answer.trim(),E=Array.isArray(l.sources)?l.sources:[]}catch{a=!0}}let B=a?`\u0627\u062A\u0635\u0627\u0644 \u0628\u0647 \u0647\u0648\u0634 \u0645\u0635\u0646\u0648\u0639\u06CC \u0628\u0631\u0642\u0631\u0627\u0631 \u0646\u0634\u062F. \u067E\u0627\u0633\u062E \u0631\u0627\u0647\u0646\u0645\u0627\u06CC \u0645\u062D\u0635\u0648\u0644\u0627\u062A:
${T}`:T;sq.push({role:"user",text:q},{role:"assistant",text:T.slice(0,1200)}),sq.length>6&&sq.splice(0,sq.length-6),Sq.hidden=!0,Sq.textContent="",BV("assistant-reply",B,A.actions,E),pq.disabled=!1,wV.forEach(r=>{r.disabled=!1}),mq=!1}_V.addEventListener("submit",q=>{q.preventDefault(),zq(iq.value),iq.focus({preventScroll:!0})}),hV.forEach(q=>q.addEventListener("click",()=>{zq(q.textContent),window.matchMedia("(pointer:coarse)").matches||iq.focus({preventScroll:!0})})),cV.hidden=!1,gV.hidden=!1;function MV(q){!q.trim()||mq||(Dq.value="",P(!0),zq(q))}cV.addEventListener("submit",q=>{q.preventDefault(),MV(Dq.value)}),uV.forEach(q=>q.addEventListener("click",()=>MV(q.textContent)));let tV=t("fold-track"),nA=t("fold-hero"),fq=t("fold-view"),eV=t("hero-photo"),Kq=t("fold-canvas"),wq=1,TV=0,yq=1,Vq=null,oV=0,N=0,J;
function scrollFoldProgress() {
  return 1 - (window.scrollY - TV) / yq;
}
function Rq(q,V=!1) {
  if (!J) return;
  const progress = Math.min(1, Math.max(0, q));
  if (!V && (progress === wq || (progress > 0 && progress < 1 && Math.abs(progress - wq) < .001))) return;
  wq = progress;
  fq.setAttribute("data-active", "");
  J.draw(progress);
}
function Qq() {
  if (!J) return;
  const pinned = !U.matches;
  tV.toggleAttribute("data-pinned", pinned);
  const track = tV.getBoundingClientRect();
  yq = Math.max(1, track.height - nA.getBoundingClientRect().height);
  TV = Math.max(0, track.top + window.scrollY);
  J.resize();
  Rq(pinned && Vq === null ? scrollFoldProgress() : wq, true);
}
function FV(){let q=Kq.cloneNode(!1);Kq.replaceWith(q),Kq=q,J=createCanvasFold(q,fq),fq.dataset.engine="photo-2d",Qq()}function hA(){U.matches||oV||!J||(oV=requestAnimationFrame(()=>{oV=0,!U.matches&&(Vq!==null&&Math.abs(scrollY-Vq)<3||(Vq=null,cancelAnimationFrame(N),N=0,Rq(scrollFoldProgress())))}))}async function cA(){try{await eV.decode()}catch{return}try{J=createWebGLFold(Kq,fq,eV,FV)}catch{J=null}if(J?fq.dataset.engine="webgl-photo":FV(),!J)return;new ResizeObserver(Qq).observe(fq),window.addEventListener("resize",Qq,{passive:!0}),window.addEventListener("scroll",hA,{passive:!0}),U.addEventListener("change",()=>{Vq=null,cancelAnimationFrame(N),N=0,Qq()}),Qq()}cA();function bV(q){if(!J)return;Vq=scrollY,cancelAnimationFrame(N);let V=wq;if(U.matches){Rq(q);return}let A;function T(E){A===void 0&&(A=E);let s=Math.min(1,(E-A)/910);Rq(V+(q-V)*(1-(1-s)**3)),s<1?N=requestAnimationFrame(T):N=0}N=requestAnimationFrame(T)}if("IntersectionObserver"in window&&!U.matches){let q=document.querySelectorAll(".systems-section .section-head, .system-card, .operation-section .section-head, .operation-layout, .other-products, .projects-section .section-head, .project-card, .clients, .contact-band, .footer-main"),V=new IntersectionObserver((A,T)=>{for(let E of A)E.isIntersecting&&(E.target.removeAttribute("data-motion-await"),T.unobserve(E.target))},{threshold:.12,rootMargin:"0px 0px -2% 0px"});q.forEach((A,T)=>{A.classList.add("motion-in"),!(A.getBoundingClientRect().top<window.innerHeight*.93)&&(A.setAttribute("data-motion-await",""),A.style.setProperty("--enter-delay",`${T%3*48}ms`),V.observe(A))})}})();})();
