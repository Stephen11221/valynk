<dialog id="referralRegistration" aria-labelledby="referralRegistrationTitle">
  <div class="pg06-modal-frame">
    <div class="pg06-modal-header"><button type="button" id="referralBack" class="pg06-back">← Back to Referrals</button><button type="button" class="close" id="referralClose" aria-label="Close referral registration">×</button></div>
    <div class="pg06-modal-body">
      <section id="referralFormView">
        <h2 id="referralRegistrationTitle" tabindex="-1">Become a Referral Partner</h2>
        <p>Choose your intended referral category and start your registration. No child enrolment is required.</p>
        <p class="pg06-preview-note">Registration preview only. Use sample details; nothing is sent, stored or activated in this standalone file.</p>
        <form id="referralForm" class="pg06-form">
          <label>Partner type<select name="partnerType" id="referralPartnerType" required><option value="">Select partner type</option><option value="individual">Individual / professional</option><option value="organisation">School / organisation authorised representative</option></select></label>
          <label>Full name<input name="fullName" autocomplete="name" required maxlength="100" type="text"></label>
          
          <label>Email address<input type="email" name="email" autocomplete="email" required maxlength="160"></label>
          <label>Contact number<input type="tel" name="contactNumber" autocomplete="tel" inputmode="tel" maxlength="30" placeholder="e.g. +254 7XX XXX XXX" required></label>
          <label>School / Organisation affiliation (optional)<select name="affiliationType" id="referralAffiliationType"><option value="">None / not applicable</option><option value="school">School</option><option value="organisation">Organisation</option></select></label>
          <label id="referralAffiliationField" hidden><span id="referralAffiliationLabel">Affiliation name</span><input name="affiliationName" autocomplete="organization" id="referralAffiliationName" maxlength="160" type="text" disabled></label>
          <label>Professional background (optional)<input name="profession" maxlength="150" type="text" placeholder="e.g. education, community outreach"></label>
          <label>Intended referral category<select name="band" id="referralBand" required><option value="">Choose your intended volume</option><option value="individual">Individual — 1–10</option><option value="small">Small Group — 11–30</option><option value="medium">Medium Group — 31–50</option><option value="large">Large Group — 51–100</option><option value="mass">Institutional / Mass Referral — 101+</option></select></label>
          <p class="pg06-band-feedback" id="referralBandFeedback" aria-live="polite">Select an intended volume. Actual commissions depend on qualifying payments and approved terms.</p>
          <label>Intended audience<select name="audience" required><option value="">Select audience</option><option>Parents and families</option><option>Schools and educators</option><option>Community networks</option><option>Professionals and adults</option><option>Organisations</option><option>Mixed audience</option></select></label>
          <label>Program of interest<select name="interest" required><option value="">Select program</option><option value="child">Child Development (flagship)</option><option value="complementary">Complimentary Child Development</option><option value="parent">Parent &amp; Adult Support</option><option value="schools">Schools</option><option value="organisations">Organisations</option><option value="multiple">Multiple eligible programs</option></select></label>
          <details class="pg06-terms"><summary>Referral participation conditions (preview)</summary><ul><li>Eligible verified adults or authorised institutional representatives may participate voluntarily.</li><li>Only approved programs and valid attributed paid enrolments qualify.</li><li>Commission rates, qualifying periods, margins, refund adjustments, cash withdrawals and fee redemption depend on final VALYNK terms.</li><li>Do not misrepresent programs, guarantee income, or collect private learner information on behalf of VALYNK.</li><li>Accept the final version of VALYNK terms at production account activation; these preview conditions are not binding terms.</li></ul></details>
          <label class="pg06-check"><input type="checkbox" name="eligibility" required> <span>I am an adult or authorised adult representative.</span></label>
          <label class="pg06-check"><input type="checkbox" name="terms" required> <span>I have reviewed the preview conditions and understand that final terms must be accepted.</span></label>
          <button type="submit" class="button btn-yellow">Continue to Registration <span aria-hidden="true">→</span></button>
        </form>
        <p class="pg06-existing">Already have an account? <a href="/login?entry=referral" data-referral-login>Sign in instead.</a></p>
      </section>
      <section id="referralHandoff" hidden>
        <h2 id="referralHandoffTitle" tabindex="-1">Registration handoff</h2>
        <p id="referralHandoffCopy"></p><p class="pg06-preview-note" id="referralHandoffDestination"></p>
        <p>This standalone preview does not create an account or transfer your details. Production will connect securely to the applicable account journey.</p>
        <div class="pg06-handoff-actions"><a id="referralAccountRoute" class="button btn-yellow" href="/sign-up?entry=referral" data-route>Open Account Page →</a><button type="button" id="referralEdit" class="button btn-teal">Back to registration</button></div>
      </section>
    </div>
  </div>
</dialog>
