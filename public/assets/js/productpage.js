const isMobile = window.innerWidth <= 990; // or use a better detection if needed
const howItWorksId = document.getElementById("how_it_works");

// ======rive ========== Start =======
const rivFile = isMobile
  ? "assets/riv/how_it_works_mobile.riv"
  : "assets/riv/how_it_works.riv";
const rivStateMachines = isMobile ? "Arrow path mobile" : "Arrow path web";
if (howItWorksId) {
  const how_it_works_img = new rive.Rive({
    src: rivFile,
    canvas: howItWorksId,
    autoplay: true,
    // artboard: "Arboard", // Optional. If not supplied the default is selected
    stateMachines: rivStateMachines,
    useOffscreenRenderer: true,
    onLoad: () => {
      // Ensure the drawing surface matches the canvas size and device pixel ratio
      how_it_works_img.resizeDrawingSurfaceToCanvas();
    },
  });
}
//  ============ End ==============

// Zoom out the SVG  ============ Start ==============
gsap.registerPlugin(ScrollTrigger);
// Pin the section
ScrollTrigger.create({
  trigger: ".zoom-section",
  start: "top top",
  end: "+=100%",
  scrub: true,
  pin: true,
});

ScrollTrigger.matchMedia({
  // Desktop
  "(min-width: 768px)": function () {
    gsap.fromTo(
      ".svg",
      {
        scale: 10,
        opacity: 0,
      },
      {
        scale: 1.2,
        opacity: 1,
        ease: "power2.out",
        scrollTrigger: {
          trigger: ".zoom-section",
          start: "top top",
          end: "+=100%",
          scrub: true,
        },
      }
    );
  },

  // Mobile
  "(max-width: 767px)": function () {
    gsap.fromTo(
      ".svg",
      {
        scale: 1.4,
        opacity: 0,
      },
      {
        scale: 1,
        opacity: 1,
        ease: "power2.out",
        scrollTrigger: {
          trigger: ".zoom-section",
          start: "top top",
          end: "+=100%",
          scrub: true,
        },
      }
    );
  },
});

//  ============ End ==============

// Features Section Top Img  ============ Start ==============
const cards1 = gsap.utils.toArray(".card1");
cards1.forEach((card, index) => {
  const tween = gsap.to(card, {
    scrollTrigger: {
      trigger: "#stack",
      start: "bottom bottom",
      end: "top top",
      scrub: true,
      markers: false,
    },
    ease: "none",
    // scale: 1 - (cards1.length - index) * 0.09,
  });
});
let scrollFunc = ScrollTrigger.getScrollFunc(window), // allows us to get/set scroll position
  lastScrollPosition;
ScrollTrigger.addEventListener("refreshInit", () => {
  lastScrollPosition = scrollFunc(); // record current scroll position
  scrollFunc(0); // reset it to 0 so that position: sticky doesn't contaminate measurements
});
ScrollTrigger.addEventListener("refresh", () => scrollFunc(lastScrollPosition));
//  ============ End ==============

// Scrolling Letters Animation ============ Start ==============
// Your entire JavaScript code goes here, same as provided.
const chars = ["$", "%", "#", "@", "&", "(", ")", "=", "*", "/"];
const getRandomInt = (min, max) =>
  Math.floor(Math.random() * (max - min + 1)) + min;
function charming(element) {
  const text = element.textContent.trim();
  element.textContent = "";
  text.split("").forEach((char) => {
    const span = document.createElement("span");
    span.textContent = char;
    element.appendChild(span);
  });
}
class Entry {
  constructor(el) {
    this.DOM = { el: el };
    this.DOM.image = this.DOM.el.querySelector(".content__img");
    this.DOM.title = { word: this.DOM.el.querySelector(".content__text") };
    charming(this.DOM.title.word);
    this.DOM.title.letters = Array.from(
      this.DOM.title.word.querySelectorAll("span")
    );
    this.DOM.title.letters.forEach((letter) => {
      letter.dataset.initial = letter.innerHTML;
    });
    this.lettersTotal = this.DOM.title.letters.length;
    this.played = false;
    product_page_observer.observe(this.DOM.el);
  }
  enter() {
    if (this.played) return;
    this.timeouts = [];
    let completedLetters = 0;
    this.DOM.title.letters.forEach((letter, pos) => {
      let letterComplete = false;
      let iterations = 0;
      const maxIterations = getRandomInt(5, 10);
      const animateLetter = () => {
        if (letterComplete) return;
        letter.innerHTML = chars[getRandomInt(0, chars.length - 1)];
        letter.style.color = ["#534B4B", "#988A8A", "#534B4B"][
          getRandomInt(0, 2)
        ];
        iterations++;
        if (iterations >= maxIterations) {
          letterComplete = true;
          letter.innerHTML = letter.dataset.initial;
          letter.style.color = "#fff";
          completedLetters++;
          if (completedLetters === this.lettersTotal) {
            this.played = false;
          }
        } else {
          const timeout = setTimeout(animateLetter, getRandomInt(75, 150));
          this.timeouts.push(timeout);
        }
      };
      const startTimeout = setTimeout(() => {
        animateLetter();
      }, pos * 80);
      this.timeouts.push(startTimeout);
    });
  }
  exit() {
    this.timeouts.forEach((timeout) => clearTimeout(timeout));
    this.DOM.title.letters.forEach((letter) => {
      letter.innerHTML = letter.dataset.initial;
      letter.style.color = "#fff";
    });
  }
}
let product_page_observer;
let current = -1;
let allentries = [];
const sections = Array.from(document.querySelectorAll(".content__section"));
if ("IntersectionObserver" in window) {
  document.body.classList.add("ioapi");
  product_page_observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.intersectionRatio > 0.5) {
          const newcurrent = sections.indexOf(entry.target);
          if (newcurrent === current) return;
          if (current >= 0) {
            allentries[current].exit();
          }
          allentries[newcurrent].enter();
          current = newcurrent;
        }
      });
    },
    { threshold: 0.5 }
  );
  sections.forEach((section) => allentries.push(new Entry(section)));
}
// ============ End ==============

