document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('.faq button').forEach(btn=>btn.addEventListener('click',()=>btn.parentElement.classList.toggle('open')));
 document.querySelectorAll('[data-toast]').forEach(el=>el.addEventListener('click',()=>{const t=document.getElementById('toast');t.textContent=el.dataset.toast;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2200)}));
 document.querySelectorAll('form[data-demo]').forEach(f=>f.addEventListener('submit',e=>{e.preventDefault();const t=document.getElementById('toast');t.textContent=f.dataset.demo;t.classList.add('show');f.reset();setTimeout(()=>t.classList.remove('show'),2400)}));
 document.querySelectorAll('a[data-transition]').forEach(a=>a.addEventListener('click',e=>{if(!document.startViewTransition)return;e.preventDefault();const href=a.href;document.startViewTransition(()=>location.href=href)}));
 const counters=document.querySelectorAll('[data-count]');const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){let n=+x.target.dataset.count,i=0,step=Math.max(1,Math.ceil(n/35));const tick=()=>{i=Math.min(n,i+step);x.target.textContent=i+(x.target.dataset.suffix||'');if(i<n)requestAnimationFrame(tick)};tick();io.unobserve(x.target)}}),{threshold:.4});counters.forEach(x=>io.observe(x));
});
