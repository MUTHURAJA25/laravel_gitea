let sm1 = gsap.matchMedia();
gsap.registerPlugin(ScrollTrigger);

//  ======eco===system=======

const icons = document.querySelectorAll(".corner-icon");
const buttons = document.querySelectorAll(".btns");
let index = 0; // Start from first corner
let autoLoop = true; // Flag to check if auto-loop should continue
const imageMap = [
  "./assets/images/ecosystem/Subtract_icon1.png", // Image for Button 1
  "./assets/images/ecosystem/Subtract_icon2.png", // Image for Button 2
  "./assets/images/ecosystem/Subtract_icon3.png", // Image for Button 3
  "./assets/images/ecosystem/Subtract_icon4.png", // Image for Button 4
];
const mainImage = document.getElementById("mainImage");
function animateMainImage() {
  gsap.fromTo(
    mainImage,
    { scale: 1, opacity: 1 },
    {
      scale: 1.2,
      opacity: 0.8,
      duration: 0.6,
      ease: "power3.inOut",
      yoyo: true,
      repeat: 1,
      transformOrigin: "center center",
    }
  );
}
function showNextIcon() {
  // Remove active class from all icons & buttons
  icons.forEach((icon) => icon.classList.remove("actives"));
  buttons.forEach((btn) => btn.classList.remove("actives"));

  // Activate the current icon and button
  icons[index].classList.add("actives");
  buttons[index].classList.add("actives");

  // Change main image as well
  mainImage.src = imageMap[index];
  animateMainImage();
  // Move to the next icon in the sequence
  index = (index + 1) % icons.length;
}

// Handle button hover
buttons.forEach((button, i) => {
  button.addEventListener("mouseenter", () => {
    autoLoop = false; // Stop auto animation
    index = i; // Set index based on hovered button
    showNextIcon(); // Show the corresponding icon
    mainImage.src = imageMap[i];
  });

  button.addEventListener("mouseleave", () => {
    autoLoop = true; // Resume auto animation
    startAutoLoop(); // Restart loop
  });
});

// Auto Loop Function
function startAutoLoop() {
  if (autoLoop) {
    showNextIcon();
    setTimeout(startAutoLoop, 4000);
  }
}

startAutoLoop(); // Start auto loop initially

// ======Next gen typing js======

let typedInstance;
let isTypedInitialized = false;
let sound = document.getElementById("typing-sound");

// Function to play sound repeatedly
function playSoundLoop() {
  if (audioo.paused) {
    sound.pause();
  } else {
    sound.play();
  }
  sound.currentTime = 0;
  sound.loop = true;
}

// Stop the sound
function stopSoundLoop() {
  sound.pause();
  sound.currentTime = 0;
  sound.loop = false;
}

// Function to init typed effect
function initTyped() {
  if (isTypedInitialized) return;

  typedInstance = $("#typed").typed({
    strings: [
      "Drive Business Growth",
      "Optimize Payments",
      "Maximize your Profits",
    ],
    typeSpeed: 50,
    backSpeed: 50,
    backDelay: 2000,
    loop: true,
    cursorChar: "|",
    contentType: "html",
    preStringTyped: function () {
      playSoundLoop();
    },
    onStringTyped: function () {
      stopSoundLoop();
    },
    onTypingPaused: function () {
      stopSoundLoop();
    },
    onTypingResumed: function () {
      playSoundLoop();
    },
  });

  isTypedInitialized = true;
}

// Remove typed effect
function destroyTyped() {
  if (typedInstance) {
    $("#typed").typed("reset"); // reset and destroy
    stopSoundLoop();
    isTypedInitialized = false;
  }
}

// Observe visibility
const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        initTyped();
      } else {
        destroyTyped();
      }
    });
  },
  {
    threshold: 0.5,
  }
);

// Target the section
const section = document.querySelector(".next_gen_section");
if (section) observer.observe(section);

// ======FRM======section=========
gsap.registerPlugin(ScrollTrigger);

