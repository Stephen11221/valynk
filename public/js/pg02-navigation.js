/* PG-02 public gateway: fixed page-active nav, local card anchors, and offline-only route notice.
   No account details, authentication or payment data are collected here. */
"use strict";
const sitePages=Object.freeze([
["Home","/","homepage"],
["About","/about","about valynk"],
["How It Works","/how-it-works","getting started matching"],
["Child Development","/#journeys","flagship children mindset behaviour performance assessment"],
["Complimentary Child Development","#top","complementary complimentary child support programs"],
["Parent & Adult Support","/parent-adult-support","parent development parenting adult"],
["VALYNK Masterclasses","/parent-adult-support#masterclasses","parenting classes group masterclass"],
["Private Parenting Support","/parent-adult-support#private-parenting","personalised individual parenting"],
["Schools","/schools","school education institution"],
["Organisations","/organisations","sponsor organisations institutions"],
["Service Providers","/service-providers","professionals service providers"],
["Pricing","/pricing","prices subscriptions fees"],
["Contact","/contact","support contact"],
["Sign In","/account?mode=login","login account"],
["Get Started","/account?mode=register","register signup account"],
["Academic, Learning & Excellence","#academic-learning","academic learning study tuition grades schoolwork"],
["Career Discovery, Education & Future Direction","#career-discovery","career education guidance"],
["Talent & Ability Development","#talent-development","talent skills ability"],
["Leadership & Life Capabilities","#leadership-life-capabilities","leadership life skills communication responsibility"],
["Digital & Future Skills","#digital-future-skills","digital future technology screens coding creativity"],
["Assessments, Therapy & Specialised Support","#specialised-support","therapy assessment special needs professional"]
]);
function filterPages(query){const q=String(query).trim().toLowerCase();return q?sitePages.filter(page=>[page[0],page[2]].join(" ").toLowerCase().includes(q)):sitePages}
function routeText(path){const row=sitePages.find(item=>item[1]===path);return row?row[0]:"Explore VALYNK"}
function offlineNavigation(protocol,path){return protocol==="file:"&&path.startsWith("/")}
(()=>{
const $=id=>document.getElementById(id),menu=$("mobileMenu"),menuButton=$("menuButton"),searchDialog=$("searchDialog"),routeDialog=$("routeDialog"),searchInput=$("searchInput");
const header=document.querySelector("header");
function setHeaderOffset(){document.documentElement.style.setProperty("--header-height",Math.ceil(header.getBoundingClientRect().height)+"px")}
setHeaderOffset(); if(typeof ResizeObserver==="function")new ResizeObserver(setHeaderOffset).observe(header);
window.addEventListener("resize",setHeaderOffset);
function setMenu(open){menu.hidden=!open;menuButton.setAttribute("aria-expanded",String(open));menuButton.textContent=open?"× Close":"☰ Menu"}
menuButton.addEventListener("click",()=>setMenu(menu.hidden));
menu.addEventListener("click",e=>{if(e.target.closest("a"))setMenu(false)});
document.addEventListener("keydown",e=>{if(e.key==="Escape"&&!menu.hidden){setMenu(false);menuButton.focus()}});
window.matchMedia("(min-width:871px)").addEventListener("change",e=>{if(e.matches)setMenu(false)});
function renderSearch(){
 const container=$("searchResults");container.replaceChildren();
 const items=filterPages(searchInput.value);
 if(!items.length){const p=document.createElement("p");p.textContent="No matching pages or programs.";container.appendChild(p);return}
 for(const item of items){
  const a=document.createElement("a");a.textContent=item[0];a.setAttribute("href",item[1]);
  if(item[1].startsWith("/"))a.setAttribute("data-route","");container.appendChild(a)
 }
}
$("searchButton").addEventListener("click",()=>{setMenu(false);searchInput.value="";renderSearch();searchDialog.showModal();searchInput.focus()});
searchInput.addEventListener("input",renderSearch);
$("closeSearch").addEventListener("click",()=>searchDialog.close());
$("closeRoute").addEventListener("click",()=>routeDialog.close());
$("stayButton").addEventListener("click",()=>routeDialog.close());
document.addEventListener("click",e=>{
 const link=e.target.closest&&e.target.closest("a");if(!link)return;
 if(e.defaultPrevented||e.button!==0||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;
 const href=link.getAttribute("href")||"";
 if(searchDialog.open&&searchDialog.contains(link))searchDialog.close();
 if(href.startsWith("#")){
  const target=$(href.slice(1));
  if(target&&typeof target.focus==="function")target.focus({preventScroll:true});
  return;
 }
 if(!link.hasAttribute("data-route")||!offlineNavigation(window.location.protocol,href))return;
 e.preventDefault();$("routeTitle").textContent=routeText(href);
 $("routeMessage").textContent="This is the standalone Complimentary Child Development page. The selected destination is maintained separately and will open when the public website routes are connected.";
 if(!routeDialog.open)routeDialog.showModal();
});
})();
