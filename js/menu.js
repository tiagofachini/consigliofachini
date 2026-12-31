(function(){var b=document.querySelector('.menu-btn'),h=document.querySelector('header.top');if(!b||!h)return;
function set(o){h.classList.toggle('open',o);b.setAttribute('aria-expanded',o?'true':'false');b.setAttribute('aria-label',o?'Fechar menu':'Abrir menu');}
b.addEventListener('click',function(){set(!h.classList.contains('open'));});
h.querySelectorAll('nav a').forEach(function(a){a.addEventListener('click',function(){set(false);});});
document.addEventListener('keydown',function(e){if(e.key==='Escape')set(false);});})();
