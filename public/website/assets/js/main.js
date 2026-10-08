
// Smart Car Rental WhatsApp lead routing.
// All WhatsApp enquiries include a clear website source tag.
function smartWhatsApp(message) {
  const number = document.body.dataset.whatsappNumber;
  if (!number) {
    console.error("Website WhatsApp number is not configured.");
    return;
  }

  const url = "https://wa.me/" + number + "?text=" + encodeURIComponent(message);
  window.open(url, "_blank", "noopener,noreferrer");
}

function websiteSourceMessage(type, car = "") {
  if (type === "price") {
    return `Hi, I found your website and would like to enquire about ${car}. Please share its availability, rental rate, and booking details. Thank you.`;
  }

  if (type === "book") {
    return `Hi, I found your website and would like to book a self-drive car. Please share available cars, rental rates, and booking details. My travel dates are: ___. Thank you.`;
  }

  return `Hi, I found your website and would like to enquire about a self-drive car rental. Please share available cars, rental rates, and booking details. My travel dates are: ___. Thank you.`;
}

document.addEventListener("click", (event) => {
  const priceButton = event.target.closest(".btn-check-price");
  if (priceButton) {
    event.preventDefault();
    const car = priceButton.dataset.car || "a car";
    smartWhatsApp(websiteSourceMessage("price", car));
    return;
  }

  if (event.target.closest(".js-book-whatsapp")) {
    event.preventDefault();
    smartWhatsApp(websiteSourceMessage("book"));
    return;
  }

  if (event.target.closest(".js-whatsapp-general")) {
    event.preventDefault();
    smartWhatsApp(websiteSourceMessage("general"));
  }
});

document.addEventListener("DOMContentLoaded", () => {
  if (window.AOS) {
    AOS.init({ duration: 750, easing: "ease-out-cubic", once: true, offset: 70 });
  }

  const header = document.getElementById("siteHeader");
  const top = document.getElementById("backToTop");

  const onScroll = () => {
    header.classList.toggle("scrolled", window.scrollY > 20);
    top.classList.toggle("show", window.scrollY > 450);
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  top.addEventListener("click", () => window.scrollTo({top:0, behavior:"smooth"}));

  // Counter animation when stats enter viewport.
  const counters = document.querySelectorAll(".counter");
  const counterObserver = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const target = Number(el.dataset.target || 0);
      const duration = 1300;
      const start = performance.now();
      const tick = now => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(target * eased).toLocaleString("en-IN");
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
      obs.unobserve(el);
    });
  }, {threshold:.35});
  counters.forEach(c => counterObserver.observe(c));

  // Small magnetic hover effect for desktop.
  document.querySelectorAll(".magnetic").forEach(btn => {
    btn.addEventListener("mousemove", e => {
      if (window.innerWidth < 992) return;
      const r = btn.getBoundingClientRect();
      const x = (e.clientX - r.left - r.width/2) * .08;
      const y = (e.clientY - r.top - r.height/2) * .08;
      btn.style.transform = `translate(${x}px,${y}px)`;
    });
    btn.addEventListener("mouseleave", () => btn.style.transform = "");
  });

  // Card tilt + hover motion.
  document.querySelectorAll(".car-card, .review-card").forEach(card => {
    card.addEventListener("mousemove", e => {
      if (window.innerWidth < 992) return;
      const r = card.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - .5;
      const y = (e.clientY - r.top) / r.height - .5;
      card.style.transform = `perspective(700px) rotateX(${(-y*3).toFixed(2)}deg) rotateY(${(x*4).toFixed(2)}deg) translateY(-6px)`;
    });
    card.addEventListener("mouseleave", () => card.style.transform = "");
  });

  // Review arrow controls.
  const carousel = document.getElementById("testimonialCarousel");
  const bsCarousel = carousel ? bootstrap.Carousel.getOrCreateInstance(carousel) : null;
  document.querySelector(".review-prev")?.addEventListener("click", () => bsCarousel?.prev());
  document.querySelector(".review-next")?.addEventListener("click", () => bsCarousel?.next());

  // Close mobile nav after clicking a section.
  document.querySelectorAll("#mainNav .nav-link").forEach(link => {
    link.addEventListener("click", () => {
      const nav = document.getElementById("mainNav");
      if (nav.classList.contains("show")) bootstrap.Collapse.getOrCreateInstance(nav).hide();
    });
  });

  // Active menu on scroll.
  const sections = [...document.querySelectorAll("main section[id]")];
  const navLinks = [...document.querySelectorAll(".nav-link")];
  const spy = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      navLinks.forEach(a => {
        const link = new URL(a.href, window.location.href);
        a.classList.toggle("active", link.pathname === window.location.pathname && link.hash === "#" + entry.target.id);
      });
    });
  }, {rootMargin:"-35% 0px -55% 0px"});
  sections.forEach(s => spy.observe(s));

  // Gentle hero parallax on desktop.
  const hero = document.querySelector(".hero-banner");
  window.addEventListener("scroll", () => {
    if (window.innerWidth < 768 || !hero) return;
    const y = Math.min(window.scrollY * .08, 28);
    hero.style.transform = `translateY(${y}px) scale(1.03)`;
  }, {passive:true});
});
