/* PG-09: searchable, category-based public knowledge centre. No collection or storage. */
"use strict";
const KB=(()=>{
 const normalize=s=>String(s??"").normalize("NFKD").replace(/[\u0300-\u036f]/g,"").toLowerCase().replace(/[^\p{L}\p{N}]+/gu," ").trim();
 const stop=new Set("a an and are as at be can could do does for from how i in is it me my of on or should the this to what when where which who why will with would you your".split(" "));
 const synonyms={pricing:["price","fee","cost"],fees:["fee","cost","price"],fee:["fee","fees","price","cost"],cost:["cost","fee","price"],mpesa:["mpesa","m pesa","mobile money"],signup:["signup","sign up","register","registration"],login:["login","sign in"],webinars:["webinar","masterclass"],webinar:["webinar","masterclass"],assessment:["assessment","assessments"],referral:["referral","referrals"],commission:["commission","commissions"],ages:["age","ages"],refunds:["refund","refunds"],children:["children","child"],child:["child","children"]};
 function tokens(q){const all=normalize(q).split(/\s+/).filter(Boolean),meaningful=all.filter(x=>!stop.has(x));return meaningful.length?meaningful:all}
 function matches(text,q){const hay=normalize(text);return tokens(q).every(t=>(synonyms[t]||[t]).some(k=>hay.includes(k)))}
 function search(data,q,topic="all"){return data.topics.filter(t=>topic==="all"||topic===t.id).flatMap(t=>t.questions.filter(x=>matches([t.title,t.description,x.question,x.answer,x.keywords||"",JSON.stringify(x.feeTable||""),(x.benefits||[]).join(" ")].join(" "),q)).map(x=>({...x,topic:t.id})))}
 return {normalize,tokens,matches,search};
})();
(()=>{
 const $=id=>document.getElementById(id),data=JSON.parse($("kb-data").textContent),input=$("kbSearch"),form=$("kbSearchForm"),results=$("kb-questions"),resultTitle=$("kbResultsTitle"),stat=$("kbStatus"),empty=$("kbEmpty"),clear=$("kbClear");
 const cards=[...document.querySelectorAll("[data-kb-topic]")],sections=[...document.querySelectorAll(".kb-topic")],details=[...document.querySelectorAll(".kb-question")];
 let active="getting-started",selectedQuestion=null;
 function setSelected(q){
  if(selectedQuestion&&selectedQuestion!==q)selectedQuestion.classList.remove("is-selected");
  selectedQuestion=q||null;
  if(selectedQuestion)selectedQuestion.classList.add("is-selected");
 }
 function firstVisibleQuestion(){return details.find(q=>!q.hidden)||null}
 function focusTarget(target,block="start"){
  if(!target)return;
  const question=target.dataset?.questionId?target:null;
  if(question)setSelected(question);
  else setSelected(null);
  const focus=question?.querySelector("summary")||target;
  focus.focus({preventScroll:true});
  focus.scrollIntoView({block,inline:"nearest"});
 }
 function focusResults(){focusTarget(results)}
 function setHash(hash,fallback=true){try{history.replaceState(null,"",hash)}catch{if(fallback)location.hash=hash}}
 function render(){
  const query=input.value.trim(),selection=query?"all":active,found=KB.search(data,query,selection),ids=new Set(found.map(x=>x.id));
  for(const q of details){q.hidden=!ids.has(q.dataset.questionId);if(q.hidden)q.open=false}
  for(const s of sections)s.hidden=!found.some(x=>x.topic===s.dataset.topicId);
  if(selectedQuestion?.hidden)setSelected(null);
  for(const c of cards){if(!query&&selection===c.dataset.kbTopic)c.setAttribute("aria-current","true");else c.removeAttribute("aria-current")}
  const topic=data.topics.find(t=>t.id===active);
  resultTitle.textContent=query?"Search results":selection==="all"?"All questions":topic.title;
  stat.textContent=found.length+" "+(found.length===1?"question":"questions")+(query?' matching “'+query+'”':'');
  empty.hidden=found.length>0;clear.hidden=!query;
 }
 function pick(topic){active=topic;input.value="";render()}
 function handleHash(hash){
  if(!hash||hash==="#top")return null;
  if(hash==="#kb-questions"){pick("all");return results}
  const id=hash.slice(1),t=data.topics.find(t=>"kb-topic-"+t.id===id);
  if(t){pick(t.id);return firstVisibleQuestion()||$(id)}
  const row=data.topics.flatMap(t=>t.questions.map(q=>({topic:t.id,id:q.id}))).find(q=>"kb-q-"+q.id===id);
  if(row){pick(row.topic);const el=$(id);if(el)el.open=true;return el||null}
  return null;
 }
 form.addEventListener("submit",e=>{e.preventDefault();render();focusTarget(firstVisibleQuestion()||results)});
 input.addEventListener("input",render);
 clear.addEventListener("click",()=>{input.value="";render();input.focus()});
 $("kbReset").addEventListener("click",()=>{pick("all");focusResults()});
 document.addEventListener("click",e=>{
  if(e.defaultPrevented||e.button!==0||e.ctrlKey||e.metaKey||e.altKey||e.shiftKey)return;
  // Preserve the exact selected disclosure summary; native details toggling remains intact.
  const summary=e.target.closest?.(".kb-question > summary");
  if(summary?.parentElement?.dataset?.questionId){
   const q=summary.parentElement;
   setHash("#"+q.id,false);
   focusTarget(q,"nearest");
   return;
  }
  const a=e.target.closest?.("a[href^='#kb-']");if(!a)return;
  const hash=a.getAttribute("href"),target=handleHash(hash);
  if(target){
   e.preventDefault();const searchDialog=$("searchDialog");if(searchDialog?.open&&searchDialog.contains(a))searchDialog.close();
   setHash(hash);focusTarget(target);
  }
 });
 window.addEventListener("hashchange",()=>{const target=handleHash(location.hash);if(target)focusTarget(target)});
 const initialTarget=handleHash(location.hash);
 if(initialTarget){
  if(typeof window.requestAnimationFrame==="function")window.requestAnimationFrame(()=>focusTarget(initialTarget));
  else focusTarget(initialTarget);
 }else render();
})();
