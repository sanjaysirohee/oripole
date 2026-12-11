function initOripoleScripts() {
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
  const overviewVideo = document.getElementById("oripoleOverviewVideo");
  const searchOpenBtn = document.getElementById("searchOpenBtn");
  const openVideoBtn = document.getElementById("openVideoBtn");
  const openVideoBannerBtn = document.getElementById("openVideoBannerBtn");
  const searchInput = document.getElementById("searchInput");
  const searchResults = document.getElementById("searchResults");

  function stopOverviewVideo() {
    if (!overviewVideo) return;
    overviewVideo.pause();
    overviewVideo.currentTime = 0;
  }

  function closeVideoModal() {
    if (videoModal) videoModal.classList.remove("open");
    stopOverviewVideo();
  }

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
      btn.addEventListener("click", () => {
        videoModal.classList.add("open");
        if (overviewVideo) {
          overviewVideo.currentTime = 0;
          overviewVideo.play().catch(() => {});
        }
      });
    }
  });

  document.querySelectorAll("[data-close-modal]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetId = btn.dataset.closeModal;
      if (targetId === "videoModal") {
        closeVideoModal();
        return;
      }
      const target = document.getElementById(targetId);
      if (target) target.classList.remove("open");
    });
  });

  if (searchModal) {
    searchModal.addEventListener("click", (e) => {
      if (e.target === searchModal) searchModal.classList.remove("open");
    });
  }

  if (videoModal) {
    videoModal.addEventListener("click", (e) => {
      if (e.target === videoModal) closeVideoModal();
    });
  }

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      if (searchModal) searchModal.classList.remove("open");
      closeVideoModal();
      const qBackdrop = document.getElementById("opGlobalQuoteBackdrop");
      if (qBackdrop) qBackdrop.classList.remove("is-open");
    }
  });

  /* 6. Newsletter Form (Home + Blog Digest) */
  const newsletterCandidates = new Set();
  const mainNewsletterForm = document.getElementById("newsletterForm");
  if (mainNewsletterForm) newsletterCandidates.add(mainNewsletterForm);

  document.querySelectorAll("form").forEach((form) => {
    if (form.id === "opQForm" || form.closest("#opGlobalQuoteBackdrop")) return;
    const emailField = form.querySelector("input[type='email']");
    const submitEl = form.querySelector("button[type='submit'], input[type='submit']");
    const btnLabel = (submitEl?.textContent || submitEl?.value || "").trim().toLowerCase();
    const fieldCount = form.querySelectorAll("input:not([type='hidden']), textarea, select").length;

    if (
      emailField &&
      fieldCount === 1 &&
      (form.classList.contains("newsletter-form") ||
        form.hasAttribute("data-newsletter") ||
        btnLabel === "join" ||
        btnLabel === "subscribe")
    ) {
      newsletterCandidates.add(form);
    }
  });

  newsletterCandidates.forEach((form) => {
    if (form.dataset.opNewsletterBound === "1") return;
    form.dataset.opNewsletterBound = "1";

    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      e.stopImmediatePropagation();

      const emailInput = form.querySelector("input[type='email']");
      const submitBtn = form.querySelector("button[type='submit'], input[type='submit']");
      const email = emailInput ? emailInput.value.trim() : "";
      if (!email) return;

      const isInputBtn = submitBtn && submitBtn.tagName === "INPUT";
      const originalText = submitBtn ? (isInputBtn ? submitBtn.value : submitBtn.textContent) : "Subscribe";

      if (submitBtn) {
        submitBtn.disabled = true;
        if (isInputBtn) submitBtn.value = "Sending...";
        else submitBtn.textContent = "Sending...";
      }

      try {
        const body = new URLSearchParams({
          email: email,
          source_page: `${document.title} (${window.location.pathname})`
        });

        const response = await fetch("form/subscribe-newsletter.php", {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: body.toString()
        });

        const data = await response.json();
        alert(data.message || `Subscribed successfully: ${email}`);

        if (data.status === "success") {
          form.reset();
        }
      } catch (err) {
        alert("Network error while subscribing. Please try again.");
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          if (isInputBtn) submitBtn.value = originalText;
          else submitBtn.textContent = originalText;
        }
      }
    }, true);
  });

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

  /* 10. Global "Get a quote" Modal (Saves separately to quote_requests table via form/submit-quote.php) */
  if (!document.getElementById("opGlobalQuoteBackdrop")) {
    const qStyle = document.createElement("style");
    qStyle.textContent = `
      .op-q-backdrop{display:none;position:fixed;inset:0;background:rgba(9,13,22,.72);z-index:99999;align-items:center;justify-content:center;padding:16px;overflow-y:auto;backdrop-filter:blur(4px)}
      .op-q-backdrop.is-open{display:flex}
      .op-q-modal{background:#fff;color:#111827;width:100%;max-width:720px;border-radius:16px;padding:28px 26px;box-shadow:0 24px 60px rgba(0,0,0,.35);position:relative;margin:auto;font-family:"Rubik","Plus Jakarta Sans",sans-serif}
      .op-q-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:16px}
      .op-q-badge{display:inline-block;background:#0055ff;color:#fff;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px}
      .op-q-title{margin:0;font-size:22px;font-weight:800;color:#111827}
      .op-q-close{background:#f3f4f6;border:none;width:34px;height:34px;border-radius:50%;font-size:18px;cursor:pointer;color:#111827;display:inline-flex;align-items:center;justify-content:center}
      .op-q-close:hover{background:#e5e7eb}
      .op-q-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
      .op-q-full{grid-column:1 / -1}
      @media(max-width:640px){.op-q-grid{grid-template-columns:1fr}}
      .op-q-label{display:block;font-size:13px;font-weight:600;color:#111827;margin-bottom:5px}
      .op-q-input,.op-q-select,.op-q-textarea{width:100%;border:1px solid #d8dee9;border-radius:8px;padding:10px 12px;font-size:14px;color:#111827;background:#fff;outline:none;box-sizing:border-box}
      .op-q-input:focus,.op-q-select:focus,.op-q-textarea:focus{border-color:#0055ff;box-shadow:0 0 0 3px rgba(0,85,255,.12)}
      .op-q-phone{display:flex;align-items:stretch;width:100%}
      .op-q-phone select{flex:0 0 84px;max-width:84px;background:#f5f7fa;border:1px solid #d8dee9;border-right:0;border-radius:8px 0 0 8px;padding:0 6px;font-size:13px;font-weight:600;color:#111827}
      .op-q-phone input{flex:1 1 auto;min-width:112px;border:1px solid #d8dee9;border-right:0;border-radius:0;padding:10px;font-size:14px;outline:none;color:#111827}
      .op-q-phone button{flex:0 0 auto;background:#0055ff;color:#fff;border:1px solid #0055ff;border-radius:0 8px 8px 0;padding:0 11px;font-size:12px;font-weight:600;cursor:pointer;white-space:nowrap}
      .op-q-phone button:disabled{opacity:.7;cursor:not-allowed}
      .op-q-ms{position:relative}
      .op-q-ms-trig{display:flex;align-items:center;justify-content:space-between;gap:8px;border:1px solid #d8dee9;border-radius:8px;padding:10px 12px;font-size:13.5px;background:#fff;cursor:pointer;min-height:42px}
      .op-q-ms-trig span:first-child{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
      .op-q-ms-panel{display:none;position:absolute;top:calc(100% + 5px);left:0;width:100%;background:#fff;border:1px solid #d8dee9;border-radius:10px;padding:10px;z-index:100001;box-shadow:0 16px 32px rgba(15,23,42,.16)}
      .op-q-ms.is-open .op-q-ms-panel{display:block}
      .op-q-ms-list{max-height:175px;overflow-y:auto;margin-top:8px;display:flex;flex-direction:column;gap:4px}
      .op-q-ms-list label{display:flex;align-items:center;gap:8px;font-size:13px;padding:4px 6px;border-radius:5px;cursor:pointer;margin:0;color:#111827}
      .op-q-ms-list label:hover{background:#f5f7fa}
      .op-q-cap{display:flex;align-items:center;gap:8px}
      .op-q-cap-box{display:inline-flex;align-items:center;justify-content:center;height:42px;min-width:98px;padding:0 10px;background:#f5f7fa;border:1px solid #d8dee9;border-radius:8px;font-weight:700;font-size:14.5px;white-space:nowrap;color:#111827}
      .op-q-cap-ref{height:42px;width:40px;border:1px solid #d8dee9;border-radius:8px;background:#f5f7fa;font-size:17px;font-weight:700;cursor:pointer;color:#111827}
      .op-q-submit{background:#0055ff;color:#fff;border:none;border-radius:999px;padding:12px 26px;font-size:14.5px;font-weight:700;cursor:pointer}
      .op-q-submit:hover{background:#003ec2}
      .op-q-alert{padding:10px 14px;border-radius:8px;font-size:13.5px;margin-bottom:14px;display:none}
      .op-q-alert.err{display:block;background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
      .op-q-alert.ok{display:block;background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
    `;
    document.head.appendChild(qStyle);

    const qServices = [
      "Custom Web & Full-Stack Development",
      "AI & Business Process Automation",
      "Agentic AI Services",
      "Website Designing",
      "Website Development",
      "Mobile App Development",
      "E-Commerce Website Development",
      "Shopify Development",
      "Multi Vendor Website Development",
      "CMS Development",
      "CRM Development",
      "ERP Implementation",
      "Software Development",
      "QA & Test Automation",
      "SEO Services",
      "Digital Marketing & SMO",
      "WhatsApp OTP Services",
      "OTP SMS Gateway & Bulk SMS",
      "RCS Message",
      "Web Hosting & Domain Registration",
      "IT Consulting & Maintenance"
    ];

    const qBackdrop = document.createElement("div");
    qBackdrop.id = "opGlobalQuoteBackdrop";
    qBackdrop.className = "op-q-backdrop";
    qBackdrop.innerHTML = `
      <div class="op-q-modal" role="dialog" aria-modal="true" aria-labelledby="opQModalTitle">
        <div class="op-q-head">
          <div>
            <span class="op-q-badge">Instant Proposal</span>
            <h3 class="op-q-title" id="opQModalTitle">Request a Custom Project Quote</h3>
          </div>
          <button type="button" class="op-q-close" id="opQCloseBtn" aria-label="Close">✕</button>
        </div>
        <div id="opQAlert" class="op-q-alert"></div>
        <form id="opQForm">
          <div class="op-q-grid">
            <div>
              <label class="op-q-label">Your Name *</label>
              <input type="text" class="op-q-input" name="name" id="opQName" placeholder="Enter your name" required />
            </div>
            <div>
              <label class="op-q-label">Email Address *</label>
              <input type="email" class="op-q-input" name="email" placeholder="you@company.com" required />
            </div>
            <div>
              <label class="op-q-label">Phone Number (WhatsApp) *</label>
              <div class="op-q-phone">
                <select name="countryCode" id="opQCode" aria-label="Country Code">
                  <option value="+91" selected>+91 (IN)</option>
                  <option value="+1">+1 (US/CA)</option>
                  <option value="+44">+44 (UK)</option>
                  <option value="+971">+971 (AE)</option>
                  <option value="+61">+61 (AU)</option>
                  <option value="+65">+65 (SG)</option>
                  <option value="+966">+966 (SA)</option>
                  <option value="+974">+974 (QA)</option>
                  <option value="+968">+968 (OM)</option>
                  <option value="+965">+965 (KW)</option>
                  <option value="+973">+973 (BH)</option>
                  <option value="+977">+977 (NP)</option>
                  <option value="+880">+880 (BD)</option>
                  <option value="+94">+94 (LK)</option>
                  <option value="+60">+60 (MY)</option>
                  <option value="+49">+49 (DE)</option>
                  <option value="+33">+33 (FR)</option>
                  <option value="+31">+31 (NL)</option>
                  <option value="+41">+41 (CH)</option>
                  <option value="+46">+46 (SE)</option>
                  <option value="+81">+81 (JP)</option>
                  <option value="+82">+82 (KR)</option>
                  <option value="+27">+27 (ZA)</option>
                  <option value="+234">+234 (NG)</option>
                  <option value="+254">+254 (KE)</option>
                  <option value="+55">+55 (BR)</option>
                  <option value="+52">+52 (MX)</option>
                </select>
                <input type="tel" name="phone" id="opQPhone" inputmode="numeric" maxlength="15" placeholder="9876543210" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required />
                <button type="button" id="opQSendOtp">Send OTP</button>
              </div>
              <div id="opQOtpStatus" style="font-size:12px;margin-top:4px;"></div>
            </div>
            <div>
              <label class="op-q-label">WhatsApp OTP *</label>
              <input type="text" class="op-q-input" name="whatsapp_otp" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit OTP" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required />
            </div>
            <div>
              <label class="op-q-label">Services Required *</label>
              <input type="hidden" name="subject" id="opQServicesVal" value="Custom Web & Full-Stack Development" />
              <div class="op-q-ms" id="opQMs">
                <div class="op-q-ms-trig" id="opQMsTrig">
                  <span id="opQMsText">Custom Web &amp; Full-Stack Development</span>
                  <span>▾</span>
                </div>
                <div class="op-q-ms-panel">
                  <div style="display:flex;gap:6px;">
                    <input type="text" class="op-q-input" id="opQMsSearch" placeholder="Search services..." style="padding:6px 9px;font-size:13px;" />
                    <button type="button" id="opQMsDone" style="background:#ef4444;color:#fff;border:none;border-radius:6px;padding:0 10px;font-size:12px;font-weight:600;cursor:pointer;">Done</button>
                  </div>
                  <div class="op-q-ms-list" id="opQMsList">
                    ${qServices.map((s, idx) => `<label><input type="checkbox" value="${s}" ${idx === 0 ? "checked" : ""}> ${s}</label>`).join("")}
                  </div>
                </div>
              </div>
            </div>
            <div>
              <label class="op-q-label">Security Check *</label>
              <div class="op-q-cap">
                <span class="op-q-cap-box" id="opQCapText">...</span>
                <button type="button" class="op-q-cap-ref" id="opQCapRef" title="Refresh">↻</button>
                <input type="number" class="op-q-input" name="captcha_ans" placeholder="Ans" required style="max-width:85px;" />
              </div>
            </div>
            <div class="op-q-full">
              <label class="op-q-label">Project Scope &amp; Budget *</label>
              <textarea class="op-q-textarea" name="message" rows="3" placeholder="Tell us about your project requirements, timeline, or estimated budget..." required></textarea>
            </div>
            <div class="op-q-full" style="display:flex;justify-content:flex-end;gap:10px;padding-top:4px;">
              <button type="button" id="opQCancelBtn" style="background:#f3f4f6;border:none;border-radius:999px;padding:11px 22px;font-weight:600;cursor:pointer;color:#111827;">Cancel</button>
              <button type="submit" class="op-q-submit" id="opQSubmitBtn">Submit Quote Request →</button>
            </div>
          </div>
        </form>
      </div>
    `;
    document.body.appendChild(qBackdrop);

    function loadQCaptcha() {
      const box = document.getElementById("opQCapText");
      if (!box) return;
      fetch("form/captcha.php?t=" + Date.now(), { credentials: "same-origin" })
        .then((r) => r.json())
        .then((d) => { box.textContent = d.question || "2 + 3 = ?"; })
        .catch(() => { box.textContent = "Reload"; });
    }

    function openQuoteModal() {
      qBackdrop.classList.add("is-open");
      if (navLinks) navLinks.classList.remove("active");
      loadQCaptcha();
    }

    function closeQuoteModal() {
      qBackdrop.classList.remove("is-open");
    }

    // Capture phase listener so "Get a quote" opens modal immediately without scrolling
    document.addEventListener("click", (e) => {
      const trigger = e.target.closest("a, button");
      if (trigger) {
        const txt = (trigger.textContent || "").trim().toLowerCase();
        const href = (trigger.getAttribute("href") || "").toLowerCase();
        if (txt === "get a quote" || href.includes("get-a-quote")) {
          e.preventDefault();
          e.stopPropagation();
          openQuoteModal();
          return;
        }
      }

      if (e.target === qBackdrop) closeQuoteModal();
      if (!e.target.closest("#opQMs")) {
        document.getElementById("opQMs")?.classList.remove("is-open");
      }
    }, true);

    document.getElementById("opQCloseBtn")?.addEventListener("click", closeQuoteModal);
    document.getElementById("opQCancelBtn")?.addEventListener("click", closeQuoteModal);
    document.getElementById("opQCapRef")?.addEventListener("click", loadQCaptcha);

    const qMs = document.getElementById("opQMs");
    document.getElementById("opQMsTrig")?.addEventListener("click", (e) => {
      e.stopPropagation();
      qMs?.classList.toggle("is-open");
    });
    document.getElementById("opQMsDone")?.addEventListener("click", (e) => {
      e.stopPropagation();
      qMs?.classList.remove("is-open");
    });
    document.getElementById("opQMsList")?.addEventListener("change", function () {
      const checked = Array.from(this.querySelectorAll("input:checked")).map((c) => c.value);
      document.getElementById("opQServicesVal").value = checked.join(", ");
      document.getElementById("opQMsText").textContent = checked.length
        ? (checked.length === 1 ? checked[0] : `${checked.length} selected (${checked.join(", ")})`)
        : "Select services";
    });
    document.getElementById("opQMsSearch")?.addEventListener("input", function () {
      const q = this.value.toLowerCase();
      document.querySelectorAll("#opQMsList label").forEach((lbl) => {
        lbl.style.display = lbl.textContent.toLowerCase().includes(q) ? "flex" : "none";
      });
    });

    document.getElementById("opQSendOtp")?.addEventListener("click", function () {
      const btn = this;
      const status = document.getElementById("opQOtpStatus");
      const phone = document.getElementById("opQPhone").value.trim();
      const code = document.getElementById("opQCode").value;
      const name = document.getElementById("opQName").value.trim();

      if (phone.length < 7) {
        status.style.color = "#dc2626";
        status.textContent = "Please enter a valid WhatsApp number first.";
        return;
      }
      btn.disabled = true;
      btn.textContent = "Sending...";
      status.style.color = "#4b5563";
      status.textContent = "Sending OTP to WhatsApp...";

      fetch("form/send-otp.php", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({ countryCode: code, phone: phone, name: name }).toString()
      })
        .then((r) => r.json())
        .then((d) => {
          if (d.status === "success") {
            status.style.color = "#16a34a";
            status.textContent = d.message;
            let sec = 30;
            const timer = setInterval(() => {
              sec--;
              if (sec <= 0) {
                clearInterval(timer);
                btn.disabled = false;
                btn.textContent = "Resend OTP";
              } else {
                btn.textContent = `Resend (${sec}s)`;
              }
            }, 1000);
          } else {
            status.style.color = "#dc2626";
            status.textContent = d.message || "Failed to send OTP.";
            btn.disabled = false;
            btn.textContent = "Send OTP";
          }
        })
        .catch(() => {
          status.style.color = "#dc2626";
          status.textContent = "Network error while sending OTP.";
          btn.disabled = false;
          btn.textContent = "Send OTP";
        });
    });

    document.getElementById("opQForm")?.addEventListener("submit", function (e) {
      e.preventDefault();
      const form = this;
      const alertBox = document.getElementById("opQAlert");
      const submitBtn = document.getElementById("opQSubmitBtn");
      const servicesVal = document.getElementById("opQServicesVal").value.trim();

      if (!servicesVal) {
        qMs?.classList.add("is-open");
        return;
      }

      submitBtn.disabled = true;
      submitBtn.textContent = "Submitting...";
      alertBox.className = "op-q-alert";

      const fd = new URLSearchParams(new FormData(form));
      fd.append("vpage_name", `${document.title} (${window.location.pathname})`);

      fetch("form/submit-quote.php", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: fd.toString()
      })
        .then((r) => r.json())
        .then((res) => {
          submitBtn.disabled = false;
          submitBtn.textContent = "Submit Quote Request →";
          if (res.status === "success") {
            alertBox.className = "op-q-alert ok";
            alertBox.textContent = res.message;
            form.reset();
            document.getElementById("opQOtpStatus").textContent = "";
            loadQCaptcha();
          } else {
            alertBox.className = "op-q-alert err";
            alertBox.textContent = res.message || "Something went wrong.";
            loadQCaptcha();
          }
        })
        .catch(() => {
          submitBtn.disabled = false;
          submitBtn.textContent = "Submit Quote Request →";
          alertBox.className = "op-q-alert err";
          alertBox.textContent = "Network error. Please try again.";
        });
    });
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initOripoleScripts);
} else {
  initOripoleScripts();
}