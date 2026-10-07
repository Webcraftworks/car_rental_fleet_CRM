<div class="modal fade website-lead-modal" id="websiteLeadModal" tabindex="-1" aria-labelledby="websiteLeadModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div class="d-flex align-items-center gap-3">
          <span class="website-lead-modal-icon"><i class="bi bi-whatsapp"></i></span>
          <div>
            <h2 class="modal-title" id="websiteLeadModalTitle">One quick step</h2>
            <p class="mb-0">We’ll open WhatsApp with your car enquiry.</p>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="websiteLeadForm" action="{{ route('website.leads.store') }}" method="post">
        <div class="modal-body">
          <div class="website-lead-car">
            <i class="bi bi-car-front-fill"></i>
            <span>Enquiring about <strong class="js-website-lead-car">your selected car</strong></span>
          </div>
          <label class="form-label" for="websiteLeadPhone">Your phone number</label>
          <input
            class="form-control"
            id="websiteLeadPhone"
            name="phone"
            type="tel"
            inputmode="tel"
            autocomplete="tel"
            placeholder="+91 98765 43210"
            maxlength="30"
            required
            aria-describedby="websiteLeadPhoneHelp websiteLeadError"
          >
          <div class="website-lead-help" id="websiteLeadPhoneHelp">We’ll save your number with this car enquiry so our team can follow up. Indian 10-digit numbers can be entered with or without +91.</div>
          <div class="website-lead-error" id="websiteLeadError" role="alert" aria-live="polite"></div>
          <input type="hidden" name="vehicle_id" id="websiteLeadVehicleId">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn website-lead-cancel" data-bs-dismiss="modal">Not now</button>
          <button type="submit" class="btn website-lead-submit"><i class="bi bi-whatsapp me-2"></i>Continue to WhatsApp</button>
          <p class="website-lead-consent">By continuing, you agree we may contact you about this car enquiry.</p>
        </div>
      </form>
    </div>
  </div>
</div>
