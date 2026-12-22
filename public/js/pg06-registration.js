/* PG-06 referral registration preview. No collection, network, account, payout or storage side effects. */
(()=>{
"use strict";
const $=id=>document.getElementById(id), contract=JSON.parse($("pg06-contract").textContent);
const dlg=$("referralRegistration"),form=$("referralForm"),view=$("referralFormView"),handoff=$("referralHandoff"),band=$("referralBand"),affiliation=$("referralAffiliationType"),affiliationName=$("referralAffiliationName"),affiliationField=$("referralAffiliationField"),affiliationLabel=$("referralAffiliationLabel"),feedback=$("referralBandFeedback");
let opener=null;
const findBand=id=>contract.bands.find(x=>x.id===id)||null;
let lastAffiliation="";
function syncAffiliation(){
 const selected=affiliation.value;
 const active=selected==="school"||selected==="organisation";
 if(selected!==lastAffiliation||!active)affiliationName.value="";
 affiliationField.hidden=!active;affiliationName.disabled=!active;affiliationName.required=active;
 affiliationLabel.textContent=selected==="school"?"School name":selected==="organisation"?"Organisation name":"Affiliation name";
 lastAffiliation=active?selected:"";
}
function updateBand(){
 const b=findBand(band.value);
 feedback.textContent=b ? b.label+" — "+b.min+(b.max===null?"+":"–"+b.max)+" intended referrals; proposed incremental rate "+(b.rateBps/100)+"% for this band, subject to approved terms. Actual rewards depend on eligible paid enrolments, not the selected category." : "Select an intended volume. Actual commissions depend on qualifying payments and approved terms.";
}
function showForm(){
 view.hidden=false;handoff.hidden=true;
 $("referralBack").textContent="← Back to Referrals";
 $("referralRegistrationTitle").focus();
}
function open(id="",trigger=null){
 if(id&&!findBand(id))return false;
 if(dlg.open)return false;
 opener=trigger||document.activeElement;form.reset();band.value=id;syncAffiliation();updateBand();dlg.showModal();
 document.documentElement.classList.add("referral-modal-open");showForm();return true;
}
function showHandoff(kind){
 const route=kind==="login"?contract.existingAccountEntry:contract.standaloneReferralRegistration;
 const b=findBand(band.value);
 $("referralHandoffTitle").textContent=kind==="login"?"Sign-in handoff":"Registration handoff";
 $("referralHandoffCopy").textContent=kind==="login"?"Use your existing account and opt in to Referrals & Earnings once eligible.": "Your intended referral category: "+(b?b.label:"Not selected")+". The account stage will verify eligibility and present the final applicable terms.";
 $("referralHandoffDestination").textContent="Destination: "+route;
 $("referralAccountRoute").setAttribute("href",route);
 view.hidden=true;handoff.hidden=false;
 $("referralBack").textContent="← Back to registration";
 $("referralHandoffTitle").focus();
}
document.addEventListener("click",e=>{
 const trigger=e.target.closest?.("[data-referral-join],[data-band]");
 if(!trigger||e.button!==0||e.ctrlKey||e.metaKey||e.altKey||e.shiftKey||e.defaultPrevented)return;
 e.preventDefault();e.stopPropagation();
 open(trigger.getAttribute("data-band")||"",trigger);
});
affiliation.addEventListener("change",syncAffiliation);
band.addEventListener("change",updateBand);
form.addEventListener("submit",e=>{
 e.preventDefault();
 if(!form.checkValidity()||!findBand(band.value))return;
 showHandoff("signup");
});
document.querySelector("[data-referral-login]").addEventListener("click",e=>{if(e.button!==0||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey)return;e.preventDefault();showHandoff("login")});
$("referralEdit").addEventListener("click",showForm);
$("referralBack").addEventListener("click",()=>handoff.hidden?dlg.close():showForm());
$("referralClose").addEventListener("click",()=>dlg.close());
$("referralAccountRoute").addEventListener("click",()=>{if(dlg.open)dlg.close()});
dlg.addEventListener("cancel",e=>{e.preventDefault();dlg.close()});
dlg.addEventListener("click",e=>{if(e.target!==dlg)return;const r=dlg.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)dlg.close()});
dlg.addEventListener("close",()=>{
 document.documentElement.classList.remove("referral-modal-open");form.reset();syncAffiliation();updateBand();view.hidden=false;handoff.hidden=true;
 if(opener?.isConnected)opener.focus();opener=null;
});
window.ValynkReferralPreview=Object.freeze({open,findBand,routeFor:kind=>kind==="login"?contract.existingAccountEntry:kind==="signup"?contract.standaloneReferralRegistration:null});
})();
