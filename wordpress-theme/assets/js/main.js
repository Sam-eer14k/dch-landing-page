(function(){
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Header scroll state + progress bar */
  var header=document.getElementById('siteHeader'), bar=document.getElementById('scrollProgress');
  function onScroll(){
    var y=window.scrollY;
    header.classList.toggle('scrolled', y>40);
    var h=document.documentElement.scrollHeight-window.innerHeight;
    if(bar) bar.style.width=(h>0?(y/h)*100:0)+'%';
  }
  window.addEventListener('scroll', onScroll, {passive:true}); onScroll();

  /* Mobile menu */
  var t=document.getElementById('menuToggle'), n=document.getElementById('mainNav');
  t.addEventListener('click',function(){
    var open=n.classList.toggle('open');
    t.setAttribute('aria-expanded',open);
    t.setAttribute('aria-label',open?'Close menu':'Open menu');
  });
  n.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){n.classList.remove('open');t.setAttribute('aria-expanded',false);});});

  /* Reveal on scroll */
  if('IntersectionObserver' in window){
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});},{threshold:.12});
    document.querySelectorAll('.reveal').forEach(function(el){io.observe(el);});
  } else { document.querySelectorAll('.reveal').forEach(function(el){el.classList.add('in');}); }

  /* Animated counters. Two markup styles are supported:
     - legacy: number in childNodes[0], a nested <span> holds a static suffix
     - rich:   data-prefix / data-suffix / data-decimals on the element itself */
  function fmt(n,dec){ return dec>0 ? n.toFixed(dec) : String(Math.floor(n)); }
  function finalText(el,target,dec){
    var pre=el.getAttribute('data-prefix')||'', suf=el.getAttribute('data-suffix');
    if(suf===null){ el.childNodes[0].nodeValue=fmt(target,dec); return; } /* legacy: keep nested span */
    el.textContent=pre+fmt(target,dec)+suf;
  }
  function runCount(el){
    var dec=parseInt(el.getAttribute('data-decimals')||'0',10);
    var target=parseFloat(el.getAttribute('data-count'));
    var pre=el.getAttribute('data-prefix')||'', suf=el.getAttribute('data-suffix');
    var rich=(suf!==null), start=null, dur=1500;
    function tick(ts){ if(!start)start=ts; var p=Math.min((ts-start)/dur,1);
      var eased=(1-Math.pow(1-p,3)), val=eased*target;
      if(rich) el.textContent=pre+fmt(val,dec)+suf;
      else el.childNodes[0].nodeValue=fmt(val,dec);
      if(p<1) requestAnimationFrame(tick); else finalText(el,target,dec); }
    requestAnimationFrame(tick);
  }
  if('IntersectionObserver' in window){
    var cio=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){
      var dec=parseInt(e.target.getAttribute('data-decimals')||'0',10);
      var tgt=parseFloat(e.target.getAttribute('data-count'));
      if(!reduce) runCount(e.target); else finalText(e.target,tgt,dec);
      cio.unobserve(e.target);}});},{threshold:.6});
    document.querySelectorAll('[data-count]').forEach(function(el){cio.observe(el);});
  }

  /* FAQ accordion */
  document.querySelectorAll('.faq-q').forEach(function(q){
    q.addEventListener('click',function(){
      var item=q.parentElement, a=item.querySelector('.faq-a'), open=item.classList.toggle('open');
      q.setAttribute('aria-expanded',open);
      a.style.maxHeight=open?a.scrollHeight+'px':0;
    });
  });

  /* Approach step accordion */
  document.querySelectorAll('.step-toggle').forEach(function(btn){
    btn.addEventListener('click',function(){
      var step=btn.parentElement, panel=step.querySelector('.step-detail'), open=step.classList.toggle('open');
      btn.setAttribute('aria-expanded',open);
      panel.style.maxHeight=open?panel.scrollHeight+'px':0;
    });
  });

  /* Compare toggle: drives the highlighted column on desktop and the shown
     column on mobile (mobile column visibility is handled in CSS via data-active). */
  (function(){
    var wrap=document.querySelector('.compare-toggle'); if(!wrap) return;
    var table=document.querySelector('.compare-table'), thumb=wrap.querySelector('.ct-thumb');
    var btns=wrap.querySelectorAll('.ct-btn');
    btns.forEach(function(b){
      b.addEventListener('click',function(){
        btns.forEach(function(x){x.classList.remove('active');x.setAttribute('aria-selected','false');});
        b.classList.add('active'); b.setAttribute('aria-selected','true');
        var col=b.getAttribute('data-col');
        table.setAttribute('data-active',col);
        thumb.classList.toggle('to-msp',col==='msp');
      });
    });
  })();

  /* Testimonials carousel: arrows, dots, drag-to-scroll, snap */
  (function(){
    var track=document.getElementById('tstTrack'); if(!track) return;
    var cards=track.querySelectorAll('.tst-card');
    var dotsWrap=document.getElementById('tstDots');
    var prev=document.querySelector('.tst-arrow[data-dir="prev"]');
    var next=document.querySelector('.tst-arrow[data-dir="next"]');
    function step(){ return cards.length>1 ? cards[1].getBoundingClientRect().left-cards[0].getBoundingClientRect().left : track.clientWidth; }
    function current(){ return Math.round(track.scrollLeft/step()); }
    // dots
    cards.forEach(function(c,i){
      var d=document.createElement('button'); d.className='tst-dot'+(i===0?' active':'');
      d.setAttribute('role','tab'); d.setAttribute('aria-label','Testimonial '+(i+1));
      d.addEventListener('click',function(){ track.scrollTo({left:i*step(),behavior:'smooth'}); });
      dotsWrap.appendChild(d);
    });
    var dots=dotsWrap.querySelectorAll('.tst-dot');
    function sync(){
      var i=current();
      dots.forEach(function(d,di){d.classList.toggle('active',di===i);});
      if(prev) prev.disabled=track.scrollLeft<4;
      if(next) next.disabled=track.scrollLeft>=track.scrollWidth-track.clientWidth-4;
    }
    track.addEventListener('scroll',function(){window.requestAnimationFrame(sync);},{passive:true});
    if(next) next.addEventListener('click',function(){ track.scrollBy({left:step(),behavior:'smooth'}); });
    if(prev) prev.addEventListener('click',function(){ track.scrollBy({left:-step(),behavior:'smooth'}); });
    // drag to scroll (pointer events, so it works on mouse + touch trackpads)
    var down=false,sx=0,sl=0,moved=false;
    track.addEventListener('pointerdown',function(e){down=true;moved=false;sx=e.clientX;sl=track.scrollLeft;track.classList.add('dragging');});
    window.addEventListener('pointermove',function(e){ if(!down)return; var dx=e.clientX-sx; if(Math.abs(dx)>4)moved=true; track.scrollLeft=sl-dx; });
    window.addEventListener('pointerup',function(){ if(!down)return; down=false; track.classList.remove('dragging');
      var s=step(); track.scrollTo({left:Math.round(track.scrollLeft/s)*s,behavior:'smooth'}); });
    // don't let a drag trigger a click on the card
    track.addEventListener('click',function(e){ if(moved){e.preventDefault();e.stopPropagation();} },true);
    sync();
  })();

  /* Year */
  document.getElementById('yr').textContent=new Date().getFullYear();

  if(reduce) return; /* everything below is motion; skip when reduced */

  /* Custom cursor with lerp easing */
  var cursor=document.getElementById('cursor'), dot=document.getElementById('cursorDot');
  var mx=innerWidth/2,my=innerHeight/2,cx=mx,cy=my;
  var fine=window.matchMedia('(hover:hover) and (pointer:fine)').matches;
  if(fine){
    window.addEventListener('mousemove',function(e){mx=e.clientX;my=e.clientY;dot.style.transform='translate('+(mx-3)+'px,'+(my-3)+'px)';});
    (function loop(){ cx+=(mx-cx)*.16; cy+=(my-cy)*.16; cursor.style.transform='translate('+(cx-19)+'px,'+(cy-19)+'px)'; requestAnimationFrame(loop); })();
    document.querySelectorAll('[data-cursor="grow"]').forEach(function(el){
      el.addEventListener('mouseenter',function(){cursor.classList.add('grow');});
      el.addEventListener('mouseleave',function(){cursor.classList.remove('grow');});
    });
  }

  /* Magnetic buttons */
  if(fine){
    document.querySelectorAll('[data-magnetic]').forEach(function(el){
      var strength=22;
      el.addEventListener('mousemove',function(e){
        var r=el.getBoundingClientRect();
        var x=(e.clientX-(r.left+r.width/2))/(r.width/2)*strength;
        var y=(e.clientY-(r.top+r.height/2))/(r.height/2)*strength;
        el.style.transform='translate('+x+'px,'+y+'px)';
      });
      el.addEventListener('mouseleave',function(){el.style.transform='';});
    });
  }

})();

