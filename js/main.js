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

  // Contact Me section
  const form = document.querySelector(".contact-form");
  if (form) {
    function pauseContactSubmit(event) {
      event.preventDefault();
    }

    form.addEventListener("submit", pauseContactSubmit);
    form.querySelector(".contact-send").disabled = false;
  }
})();
