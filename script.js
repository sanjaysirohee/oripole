document.addEventListener("DOMContentLoaded", () => {
  /* 1. Mobile Navigation Toggle */
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const navLinks = document.getElementById("navLinks");

  if (mobileMenuBtn && navLinks) {
    mobileMenuBtn.addEventListener("click", () => {
      navLinks.classList.toggle("active");
    });
  }

  /* 1b. Desktop Hover Dropdown + Direct Page Click (Clean URLs Support) */
  document.querySelectorAll(".op-header .nav-item.dropdown, .navbar .nav-item.dropdown").forEach((item) => {
    const toggleLink = item.querySelector(".nav-link.dropdown-toggle");
    const targetUrl = toggleLink?.getAttribute("data-page-href") || toggleLink?.getAttribute("href");

    item.addEventListener("mouseenter", () => {
      if (window.innerWidth >= 992 && toggleLink && typeof bootstrap !== "undefined") {
        bootstrap.Dropdown.getOrCreateInstance(toggleLink).show();
      }
    });

    item.addEventListener("mouseleave", () => {
      if (window.innerWidth >= 992 && toggleLink && typeof bootstrap !== "undefined") {
        bootstrap.Dropdown.getOrCreateInstance(toggleLink).hide();
      }
    });

    toggleLink?.addEventListener("click", (e) => {
      if (!targetUrl || targetUrl === "#") return;

      const cleanPath = window.location.pathname.replace(/\/+$/, "");
      const rawSlug = cleanPath.split("/").pop() || "";
      const currentSlug = rawSlug.replace(/\.html$/i, "");
      const targetBase = targetUrl.split("#")[0].replace(/\.html$/i, "");

      if (targetBase === "./" || targetBase === "" || targetBase === "index") {
        if (currentSlug === "" || currentSlug === "vatech-nextjs.vercel.app" || currentSlug === "index") {
          return;
        }
        e.preventDefault();
        window.location.href = "./";
        return;
      }

      const targetSlug = targetBase.replace(/^\.?\//, "");
      if (targetSlug && currentSlug !== targetSlug) {
        e.preventDefault();
        window.location.href = targetUrl;
      }
    });
  });

  /* 1c. Redirect "Our Team" / #team-section links to clean /our-team route */
  document.addEventListener("click", (e) => {
    const link = e.target.closest("a[href]");
    if (!link) return;

    const rawHref = (link.getAttribute("href") || "").trim();
    const labelText = (link.textContent || "").trim().toLowerCase();

    if (rawHref.endsWith("#team-section") || (labelText === "our team" && rawHref.includes("about"))) {
      e.preventDefault();
      window.location.href = "our-team";
    }
  });

  /* 2. Pricing Monthly / Yearly Switcher */
  const billingBtns = document.querySelectorAll(".toggle-btn");
  const priceAmounts = document.querySelectorAll(".price-amount");
  const pricePeriods = document.querySelectorAll(".price-period");

  billingBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      billingBtns.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      const cycle = btn.dataset.billing; // "monthly" or "yearly"
      priceAmounts.forEach((el) => {
        if (el.dataset[cycle] !== undefined) {
          el.textContent = el.dataset[cycle];
        }
      });
      pricePeriods.forEach((el) => {
        el.textContent = cycle === "yearly" ? "/month (billed yearly)" : "/month";
      });
    });
  });

  /* 3. Testimonials Slider (Oripole Clients) */
  const testimonials = [
    {
      name: "Jerome Bell",
      role: "Digital Transformation Lead • 4.9 / 5.0",
      img: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80",
      quote:
        "Oripole delivered a responsive web platform and clean data pipelines that improved reporting speed across departments."
    },
    {
      name: "Kristin Watson",
      role: "Founder & Managing Partner • 5.0 / 5.0",
      img: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=500&q=80",
      quote:
        "Practical architecture, clear milestones, and dependable post-launch support made scaling our operations straightforward."
    },
    {
      name: "Cameron Williamson",
      role: "Product & Operations Lead • 5.0 / 5.0",
      img: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80",
      quote:
        "Oripole helped us automate repetitive workflows, lead follow-ups, and data reporting so our team could focus on high-value growth."
    },
    {
      name: "Leslie Alexander",
      role: "Growth & Systems Director • 5.0 / 5.0",
      img: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80",
      quote:
        "From custom web and CRM integration to AI-assisted support, their execution was clear, reliable, and aligned with our business goals."
    },
    {
      name: "Devon Lane",
      role: "Engineering & Delivery Lead • 4.9 / 5.0",
      img: "https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=500&q=80",
      quote:
        "Smooth rollout, responsive support, and practical automation systems that kept our daily operations fast and dependable."
    },
    {
      name: "Courtney Henry",
      role: "Revenue Operations Manager • 5.0 / 5.0",
      img: "https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=500&q=80",
      quote:
        "Their workflow automation connected our inquiry forms, CRM stages, and team alerts without manual bottlenecks."
    }
  ];

  const tImg = document.getElementById("testimonialImg");
  const tQuote = document.getElementById("testimonialQuote");
  const tName = document.getElementById("testimonialName");
  const tRole = document.getElementById("testimonialRole");
  const tDots = document.getElementById("testimonialDots");

  function renderTestimonial(index) {
    const item = testimonials[index];
    if (!item || !tImg) return;
    tImg.src = item.img;
    if (tQuote) tQuote.textContent = item.quote;
    if (tName) tName.textContent = item.name;
    if (tRole) tRole.textContent = item.role;

    document.querySelectorAll(".dot-btn").forEach((dot, idx) => {
      dot.classList.toggle("active", idx === index);
    });
  }

  if (tDots) {
    tDots.innerHTML = "";
    testimonials.forEach((_, idx) => {
      const dot = document.createElement("button");
      dot.type = "button";
      dot.className = "dot-btn" + (idx === 0 ? " active" : "");
      dot.setAttribute("aria-label", `Testimonial ${idx + 1}`);
      dot.addEventListener("click", () => renderTestimonial(idx));
      tDots.appendChild(dot);
    });
  }

  /* 4. Team Members Carousel (Oripole Core Team) */
  const teamMembers = [
    {
      name: "Aarav Kulkarni",
      role: "AI Automation & Systems Lead",
      img: "https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&q=80"
    },
    {
      name: "Neha Sharma",
      role: "Full-Stack & Software Architect",
      img: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80"
    },
    {
      name: "Rohan Verma",
      role: "Delivery & Client Operations Lead",
      img: "https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80"
    },
    {
      name: "Ananya Nair",
      role: "CRM & Workflow Integration Lead",
      img: "https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=600&q=80"
    }
  ];

  let teamStartIndex = 0;
  const teamGrid = document.getElementById("teamGrid");
  const teamPrevBtn = document.getElementById("teamPrevBtn");
  const teamNextBtn = document.getElementById("teamNextBtn");

  function renderTeam() {
    if (!teamGrid) return;
    teamGrid.innerHTML = "";
    for (let i = 0; i < 3; i++) {
      const member = teamMembers[(teamStartIndex + i) % teamMembers.length];
      const card = document.createElement("div");
      card.className = "team-card-wrap";
      card.innerHTML = `
        <div class="social-rail">
          <a href="our-team" aria-label="Share">🔗</a>
          <a href="our-team" aria-label="Facebook">f</a>
          <a href="our-team" aria-label="Twitter">𝕏</a>
          <a href="our-team" aria-label="Pinterest">𝒫</a>
        </div>
        <div class="team-photo-box">
          <img src="${member.img}" alt="${member.name}" />
          <div class="team-info-overlay">
            <strong>${member.name}</strong>
            <span>${member.role}</span>
          </div>
        </div>
      `;
      teamGrid.appendChild(card);
    }
  }

  renderTeam();

  if (teamPrevBtn && teamNextBtn) {
    teamPrevBtn.addEventListener("click", () => {
      teamStartIndex = (teamStartIndex - 1 + teamMembers.length) % teamMembers.length;
      renderTeam();
    });
    teamNextBtn.addEventListener("click", () => {
      teamStartIndex = (teamStartIndex + 1) % teamMembers.length;
      renderTeam();
    });
  }

  /* 5. Search & Video Modals */
  const searchModal = document.getElementById("searchModal");
  const videoModal = document.getElementById("videoModal");
  const searchOpenBtn = document.getElementById("searchOpenBtn");
  const openVideoBtn = document.getElementById("openVideoBtn");
  const openVideoBannerBtn = document.getElementById("openVideoBannerBtn");
  const searchInput = document.getElementById("searchInput");
  const searchResults = document.getElementById("searchResults");

  const searchableItems = [
    { label: "Our Services — What We Do & How We Work", href: "services#core-services" },
    { label: "About Oripole — Consulting Approach", href: "about#about-oripole" },
    { label: "Our Team — Leadership & Specialists", href: "our-team" },
    { label: "What We Do — Smart AI & Software Solutions", href: "#process" },
    { label: "Our Projects — Selected Work & Track Record", href: "projects#projects-showcase" },
    { label: "Flexible Plans (Starter, Growth, Enterprise)", href: "#pricing" },
    { label: "Client Reviews & Ratings", href: "#testimonials" },
    { label: "Core Engineering & Automation Team", href: "our-team" },
    { label: "Blog — Latest AI & Engineering Insights", href: "blog#blog-posts" },
    { label: "Contact Us — Get In Touch & Inquiry", href: "contact#contact-form-section" }
  ];

  function renderSearch(query = "") {
    if (!searchResults) return;
    const q = query.trim().toLowerCase();
    const filtered = searchableItems.filter((item) =>
      item.label.toLowerCase().includes(q)
    );
    searchResults.innerHTML = filtered
      .map((item) => `<li><a href="${item.href}">${item.label}</a></li>`)
      .join("");
  }

  if (searchOpenBtn && searchModal) {
    searchOpenBtn.addEventListener("click", () => {
      searchModal.classList.add("open");
      renderSearch("");
      if (searchInput) searchInput.focus();
    });
  }

  if (searchInput) {
    searchInput.addEventListener("input", (e) => renderSearch(e.target.value));
  }

  if (searchResults && searchModal) {
    searchResults.addEventListener("click", (e) => {
      if (e.target.tagName === "A") {
        searchModal.classList.remove("open");
      }
    });
  }

  [openVideoBtn, openVideoBannerBtn].forEach((btn) => {
    if (btn && videoModal) {
      btn.addEventListener("click", () => videoModal.classList.add("open"));
    }
  });

  document.querySelectorAll("[data-close-modal]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const target = document.getElementById(btn.dataset.closeModal);
      if (target) target.classList.remove("open");
    });
  });

  [searchModal, videoModal].forEach((modal) => {
    if (modal) {
      modal.addEventListener("click", (e) => {
        if (e.target === modal) modal.classList.remove("open");
      });
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      [searchModal, videoModal].forEach((m) => m && m.classList.remove("open"));
    }
  });

  /* 6. Newsletter Form */
  const newsletterForm = document.getElementById("newsletterForm");
  const newsletterEmail = document.getElementById("newsletterEmail");

  if (newsletterForm && newsletterEmail) {
    newsletterForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const email = newsletterEmail.value.trim();
      if (!email) return;
      alert(`Subscribed successfully: ${email}`);
      newsletterForm.reset();
    });
  }

  /* 7. Scroll To Top Button */
  const scrollTopBtn = document.getElementById("scrollTopBtn");
  if (scrollTopBtn) {
    const toggleScrollBtn = () => {
      scrollTopBtn.style.opacity = window.scrollY > 250 ? "1" : "0";
      scrollTopBtn.style.pointerEvents = window.scrollY > 250 ? "auto" : "none";
    };
    toggleScrollBtn();
    window.addEventListener("scroll", toggleScrollBtn, { passive: true });

    scrollTopBtn.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  /* 8. Animated Counter Stats */
  const counters = document.querySelectorAll(".count-up");
  if (counters.length) {
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          const target = Number(el.dataset.target || 0);
          const suffix = el.dataset.suffix || "";
          const duration = 1200;
          const startTime = performance.now();

          function tick(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = `${Math.round(target * eased)}${suffix}`;
            if (progress < 1) requestAnimationFrame(tick);
          }

          requestAnimationFrame(tick);
          obs.unobserve(el);
        });
      },
      { threshold: 0.35 }
    );

    counters.forEach((c) => observer.observe(c));
  }

  /* 9. Scroll Slide Reveal for Sections & Cards */
  const slideTargets = document.querySelectorAll(
    ".feature-card, .about-visual, .about-copy, .step-card, .project-card, .pricing-card, .testimonial-box, .team-card-wrap, .blog-card, .newsletter-card"
  );

  slideTargets.forEach((el, index) => {
    el.classList.add("reveal-item");
    el.style.transitionDelay = `${(index % 3) * 65}ms`;
  });

  function revealInViewport() {
    const viewHeight = window.innerHeight || document.documentElement.clientHeight;
    slideTargets.forEach((el) => {
      if (el.classList.contains("is-visible")) return;
      const rect = el.getBoundingClientRect();
      if (rect.top < viewHeight * 0.92 && rect.bottom > 0) {
        el.classList.add("is-visible");
      }
    });
  }

  if (slideTargets.length) {
    if ("IntersectionObserver" in window) {
      const revealObserver = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              obs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.05, rootMargin: "0px 0px 40px 0px" }
      );

      slideTargets.forEach((el) => revealObserver.observe(el));
    }

    revealInViewport();
    window.addEventListener("scroll", revealInViewport, { passive: true });
    window.addEventListener("resize", revealInViewport, { passive: true });
  }
});