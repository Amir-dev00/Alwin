(()=>{
"use strict";
const o = {
  fold: ["پنجره آکاردئونی سه‌لنگه", "آکاردئونی سه‌لنگه", "Three-panel folding", "سه لنگهٔ متصل به هم تا می‌شوند و سمت راست قاب جمع می‌شوند.", "Three linked leaves fold and stack at the right side of the frame."],
  "fold-four": ["پنجره آکاردئونی چهارلنگه", "آکاردئونی چهارلنگه", "Four-panel folding", "دو لنگه در سمت راست و دو لنگه در سمت چپ جمع می‌شوند و وسط دهانه آزاد می‌شود.", "Two leaves stack on each side so the centre of the opening stays clear."],
  hinge: ["پنجره لولایی تک‌حالته", "لولایی تک‌حالته", "Side-hung", "لنگهٔ عمودی فقط دور لولای سمت راست به داخل باز می‌شود.", "The vertical sash swings inwards on the right-side hinge."],
  tilt: ["پنجره لولایی دوحالته", "لولایی دوحالته", "Tilt & turn", "لنگهٔ عمودی ابتدا از بالا برای تهویه باز می‌شود، به قاب برمی‌گردد و سپس روی لولای جانبی باز می‌شود.", "The sash first tilts in at the top for ventilation, returns to the frame, and opens on the side hinge."],
  hopper: ["پنجره دوجداره بالا بازشو", "بالا بازشو", "Hopper", "پایین لنگه روی لولا ثابت می‌ماند و بالای پنجره برای تهویه به داخل می‌آید.", "The bottom stays hinged while the top moves inwards for ventilation."],
  "double-hinge": ["پنجره دوجداره دو لنگه بازشو", "لولایی دولنگه", "Double casement", "هر لنگه روی لولای کناری خود باز می‌شود و ستون میانی در قاب ثابت می‌ماند.", "Both sashes open on their outer hinges while the centre mullion stays fixed."],
  french: ["پنجره دوجداره فرانسوی", "پنجره فرانسوی", "French window", "دو لنگه از لولاهای کناری باز می‌شوند و تمام دهانهٔ میانی آزاد می‌شود.", "The leaves open on side hinges to clear the entire opening."],
  "french-door": ["درب و پنجره فرانسوی", "درب فرانسوی", "French door", "هر دو لنگهٔ بلند با تقسیم افقی شیشه روی لولاهای کناری باز می‌شوند.", "Both tall glazed leaves open on their outer hinges."],
  volks: ["پنجره دوجداره فولکس‌واگنی", "فولکس‌واگنی", "Parallel slide", "لنگهٔ متحرک ابتدا از قاب فاصله می‌گیرد و سپس جلوی لنگهٔ ثابت به طرف راست می‌لغزد.", "The moving sash pulls away from the frame, then slides in front of the fixed sash."],
  slide: ["پنجره کشویی تک‌ریلی یک لنگه بازشو", "کشویی تک‌لنگه", "Single sliding sash", "لنگهٔ چپ روی ریل افقی به طرف راست می‌رود و کنار لنگهٔ ثابت قرار می‌گیرد.", "The left sash moves right along its track to overlap the fixed sash."],
  "double-slide": ["پنجره کشویی دو لنگه متحرک", "کشویی دولنگه", "Centre-opening slider", "دو لنگهٔ وسط روی ریل به دو طرف حرکت می‌کنند و دهانه از وسط باز می‌شود.", "The two centre sashes slide towards opposite sides to clear the opening in the middle."],
  "pleated-screen": ["توری پلیسه‌ای پنجره دوجداره", "توری پلیسه‌ای", "Centre-opening pleated screen", "توری از وسط باز می‌شود و پرده‌های پلیسه در دو طرف قاب جمع می‌شوند.", "The pleated mesh opens from the middle and stacks on both sides."],
  "folding-screen": ["توری آکاردئونی افقی دوطرفه", "توری آکاردئونی", "Horizontal folding screen", "در حالت نمایش داده‌شده، دستگیره به راست می‌رود و توری پلیسه کنار قاب جمع می‌شود.", "The handle slides right and the pleated screen folds against the frame."],
  "sliding-screen": ["توری کشویی افقی یک‌طرفه", "توری کشویی", "Single-sided sliding screen", "لبهٔ متحرک توری روی ریل افقی به یک طرف می‌رود و توری در همان سمت جمع می‌شود.", "The moving edge slides horizontally to retract the screen towards one side."],
  "rolling-screen": ["توری رولینگ عمودی", "توری رولینگ", "Vertical roller screen", "دستگیرهٔ پایین بالا می‌رود و توری در محفظهٔ بالای قاب جمع می‌شود.", "The bottom handle rises as the mesh rolls up into the top housing."],
  lift: ["لیفت اند اسلاید", "لیفت اند اسلاید", "Lift & slide", "لنگه ابتدا کمی بالا می‌آید و سپس روی ریل در امتداد لنگهٔ ثابت حرکت می‌کند.", "The moving panel lifts slightly before sliding along the track past the fixed panel."],
  curtain: ["نمای کرتین‌وال", "کرتین‌وال", "Curtain wall", "ابتدا پروفیل‌های عمودی، بعد اعضای افقی و در آخر شیشه‌ها در قاب نصب می‌شوند.", "Vertical mullions go in first, followed by horizontal transoms and glazing."],
};
let t=q=>document.getElementById(q),u=t("model-picker"),R=t("motion-canvas"),n=t("motion-play"),e=t("motion-steps"),S=t("motion-status"),Q=t("quote-dialog"),C=t("quote-model"),U=window.matchMedia("(prefers-reduced-motion: reduce)"),k=new Map,K=Array.from(e.children),H=["\u067E\u0631\u0648\u0641\u06CC\u0644\u200C\u0647\u0627\u06CC \u0639\u0645\u0648\u062F\u06CC","\u067E\u0631\u0648\u0641\u06CC\u0644\u200C\u0647\u0627\u06CC \u0627\u0641\u0642\u06CC","\u0646\u0635\u0628 \u0634\u06CC\u0634\u0647\u200C\u0647\u0627"],m="fold",W=0,b=0,Tq;
let motionTarget = 0;
function motionFraction(value) {
  return Math.min(1, Math.max(0, value));
}

function motionSashes(model, progress, {left, right, top, bottom}) {
  const centre = (left + right) / 2;
  const halfWidth = centre - left;
  const height = bottom - top;

  function sash(leftEdge, rightEdge, handle, pale = false, rise = 0, rail) {
    return {
      corners: [
        [leftEdge[0], top + rise, leftEdge[1]],
        [rightEdge[0], top + rise, rightEdge[1]],
        [rightEdge[0], bottom + rise, rightEdge[1]],
        [leftEdge[0], bottom + rise, leftEdge[1]],
      ],
      handle, pale, rail,
    };
  }

  function hinged(lo, hi, side, angle, handle, pale = false, rail) {
    const hinge = side === "left" ? lo : hi;
    const free = side === "left" ? hi : lo;
    const freeEdge = [
      hinge + (free - hinge) * Math.cos(angle),
      Math.abs(free - hinge) * Math.sin(angle),
    ];
    return side === "left"
      ? sash([hinge, 0], freeEdge, handle, pale, 0, rail)
      : sash(freeEdge, [hinge, 0], handle, pale, 0, rail);
  }

  function hopper(angle, rail) {
    const y = bottom - height * Math.cos(angle);
    const depth = height * Math.sin(angle);
    return {
      corners: [[left, y, depth], [right, y, depth], [right, bottom, 0], [left, bottom, 0]],
      handle: .14, rail,
    };
  }

  function foldStack(jamb, width, count) {
    const angle = 1.48 * progress;
    const leafSize = width / count;
    const stack = Array.from({length: count + 1}, (_, index) => [
      jamb + index * leafSize * Math.cos(angle),
      index % 2 * Math.abs(leafSize) * Math.sin(angle),
    ]);
    return stack.slice(0, -1).map((edge, index) => {
      const pair = width > 0 ? [edge, stack[index + 1]] : [stack[index + 1], edge];
      const handle = index === count - 1 ? (width > 0 ? .84 : .16) : null;
      return sash(...pair, handle, index % 2 === 1);
    });
  }

  switch (model) {
    case "fold":
      return foldStack(right, left - right, 3);
    case "fold-four":
      return [...foldStack(left, halfWidth, 2), ...foldStack(right, -halfWidth, 2)];
    case "lift":
    case "slide":
    case "volks": {
      // The fixed sash stays on its own track while the active sash moves in front of it.
      const unseat = motionFraction(progress / .24);
      const travel = model === "slide" ? progress : motionFraction((progress - .24) / .76);
      const offset = halfWidth * travel;
      const depth = model === "volks" ? 42 * unseat : 8;
      const rise = model === "lift" ? -10 * unseat : 0;
      return [
        sash([centre, 0], [right, 0], null, true),
        sash([left + offset, depth], [centre + offset, depth], .13, false, rise),
      ];
    }
    case "double-slide": {
      const sideWidth = (right - left) * .19;
      const leftTrack = left + sideWidth;
      const rightTrack = right - sideWidth;
      const offset = sideWidth * progress;
      return [
        sash([left, 0], [leftTrack, 0], null, true),
        sash([rightTrack, 0], [right, 0], null, true),
        sash([leftTrack - offset, 8], [centre - offset, 8], .10),
        sash([centre + offset, 8], [rightTrack + offset, 8], .90),
      ];
    }
    case "hinge":
      return [hinged(left, right, "right", 1.48 * progress, .12)];
    case "double-hinge":
    case "french":
    case "french-door": {
      const mullion = model === "double-hinge" ? 5 : 0;
      const rail = model === "french-door" ? .70 : undefined;
      const angle = (mullion ? 1.15 : 1.5) * progress;
      return [
        hinged(left, centre - mullion, "left", angle, .84, false, rail),
        hinged(centre + mullion, right, "right", angle, .16, true, rail),
      ];
    }
    case "tilt": {
      // Stop at the ventilation angle, reseat the sash, then swing on the side hinge.
      if (progress >= .60) {
        return [hinged(left, right, "right", 1.48 * motionFraction((progress - .60) / .40), .12)];
      }
      const lift = motionFraction(progress / .22);
      const returnToFrame = motionFraction((progress - .35) / .20);
      return [hopper(.33 * (lift - returnToFrame))];
    }
    case "hopper":
      return [hopper(.48 * progress, .49)];
    default:
      return [];
  }
}

function motionFrame(model) {
  if (["hinge", "tilt", "hopper", "rolling-screen"].includes(model)) {
    return {left:263, right:457, top:24, bottom:286};
  }
  if (model === "french-door") {
    return {left:180, right:540, top:24, bottom:286};
  }
  if (model.endsWith("-screen")) {
    return {left:210, right:510, top:48, bottom:270};
  }
  return {left:121, right:599, top:69, bottom:258};
}

function drawScreen(ctx, model, progress, {left, right, top, bottom}, line) {
  const width = right - left;
  const height = bottom - top;
  const rest = 12;
  const frameColour = "#204455";

  function mesh(x, y, w, h, horizontal = false) {
    ctx.fillStyle = "rgba(64,112,139,.23)";
    ctx.fillRect(x, y, w, h);
    ctx.save();
    ctx.beginPath();
    ctx.rect(x, y, w, h);
    ctx.clip();
    for (let offset = 4; offset < (horizontal ? h : w); offset += 7) {
      if (horizontal) line(x, y + offset, x + w, y + offset, "#6792a6", 1);
      else line(x + offset, y, x + offset, y + h, "#6792a6", 1);
    }
    ctx.restore();
  }

  if (model === "rolling-screen") {
    const length = height - progress * (height - rest);
    mesh(left, top, width, length, true);
    line(left, top, right, top, frameColour, 9);
    line(left, top + length, right, top + length, frameColour, 4);
    return;
  }
  if (model === "pleated-screen") {
    const span = (width / 2 - 2) * (1 - progress) + rest * progress;
    mesh(left, top, span, height);
    mesh(right - span, top, span, height);
    line(left + span, top, left + span, bottom, frameColour, 4);
    line(right - span, top, right - span, bottom, frameColour, 4);
    return;
  }

  const span = width * (1 - progress) + rest * progress;
  const retractRight = model === "folding-screen";
  const x = retractRight ? right - span : left;
  const edge = retractRight ? x : x + span;
  mesh(x, top, span, height);
  line(edge, top, edge, bottom, frameColour, 4);
}

function x(q,V,A,T=!1){let E=q.getContext("2d");if(!E)return;E.setTransform(q.width/720,0,0,q.height/330,0,0),E.clearRect(0,0,720,330),E.lineJoin="round",E.lineCap="round";let s="#204455",a="#177ea6",B=T?8:4,{top:r,bottom:l,left:i,right:M}=motionFrame(V),p=(i+M)/2;function F(h,c,g=s,w=B){E.beginPath(),E.moveTo(...h[0]);for(let Y of h.slice(1))E.lineTo(...Y);E.closePath(),c&&(E.fillStyle=c,E.fill()),g&&(E.strokeStyle=g,E.lineWidth=w,E.stroke())}function f(h,c,g,w,Y=s,X=B){E.beginPath(),E.moveTo(h,c),E.lineTo(g,w),E.strokeStyle=Y,E.lineWidth=X,E.stroke()}function Uq(h,c,g,w,Y="rgba(136,194,215,.46)",X=s){F([[h,c],[h+g,c],[h+g,c+w],[h,c+w]],Y,X)}if (!T) {
  const shadow = E.createLinearGradient(0,l,0,l+35);
  shadow.addColorStop(0,"rgba(59,96,113,.20)");
  shadow.addColorStop(1,"rgba(59,96,113,0)");
  F([[i,l],[M,l],[M+38,l+35],[i-38,l+35]],shadow,null);
  f(i-22,l+19,M+22,l+19,"#9bb6bf",1.3);
}
if(V==="curtain"){let h=(M-i)/5,c=(l-r)/3,g=Math.min(1,A*3),w=Math.min(1,Math.max(0,A*3-1)),Y=Math.min(1,Math.max(0,A*3-2)),X=T?10:4.5;if(T||(E.setLineDash([6,7]),Uq(i,r,M-i,l-r,null,"#8ba9b6"),E.setLineDash([])),Y>0)for(let I=0;I<3;I+=1)for(let z=0;z<5;z+=1){let Aq=I*5+z,rV=Math.max(0,Math.min(1,Y*1.8-Aq*.051));if(rV<=0)continue;let Jq=i+z*h,Fq=r+I*c-(1-rV)*11,gA=`rgba(${I===1?"91,157,184":"125,183,204"},${rV*.67})`;F([[Jq+2,Fq+2],[Jq+h-2,Fq+2],[Jq+h-2,Fq+c-2],[Jq+2,Fq+c-2]],gA,null)}for(let I=0;I<=5&&g>0;I+=1){let z=i+I*h,Aq=Math.min(1,Math.max(0,g*1.65-I*.13));Aq>0&&f(z,l,z,l-(l-r)*Aq,s,X)}for(let I=0;I<=3&&w>0;I+=1){let z=r+I*c,Aq=Math.min(1,Math.max(0,w*1.6-I*.18));Aq>0&&f(i,z,i+(M-i)*Aq,z,s,X)}return}Uq(i,r,M-i,l-r,"rgba(252,255,255,.52)"),T||f(i,l+7,M,l+7,"#7898a4",2);
  const glazing = "rgba(130,192,218,.47)";
  const lightGlazing = "rgba(170,213,225,.42)";
  const profile = T ? s : "#245267";
  const opening = {left:i+4, right:M-4, top:r+4, bottom:l-4};

  if (V.endsWith("-screen")) {
    drawScreen(E, V, A, opening, f);
    return;
  }
  if (V === "double-hinge") {
    f(p,r,p,l,profile,T?10:6);
  }

  function project([px, py, depth]) {
    const scale = 1320 / (1320 - depth);
    const middleY = (r + l) / 2;
    return [p + (px - p) * scale, middleY + (py - middleY) * scale];
  }

  if (V === "volks") {
    f(i+9,l+12,M-9,l+12,"#638c9c",T?7:2);
  }
  for (const {corners, handle, pale, rail} of motionSashes(V, A, opening)) {
    F(corners.map(project), pale ? lightGlazing : glazing, profile);
    const [topLeft, topRight, bottomRight, bottomLeft] = corners;
    const point = (x, y) => project(topLeft.map((value, axis) => {
      const upper = value + (topRight[axis] - value) * x;
      const lower = bottomLeft[axis] + (bottomRight[axis] - bottomLeft[axis]) * x;
      return upper + (lower - upper) * y;
    }));
    if (rail !== undefined) {
      f(...point(0,rail),...point(1,rail),profile,T?8:4);
    }
    if (!T && handle !== null) {
      f(...point(handle,.46),...point(handle,.56),s,3.5);
    }
  }
  if (V === "lift" && A > 0 && A < .24 && !T) {
    f(i-21,l,i-21,l-27,a,2.5);
    f(i-21,l-27,i-27,l-18,a,2.5);
    f(i-21,l-27,i-15,l-18,a,2.5);
  }
}
function G(q){if(W=q,x(R,m,q),m!=="curtain")return;let V=q===0?-1:Math.min(2,Math.ceil(q*3)-1);K.forEach((A,T)=>{A.toggleAttribute("data-active",T===V),T===V?A.setAttribute("aria-current","step"):A.removeAttribute("aria-current")})}function compareText(fa, en) {
  return document.documentElement.lang === "en" ? en : fa;
}
function motionButtonLabel(open) {
  return open ? compareText("باز کردن","Open") : compareText("بستن","Close");
}

function setRollingLabel(id, text) {
  const label = t(id);
  label.textContent = text;
  label.nextElementSibling.textContent = text;
}

function D() {
  let label = motionButtonLabel(W < 1);
  if (m === "curtain") {
    label = U.matches
      ? (W >= 1 ? compareText("شروع از ابتدا","Start over") : compareText("مرحله بعد","Next step"))
      : (W >= 1 ? compareText("تکرار مراحل نصب","Replay installation") : compareText("پخش مراحل نصب","Play installation"));
  } else if (m === "tilt" && U.matches && W < 1) {
    label = W === 0 ? compareText("باز کردن از بالا","Tilt open") : compareText("باز کردن از کنار","Open sideways");
  }
  setRollingLabel("motion-play-label", label);
}

function motionStatus(open) {
  return open ? compareText("باز شد.","Opened.") : compareText("بسته شد.","Closed.");
}

const initialModelCount = 9;
const compactComparison = matchMedia("(max-width:660px)");
const modelPickerToggle = t("model-picker-toggle");
const extraModels = [];
let modelsExpanded = false;

function setModelsExpanded(expanded) {
  modelsExpanded = expanded;
  extraModels.forEach(button => { button.hidden = compactComparison.matches && !expanded; });
  modelPickerToggle.hidden = !compactComparison.matches || !extraModels.length;
  modelPickerToggle.setAttribute("aria-expanded", String(expanded));
  setRollingLabel("model-picker-toggle-label", expanded
    ? compareText("نمایش مدل‌های کمتر", "Show fewer models")
    : compareText("مشاهده همه مدل‌ها", "Show all models"));
}

function oq(model, {focus = false} = {}) {
  if (k.get(model).hidden) setModelsExpanded(true);
  cancelAnimationFrame(b);
  b = 0;
  m = model;
  motionTarget = 0;
  const [title, , english, description, englishDescription] = o[model];
  const installation = model === "curtain";
  t("model-title").textContent = compareText(title, english);
  t("model-en").textContent = english;
  t("model-description").textContent = compareText(description, englishDescription);
  t("motion-label").hidden = !installation;
  t("model-quote").dataset.model = model;
  e.hidden = !installation;
  S.textContent = "";
  R.setAttribute("aria-label", compareText(
    `نمای شماتیک ${installation ? "نصب" : "بازشو"} ${title}`,
    `${english} ${installation ? "installation" : "operation"} diagram`
  ));
  k.forEach((button, key) => button.setAttribute("aria-pressed", String(key === model)));
  G(0);
  D();
  if (focus) k.get(model).focus({preventScroll: true});
}

for (const [model, [title, shortName, english]] of Object.entries(o)) {
  const button = document.createElement("button");
  const thumbnail = document.createElement("canvas");
  const caption = document.createElement("span");
  button.className = "model-option";
  button.type = "button";
  button.setAttribute("aria-controls", "motion-stage");
  thumbnail.width = 108;
  thumbnail.height = 68;
  thumbnail.setAttribute("aria-hidden", "true");
  caption.textContent = compareText(shortName, english);
  button.append(thumbnail, caption);
  if (k.size >= initialModelCount) extraModels.push(button);
  u.append(button);
  x(thumbnail, model, model === "curtain" ? 1 : model === "tilt" ? .26 : .74, true);
  k.set(model, button);
  button.addEventListener("click", () => {
    oq(model);
    playModelMotion({opening: true});
    if (!compactComparison.matches) return;
    const stage = t("motion-stage");
    const header = document.querySelector(".public-header");
    if (stage.getBoundingClientRect().top < (header?.getBoundingClientRect().bottom ?? 0)) {
      stage.scrollIntoView({block: "nearest", behavior: "instant"});
    }
  });
  C.add(new Option(compareText(title, english), model));
}
if (extraModels.length) {
  setModelsExpanded(false);
  compactComparison.addEventListener("change", () => {
    setModelsExpanded(modelsExpanded);
    if (k.get(m).hidden) setModelsExpanded(true);
  });
  modelPickerToggle.addEventListener("click", () => {
    const expanded = !modelsExpanded;
    setModelsExpanded(expanded);
    if (!expanded && k.get(m).hidden) oq("fold");
  });
}
document.querySelectorAll("[data-show]").forEach(link => {
  link.addEventListener("click", () => {
    oq(link.dataset.show, {focus: true});
    playModelMotion({opening: true});
  });
});
function playModelMotion({opening = false} = {}) {
  cancelAnimationFrame(b);
  b = 0;
  S.textContent = "";
  const installation = m === "curtain";
  const from = installation ? 0 : W;
  const target = opening || installation ? 1 : 1 - motionTarget;
  motionTarget = target;

  if (U.matches) {
    if (opening) {
      G(1);
      D();
      S.textContent = installation
        ? compareText("نمایش هر سه مرحلهٔ نصب کامل شد.","All three installation stages are complete.")
        : motionStatus(1);
      return;
    }
    let step = target;
    if (installation) step = W >= 1 ? 0 : Math.min(1, (Math.round(W * 3) + 1) / 3);
    if (m === "tilt") step = W === 0 ? .26 : W < 1 ? 1 : 0;
    G(step);
    D();
    if (installation) {
      S.textContent = step ? compareText(H[Math.round(step * 3) - 1], ["Mullions", "Transoms", "Glazing"][Math.round(step * 3) - 1]) : compareText("مراحل نصب به ابتدا برگشت.","Installation reset.");
    } else {
      S.textContent = step === .26 ? compareText("پنجره از بالا باز شد.","Window tilted open.") : motionStatus(step);
    }
    return;
  }

  if (installation) G(0);
  else setRollingLabel("motion-play-label", motionButtonLabel(target === 0));
  const duration = Math.max(200, (installation ? 3500 : m === "tilt" ? 3900 : 1850) * Math.abs(target - from));
  let startTime;

  function animate(time) {
    startTime ??= time;
    const elapsed = motionFraction((time - startTime) / duration);
    const progress = installation || m === "tilt" ? elapsed : elapsed ** 2 * (3 - 2 * elapsed);
    G(elapsed === 1 ? target : from + (target - from) * progress);
    if (elapsed < 1) {
      b = requestAnimationFrame(animate);
      return;
    }
    b = 0;
    D();
    S.textContent = installation
      ? compareText("نمایش هر سه مرحلهٔ نصب کامل شد.","All three installation stages are complete.")
      : motionStatus(target);
  }

  b = requestAnimationFrame(animate);
}
n.addEventListener("click", () => playModelMotion());
U.addEventListener("change",()=>oq(m)),oq("fold");function sV(q,V){Tq=q,V&&(C.value=V),Q.showModal(),C.focus()}document.querySelectorAll(".quote-trigger").forEach(q=>{q.addEventListener("click",V=>{typeof Q.showModal!="function"||V.metaKey||V.ctrlKey||V.shiftKey||V.altKey||(V.preventDefault(),sV(q,q.dataset.model))})}),t("quote-close").addEventListener("click",()=>Q.close()),Q.addEventListener("close",()=>Tq?.focus({preventScroll:!0}));function OV(q){return q.trim().replace(/[۰-۹٠-٩]/g,V=>String(V.charCodeAt(0)&15)).replace("\u066B",".")}let Mq=[t("quote-width"),t("quote-height")];Mq.forEach(q=>q.addEventListener("input",()=>{Mq.forEach(V=>V.setCustomValidity(""))})),t("quote-form").addEventListener("submit",q=>{q.preventDefault();let V=Mq.map(i=>OV(i.value));if(Mq.forEach((i,M)=>{let p=V[M],F=p===""||/^\d+(?:\.\d+)?$/.test(p)&&Number(p)>0;i.setCustomValidity(F?"":"\u0627\u0628\u0639\u0627\u062F \u0631\u0627 \u0628\u0647\u200C\u0635\u0648\u0631\u062A \u0639\u062F\u062F \u0645\u062B\u0628\u062A \u0648\u0627\u0631\u062F \u06A9\u0646\u06CC\u062F.")}),!q.currentTarget.reportValidity())return;let A=C.value?o[C.value][0]:"\u0646\u06CC\u0627\u0632 \u0628\u0647 \u0645\u0634\u0627\u0648\u0631\u0647 \u0628\u0631\u0627\u06CC \u0627\u0646\u062A\u062E\u0627\u0628 \u0645\u062F\u0644",[T,E]=V,s=t("quote-notes").value.trim(),a=i=>i?`${Number(i).toLocaleString("fa-IR",{maximumFractionDigits:4})} \u0633\u0627\u0646\u062A\u06CC\u200C\u0645\u062A\u0631`:"\u0646\u0627\u0645\u0634\u062E\u0635",B=["\u0633\u0644\u0627\u0645\u060C \u0628\u0631\u0627\u06CC \u067E\u0631\u0648\u0698\u0647\u200C\u0627\u0645 \u062F\u0631\u062E\u0648\u0627\u0633\u062A \u0628\u0631\u0622\u0648\u0631\u062F \u0642\u06CC\u0645\u062A \u062F\u0627\u0631\u0645.","",`\u0633\u06CC\u0633\u062A\u0645: ${A}`,`\u0639\u0631\u0636: ${a(T)}`,`\u0627\u0631\u062A\u0641\u0627\u0639: ${a(E)}`,s?`\u062A\u0648\u0636\u06CC\u062D\u0627\u062A: ${s}`:"","","\u0628\u0627 \u062A\u0634\u06A9\u0631"],r=encodeURIComponent("\u0627\u0633\u062A\u0639\u0644\u0627\u0645 \u0642\u06CC\u0645\u062A \u067E\u0631\u0648\u0698\u0647 \u0622\u0644\u0648\u06CC\u0646"),l=encodeURIComponent(B.join(`\r
`));window.location.href=`mailto:info@alwinco.ir?subject=${r}&body=${l}`});let tq=t("assistant-panel"),nV=t("assistant-close"),HV=t("assistant-mode"),PV=t("assistant-disclosure"),lV=t("assistant-tools"),pq=t("assistant-web"),$V=t("assistant-tools-hint"),rq=t("assistant-thread"),Sq=t("assistant-status"),_V=t("assistant-form"),iq=t("assistant-input"),qA=t("assistant-send"),hV=Array.from(tq.querySelectorAll(".assistant-prompts button")),cV=t("hero-assistant-form"),Dq=t("hero-assistant-input"),VA=t("hero-assistant-send"),gV=t("hero-questions"),uV=Array.from(gV.querySelectorAll("button")),wV=[...hV,...uV,qA,VA],sq=[],Lq=/^https?:$/.test(location.protocol)?new URL(document.body.dataset.alvinoEndpoint,location.href):null,RV=!1,jq=!1,Cq,mq=!1,QV=null;function Nq(q){jq=q,pq.setAttribute("aria-pressed",String(q)),$V.textContent=q?"\u0628\u0631\u0627\u06CC \u067E\u0631\u0633\u0634 \u0628\u0639\u062F\u06CC\u060C \u062C\u0633\u062A\u200C\u0648\u062C\u0648\u06CC \u0648\u0628 \u062F\u0631\u062E\u0648\u0627\u0633\u062A \u0645\u06CC\u200C\u0634\u0648\u062F.":"\u062F\u0631 \u0635\u0648\u0631\u062A \u0646\u06CC\u0627\u0632\u060C \u0622\u0644\u0648\u06CC\u0646\u0648 \u0648\u0628 \u0631\u0627 \u0647\u0645 \u0628\u0631\u0631\u0633\u06CC \u0645\u06CC\u200C\u06A9\u0646\u062F."}pq.addEventListener("click",()=>Nq(!jq));function Xq(q,V=!1){RV=q,HV.textContent=q?"\u0645\u0634\u0627\u0648\u0631 \u0622\u0646\u0644\u0627\u06CC\u0646 \u0622\u0644\u0648\u06CC\u0646 \xB7 AvalAI":"\u0631\u0627\u0647\u0646\u0645\u0627\u06CC \u0622\u0641\u0644\u0627\u06CC\u0646 \u0645\u062D\u0635\u0648\u0644\u0627\u062A \u0648 \u0627\u0633\u062A\u0639\u0644\u0627\u0645",PV.hidden=!q,lV.hidden=!(q&&V),lV.hidden&&Nq(!1)}function UV(){return Cq||(Cq=(async()=>{if(!Lq){Xq(!1);return}try{let q=await fetch(Lq,{headers:{Accept:"application/json"},signal:AbortSignal.timeout(2500)});if(q.ok&&q.headers.get("content-type")?.includes("application/json")){let V=await q.json();Xq(V.live===!0,V.web===!0);return}}catch{}Xq(!1)})(),Cq)}
const headerAlvino = document.querySelector("[data-alvino-header]");
let chatOpener;
function P(open, {moveFocus = true, opener} = {}) {
  if (open) chatOpener = opener || Dq;
  tq.hidden = !open;
  headerAlvino?.setAttribute("aria-expanded", String(open));

  if (open) {
    UV();
    if (moveFocus) (matchMedia("(pointer:coarse)").matches ? nV : iq).focus({preventScroll: true});
    rq.scrollTop = rq.scrollHeight;
  } else if (moveFocus) {
    (chatOpener?.getClientRects().length ? chatOpener : Dq).focus({preventScroll: true});
  }
}

headerAlvino?.addEventListener("click", event => {
  if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
  event.preventDefault();
  P(tq.hidden, {opener: headerAlvino});
});
nV.addEventListener("click", () => P(false));
document.addEventListener("keydown", event => {
  if (event.key === "Escape" && !Q.open && !tq.hidden) P(false);
});
if (new URLSearchParams(location.search).get("chat") === "alvino") P(true, {opener: headerAlvino});
function englishAssistantReply(question) {
  const keyword = question.toLowerCase();
  const model = Object.keys(o).find(key => keyword.includes(o[key][2].toLowerCase().replace(" & "," and ")));
  if (model) {
    return {text:o[model][4],actions:[{label:"See how it works",href:"#operation",model}]};
  }
  return {
    text:"Which opening are you planning, and what matters most: insulation, a wider opening, or saving space? Approximate dimensions will help us recommend a system.",
    actions:[{label:"Browse the catalogue",href:"/products"},{label:"Request a quote",href:"/contact",quote:true}],
  };
}
function AA(q){return q.toLowerCase().replace(/ي|ى/g,"\u06CC").replace(/ك/g,"\u06A9").replace(/[\u064B-\u065Fـ]/g,"").replace(/\u200c/g," ").replace(/\s+/g," ")}let tA={fold:/آکاردئون|اکاردئون|فولد|fold/,lift:/لیفت|lift(?: & | and |\s*)slide/,volks:/فولکس|volks|parallel/,french:/فرانسوی|french/,tilt:/دو\s*حالته|tilt/,slide:/کشویی|\bsliding\b|\bslide\b/,hinge:/تک\s*حالته|لولایی|side hung/,curtain:/کرتین|curtain|نمای شیشه ای/},dq=q=>({label:"\u0645\u0634\u0627\u0647\u062F\u0647 \u0646\u0645\u0627\u06CC\u0634 \u0627\u06CC\u0646 \u0633\u06CC\u0633\u062A\u0645",href:"#operation",model:q}),eA=q=>({label:"\u0622\u0645\u0627\u062F\u0647\u200C\u06A9\u0631\u062F\u0646 \u0627\u0633\u062A\u0639\u0644\u0627\u0645",href:"/contact",quote:!0,model:q});function EA(q){let V=AA(q),A=Object.keys(o).filter(E=>tA[E].test(V));if(A.includes("lift")&&!/کشویی|\bsliding\b/.test(V)){let E=A.indexOf("slide");E>=0&&A.splice(E,1)}A.length===1&&(QV=A[0]);let T=A[0]??QV;return/قیمت|هزینه|استعلام|پیش فاکتور|سفارش|تعرفه/.test(V)?{text:"\u0647\u0632\u06CC\u0646\u0647 \u0628\u0647 \u0645\u062F\u0644\u060C \u0627\u0628\u0639\u0627\u062F \u062F\u0647\u0627\u0646\u0647\u060C \u062C\u0646\u0633 \u067E\u0631\u0648\u0641\u06CC\u0644\u060C \u0634\u06CC\u0634\u0647\u060C \u06CC\u0631\u0627\u0642 \u0648 \u0634\u0631\u0627\u06CC\u0637 \u0646\u0635\u0628 \u0628\u0633\u062A\u06AF\u06CC \u062F\u0627\u0631\u062F. \u0639\u0631\u0636 \u0648 \u0627\u0631\u062A\u0641\u0627\u0639 \u062A\u0642\u0631\u06CC\u0628\u06CC \u0648 \u0634\u0647\u0631 \u067E\u0631\u0648\u0698\u0647 \u0631\u0627 \u0628\u0641\u0631\u0633\u062A\u06CC\u062F \u062A\u0627 \u0622\u0644\u0648\u06CC\u0646 \u0628\u0631\u0622\u0648\u0631\u062F \u0628\u062F\u0647\u062F.",actions:[eA(T)]}:/تماس|تلفن|شماره|آدرس|کجاست|محل شرکت|بازدید/.test(V)?{text:"\u0628\u0631\u0627\u06CC \u0645\u0634\u0627\u0648\u0631\u0647 \u06CC\u0627 \u0647\u0645\u0627\u0647\u0646\u06AF\u06CC \u0628\u0627\u0632\u062F\u06CC\u062F \u0628\u0627 \u0622\u0644\u0648\u06CC\u0646 \u062A\u0645\u0627\u0633 \u0628\u06AF\u06CC\u0631\u06CC\u062F. \u062F\u0641\u062A\u0631 \u062A\u0647\u0631\u0627\u0646 \u062F\u0631 \u0628\u0632\u0631\u06AF\u0631\u0627\u0647 \u0627\u0634\u0631\u0641\u06CC \u0627\u0635\u0641\u0647\u0627\u0646\u06CC\u060C \u0627\u0628\u062A\u062F\u0627\u06CC \u062C\u0644\u0627\u0644 \u0622\u0644\u200C\u0627\u062D\u0645\u062F\u060C \u067E\u0644\u0627\u06A9 \u06F1\u06F8\u06F2\u060C \u0633\u0627\u062E\u062A\u0645\u0627\u0646 \u0622\u0648\u0646\u062F\u060C \u0637\u0628\u0642\u0647 \u06F5 \u0627\u0633\u062A.",actions:[{label:"\u062A\u0645\u0627\u0633 \u0628\u0627 \u06F0\u06F9\u06F9\u06F0\u06F9\u06F7\u06F7\u06F7\u06F0\u06F9\u06F0",href:"tel:+989909777090"}]}:/پروژه های اجرا|نمونه کار|رزومه|مشتریان/.test(V)?{text:"\u067E\u0631\u0648\u0698\u0647 \u0622\u0631\u06CC\u0648\u060C \u067E\u0631\u0648\u0698\u0647 \u062C\u0644\u0627\u0644 \u0622\u0644\u200C\u0627\u062D\u0645\u062F \u0648 \u067E\u0631\u0648\u0698\u0647 \u0634\u0647\u0631\u06A9 \u0698\u0627\u0646\u062F\u0627\u0631\u0645\u0631\u06CC \u0627\u0632 \u0646\u0645\u0648\u0646\u0647\u200C\u06A9\u0627\u0631\u0647\u0627\u06CC \u0622\u0644\u0648\u06CC\u0646 \u0647\u0633\u062A\u0646\u062F.",actions:[{label:"\u062F\u06CC\u062F\u0646 \u067E\u0631\u0648\u0698\u0647\u200C\u0647\u0627\u06CC \u0627\u062C\u0631\u0627\u0634\u062F\u0647",href:"#projects"}]}:A.length>=2?{text:A.slice(0,3).map(E=>`${o[E][0]}: ${o[E][3]}`).join(`

`),actions:A.slice(0,2).map(E=>({...dq(E),label:`\u0646\u0645\u0627\u06CC\u0634 ${o[E][1]}`}))}:A.length===1||T&&/چطور|نصب|باز می|کار می|چقدر|ابعاد|چند متر/.test(V)?{text:o[T][3],actions:[dq(T)]}:/عرض|ارتفاع|دهانه|انتخاب|بهتر|پیشنهاد|مناسب|تراس|بالکن|ویلا/.test(V)?{text:"\u0627\u06AF\u0631 \u0622\u0632\u0627\u062F\u0634\u062F\u0646 \u0628\u062E\u0634 \u0628\u0632\u0631\u06AF\u06CC \u0627\u0632 \u062F\u0647\u0627\u0646\u0647 \u0645\u0647\u0645 \u0627\u0633\u062A\u060C \u0622\u06A9\u0627\u0631\u062F\u0626\u0648\u0646\u06CC \u0631\u0627 \u0628\u0631\u0631\u0633\u06CC \u06A9\u0646\u06CC\u062F. \u0627\u06AF\u0631 \u0644\u0646\u06AF\u0647\u200C\u06CC \u0628\u0632\u0631\u06AF \u0634\u06CC\u0634\u0647\u200C\u0627\u06CC \u0648 \u062D\u0631\u06A9\u062A \u0631\u0648\u06CC \u0631\u06CC\u0644 \u0627\u0648\u0644\u0648\u06CC\u062A \u062F\u0627\u0631\u062F\u060C لیفت اند اسلاید \u0631\u0627 \u0628\u0628\u06CC\u0646\u06CC\u062F. \u0639\u0631\u0636 \u0648 \u0627\u0631\u062A\u0641\u0627\u0639\u060C \u0646\u0648\u0639 \u0641\u0636\u0627 \u0648 \u0633\u0645\u062A \u0628\u0627\u0632\u0634\u0648 \u0628\u0647 \u062A\u0635\u0645\u06CC\u0645 \u06A9\u0645\u06A9 \u0645\u06CC\u200C\u06A9\u0646\u062F.",actions:[dq("fold"),{...dq("lift"),label:"\u0646\u0645\u0627\u06CC\u0634 لیفت اند اسلاید"}]}:/توری|upvc|یو پی وی سی/.test(V)?{text:"\u0645\u062F\u0644\u200C\u0647\u0627\u06CC UPVC \u0648 \u062A\u0648\u0631\u06CC \u062F\u0631 \u06A9\u0627\u062A\u0627\u0644\u0648\u06AF \u0641\u0639\u0644\u06CC \u0622\u0644\u0648\u06CC\u0646 \u062F\u0631 \u062F\u0633\u062A\u0631\u0633\u200C\u0627\u0646\u062F.",actions:[{label:"\u06A9\u0627\u062A\u0627\u0644\u0648\u06AF \u0622\u0644\u0648\u06CC\u0646",href:"/products"}]}:{text:"\u0645\u06CC\u200C\u062A\u0648\u0627\u0646\u0645 \u062F\u0631\u0628\u0627\u0631\u0647\u200C\u06CC \u0645\u062F\u0644\u200C\u0647\u0627\u060C \u0646\u0648\u0639 \u0628\u0627\u0632\u0634\u0648\u060C \u0646\u0635\u0628 \u06A9\u0631\u062A\u06CC\u0646\u200C\u0648\u0627\u0644 \u0648 \u0645\u0633\u06CC\u0631 \u0627\u0633\u062A\u0639\u0644\u0627\u0645 \u0631\u0627\u0647\u0646\u0645\u0627\u06CC\u06CC \u06A9\u0646\u0645. \u06A9\u0627\u0631\u0628\u0631\u062F \u067E\u0631\u0648\u0698\u0647 \u06CC\u0627 \u0646\u0627\u0645 \u0645\u062F\u0644 \u0645\u062F\u0646\u0638\u0631\u062A\u0627\u0646 \u0631\u0627 \u0628\u0646\u0648\u06CC\u0633\u06CC\u062F.",actions:[]}}function TA(q,V){if(Array.isArray(V))for(let[A,T]of[["alwin","\u0627\u0637\u0644\u0627\u0639\u0627\u062A \u0645\u0631\u062A\u0628\u0637 \u0622\u0644\u0648\u06CC\u0646"],["web","\u0645\u0646\u0627\u0628\u0639 \u0648\u0628"]]){let E=document.createElement("section"),s=document.createElement("h3");s.textContent=T,E.className="assistant-sources",E.append(s);for(let a of V.slice(0,8)){if(a?.kind!==A||typeof a.title!="string"||typeof a.url!="string")continue;let B;try{B=new URL(a.url)}catch{continue}if(B.protocol!=="https:"||B.username||B.password||a.url.length>2e3)continue;let r=document.createElement("a");r.href=B.href,r.textContent=a.title.slice(0,180),r.target="_blank",r.rel="noopener noreferrer",E.append(r)}E.childElementCount>1&&q.append(E)}}function BV(q,V,A=[],T=[]){let E=document.createElement("div"),s=document.createElement("p");E.className=`message ${q}`,s.dir="auto",s.textContent=V,E.append(s),A.forEach(a=>{let B=document.createElement("a");B.className="message-action",B.href=a.href,B.textContent=a.label,a.quote?B.addEventListener("click",r=>{r.metaKey||r.ctrlKey||r.shiftKey||r.altKey||typeof Q.showModal!="function"||(r.preventDefault(),sV(B,a.model))}):a.href.startsWith("#")&&B.addEventListener("click",()=>{P(!1),a.model&&oq(a.model,{focus:!0})}),E.append(B)}),TA(E,T),rq.append(E),rq.scrollTop=rq.scrollHeight}async function zq(q){if(q=q.trim(),!q||mq)return;mq=!0,BV("user-message",q),iq.value="",wV.forEach(r=>{r.disabled=!0}),pq.disabled=!0;let V=jq;Nq(!1);let A=document.documentElement.lang==="en"?englishAssistantReply(q):EA(q),T=A.text,E=[];await UV();let s=RV,a=!1;if(s){Sq.hidden=!1,Sq.textContent=V?"\u0622\u0644\u0648\u06CC\u0646\u0648 \u062F\u0631 \u062D\u0627\u0644 \u0628\u0631\u0631\u0633\u06CC \u0645\u0646\u0627\u0628\u0639 \u0648\u0628 \u0627\u0633\u062A\u2026":"\u0622\u0644\u0648\u06CC\u0646\u0648 \u062F\u0631 \u062D\u0627\u0644 \u0622\u0645\u0627\u062F\u0647\u200C\u06A9\u0631\u062F\u0646 \u067E\u0627\u0633\u062E \u0627\u0633\u062A\u2026";try{let r=await fetch(Lq,{method:"POST",headers:{"Content-Type":"application/json",Accept:"application/json"},body:JSON.stringify({question:q,history:sq.slice(-6),web:V?"required":"auto",language:document.documentElement.lang}),signal:AbortSignal.timeout(27500)});if(!r.ok)throw new Error("Assistant unavailable");let l=await r.json();if(typeof l.answer!="string"||!l.answer.trim())throw new Error("Empty answer");T=l.answer.trim(),E=Array.isArray(l.sources)?l.sources:[]}catch{a=!0}}let B=a?`\u0627\u062A\u0635\u0627\u0644 \u0628\u0647 \u0647\u0648\u0634 \u0645\u0635\u0646\u0648\u0639\u06CC \u0628\u0631\u0642\u0631\u0627\u0631 \u0646\u0634\u062F. \u067E\u0627\u0633\u062E \u0631\u0627\u0647\u0646\u0645\u0627\u06CC \u0645\u062D\u0635\u0648\u0644\u0627\u062A:
${T}`:T;sq.push({role:"user",text:q},{role:"assistant",text:T.slice(0,1200)}),sq.length>6&&sq.splice(0,sq.length-6),Sq.hidden=!0,Sq.textContent="",BV("assistant-reply",B,A.actions,E),pq.disabled=!1,wV.forEach(r=>{r.disabled=!1}),mq=!1}_V.addEventListener("submit",q=>{q.preventDefault(),zq(iq.value),iq.focus({preventScroll:!0})}),hV.forEach(q=>q.addEventListener("click",()=>{zq(q.textContent),window.matchMedia("(pointer:coarse)").matches||iq.focus({preventScroll:!0})})),cV.hidden=!1,gV.hidden=!1;function MV(q,opener=Dq){!q.trim()||mq||(Dq.value="",P(!0,{opener}),zq(q))}cV.addEventListener("submit",q=>{q.preventDefault(),MV(Dq.value)}),uV.forEach(q=>q.addEventListener("click",()=>MV(q.textContent,q)));if("IntersectionObserver"in window&&!U.matches){let q=document.querySelectorAll(".systems-section .section-head, .system-card, .operation-section .section-head, .operation-layout, .featured-products .section-head, .featured-product, .projects-section .section-head, .project-card, .clients, .contact-band, .footer-main"),V=new IntersectionObserver((A,T)=>{for(let E of A)E.isIntersecting&&(E.target.removeAttribute("data-motion-await"),T.unobserve(E.target))},{threshold:.12,rootMargin:"0px 0px -2% 0px"});q.forEach((A,T)=>{A.classList.add("motion-in"),!(A.getBoundingClientRect().top<window.innerHeight*.93)&&(A.setAttribute("data-motion-await",""),A.style.setProperty("--enter-delay",`${T%3*48}ms`),V.observe(A))})}})();

const serviceProcess = document.querySelector(".service-process");

if (serviceProcess) {
  let started = false;

  function playServiceProcess() {
    started = true;
    serviceProcess.setAttribute("data-playing", "");
  }

  serviceProcess.addEventListener("animationend", event => {
    if (event.animationName !== "service-check"
        || !event.target.matches(".service-process__step:last-child .service-process__check")) return;

    window.setTimeout(() => {
      serviceProcess.removeAttribute("data-playing");
      requestAnimationFrame(() => requestAnimationFrame(playServiceProcess));
    }, 850);
  });

  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver(([entry]) => {
      const visible = entry.intersectionRatio >= .6;
      serviceProcess.toggleAttribute("data-paused", !visible);
      if (visible && !started) playServiceProcess();
    }, {threshold: .6});
    observer.observe(serviceProcess);
  } else {
    playServiceProcess();
  }
}


document.querySelectorAll("[data-product-preview-toggle]").forEach(button => {
  const card = button.closest(".featured-product");
  button.hidden = false;
  button.addEventListener("click", () => {
    const open = card.toggleAttribute("data-preview-open");
    button.setAttribute("aria-pressed", String(open));
  });
});