// Accordion
sm1.add("(min-width: 768px)", () => {
  function initAccordion() {
    const accordion = document.querySelector(".accordion-tabs");
    const images = document.querySelectorAll(".accordion-image");
    const groups = gsap.utils.toArray(".accordion-tab");
    const menus = gsap.utils.toArray(".tab_title");
    let tab_content = document.querySelector(".tab-content");
    let activeTab = -1;

    if (!accordion) return;

    groups.forEach((group, index) => createAnimation(group, index));

    // Remove hover listeners completely

    // Create ScrollTriggers for each group
    groups.forEach((group, index) => {
      ScrollTrigger.create({
        trigger: group,
        start: "top 60%", // When top of group reaches 60% viewport height
        end: "bottom 60%", // When bottom of group passes 40% viewport height
        onEnter: () => setActiveTab(index),
        onEnterBack: () => setActiveTab(index),
        // markers: true, // uncomment to debug ScrollTrigger positions
      });
    });

    // Start with first tab active
    setActiveTab(0);

    function setActiveTab(index) {
      if (index === activeTab) return;

      menus.forEach((menu, i) => {
        const h3 = menu.querySelector("h3");
        if (h3) {
          h3.style.background = "#64748B";
          h3.style.webkitBackgroundClip = "text";
          h3.style.color = "#888";
        }
        const h2 = menu.querySelector("h2");
        const p = menu.querySelector("p");
        if (h2) {
          h2.style.background = "#64748B";
          p.style.color = "#64748B";
        }
        if (i !== index) {
          menu.animation.reverse();
          menu.style.opacity = "0.5";
          tab_content.style.opacity = "0.5";
        }
      });

      const activeMenu = menus[index];
      activeMenu.animation.play();
      activeMenu.style.opacity = "1";
      tab_content.style.opacity = "1";

      const activeH2 = activeMenu.querySelector("h2");
      const activeP = activeMenu.querySelector("p");
      if (activeH2) {
        activeH2.style.background = `linear-gradient( 60.95deg, rgba(112, 88, 238, 0.75) 16.88%, rgba(201, 77, 181, 0.75) 49.03%, rgba(216, 165, 87, 0.75) 81.17% )border-box`;
        activeP.style.color = "#fff";
      }
      const activeH3 = activeMenu.querySelector("h3");
      if (activeH3) {
        activeH3.style.background =
          "linear-gradient( 5deg, #7058ee 16.88%, #c94db5 39.12%, #d8a557 61.36% )";
        activeH3.style.webkitBackgroundClip = "text";
        activeH3.style.webkitTextFillColor = "transparent";
      }

      images.forEach((img, imgIndex) => {
        img.classList.toggle("active", imgIndex === index);
      });

      activeTab = index;
    }

    function createAnimation(element, index) {
      const menu = element.querySelector(".tab_title");
      const box = element.querySelector(".tab-content");

      const boxHeight = box.scrollHeight + 12;

      gsap.set(box, { height: boxHeight });

      const tlAccordion = gsap.timeline({
        reversed: true,
        paused: true,
      });

      tlAccordion.from(box, {
        height: 10,
        duration: 1,
        ease: "power1.inOut",
      });

      menu.animation = tlAccordion;
    }
  }

  document.addEventListener("DOMContentLoaded", initAccordion);
});

//=============
// =====product===card=====superchnage=====
var swiper = new Swiper(".tranding-slider", {
  effect: "coverflow",
  grabCursor: true,
  centeredSlides: true,
  loop: true,
  // slidesPerView: "auto",
  observer: true,
  observeParents: true,

  coverflowEffect: {
    rotate: 0,
    stretch: 5,
    depth: 199.5,
    modifier: 2.3,
  },
  speed: 1000,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
      spaceBetween: 160,
    },
    768: {
      slidesPerView: 2.310,
      spaceBetween: -190,
    },
    1024: {
      slidesPerView: 2.272,
      spaceBetween: -170,
    },
    1200: {
      slidesPerView: 3.174,
      spaceBetween: -188,
    },
  },
});

window.addEventListener("load", () => {
  setTimeout(() => {
    swiper.update();
    window.dispatchEvent(new Event("resize"));
  }, 100);
});

// ===============

// ================== Why Payvance ================== //

$(document).ready(function () {
  $(".payment_card").owlCarousel({
    loop: true,
    margin: 50,
    nav: true,
    dots: true,
    autoplay: false,
    autoplayTimeout: 3000,
    autoplayHoverPause: true,
    center: true,
    navText: [
      '<span class="custom-prev"><svg aria-hidden="true" role="img" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="100%" height="100%"><path d="M9.293 5.293a1 1 0 0 1 1.414 0l6 6a1 1 0 0 1 0 1.414l-6 6a1 1 0 0 1-1.414-1.414L14.586 12 9.293 6.707a1 1 0 0 1 0-1.414Z"></path></svg></span>',
      '<span class="custom-next"><svg aria-hidden="true" role="img" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="100%" height="100%"><path d="M9.293 5.293a1 1 0 0 1 1.414 0l6 6a1 1 0 0 1 0 1.414l-6 6a1 1 0 0 1-1.414-1.414L14.586 12 9.293 6.707a1 1 0 0 1 0-1.414Z"></path></svg></span>',
    ],
    responsive: {
      0: {
        items: 1,
        center: false,
        /* Shows 1 card on small screens */
      },
      768: {
        items: 2,
        center: false,
        /* Shows 2 cards on medium screens */
      },
      992: {
        items: 3 /* Shows 3 cards on large screens */,
        center: true,
        // loop:false,
      },
    },
  });
});
// =======autoplayy===tabs=======
// let totalTabsCount = 0;
//   let activeTabIndex = 1;
//   let tabChangeTimeout = 6000;

