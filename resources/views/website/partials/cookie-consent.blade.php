<section class="cookie-consent" data-cookie-consent data-endpoint="{{ route('website.cookie-consents.store') }}" hidden aria-labelledby="cookieConsentTitle">
  <div class="cookie-consent-card">
    <div class="cookie-consent-copy">
      <span class="cookie-consent-icon"><i class="bi bi-shield-check" aria-hidden="true"></i></span>
      <div>
        <p class="cookie-consent-eyebrow">YOUR PRIVACY, YOUR CHOICE</p>
        <h2 id="cookieConsentTitle">Choose your cookie settings</h2>
        <p>We use essential storage to run this website and remember your choice. Optional preferences, analytics and marketing storage are off unless you enable them. Your choice is saved with a random visitor ID, time, page and browser details so the team can review consent in the CRM. We do not collect your name or IP address for this log.</p>
        <a href="{{ route('website.privacy') }}">Read our Privacy Policy</a>
      </div>
    </div>

    <div class="cookie-consent-categories" data-cookie-categories hidden>
      <label><input type="checkbox" checked disabled> <span><strong>Essential</strong><small>Required for core website and security functions.</small></span></label>
      <label><input type="checkbox" data-cookie-category="preferences"> <span><strong>Preferences</strong><small>Remember optional settings you choose.</small></span></label>
      <label><input type="checkbox" data-cookie-category="analytics"> <span><strong>Analytics</strong><small>Understand how the website is used.</small></span></label>
      <label><input type="checkbox" data-cookie-category="marketing"> <span><strong>Marketing</strong><small>Support relevant promotions.</small></span></label>
      <p class="cookie-consent-note">Optional analytics and marketing tools are not currently enabled on this website. Changing these choices records your preference for future use.</p>
    </div>

    <p class="cookie-consent-error" data-cookie-error role="alert" hidden></p>
    <div class="cookie-consent-actions">
      <button type="button" class="cookie-button cookie-button-secondary" data-cookie-reject>Essential only</button>
      <button type="button" class="cookie-button cookie-button-manage" data-cookie-manage aria-expanded="false">Customize</button>
      <button type="button" class="cookie-button cookie-button-primary" data-cookie-accept>Accept all</button>
      <button type="button" class="cookie-button cookie-button-primary" data-cookie-save hidden>Save choices</button>
    </div>
  </div>
</section>
