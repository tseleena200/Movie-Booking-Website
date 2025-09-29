// header
const navbar = document.querySelector('.navbar');

window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        navbar.classList.add('scroll');
    } else {
        navbar.classList.remove('scroll');
    }
});




// swiper
var swiper = new Swiper(".popular-content", {
    slidesPerView:1,
    spaceBetween: 10,
    autoplay: {
      delay: 5500,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints:{
        280:{
            slidesPerView:1,
            spaceBetween: 10,  
        },
       320:{
            slidesPerView:2,
            spaceBetween: 10,  
        },
        510:{
            slidesPerView:2,
            spaceBetween: 10,  
        },
        758:{
            slidesPerView:3,
            spaceBetween: 15,  
        },
       900:{
            slidesPerView:4,
            spaceBetween: 20,  
        },
    }
  });
//   show video
let playButton = document.querySelector('.play-movie');
let video = document.querySelector('.video-container');
let myvideo = document.querySelector("#myvideo");
let closebtn = document.querySelector('.close-video');

playButton.onclick = () => {
    video.classList.add("show-video");
    //Auto play when click on button
    myvideo.play();
};

closebtn .onclick = () => {
    video.classList.remove("show-video");
    //Pause on close video
    myvideo.pause();
};
// book now start
// hover info
function showBookNow(movieBox) {
    const bookNowLink = movieBox.querySelector('.book-now-link');
    bookNowLink.style.display = 'block';
}

function hideBookNow(movieBox) {
    const bookNowLink = movieBox.querySelector('.book-now-link');
    bookNowLink.style.display = 'none';
}
// book now end
function showMovieInfo(element) {
    element.querySelector('.movie-info').style.display = 'block';
}

function hideMovieInfo(element) {
    element.querySelector('.movie-info').style.display = 'none';
}


// popup

function openVideoPopup(videoSrc) {
    var videoElement = document.getElementById('videoElement');
    videoElement.src = videoSrc;

    var modal = document.getElementById('videoModal');
    modal.style.display = 'block';
}

function closeVideoPopup() {
    var modal = document.getElementById('videoModal');
    modal.style.display = 'none';

    // Stop the video when closing the modal
    var videoElement = document.getElementById('videoElement');
    videoElement.pause();
}