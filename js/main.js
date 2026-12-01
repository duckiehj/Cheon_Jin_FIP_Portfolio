(() => {
  // Burger menu section

  const menu = document.querySelector("#menu-toggle");
  const links = document.querySelectorAll("#burger-menu a");

  function closeMenu() {
    menu.checked = false;
  }

  for (const link of links) {
    link.addEventListener("click", closeMenu);
  }
<<<<<<< Updated upstream
=======

  // Hero Section

  const stack = document.querySelector(".name-stack");
  if (!stack) return;
  const actions = document.querySelector(".intro-actions");
  const start = document.querySelector(".card-start");
  const skip = document.querySelector("#skip-intro");
  const reel = document.querySelector("#player-container");
  const video = document.querySelector("#player1");
  const cards = stack.querySelectorAll(".name-card");
  const firstCard = cards[0];
  let timeline;
  let nextCardTimer;

  start.addEventListener("pointerenter", (event) => {
    if (event.pointerType !== "touch") firstCard.classList.add("is-folded");
  });
  start.addEventListener("pointerleave", () => {
    if (!start.disabled) firstCard.classList.remove("is-folded");
  });

  for (const card of cards) card.classList.remove("hidden");
  actions.classList.remove("hidden");
  reel.classList.add("hidden");

  function showReel(playVideo = false) {
    clearTimeout(nextCardTimer);
    if (timeline) timeline.kill();
    for (const card of cards) card.classList.add("hidden");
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
        cards[index++].classList.add("hidden");
        if (index === cards.length) showReel();
        else nextCardTimer = setTimeout(advance, 1500);
      }
      nextCardTimer = setTimeout(advance, 1500);
      return;
    }

    timeline = gsap.timeline({ onComplete: () => showReel() });

    for (const card of cards) {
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

  // Contact Me section
  const form = document.querySelector(".contact-form");
  if (!form) return;

  function pauseContactSubmit(event) {
    event.preventDefault();
  }

  form.addEventListener("submit", pauseContactSubmit);
  form.querySelector(".contact-send").disabled = false;
>>>>>>> Stashed changes
})();
