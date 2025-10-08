gsap.registerPlugin(ScrollTrigger);
const audio = document.getElementById("audio");

function playAudio() {
  document.getElementById("playPauseBtn").classList.remove("paused");
  audio.loop = true; // Enable looping
  audio.play();
}

function stopAudio() {
  audio.loop = false; // Disable looping
  audio.pause();
  audio.currentTime = 0; // Reset audio to start
}

loader();
// document.addEventListener("DOMContentLoaded", function () {
//     document.querySelector('.btn').onclick = loader;
// });

/*====================================
*     LOADER
======================================*/
function loader(_success) {
  var obj = document.querySelector(".preloader"),
    inner = document.querySelector(".preloader_inner"),
    page = document.querySelector(".page");
  obj.classList.add("show__");
  page.classList.remove("show__");
  $("nav").removeClass("scroll-down").addClass("scroll-up");

  var w = 0,
    t = setInterval(function () {
      w = w + 1;
      // inner.textContent = w + "%";
      if (w === 100) {
        obj.classList.remove("show__");
        page.classList.add("show__");
        clearInterval(t);
        w = 0;
        if (_success) {
          return _success();
        }
        $("nav").removeClass("scroll-up").addClass("scroll-down");
        document.querySelectorAll(".banner_fadeInUp").forEach((el) => {
          // Match delay-Xs from classList (e.g., delay-1s => 1)
          const delayMatch = [...el.classList].find((cls) =>
            cls.startsWith("delay-")
          );
          const delay = delayMatch
            ? parseFloat(delayMatch.replace("delay-", "").replace("s", ""))
            : 0;

          gsap.fromTo(
            el,
            { opacity: 0, y: 80 },
            {
              opacity: 1,
              y: 0,
              duration: 1,
              delay: delay,
              ease: "power3.out",
              scrollTrigger: {
                trigger: el,
                start: "top bottom",
                toggleActions: "play none none reverse",
                // markers: true
              },
            }
          );
        });
      }
    }, 30);
}

const audioo = document.getElementById("audio");
const playPauseBtn = document.querySelectorAll(".equalizer");

playPauseBtn.forEach((element) => {
  element.addEventListener("click", () => {
    playPauseBtn.forEach((element) => {
      element.classList.toggle("text_white");
    });
  });
});
function toggleAudio() {
  if (audioo.paused) {
    audioo.loop = true; // Enable looping
    audioo.play();
  } else {
    audioo.loop = false; // Disable looping
    audioo.pause();
    audioo.currentTime = 0; // Reset audio to start
  }
  // audio sound
  $(".sound").on("click", function () {
    let soundFile = $(this).data("sound");
    let audiooo = new Audio(soundFile);
    if (audioo.paused) {
      audiooo.paused;
    } else {
      audiooo.play();
    }
  });
  // =======
}

const showPicker = document.querySelectorAll(".showPicker");
showPicker.forEach((element) => {
  element.addEventListener("click", function () {
    this.showPicker?.(); // Only works in Chromium-based browsers
  });
});

var header_menu = $(".offcanvas");
if (window.innerWidth > 991) {
  $.each(header_menu, function (i, val) {
    $(window).scroll(function () {
      if ($(window).scrollTop() > 100) {
        header_menu.addClass("menu_fixed");
      } else {
        header_menu.removeClass("menu_fixed");
      }
    });
  });
}