const images = [
  "images/facility1.jpg",
  "images/facility2.jpg",
  "images/facility3.jpg"
];

let currentIndex = 0;
const heroSection = document.querySelector(".hero");

// Initialize background
heroSection.style.backgroundImage = `url('${images[currentIndex]}')`;

// Function to change slides
function changeSlide(direction) {
  currentIndex += direction;
  if (currentIndex < 0) currentIndex = images.length - 1;
  if (currentIndex >= images.length) currentIndex = 0;
  heroSection.style.backgroundImage = `url('${images[currentIndex]}')`;
}

// Automatic slideshow
setInterval(() => {
  changeSlide(1);
}, 5000); // change every 5 seconds

