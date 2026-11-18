<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>MIM Dance Academy – Camp Registration (Demo)</title>
<style>
:root{--bg:#fff7fc;--sf:#fff;--ink:#1d1330;--mu:#6b5f80;--p:#7c3aed;--p2:#ec4899;--ac:#f59e0b;--ln:#eadcf5;--ok:#16a34a;--wa:#d97706;
box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#150d24;--sf:#20153a;--ink:#f4eefc;--mu:#b3a6cc;--ln:#352757}}
:root[data-theme="dark"]{--bg:#150d24;--sf:#20153a;--ink:#f4eefc;--mu:#b3a6cc;--ln:#352757}
html{scroll-padding-top:calc(70px + env(safe-area-inset-top,0px));scroll-behavior:smooth}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);background:var(--sf);z-index:30}
header{position:sticky;top:env(safe-area-inset-top,0px);z-index:20;background:var(--sf);border-bottom:1px solid var(--ln);display:flex;align-items:center;gap:12px;padding:10px 16px;flex-wrap:wrap}
.brand{font-weight:800;font-size:18px;display:flex;align-items:center;gap:8px;margin-right:auto}
.logo{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,var(--p),var(--p2));display:grid;place-items:center;color:#fff}
nav{display:flex;gap:4px;flex-wrap:wrap}
nav a{color:var(--ink);text-decoration:none;padding:6px 12px;border-radius:99px;font-size:14px;font-weight:600}
nav a:hover,nav a.on{background:var(--ln)}
main,section{max-width:1100px;margin:0 auto}
section{padding:36px 16px}
h2{font-size:26px;margin:0 0 4px}.sub{color:var(--mu);margin:0 0 20px}
.hero{background:linear-gradient(135deg,#4c1d95,#be185d 60%,#f59e0b);color:#fff;padding:48px 16px 40px}
.hero>div{max-width:1100px;margin:auto}
.tag{display:inline-block;background:rgba(255,255,255,.18);padding:4px 12px;border-radius:99px;font-size:13px;font-weight:700}
.hero h1{font-size:clamp(30px,6vw,52px);line-height:1.1;margin:14px 0 10px}
.hero p{max-width:560px;opacity:.92;margin:0 0 20px}
.btn{border:0;border-radius:12px;padding:12px 20px;font:inherit;font-weight:700;cursor:pointer;background:linear-gradient(135deg,var(--p),var(--p2));color:#fff;text-decoration:none;display:inline-block}
.btn.w{background:#fff;color:#4c1d95}.btn.g{background:var(--ln);color:var(--ink)}.btn.sm{padding:6px 10px;font-size:13px;border-radius:8px}
.cd{display:flex;gap:10px;margin-top:26px;flex-wrap:wrap}
.cd div{background:rgba(255,255,255,.16);border-radius:14px;padding:10px 16px;text-align:center;min-width:72px}
.cd b{display:block;font-size:26px}.cd span{font-size:12px;opacity:.85}
.grid{display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(260px,1fr))}
.card{background:var(--sf);border:1px solid var(--ln);border-radius:18px;padding:20px}
.prog .ic{font-size:34px}.prog h3{margin:6px 0}.price{font-size:30px;font-weight:800;color:var(--p)}
.pill{font-size:12px;font-weight:700;padding:3px 10px;border-radius:99px;background:var(--ln)}
.two{display:grid;gap:16px;grid-template-columns:1.4fr 1fr}
@media(max-width:760px){.two{grid-template-columns:1fr}}
label{display:block;font-size:13px;font-weight:700;margin:12px 0 4px}
input,select{width:100%;padding:11px 12px;border-radius:10px;border:1px solid var(--ln);background:var(--bg);color:var(--ink);font:inherit}
.row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.opt{display:flex;gap:10px;margin-top:6px}
.opt label{flex:1;margin:0;border:2px solid var(--ln);border-radius:12px;padding:10px;cursor:pointer;font-weight:600}
.opt input{width:auto;margin-right:6px}.opt label.sel{border-color:var(--p);background:var(--ln)}
.sum dl{margin:0}.sum div{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px dashed var(--ln)}
.sum dt{color:var(--mu)}.sum dd{margin:0;font-weight:700}
.chips{display:flex;gap:8px;flex-wrap:wrap;margin:14px 0}
.chip{display:flex;align-items:center;gap:8px;background:var(--sf);border:1px solid var(--ln);border-radius:99px;padding:6px 14px 6px 6px}
.av{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--p),var(--p2));color:#fff;display:grid;place-items:center;font-weight:800;font-size:13px}
.stats{display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));margin-bottom:16px}
.stat b{display:block;font-size:28px}.stat span{color:var(--mu);font-size:13px}
.bar{height:12px;border-radius:99px;background:var(--ln);overflow:hidden;margin:4px 0 12px}.bar i{display:block;height:100%;background:linear-gradient(90deg,var(--p),var(--p2))}
.tw{overflow-x:auto}table{width:100%;border-collapse:collapse;font-size:14px;min-width:720px}
th,td{padding:10px 8px;text-align:left;border-bottom:1px solid var(--ln)}th{color:var(--mu);font-size:12px;text-transform:uppercase}
.st{font-weight:700;font-size:12px;padding:3px 10px;border-radius:99px}.st.Paid{background:#dcfce7;color:#166534}.st.Pending{background:#fef3c7;color:#92400e}
.bar2{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}.bar2 input,.bar2 select{width:auto;flex:1;min-width:140px}
.modal{position:fixed;inset:0;background:rgba(10,5,20,.6);display:none;place-items:center;z-index:40;padding:16px}
.modal.on{display:grid}.modal .card{max-width:400px;width:100%}
.m{display:flex;gap:8px;margin:10px 0}.m label{flex:1;margin:0;border:2px solid var(--ln);border-radius:10px;padding:8px;text-align:center;cursor:pointer}
.ok{text-align:center}.ok .tick{font-size:48px}
.demo{background:#fef3c7;color:#92400e;font-size:12px;font-weight:700;text-align:center;padding:6px}
footer{text-align:center;color:var(--mu);font-size:13px;padding:30px 16px}
#toast{position:fixed;left:50%;bottom:calc(20px + env(safe-area-inset-bottom,0px));transform:translateX(-50%);background:var(--ink);color:var(--bg);padding:10px 18px;border-radius:99px;display:none;z-index:50;font-size:14px}
[hidden]{display:none!important}
.hero{background:linear-gradient(120deg,#4c1d95,#be185d,#f59e0b,#be185d,#4c1d95);background-size:300% 100%;animation:bg 14s linear infinite;position:relative;overflow:hidden;min-height:430px}
@keyframes bg{to{background-position:300% 0}}
.hero>div:not(.stage){position:relative;z-index:2}
.hero>.stage{position:absolute;right:3%;bottom:0;width:46%;height:100%;display:flex;align-items:flex-end;justify-content:space-around;max-width:none;margin:0;pointer-events:none}
@media(max-width:760px){.hero>.stage{opacity:.3;width:94%}}
.dn{width:31%;max-height:62%;overflow:visible;animation:bob var(--t,1s) ease-in-out infinite alternate}
.dn line{stroke:currentColor;stroke-width:7;stroke-linecap:round}.dn circle{fill:currentColor}
.dn g{transform-box:view-box}
.dn .a1{transform-origin:50px 44px;animation:sw var(--t) ease-in-out infinite alternate}
.dn .a2{transform-origin:50px 44px;animation:sw2 var(--t) ease-in-out infinite alternate}
.dn .l1{transform-origin:50px 85px;animation:lg var(--t) ease-in-out infinite alternate}
.dn .l2{transform-origin:50px 85px;animation:lg var(--t) ease-in-out infinite alternate-reverse}
.d1{color:#fde047}.d2{color:#fff;animation:bob .7s ease-in-out infinite alternate,flipx 3s ease-in-out infinite}.d3{color:#67e8f9;animation:flip 3.2s ease-in-out infinite}
@keyframes sw{from{rotate:-20deg}to{rotate:160deg}}@keyframes sw2{from{rotate:20deg}to{rotate:-160deg}}
@keyframes lg{from{rotate:-20deg}to{rotate:20deg}}@keyframes bob{to{translate:0 -16px}}
@keyframes flipx{0%,100%{transform:scaleX(1)}50%{transform:scaleX(-1)}}
@keyframes flip{0%,55%{transform:translateY(0) rotate(0)}78%{transform:translateY(-70px) rotate(180deg)}100%{transform:translateY(0) rotate(360deg)}}
.note{position:absolute;bottom:-30px;color:rgba(255,255,255,.85);opacity:0;animation:fl 6s linear infinite;z-index:1}
@keyframes fl{10%{opacity:.9}to{transform:translateY(-520px) rotate(30deg);opacity:0}}
.eq{display:inline-flex;gap:2px;align-items:flex-end;height:14px;margin-right:6px;vertical-align:middle}
.eq i{width:3px;height:100%;background:#fff;border-radius:2px;transform-origin:bottom;animation:eq .8s ease-in-out infinite alternate}
.eq i:nth-child(2){animation-delay:.2s}.eq i:nth-child(3){animation-delay:.4s}.eq i:nth-child(4){animation-delay:.1s}
@keyframes eq{from{transform:scaleY(.2)}to{transform:scaleY(1)}}
.pulse{animation:pu 1.8s infinite}@keyframes pu{0%{box-shadow:0 0 0 0 rgba(255,255,255,.7)}70%,100%{box-shadow:0 0 0 18px transparent}}
.btn{transition:transform .2s}.btn:hover{transform:translateY(-2px) scale(1.04)}
.mq{overflow:hidden;background:var(--ink);color:var(--bg);padding:10px 0;white-space:nowrap}
.mq div{display:inline-block;animation:mq 28s linear infinite;font-weight:800;letter-spacing:2px}@keyframes mq{to{transform:translateX(-50%)}}
.rv{opacity:0;transform:translateY(28px);transition:opacity .7s,transform .7s}.rv.in{opacity:1;transform:none}
.sty{text-align:center;cursor:pointer;transition:transform .25s,box-shadow .25s}.sty:hover{transform:translateY(-6px);box-shadow:0 12px 28px rgba(124,58,237,.25)}
.sty .e{font-size:46px;display:inline-block}.sty:hover .e{animation:wig .6s ease-in-out}
@keyframes wig{25%{transform:rotate(-18deg) scale(1.2)}75%{transform:rotate(18deg) scale(1.2)}}
.sty h3{margin:8px 0 4px}.sty p{margin:0 0 6px;color:var(--mu);font-size:14px}.sty small{color:var(--p);font-weight:700}
.num{text-align:center}.num b{font-size:44px;background:linear-gradient(135deg,var(--p),var(--p2),var(--ac));-webkit-background-clip:text;background-clip:text;color:transparent}.num span{display:block;color:var(--mu);font-weight:600}
.opp{display:flex;gap:12px;align-items:center;font-weight:600}.opp i{font-style:normal;font-size:30px;animation:bob 1.2s ease-in-out infinite alternate}
.cf{position:fixed;top:-16px;width:9px;height:14px;z-index:60;animation:cf 2.8s ease-in forwards}
@keyframes cf{to{transform:translate(var(--x),108vh) rotate(720deg)}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.rv{opacity:1;transform:none}}
</style>
</head>
<body>
<div class="demo">DEMO PREVIEW · sample data · payments are simulated</div>
<header>
  <div class="brand"><span class="logo">♪</span>MIM Dance Academy</div>
  <nav id="nav">
    <a href="#programs">Camps</a><a href="#register">Register</a><a href="#dancers">Registered</a><a href="#admin" id="adm">Admin Dashboard</a>
  </nav>
</header>

<div id="site">
  <div class="hero"><div class="stage" aria-hidden="true"></div><div>
    <span class="tag"><span class="eq"><i></i><i></i><i></i><i></i></span>Winter Camp registrations open ❄️</span>
    <h1>Move to the Music.<br>Join the Camp.</h1>
    <p>Winter and Summer Dance Camps in Gangtok with fixed fees, instant online payment and a confirmed spot in minutes.</p>
    <a class="btn w" href="#register">Register now</a>
    <div class="cd" id="cd"></div>
  </div></div>

  <div class="mq"><div>✦ ALL STYLE ✦ HIP-HOP ✦ SEMI-CLASSICAL ✦ GYMNASTICS ✦ WINTER CAMP ✦ SUMMER CAMP ✦ MUSIC IN MOTION ✦ ALL STYLE ✦ HIP-HOP ✦ SEMI-CLASSICAL ✦ GYMNASTICS ✦ WINTER CAMP ✦ SUMMER CAMP ✦ MUSIC IN MOTION ✦ </div></div>
  <section id="styles">
    <h2>Pick your move</h2><p class="sub">Tap a style to choose it in the registration form.</p>
    <div class="grid">
      <div class="card sty rv" data-sty="Hip-hop"><span class="e">🎤</span><h3>Hip-hop</h3><p>High-energy grooves, popping and freestyle cyphers.</p><small>Choose style →</small></div>
      <div class="card sty rv" data-sty="Semi-Classical"><span class="e">💃</span><h3>Semi-Classical</h3><p>Classical grace blended with modern and folk flavour.</p><small>Choose style →</small></div>
      <div class="card sty rv" data-sty="Gymnastics"><span class="e">🤸</span><h3>Gymnastics</h3><p>Flips, balance and strength with certified coaches.</p><small>Choose style →</small></div>
      <div class="card sty rv" data-sty="All Style"><span class="e">🕺</span><h3>All Style</h3><p>Try everything and find the dancer inside you.</p><small>Choose style →</small></div>
    </div>
  </section>
  <section>
    <div class="grid">
      <div class="num rv" data-n="450"><b>0</b><span>Students certified</span></div>
      <div class="num rv" data-n="700"><b>0</b><span>Students trained</span></div>
      <div class="num rv" data-n="8"><b>0</b><span>Expert faculty</span></div>
      <div class="num rv" data-n="18"><b>0</b><span>Stage events</span></div>
    </div>
    <h2 style="margin-top:36px">Dance your way up</h2><p class="sub">Opportunities for MIM dancers.</p>
    <div class="grid">
      <div class="card opp rv"><i>📺</i>Chances on local &amp; national reality shows</div>
      <div class="card opp rv"><i>🎬</i>Best dancers featured in music videos</div>
      <div class="card opp rv"><i>🏫</i>Teach at schools as part of MIM</div>
      <div class="card opp rv"><i>⭐</i>Get selected for the Music in Motion company</div>
    </div>
  </section>

  <section id="programs">
    <h2>Choose your camp</h2><p class="sub">One fixed fee per camp. Pay online and get an instant receipt.</p>
    <div class="grid" id="progs"></div>
  </section>

  <section id="register">
    <h2>Register &amp; pay</h2><p class="sub">Takes about two minutes.</p>
    <div class="two">
      <div class="card">
        <label for="name">Dancer’s full name</label><input id="name" placeholder="e.g. Sankalp Gupta">
        <div class="row"><div><label for="age">Age</label><input id="age" type="number" min="4" max="60" placeholder="12"></div>
        <div><label for="gen">Gender</label><select id="gen"><option>Female</option><option>Male</option><option>Other</option></select></div></div>
        <div class="row"><div><label for="ph">Phone / WhatsApp</label><input id="ph" type="tel" placeholder="98XXXXXXXX"></div>
        <div><label for="sty">Dance style</label><select id="sty"><option>All Style</option><option>Hip-hop</option><option>Semi-Classical</option><option>Gymnastics</option></select></div></div>
        <label>Camp</label>
        <div class="opt" id="opt"></div>
      </div>
      <div class="card sum">
        <h3 style="margin-top:0">Summary</h3>
        <dl><div><dt>Camp</dt><dd id="s1">–</dd></div><div><dt>Dates</dt><dd id="s2">–</dd></div><div><dt>Seats left</dt><dd id="s3">–</dd></div><div><dt>Fee</dt><dd id="s4">–</dd></div></dl>
        <button class="btn" style="width:100%;margin-top:16px" id="pay">Pay &amp; register</button>
        <p class="sub" style="font-size:12px;margin:10px 0 0">🔒 Secure payment via UPI, card or net banking. Non-refundable, transferable up to 7 days before the camp.</p>
      </div>
    </div>
  </section>

  <section id="dancers">
    <h2>Registered dancers</h2><p class="sub">Paid registrations only. Search your name to confirm your spot.</p>
    <input id="q" placeholder="Check your name…" style="max-width:360px">
    <div class="chips" id="chips"></div>
  </section>
</div>

<div id="admin" hidden>
  <section id="login">
    <div class="card" style="max-width:380px;margin:auto">
      <h3 style="margin-top:0">Admin login</h3>
      <label for="u">Username</label><input id="u" value="admin">
      <label for="pw">Password</label><input id="pw" type="password" value="demo123">
      <button class="btn" style="width:100%;margin-top:16px" id="go">Sign in</button>
      <p class="sub" style="font-size:12px;margin:10px 0 0">Demo credentials are pre-filled.</p>
    </div>
  </section>
  <section id="dash" hidden>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:16px"><h2 style="margin:0;margin-right:auto">Dashboard</h2>
      <button class="btn g sm" id="exp">Export Excel</button><button class="btn g sm" id="out">Sign out</button></div>
    <div class="stats" id="stats"></div>
    <div class="two" style="grid-template-columns:1fr 1fr">
      <div class="card"><h3 style="margin-top:0">Registrations by camp</h3><div id="bars"></div></div>
      <div class="card"><h3 style="margin-top:0">By dance style</h3><div id="bars2"></div></div>
    </div>
    <div class="card" style="margin-top:16px">
      <div class="bar2"><input id="aq" placeholder="Search name or phone"><select id="af"><option value="">All camps</option></select></div>
      <div class="tw"><table><thead><tr><th>Receipt</th><th>Dancer</th><th>Age</th><th>Style</th><th>Camp</th><th>Amount</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody id="tb"></tbody></table></div>
    </div>
  </section>
</div>

<footer>Demo prepared for MIM Dance Academy · Sikkim · Camp dates and fees are sample values</footer>

<div class="modal" id="mod"><div class="card" id="mc"></div></div>
<div id="toast"></div>

<script>
const P={winter:{n:"Winter Dance Camp",fee:1500,d:"21–27 Dec 2026",seats:60,i:"❄️",t:"A week of freestyle, choreography and stage confidence."},
summer:{n:"Summer Dance Camp",fee:1500,d:"12–18 May 2027",seats:60,i:"☀️",t:"High-energy workshops with the MIM faculty and a final showcase."}};
const $=s=>document.querySelector(s),inr=n=>"₹"+n.toLocaleString("en-IN");
const esc=s=>String(s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const seed=[["Sankalp Gupta",12,"Male","All Style","winter","Paid"],["Sraavya Thapa",14,"Female","Semi-Classical","winter","Paid"],["Kayra Ladha",11,"Female","Hip-hop","winter","Paid"],["Pranshi Agarwal",10,"Female","All Style","summer","Paid"],["Ayongpon Lepcha",17,"Male","Gymnastics","winter","Paid"],["Tashi Bhutia",15,"Male","Hip-hop","winter","Pending"],["Anisha Rai",13,"Female","Semi-Classical","summer","Paid"],["Rohan Chettri",16,"Male","All Style","winter","Paid"],["Diya Sharma",9,"Female","Gymnastics","summer","Pending"],["Pema Sherpa",18,"Female","Hip-hop","winter","Paid"]];
let rows=seed.map((r,i)=>({id:"MIM"+(1001+i),name:r[0],age:r[1],gen:r[2],ph:"98"+(10000000+i*1234567).toString().slice(0,8),sty:r[3],prog:r[4],amt:1500,st:r[5],date:new Date(Date.now()-i*864e5*1.5).toLocaleDateString("en-IN",{day:"2-digit",month:"short"})}));
try{const s=localStorage.getItem("mim_demo_rows");if(s)rows=JSON.parse(s)}catch(e){}
const save=()=>{try{localStorage.setItem("mim_demo_rows",JSON.stringify(rows))}catch(e){}};
let sel="winter",authed=false;
const left=k=>P[k].seats-rows.filter(r=>r.prog===k&&r.st==="Paid").length;
const toast=m=>{const t=$("#toast");t.textContent=m;t.style.display="block";setTimeout(()=>t.style.display="none",2200)};

function renderPublic(){
  $("#progs").innerHTML=Object.keys(P).map(k=>`<div class="card prog"><div class="ic">${P[k].i}</div><h3>${P[k].n}</h3><p class="sub" style="margin-bottom:8px">${P[k].t}</p><div class="price">${inr(P[k].fee)}</div><p><span class="pill">📅 ${P[k].d}</span> <span class="pill">${left(k)} seats left</span></p><button class="btn" data-k="${k}">Register for this camp</button></div>`).join("");
  $("#opt").innerHTML=Object.keys(P).map(k=>`<label class="${sel===k?"sel":""}"><input type="radio" name="pr" value="${k}" ${sel===k?"checked":""}>${P[k].i} ${P[k].n.replace(" Dance Camp","")}</label>`).join("");
  const p=P[sel];$("#s1").textContent=p.n;$("#s2").textContent=p.d;$("#s3").textContent=left(sel);$("#s4").textContent=inr(p.fee);
  const q=$("#q").value.toLowerCase(),l=rows.filter(r=>r.st==="Paid"&&r.name.toLowerCase().includes(q));
  $("#chips").innerHTML=l.map(r=>`<div class="chip"><span class="av">${esc(r.name[0].toUpperCase())}</span>${esc(r.name)} <span class="pill">${P[r.prog].i}</span></div>`).join("")||'<p class="sub">No registered dancer found with that name.</p>';
}
function renderAdmin(){
  const paid=rows.filter(r=>r.st==="Paid"),rev=paid.reduce((a,r)=>a+r.amt,0);
  $("#stats").innerHTML=[["Total registrations",rows.length],["Revenue collected",inr(rev)],["Pending payments",rows.length-paid.length],["Seats left (all camps)",left("winter")+left("summer")]].map(s=>`<div class="card stat"><b>${s[1]}</b><span>${s[0]}</span></div>`).join("");
  $("#bars").innerHTML=Object.keys(P).map(k=>{const c=rows.filter(r=>r.prog===k).length;return `<div>${P[k].i} ${P[k].n} <b>${c}</b>/${P[k].seats}</div><div class="bar"><i style="width:${c/P[k].seats*100}%"></i></div>`}).join("");
  const st={};rows.forEach(r=>st[r.sty]=(st[r.sty]||0)+1);
  $("#bars2").innerHTML=Object.entries(st).map(([k,v])=>`<div>${esc(k)} <b>${v}</b></div><div class="bar"><i style="width:${v/rows.length*100}%"></i></div>`).join("");
  if(!$("#af").options[1])$("#af").innerHTML+=Object.keys(P).map(k=>`<option value="${k}">${P[k].n}</option>`).join("");
  const q=$("#aq").value.toLowerCase(),f=$("#af").value;
  $("#tb").innerHTML=rows.filter(r=>(!f||r.prog===f)&&(r.name+r.ph).toLowerCase().includes(q)).map(r=>`<tr><td>${r.id}</td><td><b>${esc(r.name)}</b><br><small>${esc(r.ph)}</small></td><td>${r.age}</td><td>${esc(r.sty)}</td><td>${P[r.prog].i} ${P[r.prog].n.replace(" Dance Camp","")}</td><td>${inr(r.amt)}</td><td><span class="st ${r.st}">${r.st}</span></td><td>${r.date}</td><td><button class="btn g sm" data-t="${r.id}">${r.st==="Paid"?"Mark pending":"Mark paid"}</button> <button class="btn g sm" data-d="${r.id}">✕</button></td></tr>`).join("");
}
function route(){
  const a=location.hash==="#admin";
  $("#site").hidden=a;$("#admin").hidden=!a;$("#adm").classList.toggle("on",a);
  if(a){$("#login").hidden=authed;$("#dash").hidden=!authed;if(authed)renderAdmin();scrollTo(0,0)}
  else{renderPublic();const h=location.hash.slice(1),e=h&&document.getElementById(h);if(e)e.scrollIntoView();else scrollTo(0,0)}
}
function tick(){const ms=Math.max(0,new Date("2026-12-21T06:00:00+05:30")-Date.now()),d=Math.floor(ms/864e5),h=Math.floor(ms/36e5)%24,m=Math.floor(ms/6e4)%60,s=Math.floor(ms/1e3)%60;
  $("#cd").innerHTML=[[d,"Days"],[h,"Hours"],[m,"Mins"],[s,"Secs"]].map(x=>`<div><b>${x[0]}</b><span>${x[1]} to Winter Camp</span></div>`).join("")}
function modal(h){$("#mc").innerHTML=h;$("#mod").classList.add("on")}
const close=()=>$("#mod").classList.remove("on");

document.addEventListener("click",e=>{
  const t=e.target,k=t.dataset.k;
  if(k){sel=k;renderPublic();$("#register").scrollIntoView()}
  if(t.dataset.t){const r=rows.find(x=>x.id===t.dataset.t);r.st=r.st==="Paid"?"Pending":"Paid";save();renderAdmin()}
  if(t.dataset.d){rows=rows.filter(x=>x.id!==t.dataset.d);save();renderAdmin()}
  if(t.id==="mod")close();
});
document.addEventListener("change",e=>{if(e.target.name==="pr"){sel=e.target.value;renderPublic()}if(e.target.id==="af")renderAdmin()});
$("#q").oninput=renderPublic;$("#aq").oninput=renderAdmin;
$("#go").onclick=()=>{if($("#u").value==="admin"&&$("#pw").value==="demo123"){authed=true;route()}else toast("Wrong username or password")};
$("#out").onclick=()=>{authed=false;route()};
$("#exp").onclick=()=>toast("Excel/PDF export is included in the full version");
$("#pay").onclick=()=>{
  const n=$("#name").value.trim(),a=+$("#age").value,ph=$("#ph").value.trim();
  if(n.length<2||!a||ph.length<10)return toast("Please fill name, age and a 10-digit phone");
  if(left(sel)<1)return toast("Sorry, this camp is full");
  const p=P[sel];
  modal(`<div class="demo" style="border-radius:8px;margin-bottom:12px">Demo payment · no money is charged</div><h3 style="margin:0">Pay ${inr(p.fee)}</h3><p class="sub">${esc(n)} · ${p.n}</p><div class="m"><label><input type="radio" name="pm" checked> UPI</label><label><input type="radio" name="pm"> Card</label><label><input type="radio" name="pm"> Netbanking</label></div><button class="btn" style="width:100%" id="conf">Pay ${inr(p.fee)}</button> <button class="btn g" style="width:100%;margin-top:8px" onclick="close()">Cancel</button>`);
  $("#conf").onclick=()=>{
    $("#conf").textContent="Processing…";$("#conf").disabled=true;
    setTimeout(()=>{
      const r={id:"MIM"+(1001+rows.length+Math.floor(Math.random()*90)),name:n,age:a,gen:$("#gen").value,ph,sty:$("#sty").value,prog:sel,amt:p.fee,st:"Paid",date:new Date().toLocaleDateString("en-IN",{day:"2-digit",month:"short"})};
      rows.push(r);save();renderPublic();
      confetti();modal(`<div class="ok"><div class="tick">🎉</div><h3 style="margin:0">You’re registered!</h3><p class="sub">Receipt <b>${r.id}</b><br>${esc(n)} · ${p.n}<br>${p.d} · ${inr(p.fee)} paid</p><button class="btn" onclick="close()">Done</button></div>`);
      ["name","age","ph"].forEach(i=>$("#"+i).value="");
    },1200);
  };
};
window.close=close;
const dn=(c,t)=>`<svg class="dn ${c}" style="--t:${t}s" viewBox="0 0 100 150"><circle cx="50" cy="22" r="13"/><line x1="50" y1="38" x2="50" y2="85"/><g class="a1"><line x1="50" y1="44" x2="22" y2="72"/></g><g class="a2"><line x1="50" y1="44" x2="78" y2="72"/></g><g class="l1"><line x1="50" y1="85" x2="34" y2="132"/></g><g class="l2"><line x1="50" y1="85" x2="66" y2="132"/></g></svg>`;
$(".stage").innerHTML=dn("d1",.55)+dn("d2",.7)+dn("d3",.5);
$(".hero .btn").classList.add("pulse");
for(let i=0;i<14;i++){const s=document.createElement("span");s.className="note";s.textContent="♪♫♬"[i%3];s.style.cssText=`left:${Math.random()*95}%;animation-delay:${Math.random()*6}s;font-size:${16+Math.random()*22}px`;$(".hero").appendChild(s)}
function count(el){const b=el.querySelector("b"),n=+el.dataset.n;let c=0;const s=setInterval(()=>{c+=Math.ceil(n/40);if(c>=n){c=n;clearInterval(s)}b.textContent=c+"+"},35)}
const io=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;e.target.classList.add("in");if(e.target.dataset.n)count(e.target);io.unobserve(e.target)}),{threshold:.2});
document.querySelectorAll(".rv").forEach(x=>io.observe(x));
document.addEventListener("click",e=>{const c=e.target.closest(".sty");if(c){$("#sty").value=c.dataset.sty;$("#register").scrollIntoView();toast("Style selected: "+c.dataset.sty)}});
function confetti(){const cl=["#7c3aed","#ec4899","#f59e0b","#22d3ee","#16a34a"];for(let i=0;i<70;i++){const d=document.createElement("i");d.className="cf";d.style.cssText=`left:${Math.random()*100}%;background:${cl[i%5]};--x:${Math.random()*160-80}px;animation-delay:${Math.random()*.6}s`;document.body.appendChild(d);setTimeout(()=>d.remove(),3600)}}
addEventListener("hashchange",route);route();tick();setInterval(tick,1000);
</script>
</body>
</html>