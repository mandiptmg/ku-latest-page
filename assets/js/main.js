$(function () {
  "use strict";

  /* ========================================
     1. MOBILE MENU
  ======================================== */

  const $body = $("body");
  const $mobileMenu = $("#mobileMenu");
  const $menuToggle = $("#menuToggle");
  const $closeMenu = $("#closeMenu");

  const BREAKPOINT = 960;

  function openMenu() {
    if (!$mobileMenu.length) return;

    $mobileMenu.addClass("active");
    $body.addClass("menu-open");

    $menuToggle.attr("aria-expanded", "true");
  }

  function closeMenu() {
    if (!$mobileMenu.length) return;

    $mobileMenu.removeClass("active");
    $body.removeClass("menu-open");

    $menuToggle.attr("aria-expanded", "false");
  }

  $menuToggle.on("click", openMenu);
  $closeMenu.on("click", closeMenu);

  // Close menu when clicking outside the menu content
  $mobileMenu.on("click", function (e) {
    if (e.target === this) {
      closeMenu();
    }
  });

  // Close menu after clicking a navigation link
  $mobileMenu.on("click", "a", closeMenu);

  // Close menu using Escape key
  $(document).on("keydown", function (e) {
    if (e.key === "Escape" && $mobileMenu.hasClass("active")) {
      closeMenu();
      $menuToggle.trigger("focus");
    }
  });

  // Close menu when switching to desktop
  $(window).on("resize", function () {
    if (window.innerWidth > BREAKPOINT) {
      closeMenu();
    }
  });

  /* ========================================
     2. SCROLL ANIMATIONS
  ======================================== */

  const animatedElements = document.querySelectorAll(".animate-on-scroll");

  if ("IntersectionObserver" in window) {
    const animationObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;

          entry.target.classList.add("in-view");

          observer.unobserve(entry.target);
        });
      },
      {
        threshold: 0.1,
        rootMargin: "0px 0px -30px 0px",
      },
    );

    animatedElements.forEach((element) => {
      animationObserver.observe(element);
    });
  } else {
    animatedElements.forEach((element) => {
      element.classList.add("in-view");
    });
  }

  /* ========================================
     3. HEADER LOGO SWITCH
  ======================================== */

  const $navbar = $("#navbar");

  const heroLogo = document.getElementById("hero_logo");
  const headerLogo = document.getElementById("header_logo");

  if (heroLogo && headerLogo && $navbar.length) {
    let ticking = false;

    function updateLogo() {
      const navbarHeight = $navbar.outerHeight() || 0;

      const heroLogoTop = heroLogo.getBoundingClientRect().top;

      const isScrolled = heroLogoTop <= navbarHeight + 20;

      heroLogo.classList.toggle("visible", !isScrolled);

      headerLogo.classList.toggle("visible", isScrolled);

      ticking = false;
    }

    function requestLogoUpdate() {
      if (ticking) return;

      ticking = true;

      requestAnimationFrame(updateLogo);
    }

    // Initial state
    updateLogo();

    // Update on scroll
    window.addEventListener("scroll", requestLogoUpdate, {
      passive: true,
    });

    // Update on resize
    window.addEventListener("resize", requestLogoUpdate);
  }

  /* ========================================
     4. SMOOTH SCROLL
  ======================================== */

  const SCROLL_OFFSET = 100;
  const SCROLL_DURATION = 400;

  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  );

  function smoothScrollTo(target) {
    const $target = $(target);

    if (!$target.length) return;

    const navbarHeight = $navbar.outerHeight() || 0;

    const scrollOffset = Math.max(SCROLL_OFFSET, navbarHeight);

    const scrollPosition = $target.offset().top - scrollOffset;

    $("html, body")
      .stop(true)
      .animate(
        {
          scrollTop: Math.max(0, scrollPosition),
        },
        prefersReducedMotion.matches ? 0 : SCROLL_DURATION,
      );
  }

  // Handle anchor navigation
  $(document).on("click", "a[href^='#']", function (e) {
    const target = this.hash;

    if (!target || target === "#") return;

    // Ignore invalid selectors
    let targetElement;

    try {
      targetElement = document.querySelector(target);
    } catch {
      return;
    }

    if (!targetElement) return;

    e.preventDefault();

    smoothScrollTo(target);

    if (window.location.hash !== target) {
      history.replaceState(null, "", target);
    }
  });

  // Handle direct URL hash navigation
  function handleInitialHash() {
    const hash = window.location.hash;

    if (!hash) return;

    let targetElement;

    try {
      targetElement = document.querySelector(hash);
    } catch {
      return;
    }

    if (!targetElement) return;

    requestAnimationFrame(() => {
      smoothScrollTo(hash);
    });
  }

  handleInitialHash();

  /* ========================================
     5. EXCHANGE NESTED TABS
  ======================================== */

  const exchangeContainers = document.querySelectorAll(".exchange-tabs");

  /**
   * Initialize reusable accessible tabs.
   *
   * @param {HTMLElement} container
   * @param {string} tabSelector
   * @param {string} panelSelector
   * @param {string} tabAttribute
   * @param {string} panelAttribute
   */

  function initializeTabs(
    container,
    tabSelector,
    panelSelector,
    tabAttribute,
    panelAttribute,
  ) {
    const tabs = Array.from(container.querySelectorAll(tabSelector));

    const panels = Array.from(container.querySelectorAll(panelSelector));

    if (!tabs.length || !panels.length) return;

    function activateTab(targetKey, moveFocus = false) {
      const selectedTab = tabs.find(
        (tab) => tab.dataset[tabAttribute] === targetKey,
      );

      if (!selectedTab) return;

      // Update tabs
      tabs.forEach((tab) => {
        const isSelected = tab === selectedTab;

        tab.classList.toggle("is-active", isSelected);

        tab.setAttribute("aria-selected", String(isSelected));

        tab.setAttribute("tabindex", isSelected ? "0" : "-1");

        if (isSelected && moveFocus) {
          tab.focus();
        }
      });

      // Update panels
      panels.forEach((panel) => {
        const isActive = panel.dataset[panelAttribute] === targetKey;

        panel.classList.toggle("is-active", isActive);

        panel.hidden = !isActive;
      });
    }

    // Tab click and keyboard navigation
    tabs.forEach((tab, index) => {
      tab.addEventListener("click", () => {
        activateTab(tab.dataset[tabAttribute]);
      });

      tab.addEventListener("keydown", (e) => {
        let nextIndex = index;

        switch (e.key) {
          case "ArrowRight":
            nextIndex = (index + 1) % tabs.length;
            break;

          case "ArrowLeft":
            nextIndex = (index - 1 + tabs.length) % tabs.length;
            break;

          case "Home":
            nextIndex = 0;
            break;

          case "End":
            nextIndex = tabs.length - 1;
            break;

          default:
            return;
        }

        e.preventDefault();

        activateTab(tabs[nextIndex].dataset[tabAttribute], true);
      });
    });

    // Initialize using existing active tab or first tab
    const initialTab =
      tabs.find((tab) => tab.classList.contains("is-active")) || tabs[0];

    activateTab(initialTab.dataset[tabAttribute]);
  }

  /* ========================================
     6. INITIALIZE MAIN AND SUB TABS
  ======================================== */

  exchangeContainers.forEach((container) => {
    // Main tabs
    initializeTabs(
      container,
      "[data-main-tab]",
      "[data-main-panel]",
      "mainTab",
      "mainPanel",
    );

    // Nested sub-tabs
    container.querySelectorAll("[data-main-panel]").forEach((mainPanel) => {
      initializeTabs(
        mainPanel,
        "[data-sub-tab]",
        "[data-sub-panel]",
        "subTab",
        "subPanel",
      );
    });
  });
});
