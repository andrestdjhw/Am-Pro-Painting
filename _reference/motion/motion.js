/* AM PRO Painting · animaciones (BRIEF 8b) */
(function(){
 var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
 // 1. Hero: entrada escalonada (90 ms entre elementos)
 document.querySelectorAll('.hero-copy > *').forEach(function(el,i){el.classList.add('m-hero');el.style.animationDelay=(0.08+i*0.09)+'s';});
 // 3. Hoja de alcance: palomitas una por una (220 ms)
 var sc=document.querySelector('.scope');
 if(sc){sc.querySelectorAll('.tick').forEach(function(t,i){t.style.transitionDelay=(1.0+i*0.22)+'s';});
  setTimeout(function(){sc.classList.add('ticked');},reduce?0:50);}
 // 5. Reveal al hacer scroll, escalonado por grupo [selector, ms entre elementos]
 var groups=[['.sec-h',0],['.rev-card',110],['.trust li',60],['.two > div',140],['.proj',120],['.brands span',50],['.area li',35],['.fq',70],['.cta-band > *',100],['.feat li',60],['.sw',80],['.tabs',0],['.door-note',0],['.eyebrow',0],['.reel',0],['.city',30],['details',70],['.pts > div',90],['.sys',70],['.ft .big',0],['.form3',0],['.citygrid + p',0]];
 if(!reduce&&'IntersectionObserver' in window){
  var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});},{threshold:.15,rootMargin:'0px 0px -40px 0px'});
  groups.forEach(function(g){document.querySelectorAll(g[0]).forEach(function(el,i){el.classList.add('rv');el.style.transitionDelay=(i*g[1])+'ms';io.observe(el);});});
  // 4. Chips en abanico (90 ms)
  document.querySelectorAll('.chips').forEach(function(c){c.classList.add('rvg');c.querySelectorAll('.chip').forEach(function(ch,i){ch.style.transitionDelay=(0.15+i*0.09)+'s';});io.observe(c);});
  // 6. Proceso: la línea se llena y cada número se enciende (300 ms)
  document.querySelectorAll('.steps,.vsteps').forEach(function(s){
   var so=new IntersectionObserver(function(es){if(es[0].isIntersecting){s.classList.add('in');s.querySelectorAll('.step').forEach(function(st,i){setTimeout(function(){st.classList.add('on');},300+i*300);});so.disconnect();}},{threshold:.35});so.observe(s);});
  // 7. Antes/después: pista de arrastre una vez
  document.querySelectorAll('.ba,.bafull').forEach(function(b){var bo=new IntersectionObserver(function(es){if(es[0].isIntersecting){b.classList.add('hint');bo.disconnect();}},{threshold:.6});bo.observe(b);});
 }else{document.querySelectorAll('.steps .step,.vsteps .step').forEach(function(s){s.classList.add('on');});}
 // 7. Antes/después arrastrable (mouse y touch)
 document.querySelectorAll('.ba,.bafull').forEach(function(b){
  var after=b.querySelector('.after'),h=b.querySelector('.handle'),drag=false;
  function set(x){var r=b.getBoundingClientRect(),p=Math.max(0,Math.min(1,(x-r.left)/r.width))*100;after.style.clipPath='inset(0 0 0 '+p+'%)';h.style.left=p+'%';b.classList.remove('hint');}
  b.addEventListener('pointerdown',function(e){drag=true;set(e.clientX);b.setPointerCapture(e.pointerId);});
  b.addEventListener('pointermove',function(e){if(drag)set(e.clientX);});
  b.addEventListener('pointerup',function(){drag=false;});
 });
 // 13. Pestañas (v2)
 document.querySelectorAll('[data-tabs]').forEach(function(w){var bs=w.querySelectorAll('[role=tab]'),ps=w.querySelectorAll('.tabpane');
  bs.forEach(function(b,i){b.addEventListener('click',function(){bs.forEach(function(x){x.setAttribute('aria-selected','false');});b.setAttribute('aria-selected','true');ps.forEach(function(p,j){p.hidden=(j!==i);});});});});
 // 10. Navbar se encoge al bajar 80 px
 var nav=document.querySelector('.nav');
 window.addEventListener('scroll',function(){if(nav)nav.classList.toggle('shrink',window.scrollY>80);},{passive:true});

 /* ===================== v3 "Project file" ===================== */
 if(document.body.classList.contains('v3')){
  // 21. Navbar: transparente sobre el hero, sólida al bajar 40 px
  var n3=document.querySelector('.nav');
  var onS=function(){n3.classList.toggle('solid',window.scrollY>40);};window.addEventListener('scroll',onS,{passive:true});onS();
  // 22. Iniciador de cotización: elegir opción mueve la barra
  var opts=document.querySelectorAll('.opt'),bar=document.querySelector('.qs .bar i');
  opts.forEach(function(o){o.addEventListener('click',function(){opts.forEach(function(x){x.classList.remove('on');});o.classList.add('on');if(bar)bar.style.width='55%';});});
  // 16. Marquee: duplicar contenido para que el loop no tenga hueco
  var tr=document.querySelector('.marq .track');if(tr){tr.innerHTML+=tr.innerHTML;}
  // 23. Carretes (reseñas y proyectos): flechas y arrastre con mouse
  function reel(id,attr){var r=document.getElementById(id);if(!r)return;
   document.querySelectorAll('['+attr+']').forEach(function(b){b.addEventListener('click',function(){r.scrollBy({left:(+b.getAttribute(attr))*r.clientWidth*0.6,behavior:reduce?'auto':'smooth'});});});
   var down=false,sx=0,sl=0;r.addEventListener('pointerdown',function(e){if(e.pointerType!=='mouse')return;down=true;sx=e.clientX;sl=r.scrollLeft;r.style.scrollSnapType='none';});
   window.addEventListener('pointermove',function(e){if(down)r.scrollLeft=sl-(e.clientX-sx);});
   window.addEventListener('pointerup',function(){if(down){down=false;r.style.scrollSnapType='';}});}
  reel('revreel','data-reel');reel('projreel','data-reel2');
  // 24. Historia fija: el paso que está en pantalla cambia la foto y la barra de progreso
  var frames=document.querySelectorAll('#stage .frame'),s3=document.querySelectorAll('.s3'),pi=document.getElementById('progi');
  if('IntersectionObserver' in window){var so3=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){var i=+e.target.dataset.i;s3.forEach(function(x){x.classList.toggle('on',x===e.target);});frames.forEach(function(f,j){f.classList.toggle('on',j===i);});if(pi)pi.style.height=((i+1)/s3.length*100)+'%';}});},{rootMargin:'-45% 0px -45% 0px'});s3.forEach(function(x){so3.observe(x);});}
  // 25. Servicios: filtros + imagen que sigue al cursor (con suavizado)
  var rows=document.querySelectorAll('.row'),fb=document.querySelectorAll('#filters button');
  fb.forEach(function(b){b.addEventListener('click',function(){fb.forEach(function(x){x.classList.remove('on');});b.classList.add('on');var f=b.dataset.f;rows.forEach(function(r){r.classList.toggle('hide',f!=='all'&&r.dataset.c!==f);});});});
  var pk=document.getElementById('peek'),tx=0,ty=0,cx=0,cy=0,run=false;
  function loop(){cx+=(tx-cx)*.18;cy+=(ty-cy)*.18;pk.style.transform='translate('+(cx+24)+'px,'+(cy-110)+'px)';if(run)requestAnimationFrame(loop);}
  if(pk&&window.matchMedia('(hover:hover)').matches){rows.forEach(function(r){
   r.addEventListener('mouseenter',function(e){pk.textContent='Foto: '+r.dataset.img;pk.classList.add('on');cx=tx=e.clientX;cy=ty=e.clientY;if(!run){run=true;loop();}});
   r.addEventListener('mousemove',function(e){tx=e.clientX;ty=e.clientY;});
   r.addEventListener('mouseleave',function(){pk.classList.remove('on');run=false;});});}
  // 26. Reporte de cierre: palomitas una por una y luego la firma
  var rep=document.getElementById('report');
  if(rep){var items=rep.querySelectorAll('.ri');var go=function(){items.forEach(function(it,i){setTimeout(function(){it.classList.add('done');},reduce?0:250+i*260);});setTimeout(function(){rep.classList.add('signed');},reduce?0:250+items.length*260+200);};
   if(reduce||!('IntersectionObserver' in window)){go();}else{var ro=new IntersectionObserver(function(es){if(es[0].isIntersecting){go();ro.disconnect();}},{threshold:.45});ro.observe(rep);}}
  // 27. Epóxico: elegir sistema gira la muestra
  var sys=document.querySelectorAll('.sys'),txs=document.querySelectorAll('#disc .tx');
  sys.forEach(function(sv){var act=function(){sys.forEach(function(x){x.classList.remove('on');});sv.classList.add('on');txs.forEach(function(t){t.classList.toggle('on',t.classList.contains(sv.dataset.s));});};sv.addEventListener('click',act);sv.addEventListener('mouseenter',act);});
 }
})();