//   totalTabsCount = $("#autoplay_tabs .nav-link").length;

//   function tabChangeHandler() {
//     if (activeTabIndex == totalTabsCount) {
//       activeTabIndex = 1;
//     } else {
//       activeTabIndex++;
//     }
//     $("#autoplay_tabs .nav-link")
//       .eq(parseInt(activeTabIndex - 1))
//       .trigger("click");
//   }

// let AUTO_CHANGE_TIMER = setInterval(tabChangeHandler, tabChangeTimeout);


// =============lottifiles========
function initLottieAnimations(mapping) {
  Object.entries(mapping).forEach(([selector, jsonPath]) => {
    document.querySelectorAll(selector).forEach((container) => {
      const animation = lottie.loadAnimation({
        container,
        renderer: "svg",
        loop: true,
        autoplay: false,
        path: jsonPath,
      });

      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              animation.play();
            } else {
              animation.stop();
            }
          });
        },
        {
          threshold: 0.8,
        }
      );

      observer.observe(container);
    });
  });
}

// ✅ Define your selectors and corresponding JSONs
const lottieMap = {
  ".product_tab_image_1": "./assets/json/cbs.json",
  ".product_tab_image_2": "./assets/json/payment_solution.json",
  ".product_tab_image_3": "./assets/json/EmployeeXpert-Sample-03.json",
  ".product_tab_image_4": "./assets/json/Finlytics-Sample-03.json",
  ".why-payvance-card1": "./assets/json/Scheduled-Payouts.json",
  ".slide_image_1": "./assets/json/Innovation.json",
  ".slide_image_2": "./assets/json/Bank-saving.json",
  ".slide_image_3": "./assets/json/System-Integration.json",
  ".slide_image_4": "./assets/json/Payment-Processing.json",
  ".slide_image_5": "./assets/json/Cloud-Nodes.json",
 


};

// ✅ Initialize once
initLottieAnimations(lottieMap);


// document.querySelectorAll(".product_tab_image_2").forEach((container) => {
//   lottie.loadAnimation({
//     container: container, // HTML container for the animation
//     renderer: "svg", // Render as SVG
//     loop: true, // Animation will loop continuously
//     autoplay: true, // Animation will play automatically
//     path: "./assets/json/payment_solution.json", // Path to the Lottie JSON file
//   });
// });
// document.querySelectorAll(".product_tab_image_3").forEach((container) => {
//   lottie.loadAnimation({
//     container: container, // HTML container for the animation
//     renderer: "svg", // Render as SVG
//     loop: true, // Animation will loop continuously
//     autoplay: true, // Animation will play automatically
//     path: "./assets/json/EmployeeXpert-Sample-03.json", // Path to the Lottie JSON file
//   });
// });
// document.querySelectorAll(".product_tab_image_4").forEach((container) => {
//   lottie.loadAnimation({
//     container: container, // HTML container for the animation
//     renderer: "svg", // Render as SVG
//     loop: true, // Animation will loop continuously
//     autoplay: true, // Animation will play automatically
//     path: "./assets/json/Finlytics-Sample-03.json", // Path to the Lottie JSON file
//   });
// });
// document.querySelectorAll(".why-payvance-card1").forEach((container) => {
//   lottie.loadAnimation({
//     container: container, // HTML container for the animation
//     renderer: "svg", // Render as SVG
//     loop: true, // Animation will loop continuously
//     autoplay: true, // Animation will play automatically
//     path: "./assets/json/Scheduled-Payouts.json", // Path to the Lottie JSON file
//   });
// });
document.querySelectorAll(".frm-img1").forEach((container) => {
  lottie.loadAnimation({
    container: container, // HTML container for the animation
    renderer: "svg", // Render as SVG
    loop: true, // Animation will loop continuously
    autoplay: true, // Animation will play automatically
    path: "./assets/json/frm-img1.json", // Path to the Lottie JSON file
  });
});
document.querySelectorAll(".frm-img2").forEach((container) => {
  lottie.loadAnimation({
    container: container, // HTML container for the animation
    renderer: "svg", // Render as SVG
    loop: true, // Animation will loop continuously
    autoplay: true, // Animation will play automatically
    path: "./assets/json/frm-img2.json", // Path to the Lottie JSON file
  });
});
document.querySelectorAll(".frm-img3").forEach((container) => {
  lottie.loadAnimation({
    container: container, // HTML container for the animation
    renderer: "svg", // Render as SVG
    loop: true, // Animation will loop continuously
    autoplay: true, // Animation will play automatically
    path: "./assets/json/frm-img3.json", // Path to the Lottie JSON file
  });
});
//Custom Cursor

