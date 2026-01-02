const {
  createApp
} = Vue;

const products = {
  21: {
    id: 21,
    name: 'Classic Patè',
    price: 399
  },
  30: {
    id: 30,
    name: 'Prime Filets',
    price: 449
  },
  31: {
    id: 31,
    name: 'Royal Canin',
    price: 899
  },
  32: {
    id: 32,
    name: 'Bellotta',
    price: 999
  }
};

createApp({
  data() {
    return {
      cartItems: JSON.parse(localStorage.getItem('petnirvana-cart')) || []
    }
  },
  computed: {

    cartItemCount() {
      return this.cartItems.reduce((sum, item) => sum + item.quantity, 0);
    }
  },
  methods: {
    addToCart(productId) {
      const existing = this.cartItems.find(item => item.id === productId);
      if (existing) {
        existing.quantity++;
      } else {
        this.cartItems.push({
          ...products[productId],
          quantity: 1
        });
      }
      this.saveCart();
    },
    saveCart() {
      localStorage.setItem('petnirvana-cart', JSON.stringify(this.cartItems));
    }
  }
}).mount('#app');






const videoThumbs = document.querySelectorAll('.video-thumb');
const modal = document.getElementById('videoModal');
const modalVideo = document.getElementById('modalVideo');
const closeBtn = document.querySelector('.close-btn');

videoThumbs.forEach(thumb => {
  thumb.addEventListener('click', () => {
    const videoSrc = thumb.getAttribute('data-video');
    modalVideo.src = videoSrc;
    modal.style.display = 'flex';
  });
});

closeBtn.addEventListener('click', () => {
  modal.style.display = 'none';
  modalVideo.pause();
  modalVideo.src = "";
});

const carouselTrack = document.querySelector('.carousel-track');
let scrollInterval = setInterval(() => {
  carouselTrack.scrollBy({
    left: 220,
    behavior: 'smooth'
  });
}, 3000);

document.querySelector('.nav.left').addEventListener('click', () => {
  carouselTrack.scrollBy({
    left: -220,
    behavior: 'smooth'
  });
});
document.querySelector('.nav.right').addEventListener('click', () => {
  carouselTrack.scrollBy({
    left: 220,
    behavior: 'smooth'
  });
});
const carousel = document.querySelector('.video-carousel');
const videoCards = document.querySelectorAll('.video-card');
const leftBtn = document.querySelector('.nav-btn.left');
const rightBtn = document.querySelector('.nav-btn.right');
let scrollPos = 0;

rightBtn.addEventListener('click', () => {
  scrollPos += 260;
  carousel.scrollTo({
    left: scrollPos,
    behavior: 'smooth'
  });
});

leftBtn.addEventListener('click', () => {
  scrollPos -= 260;
  carousel.scrollTo({
    left: scrollPos,
    behavior: 'smooth'
  });
});

const popup = document.getElementById('videoPopup');
const popupVideo = document.getElementById('popupVideo');

videoCards.forEach(card => {
  card.addEventListener('click', () => {
    const videoSrc = card.getAttribute('data-video');
    popupVideo.src = videoSrc;
    popup.style.display = 'flex';
  });
});

function closePopup() {
  popup.style.display = 'none';
  popupVideo.pause();
  popupVideo.src = '';
}

setInterval(() => {
  scrollPos += 260;
  carousel.scrollTo({
    left: scrollPos,
    behavior: 'smooth'
  });
  if (scrollPos >= carousel.scrollWidth - carousel.clientWidth) {
    scrollPos = 0;
  }
}, 4000)



const revealItems = document.querySelectorAll('.reveal-item');

const scrollObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('show');
      scrollObserver.unobserve(entry.target); 
    }
  });
}, {
  threshold: 0.2
});

revealItems.forEach(item => scrollObserver.observe(item));


const videoBoxes = document.querySelectorAll('.glass-video-box');

videoBoxes.forEach(box => {
  const video = box.querySelector('video');

  box.addEventListener('mouseenter', () => {
    video.play();
  });

  box.addEventListener('mouseleave', () => {
    video.pause();
  });
});



let currentSlide = 0;

const slider = document.getElementById('testimonialSlider');
const totalSlides = slider.children.length;

function moveSlide(dir) {
  currentSlide = (currentSlide + dir + totalSlides) % totalSlides;
  slider.style.transform = `translateX(-${currentSlide * 100}%)`;
}

setInterval(() => moveSlide(1), 6000);