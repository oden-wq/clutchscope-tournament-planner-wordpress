/* Local-only ClutchScope Tournament Planner. No network, cookies or browser storage. */
(() => {
'use strict';
function init() {
 document.querySelectorAll('.clutchscope_tournament_planner-tool').forEach(root=>{
  if(root.dataset.ready)return;root.dataset.ready='true';
  const form=root.querySelector('form'), output=root.querySelector('[data-result]'), error=root.querySelector('[data-error]'),status=root.querySelector('[data-status]'),download=root.querySelector('[data-action="download"]'),t=JSON.parse(root.dataset.messages);
  const field=k=>form.querySelector('[data-field="'+k+'"]');
  const number=k=>{const n=Number(field(k).value);if(field(k).value.trim()===''||!Number.isFinite(n))throw new Error(t.invalid);return n;};
  let result='';
  function fit(){if(output.hidden)return;output.style.height='auto';output.style.height=Math.min(output.scrollHeight,window.innerHeight*0.65)+'px';}
  window.addEventListener('resize',fit);
  function clear(){result='';download.disabled=true;output.hidden=true;output.value='';error.textContent='';status.textContent=t.empty;}
  form.addEventListener('input',clear);
  form.addEventListener('submit',event=>{event.preventDefault();clear();try{let lines;
const teams=field('teams').value.split(/\r?\n/).map(s=>s.trim()).filter(Boolean);
 if(teams.length<2||teams.length>32||teams.some(s=>s.length>80)||new Set(teams.map(s=>s.toLocaleLowerCase())).size!==teams.length) throw new Error(t.invalid);
 const ring=[...teams];if(ring.length%2)ring.push(null);const rounds=[];
 for(let r=0;r<ring.length-1;r++){const pairs=[];for(let i=0;i<ring.length/2;i++)pairs.push([ring[i],ring[ring.length-1-i]]);rounds.push(pairs);ring.splice(1,0,ring.pop());}
 if(field('double').checked)rounds.push(...rounds.map(pairs=>pairs.map(([a,b])=>[b,a])));
 lines=[];rounds.forEach((pairs,i)=>{lines.push(t.round+' '+(i+1));pairs.forEach(([a,b])=>lines.push(a===null?b+' — '+t.bye:b===null?a+' — '+t.bye:a+' '+t.versus+' '+b));lines.push('');});
   result=lines.join('\n');output.value=result;output.hidden=false;fit();download.disabled=false;status.textContent=t.ready;
  }catch(e){error.textContent=e.message||t.invalid;}});
  download.addEventListener('click',()=>{if(!result)return;const blob=new Blob([result+'\n'],{type:'text/plain;charset=utf-8'}),url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download='clutchscope-tournament-planner.txt';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});
 });
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