(function () {
  const link = document.querySelectorAll("body > .hover-this");
  const cursor = document.querySelector(".cursor");
  const animateit = function (e) {
    const span = this.querySelector("span");
    const { offsetX: x, offsetY: y } = e,
      { offsetWidth: width, offsetHeight: height } = this,
      move = 25,
      xMove = (x / width) * (move * 2) - move,
      yMove = (y / height) * (move * 2) - move;
    span.style.transform = `translate(${xMove}px, ${yMove}px)`;
    if (e.type === "mouseleave") span.style.transform = "";
  };
  const editCursor = (e) => {
    const { clientX: x, clientY: y } = e;
    // cursor.style.left = x + "px";
    // cursor.style.top = y + "px";
  };
  link.forEach((b) => b.addEventListener("mousemove", animateit));
  link.forEach((b) => b.addEventListener("mouseleave", animateit));
  window.addEventListener("mousemove", editCursor);
})();

// ======faq==js=====
// =======faq========

document.querySelectorAll(".container1").forEach((container) => {
  container.addEventListener("click", (event) => {
    if (event.target.closest(".answercont")) return;

    const question = container.querySelector(".question");
    const answer = container.querySelector(".answercont");
    const currentlyActive = document.querySelector(".container1.active");

    if (currentlyActive && currentlyActive !== container) {
      currentlyActive.classList.remove("active");
      currentlyActive.querySelector(".question").classList.remove("active");
      currentlyActive.querySelector(".answercont").style.maxHeight = 0;
    }

    const isOpening = !container.classList.contains("active");

    container.classList.toggle("active");
    question.classList.toggle("active");
    answer.style.maxHeight = isOpening ? answer.scrollHeight + "px" : 0;
  });
});

// document.querySelectorAll('#autoplay_tabs .nav-link').forEach(function(everyitem){

// 	var tabTrigger = new bootstrap.Tab(everyitem)
// 	everyitem.addEventListener('mouseenter', function(){
// 		tabTrigger.show();
// 	});

// });

// product text animation
sm1.add("(min-width: 991px)", () => {
  let tl = gsap.timeline({
    scrollTrigger: {
      trigger: ".block",
      start: "top center",
      end: "+=100%",
      scrub: true,
      pin: true,
    },
  });

  tl.to(".dot", {
    scaleX: 12,
    scaleY: 20,
    opacity: 1,
  }).to(".text-container", { xPercent: -63, opacity: 1 }, 0);
});

sm1.add("(min-width: 991px)", () => {
  const sectionColors = [
    "transparent",
    "transparent",
    "transparent",
    "transparent",
    "transparent",
  ];

  gsap.utils.toArray(".fullscreen").forEach((section, index) => {
    // Set background color
    gsap.set(section, {
      backgroundColor: sectionColors[index % sectionColors.length],
    });

    // Animate section when it enters
    gsap.from(section, {
      scale: 0.5,
      opacity: 0,
      duration: 1,
      ease: "power3.out",
      scrollTrigger: {
        trigger: section,
        start: "top center",
        end: "bottom center",
        toggleActions: "play none none reverse",
      },
    });

    // Highlight nav
    ScrollTrigger.create({
      trigger: section,
      start: "top center",
      end: "bottom center",
      toggleClass: {
        targets: `.prod > .nav-stick > li:nth-child(${index + 1})`,
        className: "active",
      },
    });
  });
});

// =========== Banner animation ===========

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
        start: "top 85%",
        toggleActions: "play none none reverse",
        // markers: true
      },
    }
  );
});

