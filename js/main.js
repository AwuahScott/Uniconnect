// const swiper = new Swiper(".swiper", {
//   initialSlide: 3,
//   centeredSlides: true,
//   loop: true,
//   speed: 900,
//   grabCursor: true,
//   allowTouchMove: true,
//   effect: "coverflow",
//   coverflowEffect: {
//     rotate: -10,
//     stretch:-45,
//     depth: 90,
//     modifier: 1,
//     slideShadows: true,
//   },
//   mousewheel: {
//     thresholdDelta: 50,
//     sensitivity: 1,
//   },
//   pagination: {
//     el: ".swiper-pagination",
//     clickable: true,
//   },
//   breakpoints: {
//     0: {
//       slidesPerView: 1,
//       spaceBetween: 20,
//     },
//     600: {
//       slidesPerView: 3,
//     },
//     1200: {
//       slidesPerView: 5,
//     },
//   },
// });

// const slides = document.querySelectorAll(".swiper-slide");

// function flipActiveSlide() {
//   const activeSlide = document.querySelector(".swiper-slide-active");
//   const button = activeSlide.querySelector("button");

//   if (button) {
//     button.addEventListener("click", (event) => {
//       event.stopPropagation();
//       activeSlide.classList.add("flipped");
//     });
//   }
// }

// slides.forEach((slide) => {
//   slide.addEventListener("click", () => {
//     if (
//       slide.classList.contains("swiper-slide-active") &&
//       slide.classList.contains("flipped")
//     ) {
//       slide.classList.remove("flipped");
//     }
//   });
// });

// swiper.on("slideChangeTransitionStart", () =>{
//   slides.forEach((slide) =>{
//     slide.classList.remove("flipped");
//   });
//   flipActiveSlide();
// });
// flipActiveSlide();

// Hamburger



var swiper = new Swiper(".mySwiper", {
        speed:900,
        spaceBetween: 30,
        grabCursor: true,
        loop: true,
        
        // Pagination
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
        // Next and previous navigation
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        // Responsive breakpoints
        breakpoints: {
          0: {
            slidesPerView: 1
          },
          768: {
            slidesPerView: 2
          },
          1024: {
            slidesPerView: 3
          }
        }
      });

const navItems = document.querySelector(".nav__items");
const openNavBtn = document.querySelector("#open__nav-btn");
const closeNavBtn = document.querySelector("#close__nav-btn");

// ADD EVENT LISTENER ON BUTTON CLICK TO OPEN NAVBAR
const openNav = () => {
  navItems.style.display = "flex";
  openNavBtn.style.display = "none";
  closeNavBtn.style.display = "inline-block";
};

// CLOSE NAV WHEN CLICK
const closeNav = () => {
  navItems.style.display = "none";
  openNavBtn.style.display = "inline-block";
  closeNavBtn.style.display = "none";
};

openNavBtn.addEventListener("click", openNav);
closeNavBtn.addEventListener("click", closeNav);

// FREQUENTLY ASKED QUESTIONS

var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function () {
    this.classList.toggle("active");
    this.parentElement.classList.toggle("active");

    var pannel = this.nextElementSibling;

    if (pannel.style.display === "block") {
      pannel.style.display = "none";
    } else {
      pannel.style.display = "block";
    }
  });
}

// show buttons toggle

const sidebar = document.querySelector("aside");
const showSidebarBtn = document.querySelector("#show__sidebar-btn");
const hideSidebarBtn = document.querySelector("#hide__sidebar-btn");

// click to show

const showSidebar = () => {
  sidebar.style.left = "0";
  showSidebarBtn.style.display = "none";
  hideSidebarBtn.style.display = "inline-block";
};

const hideSidebar = () => {
  sidebar.style.left = "-100%";
  showSidebarBtn.style.display = "inline-block";
  hideSidebarBtn.style.display = "none";
};

showSidebarBtn.addEventListener("click", showSidebar);
hideSidebarBtn.addEventListener("click", hideSidebar);

// Join Project
document.getElementById("join-project").addEventListener("click", () => {
  // Replace with your actual join logic
  alert("Join request sent to project owner!");
  // Example: fetch('/api/join', { method: 'POST' });
});

// Share Project
const shareBtn = document.getElementById("share-project");
const modal = document.getElementById("share-modal");
const closeBtn = document.querySelector(".close");

shareBtn.addEventListener("click", () => {
  modal.style.display = "block";
});

closeBtn.addEventListener("click", () => {
  modal.style.display = "none";
});

window.addEventListener("click", (e) => {
  if (e.target === modal) modal.style.display = "none";
});

// Share Methods
const shareUrl = window.location.href;
const projectTitle = document.querySelector("h2").textContent;

document.querySelectorAll(".share-option").forEach((btn) => {
  btn.addEventListener("click", () => {
    const method = btn.dataset.method;

    switch (method) {
      case "copy":
        navigator.clipboard
          .writeText(shareUrl)
          .then(() => alert("Link copied to clipboard!"))
          .catch(() => prompt("Copy this link:", shareUrl));
        break;

      case "twitter":
        window.open(
          `https://twitter.com/intent/tweet?text=${encodeURIComponent(
            projectTitle
          )}&url=${encodeURIComponent(shareUrl)}`,
          "_blank"
        );
        break;

      case "linkedin":
        window.open(
          `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(
            shareUrl
          )}`,
          "_blank"
        );
        break;
    }

    modal.style.display = "none";
  });
});

// swiper team
