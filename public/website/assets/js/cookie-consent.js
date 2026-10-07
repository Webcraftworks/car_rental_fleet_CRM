(() => {
  const banner = document.querySelector("[data-cookie-consent]");
  if (!banner) return;

  const storageKey = "smart-car-rental-cookie-consent-v1";
  const visitorKey = "smart-car-rental-visitor-id";
  const categories = ["preferences", "analytics", "marketing"];
  const categoryPanel = banner.querySelector("[data-cookie-categories]");
  const errorMessage = banner.querySelector("[data-cookie-error]");
  const manageButton = banner.querySelector("[data-cookie-manage]");
  const acceptButton = banner.querySelector("[data-cookie-accept]");
  const rejectButton = banner.querySelector("[data-cookie-reject]");
  const saveButton = banner.querySelector("[data-cookie-save]");
  const categoryInputs = Object.fromEntries(
    categories.map((category) => [
      category,
      banner.querySelector(`[data-cookie-category="${category}"]`),
    ]),
  );

  function newVisitorId() {
    if (crypto.randomUUID) return crypto.randomUUID();

    const bytes = crypto.getRandomValues(new Uint8Array(16));
    bytes[6] = (bytes[6] & 0x0f) | 0x40;
    bytes[8] = (bytes[8] & 0x3f) | 0x80;
    const hex = Array.from(bytes, (byte) => byte.toString(16).padStart(2, "0")).join("");
    return `${hex.slice(0, 8)}-${hex.slice(8, 12)}-${hex.slice(12, 16)}-${hex.slice(16, 20)}-${hex.slice(20)}`;
  }

  function getVisitorId() {
    let visitorId = localStorage.getItem(visitorKey);
    if (!visitorId) {
      visitorId = newVisitorId();
      localStorage.setItem(visitorKey, visitorId);
    }
    return visitorId;
  }

  function showBanner(editing = false) {
    errorMessage.hidden = true;
    if (editing) {
      const previous = JSON.parse(localStorage.getItem(storageKey) || "null");
      categories.forEach((category) => {
        categoryInputs[category].checked = previous?.[category] === true;
      });
    }
    banner.hidden = false;
    categoryPanel.hidden = !editing;
    manageButton.setAttribute("aria-expanded", String(editing));
    manageButton.textContent = editing ? "Hide options" : "Customize";
    acceptButton.hidden = editing;
    rejectButton.hidden = editing;
    saveButton.hidden = !editing;
  }

  async function submitChoice(decision, choices) {
    const buttons = banner.querySelectorAll("button");
    buttons.forEach((button) => { button.disabled = true; });
    errorMessage.hidden = true;

    try {
      const response = await fetch(banner.dataset.endpoint, {
        method: "POST",
        headers: {
          "Accept": "application/json",
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
          "X-Requested-With": "XMLHttpRequest",
        },
        body: JSON.stringify({
          visitor_id: getVisitorId(),
          decision,
          essential: true,
          ...choices,
          page_path: window.location.pathname,
        }),
      });
      const result = await response.json();
      if (!response.ok || result.success !== true) {
        throw new Error(result.message || "We could not save your cookie choice. Please try again.");
      }

      localStorage.setItem(storageKey, JSON.stringify({
        decision,
        ...choices,
        saved_at: new Date().toISOString(),
      }));
      banner.hidden = true;
      document.querySelectorAll(".js-cookie-settings").forEach((link) => {
        link.setAttribute("aria-label", "Cookie settings");
      });
    } catch (error) {
      console.error("Cookie consent could not be recorded.", error);
      errorMessage.textContent = "Your choice could not be saved right now. Please try again.";
      errorMessage.hidden = false;
    } finally {
      buttons.forEach((button) => { button.disabled = false; });
    }
  }

  if (!localStorage.getItem(storageKey)) showBanner();

  acceptButton.addEventListener("click", () => {
    const choices = Object.fromEntries(categories.map((category) => [category, true]));
    submitChoice("accepted_all", choices);
  });

  rejectButton.addEventListener("click", () => {
    const choices = Object.fromEntries(categories.map((category) => [category, false]));
    submitChoice("rejected_optional", choices);
  });

  manageButton.addEventListener("click", () => {
    const isExpanded = manageButton.getAttribute("aria-expanded") === "true";
    categoryPanel.hidden = isExpanded;
    manageButton.setAttribute("aria-expanded", String(!isExpanded));
    manageButton.textContent = isExpanded ? "Customize" : "Hide options";
    acceptButton.hidden = !isExpanded;
    rejectButton.hidden = !isExpanded;
    saveButton.hidden = isExpanded;
  });

  saveButton.addEventListener("click", () => {
    const choices = Object.fromEntries(categories.map((category) => [
      category,
      categoryInputs[category].checked,
    ]));
    submitChoice("customized", choices);
  });

  document.addEventListener("click", (event) => {
    const settingsLink = event.target.closest(".js-cookie-settings");
    if (!settingsLink) return;
    event.preventDefault();
    showBanner(true);
  });
})();