/* Generative network background for hero + CTA. Runs at module scope so it can
   draw a single static frame under reduced-motion instead of being skipped. */
(function(){
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function network(canvas, opts){
    if(!canvas || !canvas.getContext) return;
    var ctx=canvas.getContext('2d'), dpr=Math.min(window.devicePixelRatio||1,2);
    var nodes=[], w=0, h=0, raf=0, mouse={x:-9999,y:-9999};
    var color=opts.color, link=opts.link, count=opts.count, maxDist=opts.dist, speed=opts.speed;

    function size(){
      var r=canvas.getBoundingClientRect(); w=r.width; h=r.height;
      canvas.width=w*dpr; canvas.height=h*dpr; ctx.setTransform(dpr,0,0,dpr,0,0);
    }
    function seed(){
      nodes=[]; var n=Math.round(count*Math.min(1,(w*h)/(1280*720)));
      n=Math.max(opts.min||18,n);
      for(var i=0;i<n;i++){
        nodes.push({x:Math.random()*w,y:Math.random()*h,
          vx:(Math.random()-.5)*speed,vy:(Math.random()-.5)*speed,r:Math.random()*1.6+.6});
      }
    }
    function frame(animate){
      ctx.clearRect(0,0,w,h);
      for(var i=0;i<nodes.length;i++){
        var a=nodes[i];
        if(animate){ a.x+=a.vx; a.y+=a.vy;
          if(a.x<0||a.x>w)a.vx*=-1; if(a.y<0||a.y>h)a.vy*=-1;
          var mdx=a.x-mouse.x, mdy=a.y-mouse.y, md=Math.hypot(mdx,mdy);
          if(md<120){ a.x+=mdx/md*0.6; a.y+=mdy/md*0.6; }
        }
        for(var j=i+1;j<nodes.length;j++){
          var b=nodes[j], dx=a.x-b.x, dy=a.y-b.y, d=Math.hypot(dx,dy);
          if(d<maxDist){
            ctx.globalAlpha=(1-d/maxDist)*link;
            ctx.strokeStyle=color; ctx.lineWidth=1;
            ctx.beginPath(); ctx.moveTo(a.x,a.y); ctx.lineTo(b.x,b.y); ctx.stroke();
          }
        }
      }
      ctx.globalAlpha=1;
      for(var k=0;k<nodes.length;k++){
        var p=nodes[k];
        ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
        ctx.fillStyle=color; ctx.globalAlpha=.7; ctx.fill();
      }
      ctx.globalAlpha=1;
    }
    function loop(){ frame(true); raf=requestAnimationFrame(loop); }

    size(); seed();
    if(reduce){ frame(false); }
    else{
      loop();
      var host=opts.mouseTarget||canvas;
      host.addEventListener('mousemove',function(e){var r=canvas.getBoundingClientRect();mouse.x=e.clientX-r.left;mouse.y=e.clientY-r.top;},{passive:true});
      host.addEventListener('mouseleave',function(){mouse.x=-9999;mouse.y=-9999;});
    }
    var rt; window.addEventListener('resize',function(){
      clearTimeout(rt); rt=setTimeout(function(){ size(); seed(); if(reduce) frame(false); },200);
    },{passive:true});
  }

  var cta=document.getElementById('ctaCanvas');
  if(cta) network(cta,{color:'#9cc0e6',link:.45,count:60,dist:140,speed:.28,min:18,mouseTarget:cta.parentElement});
})();
