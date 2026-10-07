document.addEventListener('DOMContentLoaded', function () {
  const modalElement = document.getElementById('websiteLeadModal');
  const form = document.getElementById('websiteLeadForm');
  if (!modalElement || !form || typeof bootstrap === 'undefined') return;

  const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
  const carName = modalElement.querySelector('.js-website-lead-car');
  const vehicleId = document.getElementById('websiteLeadVehicleId');
  const phoneInput = document.getElementById('websiteLeadPhone');
  const error = document.getElementById('websiteLeadError');
  const submitButton = form.querySelector('[type="submit"]');
  const defaultButtonText = submitButton.innerHTML;

  modalElement.addEventListener('shown.bs.modal', function () {
    phoneInput.focus();
  });

  document.querySelectorAll('.js-book-vehicle').forEach(function (button) {
    button.addEventListener('click', function () {
      carName.textContent = button.dataset.vehicleName || 'your selected car';
      vehicleId.value = button.dataset.vehicleId;
      phoneInput.value = '';
      error.textContent = '';
      modal.show();
    });
  });

  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    error.textContent = '';
    if (!form.reportValidity()) return;

    const whatsappTab = window.open('about:blank', '_blank');
    if (whatsappTab) whatsappTab.opener = null;
    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Saving enquiry…';

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
          phone: phoneInput.value.trim(),
          vehicle_id: vehicleId.value,
          page_path: window.location.pathname
        })
      });
      const result = await response.json();

      if (!response.ok) {
        const messages = result.errors ? Object.values(result.errors).flat() : [];
        throw new Error(messages[0] || result.message || 'We could not save your enquiry. Please try again.');
      }

      modal.hide();
      if (whatsappTab) {
        whatsappTab.location.href = result.whatsapp_url;
      } else {
        window.location.assign(result.whatsapp_url);
      }
    } catch (requestError) {
      if (whatsappTab) whatsappTab.close();
      error.textContent = requestError.message || 'We could not save your enquiry. Please try again.';
    } finally {
      submitButton.disabled = false;
      submitButton.innerHTML = defaultButtonText;
    }
  });
});