// Common Fade Up =========== Start ==============
document.querySelectorAll(".common_fade_up").forEach((title) => {
  gsap.fromTo(
    title,
    { opacity: 0, y: 100 },
    {
      opacity: 1,
      y: 0,
      duration: 0.7,
      ease: "power3.out",
      scrollTrigger: {
        trigger: title,
        start: "top 75%",
        toggleActions: "play none none reverse",
        // markers: true
      },
    }
  );
});
// =========== End ==============

// =========right to center========
document.querySelectorAll(".right_to_center_").forEach((title) => {
  gsap.fromTo(
    title,
    {
      opacity: 0.5,
      scale: 0.7,
      rotateX: "10deg",
      x: "10vw", // Start from right side (off-screen)
    },
    {
      opacity: 1,
      scale: 1,
      rotateX: "0deg",
      x: "0vw", // Move to original position (center)
      scrollTrigger: {
        trigger: title,
        start: "top bottom", // Starts when the section top reaches the bottom of the viewport
        end: "bottom bottom-=10%", // Ends when the section bottom is 10% before the bottom
        scrub: 1, // Syncs animation with scroll position,
      },
    }
  );
});

//   ======left to center===============
document.querySelectorAll(".left_to_center_").forEach((title) => {
  gsap.fromTo(
    title,
    {
      opacity: 0.5,
      scale: 0.7,
      rotateX: "10deg",
      x: "-10vw", // Start from left side (off-screen)
    },
    {
      opacity: 1,
      scale: 1,
      rotateX: "0deg",
      x: "0vw", // Move to original position (center)
      scrollTrigger: {
        trigger: title,
        start: "top bottom", // Starts when the top of the section reaches the bottom of the viewport
        end: "bottom bottom-=10%", // Ends when the section bottom is 10% before the bottom
        scrub: 1, // Syncs animation with scroll position
        markers: false,
      },
    }
  );
});

// =========zoom==in=============
document.querySelectorAll(".zoom_in_payvance").forEach((title) => {
  TweenLite.fromTo(
    title,
    {
      opacity: 0.5,
      scale: 0.7,
      rotateX: "10deg",
    },
    {
      opacity: 1,
      scale: 1,
      rotateX: "0deg",
      scrollTrigger: {
        trigger: title,
        start: "top bottom",
        end: "bottom bottom-=10%",
        scrub: 1,
      },
    }
  );
});
// =============================

// ========counter===========

function animateCounter(counter) {
  const targetValue = parseInt(counter.dataset.value, 10);
  let current = 0;
  const increment = Math.ceil(targetValue / 100);
  const duration = 2000; // Duration in ms
  const interval = 10;

  // Reset the counter to 0 before animating
  counter.textContent = "0";

  function updateCount() {
    current += increment;
    if (current > targetValue) current = targetValue;
    counter.textContent = current.toLocaleString();
    if (current < targetValue) {
      requestAnimationFrame(updateCount);
    }
  }
  updateCount();
}
// Intersection Observer to trigger animation on visibility
const counter_observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        document.querySelectorAll(".js-count-up").forEach((counter) => {
          animateCounter(counter);
        });
      }
    });
  },
  { threshold: 0.5 }
); // Trigger when 50% of section is visible

// Observe the target section
counter_observer.observe(document.querySelector("#counter_section"));

// ==============
// Intersection Observer to trigger animation on visibility
const counter_observer_1 = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        document.querySelectorAll(".js_count_up_1").forEach((counter) => {
          animateCounter(counter);
        });
      }
    });
  },
  { threshold: 0.5 }
); // Trigger when 50% of section is visible

// Observe the target section
counter_observer_1.observe(document.querySelector(".second_row_third_card"));

// ======scroll===top======
var btn = $("#scroll_top");
$(window).scroll(function () {
  if ($(window).scrollTop() > 300) {
    btn.addClass("show__");
  } else {
    btn.removeClass("show__");
  }
});
btn.on("click", function (e) {
  e.preventDefault();
  $("html, body").animate({ scrollTop: 0 }, "300");
});