// gsap.fromTo(
//   ".faq_two",
//   {
//     opacity: 0,
//     x: "0", // Starting from off-screen to the left
//   },
//   {
//     opacity: 1,
//     x: "-5vw", // Move to the center
//     duration: 1,
//     scrollTrigger: {
//       trigger: ".faq_section",
//       start: "top 60%", // Start showing the inner text when the container reaches 60% of the viewport
//       end: "top 0%", // End the inner text animation when the container reaches 40% of the viewport
//       scrub: true, // Scrub smoothly with scroll
//       markers: false, // Optional: set to true for scroll trigger markers
//     },
//   }
// );

TweenLite.fromTo(
  "#accordionExample",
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
      trigger: "#accordionExample",
      start: "top bottom",
      end: "bottom bottom-=10%",
      scrub: 1,
    },
  }
);
// *--split text hero animation-- *
// let tl = gsap.timeline({
//   repeat: -1,
//   repeatDelay: 1,
// });

// tl.from(".char", {
//   opacity: 0,
//   y: 50,
//   stagger: 0.05,
//   duration: 0.5,
//   ease: "back.out(1.5)",
// }).to(".char", {
//   y: -20,
//   stagger: {
//     each: 0.05,
//     repeat: 1,
//     yoyo: true,
//   },
//   ease: "power1.inOut",
//   duration: 0.3,
// });
// Onscroll logo connectivity
ScrollTrigger.matchMedia({
  // desktop
  "(min-width: 1367px)": function () {
    const tll = gsap.timeline({
      scrollTrigger: {
        trigger: ".first-section",
        start: "top 100%",
        end: "top 50%",
        scrub: true,
      },
    });

    tll.to("#cookie1", {
      bottom: "-72%",
      left: "72%",
      rotate: "30deg",
    });

    // FIRST SECTION
    const tl = gsap.timeline({
      scrollTrigger: {
        trigger: ".second-section",
        start: "top 100%",
        end: "top 50%",
        scrub: true,
        // markers: true
      },
    });

    tl.to("#cookie", {
      top: "122%",
      left: "15%",
      rotate: "0deg",
      width: "145px",
    });

    // SECOND SECTION
    const t2 = gsap.timeline({
      scrollTrigger: {
        trigger: ".third-section",
        start: "top 80%",
        end: "top 30%",
        scrub: true,
        // markers: true
      },
    });

    t2.to("#cookie", {
      top: "206%",
      left: "76%",
      rotate: "30deg",
    });
  },
});
//Reveal Text onscroll animation
let revealAnimations = [];

const lenis = new Lenis({
  lerp: 0.07,
});

lenis.on("scroll", ScrollTrigger.update);
gsap.ticker.add((time) => {
  lenis.raf(time * 1000);
});
document.querySelectorAll(".reveal").forEach((text) => {
  // Split text
  let splitText = new SplitType(text, {
    type: "words",
  });

  // Animation
  const section = text.closest("section");
  gsap.from(splitText.words, {
    opacity: 0.2,
    //filter: "blur(6px)",
    ease: "none",
    stagger: 1,
    duration: 5,
    scrollTrigger: {
      trigger: section,
      start: "top top",
      end: () => `+=${window.innerHeight * 1}px`,
      scrub: true,
      // markers: true,
      pin: true,
    },
  });
});

// // / / / /

sm1.add("(min-width: 1023px)", () => {
  // Animation for .fz_intergration (left to center)
  gsap.fromTo(
    ".image-container_left",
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
        trigger: ".image-container_left",
        start: "top bottom", // Starts when the top of the section reaches the bottom of the viewport
        end: "bottom bottom-=10%", // Ends when the section bottom is 10% before the bottom
        scrub: 1, // Syncs animation with scroll position
        markers: false,
      },
    }
  );

  // Bottom to top scroll animation for .fz_api

  // Animation for .fz_webhook (right to center)
  gsap.fromTo(
    ".right-section",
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
        trigger: ".right-section",
        start: "top bottom", // Starts when the section top reaches the bottom of the viewport
        end: "bottom bottom-=10%", // Ends when the section bottom is 10% before the bottom
        scrub: 1, // Syncs animation with scroll position,
      },
    }
  );
});

// FAQ

document.querySelectorAll(".faq_one").forEach((title) => {
  gsap.fromTo(
    title,
    { opacity: 0, y: 100 },
    {
      opacity: 1,
      y: 0,
      duration: 1,
      ease: "power3.out",
      scrollTrigger: {
        trigger: title,
        start: "top 75%",
        end: "bottom center",
        toggleActions: "play none none reverse",
        markers: false,
      },
    }
  );
});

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
