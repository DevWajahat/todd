$(".case-study-slider").slick({
  dots: false,
  infinite: true,
  speed: 1100,
  arrows: true,
  slidesToShow: 1,
  slidesToScroll: 1,
  // autoplay: true,
  // autoplaySpeed: 1500,
  nextArrow: $(".next-btn"),
  prevArrow: $(".previous-btn"),
  // responsive: [
  //   {
  //     breakpoint: 1024,
  //     settings: {
  //       slidesToShow: 3,
  //       slidesToScroll: 3,
  //       infinite: true,
  //       dots: true
  //     }
  //   },
  //   {
  //     breakpoint: 600,
  //     settings: {
  //       slidesToShow: 2,
  //       slidesToScroll: 2
  //     }
  //   },
  //   {
  //     breakpoint: 480,
  //     settings: {
  //       slidesToShow: 1,
  //       slidesToScroll: 1
  //     }
  //   }
  //   // You can unslick at a given breakpoint now by adding:
  //   // settings: "unslick"
  //   // instead of a settings object
  // ]
});

$(".case-study-slider-2").slick({
  dots: false,
  infinite: true,
  speed: 1300,
  arrows: true,
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2500,
  nextArrow: $(".next-btn"),
  prevArrow: $(".previous-btn"),
  // responsive: [
  //   {
  //     breakpoint: 1024,
  //     settings: {
  //       slidesToShow: 3,
  //       slidesToScroll: 3,
  //       infinite: true,
  //       dots: true
  //     }
  //   },
  //   {
  //     breakpoint: 600,
  //     settings: {
  //       slidesToShow: 2,
  //       slidesToScroll: 2
  //     }
  //   },
  //   {
  //     breakpoint: 480,
  //     settings: {
  //       slidesToShow: 1,
  //       slidesToScroll: 1
  //     }
  //   }
  //   // You can unslick at a given breakpoint now by adding:
  //   // settings: "unslick"
  //   // instead of a settings object
  // ]
});

$(".thoughts-slider-area").slick({
  dots: false,
  infinite: true,
  speed: 1100,
  arrows: true,
  slidesToShow: 2,
  slidesToScroll: 2,
  autoplay: true,
  autoplaySpeed: 1500,
  nextArrow: $(".next-btn"),
  prevArrow: $(".previous-btn"),
  responsive: [
    {
      breakpoint: 768,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        infinite: true,
        dots: true,
      },
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ],
});

$(".doc-desc-mob-slider").slick({
  dots: false,
  infinite: true,
  speed: 1100,
  arrows: true,
  slidesToShow: 3,
  slidesToScroll: 3,
  autoplay: true,
  autoplaySpeed: 1500,
  nextArrow: $(".next-btn"),
  prevArrow: $(".previous-btn"),
  responsive: [
    {
      breakpoint: 771,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
        infinite: true,
        dots: true,
      },
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ],
});

$(".hos-desc-slider").slick({
  dots: false,
  infinite: true,
  speed: 1100,
  arrows: true,
  slidesToShow: 3,
  slidesToScroll: 3,
  autoplay: true,
  autoplaySpeed: 1500,
  nextArrow: $(".next-btn"),
  prevArrow: $(".previous-btn"),
  responsive: [
    {
      breakpoint: 771,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
        infinite: true,
        dots: true,
      },
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ],
});

$(".prod-slider").slick({
  dots: true,
  infinite: true,
  speed: 1500,
  slidesToShow: 3,
  autoplay: true,
  autoplaySpeed: 1500,
  slidesToScroll: 1,
  responsive: [
    {
      breakpoint: 769,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        infinite: true,
        dots: true,
      },
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
      },
    },
    {
      breakpoint: 481,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ],
});

const tabs = document.querySelectorAll("[data-tab-target]");
const tabContents = document.querySelectorAll("[data-tab-content]");

tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    const target = document.querySelector(tab.dataset.tabTarget);
    $(".thoughts-slider-area").slick("refresh");
    // $('.').slick('refresh');
    $(".case-study-slider-2").slick("refresh");

    tabContents.forEach((tabContent) => {
      tabContent.classList.remove("active");
    });
    tabs.forEach((tab) => {
      tab.classList.remove("active");
    });
    tab.classList.add("active");
    target.classList.add("active");
  });
});

// $('.case-study-slider-2').click(function(){
//   $('#slider').show()
//   $('#slider').get(0).slick.setPosition();
// })

// var fileInput = document.getElementById("file");
// var previewImages = document.getElementById("previewImages");
// var dropArea = document.getElementById("fileLabel");
// var selectedFiles = []; // Variable to store selected files

// dropArea.addEventListener("dragover", function (event) {
//   event.preventDefault();
//   dropArea.classList.add("dragover");
// });

// dropArea.addEventListener("dragleave", function (event) {
//   event.preventDefault();
//   dropArea.classList.remove("dragover");
// });

// dropArea.addEventListener("drop", function (event) {
//   event.preventDefault();
//   dropArea.classList.remove("dragover");
//   handleFiles(event);
// });

