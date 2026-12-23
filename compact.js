'use strict';
// Native details offers a working navigation even with JavaScript disabled.
document.querySelectorAll('.menu').forEach(menu=>{
  const summary=menu.querySelector('summary');
  menu.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{menu.open=false;}));
  document.addEventListener('keydown',e=>{if(e.key==='Escape'&&menu.open){menu.open=false;summary.focus();}});
  document.addEventListener('click',e=>{if(menu.open&&!menu.contains(e.target))menu.open=false;});
});
const car=new URLSearchParams(location.search).get('auto');
const model=document.querySelector('[name="Model"]');
if(car&&model&&!model.value)model.value=car.slice(0,200);
