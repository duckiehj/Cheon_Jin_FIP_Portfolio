(() => {
  // Burger menu section
  const menu = document.querySelector("#menu-toggle");
  const links = document.querySelectorAll("#burger-menu a");

  if (menu) {
    function closeMenu() {
      menu.checked = false;
    }

    for (const link of links) {
      link.addEventListener("click", closeMenu);
    }
  }

  // Hero Section
  const stack = document.querySelector(".name-stack");
  if (stack) {
    const actions = document.querySelector(".intro-actions");
    const start = document.querySelector(".card-start");
    const skip = document.querySelector("#skip-intro");
    const reel = document.querySelector("#player-container");
    const video = document.querySelector("#player1");
    const nameCards = stack.querySelectorAll(".name-card");
    const firstCard = nameCards[0];
    let timeline;
    let nextCardTimer;

    start.addEventListener("pointerenter", (event) => {
      if (event.pointerType !== "touch") firstCard.classList.add("is-folded");
    });
    start.addEventListener("pointerleave", () => {
      if (!start.disabled) firstCard.classList.remove("is-folded");
    });

    for (const card of nameCards) card.classList.remove("hidden");
    actions.classList.remove("hidden");
    reel.classList.add("hidden");

    function showReel(playVideo = false) {
      clearTimeout(nextCardTimer);
      if (timeline) timeline.kill();
      for (const card of nameCards) card.classList.add("hidden");
      actions.classList.add("hidden");
      reel.classList.remove("hidden");
      if (window.Plyr) new Plyr("#player1");

      if (playVideo) video.play().catch(() => video.focus());
      const playButton = reel.querySelector('button[data-plyr="play"]');
      (playButton || video).focus();
    }

    function playIntro() {
      firstCard.classList.add("is-folded");
      start.disabled = true;
      skip.focus();
      if (!window.gsap) {
        let index = 0;

        function advance() {
          nameCards[index++].classList.add("hidden");
          if (index === nameCards.length) showReel();
          else nextCardTimer = setTimeout(advance, 1500);
        }
        nextCardTimer = setTimeout(advance, 1500);
        return;
      }

      timeline = gsap.timeline({ onComplete: () => showReel() });

      for (const card of nameCards) {
        timeline.to(card, {
          delay: 1.2,
          duration: 0.3,
          rotation: 0,
          y: -15,
          autoAlpha: 0,
        });
      }
    }

    start.addEventListener("click", playIntro);
    skip.addEventListener("click", () => showReel(true));
  }

  // Portfolio Section
  if (window.gsap && window.ScrollTrigger) {
    gsap.registerPlugin(ScrollTrigger);
    const portfolioCards = document.querySelectorAll(
      "#portfolio .portfolio-card",
    );
    const screenSize = gsap.matchMedia();

    function showCard(card, triggerCard, delay) {
      gsap.from(card, {
        opacity: 0,
        y: 28,
        duration: 0.65,
        delay: delay,
        ease: "power2.out",
        scrollTrigger: {
          trigger: triggerCard,
          start: "top 88%",
          once: true,
        },
      });
    }

    screenSize.add("(width < 768px)", function () {
      for (const card of portfolioCards) {
        showCard(card, card, 0);
      }
    });

    screenSize.add("(min-width: 768px)", function () {
      for (const card of portfolioCards) {
        if (card.classList.contains("right-column")) {
          showCard(card, card.previousElementSibling, 0.3);
        } else {
          showCard(card, card, 0);
        }
      }
    });
  }

  // About Me Section
  const journey = document.querySelector(".career-journey");

  if (journey && window.gsap && window.ScrollTrigger && window.DrawSVGPlugin) {
    gsap.registerPlugin(ScrollTrigger, DrawSVGPlugin);
    gsap.matchMedia().add(
      {
        mobile: "(width < 640px)",
        motion: "(prefers-reduced-motion: no-preference)",
      },
      (context) => {
        if (!context.conditions.motion) return;
        const mobile = context.conditions.mobile;
        const stem = mobile ? "#career-path-mobile" : "#career-path";
        const leaves = journey.querySelectorAll(
          mobile ? ".career-mobile-leaf" : ".career-leaf",
        );

        const flowerStops = mobile ? [11, 36, 61, 82] : [21, 39, 56, 79];
        const timeline = gsap.timeline({
          scrollTrigger: {
            trigger: journey,
            start: "top 65%",
            end: "bottom 65%",
            scrub: true,
            invalidateOnRefresh: true,
          },
        });

        timeline.from(stem, { drawSVG: "0%", duration: 100, ease: "none" }, 0);
        leaves.forEach((leaf, index) => {
          timeline.from(
            leaf,
            { opacity: 0, duration: 5, ease: "sine.out" },
            flowerStops[index],
          );
        });
      },
    );
  }

  // Contact Me section
  const form = document.querySelector(".contact-form");
  if (form) {
    function pauseContactSubmit(event) {
      event.preventDefault();
    }

    form.addEventListener("submit", pauseContactSubmit);
    form.querySelector(".contact-send").disabled = false;
  }

  // Case Study Page Carousel
  for (const gallery of document.querySelectorAll(".case-study .carousel")) {
    const viewport = gallery.querySelector(".carousel-viewport");
    const dots = gallery.querySelectorAll(".carousel-navigation a");

    function updateCurrentDot() {
      const index = Math.round(viewport.scrollLeft / viewport.clientWidth);
      dots.forEach((dot, number) => {
        if (number === index) {
          dot.setAttribute("aria-current", "true");
        } else {
          dot.removeAttribute("aria-current");
        }
      });
    }

    viewport.addEventListener("scroll", updateCurrentDot);
    window.addEventListener("resize", updateCurrentDot);
    updateCurrentDot();
  }

  // Case Study Video Player
  const casePlayer = document.querySelector("#case-player");
  if (casePlayer && window.Plyr) {
    new Plyr("#case-player");
  }
})();