// function handleFiles(event) {
//   var files = event.target.files || event.dataTransfer.files;
//   for (var i = 0; i < files.length; i++) {
//     var file = files[i];
//     if (file.type.match("image.*") && !selectedFiles.includes(file)) {
//       selectedFiles.push(file);
//       var reader = new FileReader();
//       reader.onload = function (event) {
//         var imgContainer = document.createElement("div");
//         imgContainer.classList.add("img-container");
//         var img = document.createElement("img");
//         img.src = event.target.result;
//         imgContainer.appendChild(img);
//         var removeButton = document.createElement("button");
//         removeButton.classList.add("remove-btn", "primary-btn", "mt-3");
//         removeButton.innerHTML = '<i class="fa-solid fa-xmark"></i>';
//         removeButton.onclick = function () {
//           imgContainer.remove();
//           selectedFiles = selectedFiles.filter((f) => f !== file);
//         };
//         imgContainer.appendChild(removeButton);
//         previewImages.appendChild(imgContainer);
//       };
//       reader.readAsDataURL(file);
//     }
//   }
// }

// function browseFiles() {
//   fileInput.click();
// }

$(".profile-search-button").click(function () {
  $(".search-back").addClass("active");
  $(".hd-nav-area").removeClass("active");
});
$(".search-close-btn").click(function () {
  $(".search-back").removeClass("active");
});

$(".mob-menu-btn").click(function () {
  $(".hd-nav-area").addClass("active");
});
$(".side-nav-close-btn").click(function () {
  $(".hd-nav-area").removeClass("active");
});

$(".opportune-btn button").click(function () {
  $(".read-more").toggleClass("active");
});

// document.addEventListener('DOMContentLoaded', function() {
//   var calendarEl = document.getElementById('calendar');

//   var calendar = new FullCalendar.Calendar(calendarEl, {
//     initialView: 'dayGridMonth',
//     selectable: true,
//     select: function(info) {
//       var title = prompt('Enter event title:');
//       if (title) {
//         calendar.addEvent({
//           title: title,
//           start: info.startStr,
//           end: info.endStr,
//           allDay: info.allDay
//         });
//       }
//       calendar.unselect();
//     },
//     events: [
//       // You can populate this array with your existing events
//     ]
//   });

//   calendar.render();
// });

$("#Date").flatpickr();

AOS.init();

$(".integrate-slider").slick({
  dots: false,
  infinite: true,
  speed: 1100,
  arrows: true,
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2500,
  nextArrow: $(".next-btn"),
  prevArrow: $(".previous-btn"),
  // responsive: [
  //   {
  //     breakpoint: 1024,
  //     settings: {
  //       slidesToShow: 3,
  //       slidesToScroll: 3,
  //       infinite: true,
  //       dots: true
  //     }
  //   },
  //   {
  //     breakpoint: 600,
  //     settings: {
  //       slidesToShow: 2,
  //       slidesToScroll: 2
  //     }
  //   },
  //   {
  //     breakpoint: 480,
  //     settings: {
  //       slidesToShow: 1,
  //       slidesToScroll: 1
  //     }
  //   }
  //   // You can unslick at a given breakpoint now by adding:
  //   // settings: "unslick"
  //   // instead of a settings object
  // ]
});

// const canvasClick = document.getElementById("signature-pad");
// const canvasClick2 = document.querySelectorAll(".nursing-signature");
// const clear = document.getElementById("clear");

// canvasClick.addEventListener("click", () => {
//   canvasClick2.classList.add("active");
// });
// clear.addEventListener("click", () => {
//   canvasClick2.classList.remove("active");
// });

// const canvasClick = document.getElementById("signature-pad");
// const canvasClick2 = document.querySelectorAll(".nursing-signature");
// const clear = document.getElementById("clear");

// canvasClick.addEventListener("click", () => {
//   canvasClick2.forEach(element => {
//     element.classList.add("active");
//   });
// });

// clear.addEventListener("click", () => {
//   canvasClick2.forEach(element => {
//     element.classList.remove("active");
//   });
// });

// const canvas2 = document.getElementById("signature-pad-2");
// const canvasc = document.querySelector(".privide-signature");
// const clear1 = document.getElementById("clear2");

// canvasClick2.addEventListener("click", () => {
//   canvasc.classList.add("active");
// });
// clear1.addEventListener("click", () => {

//   console.log("hello");
//   canvasc.classList.remove("active");
// });

const canvas2 = document.getElementById("signature-pad-2");
const canvasc = document.querySelector(".privide-signature");
const clear1 = document.getElementById("clear2");

canvas2?.addEventListener("click", () => {
  canvasc.classList.add("active");
});

clear1?.addEventListener("click", () => {
  console.log("hello");
  canvasc.classList.remove("active");
});

$(".web-improve-slider").slick({
  dots: true,
  infinite: true,
  speed: 1500,
  slidesToShow: 3,
  autoplay: true,
  autoplaySpeed: 1500,
  slidesToScroll: 1,
  responsive: [
    {
      breakpoint: 769,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        infinite: true,
        dots: true,
      },
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
      },
    },
    {
      breakpoint: 481,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
      },
    },
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ],
});

