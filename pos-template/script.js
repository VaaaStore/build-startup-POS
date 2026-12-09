"use strict";
const $=(s,r=document)=>r.querySelector(s),app=$("#app");
const e=s=>String(s??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const n=v=>Number(v).toLocaleString("id-ID"),rp=v=>"Rp "+n(v),fd=t=>new Date(t).toLocaleString("id-ID",{dateStyle:"medium",timeStyle:"short"});
const S={cfg:null,prods:[],txs:[],role:null,cashier:null,cart:{},q:"",pm:"Tunai",pin:"",lr:"O",pimg:null,view:null,loginTries:0,lockedUntil:0};
const TINT=["#a9b8ff","#8ddef5","#e9ff67","#cfd8ff"],tint=s=>TINT[[...s].reduce((a,c)=>a+c.charCodeAt(0),0)%4];
/* ---------- penyimpanan lokal (IndexedDB) ---------- */
let db=null;
const open=()=>new Promise((ok,no)=>{const r=indexedDB.open("pos-umkm",1);r.onupgradeneeded=()=>{r.result.createObjectStore("kv");r.result.createObjectStore("tx",{keyPath:"id"})};r.onsuccess=()=>{db=r.result;ok()};r.onerror=()=>no(r.error)});
const dbx=(s,m,f)=>db?new Promise((ok,no)=>{const t=db.transaction(s,m),r=f(t.objectStore(s));t.oncomplete=()=>ok(r&&r.result);t.onerror=()=>no(t.error)}):Promise.resolve();
const kvGet=k=>dbx("kv","readonly",o=>o.get(k)),kvSet=(k,v)=>dbx("kv","readwrite",o=>o.put(v,k));
const saveCfg=()=>kvSet("cfg",S.cfg),saveProds=()=>kvSet("prods",S.prods);
const txPut=v=>dbx("tx","readwrite",o=>o.put(v));
const hash=async p=>{try{const b=await crypto.subtle.digest("SHA-256",new TextEncoder().encode("pos:"+p));return[...new Uint8Array(b)].map(x=>x.toString(16).padStart(2,"0")).join("")}catch{return"p:"+p}};
/* ---------- gambar ---------- */
const shrink=(f,max=500)=>new Promise(r=>{const i=new Image(),u=URL.createObjectURL(f);i.onload=()=>{const k=Math.min(1,max/i.width),c=document.createElement("canvas");c.width=i.width*k;c.height=i.height*k;c.getContext("2d").drawImage(i,0,0,c.width,c.height);URL.revokeObjectURL(u);r(c.toDataURL("image/jpeg",.8))};i.onerror=()=>r(null);i.src=u});
const d2b=d=>Uint8Array.from(atob(d.split(",")[1]),c=>c.charCodeAt(0));
const b2d=b=>{let s="";for(let i=0;i<b.length;i+=8192)s+=String.fromCharCode.apply(null,b.subarray(i,i+8192));return"data:image/jpeg;base64,"+btoa(s)};
/* ---------- ZIP tanpa library (mode simpan, tanpa kompresi) ---------- */
const CT=(()=>{const t=[];for(let k=0;k<256;k++){let c=k;for(let j=0;j<8;j++)c=c&1?0xEDB88320^(c>>>1):c>>>1;t[k]=c>>>0}return t})();
const crc=b=>{let c=~0;for(let i=0;i<b.length;i++)c=CT[(c^b[i])&255]^(c>>>8);return~c>>>0};
function zip(files){const en=new TextEncoder(),P=[],C=[];let off=0;
 for(const f of files){const nb=en.encode(f.n),c=crc(f.d),L=new DataView(new ArrayBuffer(30)),D=new DataView(new ArrayBuffer(46));
  L.setUint32(0,0x04034b50,true);L.setUint16(4,20,true);L.setUint16(6,0x800,true);L.setUint32(14,c,true);L.setUint32(18,f.d.length,true);L.setUint32(22,f.d.length,true);L.setUint16(26,nb.length,true);
  D.setUint32(0,0x02014b50,true);D.setUint16(4,20,true);D.setUint16(6,20,true);D.setUint16(8,0x800,true);D.setUint32(16,c,true);D.setUint32(20,f.d.length,true);D.setUint32(24,f.d.length,true);D.setUint16(28,nb.length,true);D.setUint32(42,off,true);
  P.push(L.buffer,nb,f.d);C.push(D.buffer,nb);off+=30+nb.length+f.d.length}
 const sz=C.reduce((s,x)=>s+x.byteLength,0),E=new DataView(new ArrayBuffer(22));
 E.setUint32(0,0x06054b50,true);E.setUint16(8,files.length,true);E.setUint16(10,files.length,true);E.setUint32(12,sz,true);E.setUint32(16,off,true);
 return new Blob([...P,...C,E.buffer],{type:"application/zip"})}
async function unzip(file){const b=new Uint8Array(await file.arrayBuffer()),v=new DataView(b.buffer),de=new TextDecoder(),o={};
 let q=b.length-22;while(q>=0&&v.getUint32(q,true)!==0x06054b50)q--;if(q<0)throw new Error("Bukan berkas ZIP");
 const c=v.getUint16(q+10,true);let p=v.getUint32(q+16,true);
 for(let i=0;i<c;i++){const nl=v.getUint16(p+28,true),xl=v.getUint16(p+30,true),cl=v.getUint16(p+32,true),lo=v.getUint32(p+42,true),sz=v.getUint32(p+20,true),nm=de.decode(b.subarray(p+46,p+46+nl));
  if(v.getUint16(p+10,true)!==0)throw new Error("Pakai berkas backup yang dibuat aplikasi ini");
  const s=lo+30+v.getUint16(lo+26,true)+v.getUint16(lo+28,true);o[nm]=b.subarray(s,s+sz);p+=46+nl+xl+cl}
 return o}
/* ---------- QRIS dinamis: baca string QRIS statis, sisipkan nominal, hitung ulang CRC16 ---------- */
const tlv=x=>{const o=[];let i=0;while(i<x.length){const l=+x.slice(i+2,i+4);if(i+4>x.length||isNaN(l)||i+4+l>x.length)return null;o.push([x.slice(i,i+2),x.slice(i+4,i+4+l)]);i+=4+l}return o};
const crc16=x=>{let c=0xFFFF;for(let i=0;i<x.length;i++){c^=x.charCodeAt(i)<<8;for(let j=0;j<8;j++)c=c&0x8000?((c<<1)^0x1021)&0xFFFF:(c<<1)&0xFFFF}return c.toString(16).toUpperCase().padStart(4,"0")};
const qrisOk=x=>{x=(x||"").trim();if(x.slice(0,6)!=="000201"||x.length<50)return null;const t=tlv(x);if(!t||!t.length)return null;const k=t[t.length-1];if(k[0]!=="63"||k[1].length!==4||crc16(x.slice(0,-4))!==k[1].toUpperCase())return null;return{name:(t.find(a=>a[0]==="59")||["","Merchant"])[1]}};
const qrisDyn=(x,amt)=>{const t=tlv(x.trim()).filter(a=>a[0]!=="63"&&a[0]!=="54").map(a=>a[0]==="01"?["01","12"]:a);let i=t.findIndex(a=>+a[0]>54);if(i<0)i=t.length;t.splice(i,0,["54",String(Math.round(amt))]);
 const b=t.map(a=>a[0]+String(a[1].length).padStart(2,"0")+a[1]).join("")+"6304";return b+crc16(b)};
const qrisImg=(x,amt)=>{try{const q=qrcode(0,"M");q.addData(qrisDyn(x,amt));q.make();return`<div class="qr" style="width:min(100%,280px);padding:6px">${q.createSvgTag({cellSize:4,margin:2,scalable:true}).replace("<svg",'<svg style="width:100%;height:auto;display:block"')}</div>`}catch{return null}};
const readQR=f=>new Promise(r=>{const i=new Image(),u=URL.createObjectURL(f);i.onload=()=>{URL.revokeObjectURL(u);try{for(const k of[1,.6,.4]){const w=Math.round(Math.min(i.width,1600)*k),h=Math.round(i.height*w/i.width),c=document.createElement("canvas");c.width=w;c.height=h;const g=c.getContext("2d");g.drawImage(i,0,0,w,h);const q=jsQR(g.getImageData(0,0,w,h).data,w,h);if(q&&q.data)return r(q.data)}}catch{}r(null)};i.onerror=()=>r(null);i.src=u});
/* ---------- struk ---------- */
async function exportZip(){const en=new TextEncoder(),files=[],pr=S.prods.map(p=>{const q={...p};if(p.img){q.img=`media/produk/prod_${p.id}.jpg`;files.push({n:q.img,d:d2b(p.img)})}return q});
 S.cfg.lastBackup=Date.now();const c={...S.cfg};if(c.qris){files.push({n:"media/qris_merchant.jpg",d:d2b(c.qris)});c.qris="media/qris_merchant.jpg"}
 files.unshift({n:"manifest.json",d:en.encode(JSON.stringify({app:"pos-umkm",versi:1,dibuat:new Date().toISOString(),toko:S.cfg.name}))},{n:"database.json",d:en.encode(JSON.stringify({config:c,products:pr,transactions:S.txs}))});
 const a=document.createElement("a");a.href=URL.createObjectURL(zip(files));a.download=`Backup_${S.cfg.name.replace(/\W+/g,"_")}_${new Date().toISOString().slice(0,10)}.zip`;a.click();setTimeout(()=>URL.revokeObjectURL(a.href),4000);
 await saveCfg();paint();tst("Backup dibuat. Cek folder Download.")}
async function importZip(file){try{const z=await unzip(file),de=new TextDecoder(),man=JSON.parse(de.decode(z["manifest.json"]||new Uint8Array()));
 if(man.app!=="pos-umkm")throw new Error("Berkas ini bukan backup Kasir UMKM");
 if(!confirm(`Ganti SEMUA data di perangkat ini dengan backup toko “${man.toko}” (${man.dibuat.slice(0,10)})?`))return;
 const d=JSON.parse(de.decode(z["database.json"])),img=p=>p&&z[p]?b2d(z[p]):null;
 S.cfg={...d.config,qris:img(d.config.qris)};S.prods=d.products.map(p=>({...p,img:img(p.img)}));S.txs=d.transactions;S.cart={};
 await dbx("tx","readwrite",o=>o.clear());for(const t of S.txs)await txPut(t);await saveCfg();await saveProds();paint();tst("Data berhasil dipulihkan.")}
 catch(x){tst("Gagal: "+x.message)}}
/* ---------- tampilan ---------- */
const copyReceipt=async t=>{const text=[S.cfg.name,S.cfg.addr,S.cfg.tel,"",`No ${t.no}`,fd(t.t),...t.items.map(i=>`${i.n} x${i.q} ${rp(i.p*i.q)}`),"",`Total ${rp(t.total)}`,`${t.m}: ${t.m==="Tunai"?rp(t.cash):""}`,t.m==="Tunai"?`Kembali: ${rp(t.cash-t.total)}`:"",S.cfg.foot].filter(Boolean).join("\n");try{await navigator.clipboard.writeText(text);tst("Struk disalin ke clipboard.")}catch{tst("Clipboard tidak tersedia.")}};
const IC={kasir:"M4 4h16v12H4zM8 20h8",produk:"M5 2h10l5 5v15H5zM9 12h7m-7 4h7",ringkas:"M5 20v-7h3v7m3 0V8h3v12m3 0V4h3v16",atur:"M4 8h10m4 0h2M4 16h2m4 0h10"};
const LBL={kasir:"Kasir",produk:"Produk",ringkas:"Ringkasan",atur:"Pengaturan"};
const can=p=>S.role==="O"||hasPermission(S.cashier,p),nav=()=>S.role==="O"?`<nav>${Object.keys(IC).map(k=>`<button data-a="go" data-i="${k}" ${S.view===k?'aria-current="page"':""}><svg viewBox="0 0 24 24"><path d="${IC[k]}"/></svg>${LBL[k]}</button>`).join("")}</nav>`:"";
const hdr=()=>`<header class="top"><b>${e(S.cfg.name)}</b><span>${S.role==="O"?"Pemilik":"Kasir"}</span><button data-a="out">Keluar</button></header>`;
const act=()=>S.prods.filter(p=>p.on!==false);
const cartRows=()=>Object.entries(S.cart).map(([id,q])=>({p:S.prods.find(p=>p.id===id),q})).filter(r=>r.p);
const tot=()=>cartRows().reduce((s,r)=>s+r.p.price*r.q,0);
const SC={
 login:()=>`<div class="view login"><h1>${e(S.cfg.name)}</h1><p>Siapa yang jaga kasir hari ini?</p>
  <div class="seg"><button data-a="lr" data-i="O" aria-pressed="${S.lr==="O"}">Pemilik</button><button data-a="lr" data-i="K" aria-pressed="${S.lr==="K"}">Kasir</button></div>
  ${S.lr==="K"?`<input id="cashier-user" class="in" placeholder="Username kasir" autocomplete="username"><input id="cashier-pass" class="in" type="password" placeholder="Password kasir" autocomplete="current-password"><button class="b l w" data-a="cashierLogin">Masuk sebagai kasir</button>`:`<div class="dots" id="dots" aria-label="PIN">${dots()}</div><div class="pad">${[1,2,3,4,5,6,7,8,9,"",0,"⌫"].map(k=>k===""?"<span></span>":`<button data-a="k" data-i="${k}" aria-label="${k==="⌫"?"Hapus":k}">${k}</button>`).join("")}</div>`}
  </div>`,
kasir:()=>`<div class="view">${hdr()}<main class="body"><input id="q" class="in" placeholder="Cari produk" aria-label="Cari produk" value="${e(S.q)}"><div id="grid" class="grid"></div></main><div id="bar"></div>${nav()}</div>`,
 produk:()=>`<div class="view">${hdr()}<main class="body">
 ${act().length?"":`<p>Belum ada produk. <button class="b g sm" data-a="seed">Isi contoh produk</button></p>`}
  ${act().map(p=>`<div class="row"><span class="th" style="background:${tint(p.name)}">${p.img?`<img src="${p.img}" alt="">`:e(p.name[0])}</span><div>${e(p.name)}<small>${rp(p.price)}${p.cat?", "+e(p.cat):""}</small></div><button class="b g sm" data-a="pform" data-i="${p.id}">Ubah</button></div>`).join("")}</main>${nav()}</div>`,
 ringkas:()=>{const t0=new Date().setHours(0,0,0,0),td=S.txs.filter(t=>t.t>=t0),now=Date.now(),w=now-7*864e5,mn=now-30*864e5,day=td.reduce((s,t)=>s+t.total,0),week=S.txs.filter(t=>t.t>=w).reduce((s,t)=>s+t.total,0),month=S.txs.filter(t=>t.t>=mn).reduce((s,t)=>s+t.total,0),m={};S.txs.forEach(t=>t.items.forEach(i=>m[i.n]=(m[i.n]||0)+i.q));
  const top=Object.entries(m).sort((a,b)=>b[1]-a[1]).slice(0,5),mx=top[0]?top[0][1]:1;
  return`<div class="view">${hdr()}<main class="body"><div class="hero">Uang modal<strong>${rp(S.cfg.openingCash||0)}</strong>Omzet hari ini: ${rp((S.cfg.openingCash||0)+day)}</div>
  ${S.role==="O"?`<div class="hero">Pendapatan 7 hari<strong>${rp(week)}</strong>Pendapatan 30 hari: ${rp(month)}</div><button class="b w" data-a="cashform">Edit uang modal</button>`:""}
 <h2>Produk terlaris</h2>${top.length?top.map(([k,v])=>`<div class="row"><div>${e(k)}<small>${v} terjual</small><div class="bar" style="width:${v/mx*100}%"></div></div></div>`).join(""):"<p>Belum ada penjualan.</p>"}
  <h2>Riwayat struk</h2>${S.txs.slice().reverse().slice(0,30).map(t=>`<button class="row b g" style="width:100%;text-align:left;border-radius:0;border-width:0 0 1px" data-a="rc" data-i="${t.id}"><div>${t.no}<small>${fd(t.t)}, ${t.m}</small></div><b>${rp(t.total)}</b></button>`).join("")||"<p>Belum ada transaksi.</p>"}${S.role==="O"?`<button class="b g w" data-a="clearTx">Hapus riwayat transaksi</button>`:""}</main>${nav()}</div>`},
atur:()=>{const c=S.cfg,qd=qrisOk(c.qrisStr);return`<div class="view">${hdr()}<main class="body"><h2>Identitas toko</h2><div class="sec">
 <label for="s-n">Nama toko</label><input id="s-n" class="in" value="${e(c.name)}"><label for="s-a">Alamat singkat</label><input id="s-a" class="in" value="${e(c.addr)}"><label for="s-t">Telepon</label><input id="s-t" class="in" value="${e(c.tel)}" inputmode="tel"><label for="s-f">Catatan kaki struk</label><input id="s-f" class="in" value="${e(c.foot)}"><button class="b w" data-a="saveid">Simpan identitas</button></div>
 <h2>QRIS merchant</h2><div class="sec">${qd?`<p><b>QRIS dinamis aktif</b><br>${e(qd.name)}</p>`:`<p>${c.qris?"Tersimpan sebagai gambar (statis). Tempel teks QRIS agar nominal terisi otomatis.":"Belum ada QRIS."}</p>`}${c.qris?`<img class="qr" src="${c.qris}" alt="QRIS toko">`:""}<label for="s-q">Unggah gambar QRIS (dibaca otomatis)</label><input id="s-q" type="file" accept="image/*" class="in"><label for="s-qs">Atau tempel teks QRIS (diawali 000201)</label><textarea id="s-qs" class="in" rows="3" placeholder="000201010211..."></textarea><button class="b w" data-a="qsave">Simpan teks QRIS</button>${qd?`<button class="b g w" style="margin-top:8px" data-a="qdel">Hapus QRIS</button>`:""}</div>
  <h2>Kelola kasir</h2><div class="sec">${(c.cashiers||[]).map(x=>`<label>${e(x.username)}</label><input class="in" data-user="${e(x.username)}" placeholder="Password baru" type="password"><button class="b w" data-a="saveCashier" data-i="${e(x.username)}">Simpan password</button>`).join("")||"<p>Tidak ada kasir.</p>"}</div></main>${nav()}</div>`}
};
function dots(){return[0,1,2,3].map(i=>`<i class="${i<S.pin.length?"on":""}"></i>`).join("")}
function grid(){const q=S.q.toLowerCase(),l=act().filter(p=>(p.name+" "+(p.cat||"")).toLowerCase().includes(q));
 $("#grid").innerHTML=!act().length?`<p style="grid-column:1/-1">${S.role==="O"?"Belum ada produk. Tambahkan di tab Produk.":"Belum ada produk. Minta pemilik menambahkannya."}</p>`:l.map(p=>`<button class="pc" data-a="add" data-i="${p.id}"><span class="ph" style="background:${tint(p.name)}">${p.img?`<img src="${p.img}" alt="">`:e(p.name[0])}</span><b>${e(p.name)}</b><small>${rp(p.price)}</small>${S.cart[p.id]?`<i class="qb">${S.cart[p.id]}</i>`:""}</button>`).join("")||"<p style=\"grid-column:1/-1\">Tidak ada yang cocok.</p>"}
function bar(){const c=cartRows().reduce((s,r)=>s+r.q,0);$("#bar").innerHTML=c?`<div>${c} item<strong>${rp(tot())}</strong></div>${qrisOk(S.cfg.qrisStr)?`<button class="b" style="background:#ffffff26" data-a="cart">Keranjang</button><button class="b l" data-a="qpay">QRIS</button>`:`<button class="b l" data-a="cart">Lihat keranjang</button>`}`:""}
function paint(){const v=$(".view");if(!v||S.view==="login")return;const sc=$(".body")?.scrollTop;v.outerHTML=SC[S.view]();if(S.view==="kasir"){grid();bar()}if(sc)$(".body").scrollTop=sc}
const modal=h=>{const m=$("#m");m.innerHTML=`<div class="sh">${h}</div>`;m.className="on"},close=()=>{$("#m").className="";$("#m").innerHTML=""};
let tt;function tst(s){const t=$("#t");t.textContent=s;t.style.display="block";clearTimeout(tt);tt=setTimeout(()=>t.style.display="none",3200)}
/* ---------- perpindahan layar: lensa terbuka dari titik sentuh ---------- */
function go(v,ev){const old=$(".view"),tmp=document.createElement("div");S.view=v;tmp.innerHTML=SC[v]();const nv=tmp.firstElementChild;app.insertBefore(nv,$("#m"));
 document.body.style.background=v==="login"?"var(--blue)":"var(--bg)";if(v==="kasir"){grid();bar()}
 if(!old||matchMedia("(prefers-reduced-motion:reduce)").matches){old?.remove();return}
 const r=app.getBoundingClientRect(),x=(ev&&ev.clientX?ev.clientX:r.left+r.width/2)-r.left,y=(ev&&ev.clientY?ev.clientY:r.top+r.height*.75)-r.top,R=Math.hypot(r.width,r.height),o={duration:400,easing:"cubic-bezier(.65,0,.2,1)"};
 nv.animate({clipPath:[`circle(0px at ${x}px ${y}px)`,`circle(${R}px at ${x}px ${y}px)`]},o).onfinish=()=>old.remove();
 const g=document.createElement("i");g.className="ring";g.style.cssText=`left:${x}px;top:${y}px`;app.append(g);
 g.animate({width:["0px",2*R+"px"],height:["0px",2*R+"px"],opacity:[1,0]},o).onfinish=()=>g.remove()}
/* ---------- aksi ---------- */
function cartSheet(){const rows=cartRows(),T=tot(),qr=S.cfg.qris,qd=S.cfg.qrisStr&&qrisOk(S.cfg.qrisStr)?qrisImg(S.cfg.qrisStr,T):null;if(!rows.length)return close();
 modal(`<h2>Keranjang</h2>${rows.map(({p,q})=>`<div class="row"><div>${e(p.name)}<small>${rp(p.price)}</small></div><div class="q" style="flex:0"><button data-a="dec" data-i="${p.id}" aria-label="Kurangi">−</button><b>${q}</b><button data-a="add" data-i="${p.id}" data-s="1" aria-label="Tambah">+</button></div></div>`).join("")}
 <p class="tot">${rp(T)}</p><div class="seg" style="margin-bottom:12px">${["Tunai","QRIS"].map(k=>`<button class="b ${S.pm===k?"":"g"}" style="flex:1" data-a="pm" data-i="${k}">${k}</button>`).join("")}</div>
 ${S.pm==="Tunai"?`<label for="cash">Uang diterima</label><input id="cash" class="in" inputmode="numeric" placeholder="0"><div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px"><button class="b g sm" data-a="qk" data-i="${T}">Uang pas</button>${[20000,50000,100000].map(v=>`<button class="b g sm" data-a="qk" data-i="${v}">${n(v)}</button>`).join("")}</div><p id="chg">Kembalian: -</p>`
 :(qd?`<p>Pembeli scan QR di bawah. Nominal <b>${rp(T)}</b> terisi otomatis. Cek uang masuk sebelum menyelesaikan.</p>${qd}`:qr?`<p>Minta pembeli membayar <b>${rp(T)}</b>. Cek uang masuk sebelum menyelesaikan.</p><img class="qr" src="${qr}" alt="QRIS toko">`:`<p>Gambar QRIS belum diunggah pemilik.</p>`)}
 <button id="fin" class="b l w" data-a="fin" ${S.pm==="Tunai"?"disabled":""}>Selesaikan transaksi</button>`)}
function cashChk(){const v=+($("#cash").value.replace(/\D/g,"")||0),T=tot();$("#cash").value=v?n(v):"";$("#chg").textContent=v>=T?"Kembalian: "+rp(v-T):"Kurang "+rp(T-v);$("#fin").disabled=v<T}
const rc=t=>`<div id="rc" class="rc"><b>${e(S.cfg.name)}</b><br>${e(S.cfg.addr)}<br>${e(S.cfg.tel)}<hr>No ${t.no}<br>${fd(t.t)}<br>Oleh ${t.by}<hr>${t.items.map(i=>`<div class="rw"><span>${e(i.n)} x${i.q}</span><span>${n(i.p*i.q)}</span></div>`).join("")}<hr><div class="rw"><b>Total</b><b>${rp(t.total)}</b></div><div class="rw"><span>${t.m}</span><span>${t.m==="Tunai"?rp(t.cash):""}</span></div>${t.m==="Tunai"?`<div class="rw"><span>Kembali</span><span>${rp(t.cash-t.total)}</span></div>`:""}<hr><div style="text-align:center">${e(S.cfg.foot)}</div></div>`;
const rcSheet=t=>modal(`${rc(t)}<div style="display:flex;gap:8px;margin-top:14px"><button class="b g" style="flex:1" data-a="x">Tutup</button><button class="b" style="flex:1" data-a="copyReceipt" data-i="${t.id}">Salin struk</button></div>`);
function pform(id){const p=S.prods.find(x=>x.id===id)||{};S.pimg=p.img||null;S.eid=id||null;
 modal(`<h2>${id?"Ubah produk":"Produk baru"}</h2><label for="f-n">Nama</label><input id="f-n" class="in" value="${e(p.name||"")}"><label for="f-p">Harga jual (Rp)</label><input id="f-p" class="in" inputmode="numeric" value="${p.price||""}"><label for="f-c">Kategori</label><input id="f-c" class="in" value="${e(p.cat||"")}"><label for="f-i">Foto produk</label><input id="f-i" type="file" accept="image/*" class="in"><img id="pv" class="qr" style="max-height:120px;${p.img?"":"display:none"}" ${p.img?`src="${p.img}"`:""} alt="Pratinjau foto"><button class="b w" data-a="psave">Simpan</button>`)}
async function login(){if(Date.now()<S.lockedUntil)return tst("Login dikunci sementara.");const h=await hash(S.pin),ok=h===S.cfg.pinO;
 if(!ok){S.loginTries++;if(S.loginTries>=5)S.lockedUntil=Date.now()+30000;const d=$("#dots");d.classList.add("x");setTimeout(()=>{S.pin="";d.classList.remove("x");d.innerHTML=dots()},350);return}
 S.loginTries=0;S.role="O";S.cashier=null;S.pin="";go(act().length?"ringkas":"produk",window.lastEv)}
async function cashierLogin(){if(Date.now()<S.lockedUntil)return tst("Login dikunci sementara.");const user=$("#cashier-user").value.trim(),pass=$("#cashier-pass").value,c=(S.cfg.cashiers||[]).find(x=>x.username===user);
 if(!c||c.is_active===false||!c.password_hash)return cashierFail();
 if(!/^\$2[aby]\$\d{2}\$/.test(c.password_hash)||typeof bcrypt==="undefined")return cashierFail();
 try{if(!(await bcrypt.compare(pass,c.password_hash)))throw Error();S.loginTries=0;S.role="K";S.cashier=c;go("kasir",window.lastEv)}catch{cashierFail()}}
function cashierFail(){S.loginTries++;if(S.loginTries>=5)S.lockedUntil=Date.now()+30000;tst("Login kasir gagal.")}
const A={
  lr:i=>{S.lr=i;S.pin="";paint2()},cashierLogin,
 k:i=>{if(i==="⌫")S.pin=S.pin.slice(0,-1);else if(S.pin.length<4)S.pin+=i;$("#dots").innerHTML=dots();if(S.pin.length===4)login()},
  go:(i,ev)=>{if(S.role!=="O"&&i!=="kasir")return tst("Akses ditolak.");go(i,ev)},out:ev=>{S.role=null;S.cashier=null;S.cart={};S.pin="";close();go("login",ev)},
  add:(i,ev,el)=>{if(!can("transaction.create"))return tst("Akses transaksi ditolak.");S.cart[i]=(S.cart[i]||0)+1;grid();bar();if(el.dataset.s)cartSheet()},
 dec:i=>{if(--S.cart[i]<=0)delete S.cart[i];grid();bar();cartSheet()},
 cart:cartSheet,x:close,print:()=>print(),
 pm:i=>{S.pm=i;cartSheet()},qk:i=>{$("#cash").value=i;cashChk()},
  fin:async()=>{if(!can("transaction.create"))return tst("Akses transaksi ditolak.");const rows=cartRows();if(rows.some(r=>r.q>Number(r.p.stock??Infinity)))return tst("Stok tidak mencukupi.");const T=tot(),cash=S.pm==="Tunai"?+($("#cash").value.replace(/\D/g,"")):T,d=new Date(),t0=d.setHours(0,0,0,0),k=S.txs.filter(x=>x.t>=t0).length+1,ymd=new Date().toISOString().slice(2,10).replace(/-/g,"");
  const t={id:Date.now(),no:`S${ymd}-${String(k).padStart(3,"0")}`,t:Date.now(),status:"completed",session_id:S.cfg.cashSession?.id||null,items:rows.map(r=>({n:r.p.name,p:r.p.price,c:r.p.cost_price??0,q:r.q})),total:T,m:S.pm,cash,by:S.role==="O"?"Pemilik":"Kasir"};
  const previous=rows.map(r=>({p:r.p,stock:r.p.stock}));rows.forEach(r=>{if(Number.isFinite(Number(r.p.stock)))r.p.stock-=r.q});S.txs.push(t);try{await txPut(t);await saveProds()}catch(error){S.txs.pop();previous.forEach(x=>{x.p.stock=x.stock});return tst("Transaksi gagal disimpan.")}S.cart={};grid();bar();rcSheet(t)},
  rc:i=>rcSheet(S.txs.find(t=>String(t.id)===i)),copyReceipt:i=>copyReceipt(S.txs.find(t=>String(t.id)===i)),
  pform:i=>{if(!can("catalog.manage"))return tst("Akses katalog ditolak.");pform(i)},
  psave:async()=>{if(!can("catalog.manage"))return tst("Akses katalog ditolak.");const name=$("#f-n").value.trim(),price=+$("#f-p").value.replace(/\D/g,"");if(!name||!price)return tst("Isi nama dan harga produk.");
  const o={name,price,cat:$("#f-c").value.trim(),img:S.pimg,on:true};if(S.eid)Object.assign(S.prods.find(p=>p.id===S.eid),o);else S.prods.push({id:"p"+Date.now().toString(36)+Math.random().toString(36).slice(2,5),...o});
  await saveProds();close();paint()},
  del:async i=>{if(!can("catalog.manage"))return tst("Akses katalog ditolak.");const p=S.prods.find(x=>x.id===i);if(!confirm(`Hapus “${p.name}” dari katalog? Riwayat struk tidak berubah.`))return;p.on=false;delete S.cart[i];await saveProds();paint()},
 seed:async()=>{[["Kopi Susu",12000,"Minuman"],["Teh Manis",5000,"Minuman"],["Es Jeruk",7000,"Minuman"],["Air Mineral",4000,"Minuman"],["Nasi Goreng",18000,"Makanan"],["Mie Instan Telur",10000,"Makanan"],["Roti Bakar",9000,"Makanan"],["Gorengan",2000,"Camilan"]].forEach(([name,price,cat],j)=>S.prods.push({id:"s"+j,name,price,cat,img:null,on:true}));await saveProds();paint()},
  saveid:async()=>{Object.assign(S.cfg,{name:$("#s-n").value.trim()||"Toko Saya",addr:$("#s-a").value.trim(),tel:$("#s-t").value.trim(),foot:$("#s-f").value.trim()});await saveCfg();paint();tst("Identitas toko tersimpan.")},
  cashform:()=>modal(`<h2>Uang modal</h2><input id="opening-cash" class="in" inputmode="numeric" value="${S.cfg.openingCash||0}"><button class="b w" data-a="saveCash">Simpan</button>`),
  saveCash:async()=>{const v=Number($("#opening-cash").value.replace(/\D/g,""));S.cfg.openingCash=v;await saveCfg();close();paint();tst("Uang modal tersimpan.")},
  clearTx:async()=>{if(!confirm("Hapus semua riwayat transaksi?"))return;S.txs=[];await dbx("tx","readwrite",o=>o.clear());paint();tst("Riwayat transaksi dihapus.")},
  saveCashier:async user=>{const input=document.querySelector(`[data-user="${CSS.escape(user)}"]`),pass=input?.value||"";if(!/^.{4,}$/.test(pass))return tst("Password minimal 4 karakter.");const c=(S.cfg.cashiers||[]).find(x=>x.username===user);if(!c)return;if(typeof bcrypt==="undefined")return tst("Verifier password tidak tersedia.");c.password_hash=await bcrypt.hash(pass,10);await saveCfg();paint();tst("Password kasir tersimpan.")},
 savepin:async()=>{const o=$("#s-po").value,k=$("#s-pk").value;if(!/^\d{4}$/.test(o)&&!/^\d{4}$/.test(k))return tst("Isi PIN 4 angka.");
  if(/^\d{4}$/.test(o))S.cfg.pinO=await hash(o);if(/^\d{4}$/.test(k))S.cfg.pinK=await hash(k);S.cfg.defPin=false;await saveCfg();paint();tst("PIN diperbarui.")},
 exp:exportZip,
 qpay:()=>{S.pm="QRIS";cartSheet()},
 qsave:async()=>{const x=$("#s-qs").value.replace(/[\r\n]+/g,"").trim();if(!qrisOk(x))return tst("Teks QRIS tidak valid (format atau CRC tidak cocok).");S.cfg.qrisStr=x;await saveCfg();paint();tst("QRIS dinamis aktif.")},
 qdel:async()=>{if(!confirm("Hapus QRIS toko?"))return;S.cfg.qris=null;S.cfg.qrisStr=null;await saveCfg();paint()}
};
function paint2(){const v=$(".view");v.outerHTML=SC.login();document.body.style.background="var(--blue)"}
document.addEventListener("click",ev=>{const el=ev.target.closest("[data-a]");if(ev.target.id==="m")return close();if(!el)return;window.lastEv=ev;A[el.dataset.a]?.(el.dataset.i,ev,el)});
document.addEventListener("input",ev=>{if(ev.target.id==="q"){S.q=ev.target.value;grid()}if(ev.target.id==="cash")cashChk()});
document.addEventListener("change",async ev=>{const t=ev.target,f=t.files&&t.files[0];if(!f)return;
 if(t.id==="f-i"){S.pimg=await shrink(f);const p=$("#pv");if(S.pimg){p.src=S.pimg;p.style.display="block"}}
 if(t.id==="s-q"){const d=await shrink(f,800),x=await readQR(f);if(x&&qrisOk(x)){S.cfg.qrisStr=x.trim();S.cfg.qris=d||S.cfg.qris;await saveCfg();paint();tst("QRIS dinamis aktif.")}
  else if(d){S.cfg.qris=d;S.cfg.qrisStr=null;await saveCfg();paint();tst(x?"Isi QR bukan QRIS yang valid. Disimpan sebagai gambar statis.":"QR tidak terbaca. Tempel teks QRIS agar nominal terisi otomatis.")}}
  if(t.id==="s-z")importZip(f)
  if(t.id==="snapshot-file")importSnapshot(f)});
async function importSnapshot(file){try{const raw=JSON.parse(await file.text()),n=normalizeSnapshot(raw);S.cfg={...S.cfg,...n};S.prods=n.products;S.cart={};await saveCfg();await saveProds();paint2();tst(`Konfigurasi ${n.name} berhasil dimuat.`)}catch(x){tst(`Snapshot ditolak: ${x.message}`)}}
/* ---------- mulai ---------- */
(async()=>{let warn=false;try{await open()}catch{warn=true}
 try{S.cfg=await kvGet("cfg");S.prods=(await kvGet("prods"))||[];S.txs=(await dbx("tx","readonly",o=>o.getAll()))||[]}catch{warn=true}
  if(!S.cfg){S.cfg={name:"Toko Saya",addr:"",tel:"",foot:"Terima kasih telah berbelanja",pinO:await hash("1234"),pinK:await hash("0000"),qris:null,openingCash:0};await saveCfg()}
  S.cfg.openingCash??=0;
 go("login");if(warn)tst("Penyimpanan lokal tidak tersedia. Data hilang saat halaman ditutup.")})();