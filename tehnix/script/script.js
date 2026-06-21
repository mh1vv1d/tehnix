const categories = [
  "Телефоны",
  "Стиральные машины",
  "Пылесосы",
  "Ноутбуки",
  "Телевизоры",
  "Кофеварки"
];
let index = 0;
setInterval(() => {
  index = (index + 1) % categories.length;
  document.getElementById("searchPlaceholder").placeholder = categories[index];
}, 2000);



document.addEventListener('DOMContentLoaded', () => {
  let indextwo = 0;
  const slides = document.querySelectorAll('.slide');
  const dots = document.querySelectorAll('.dot');
  const slider = document.querySelector('.slider');
  const slidesContainer = document.querySelector('.slides-container');
  let autoTimer = null;
  if (!slides.length || !slidesContainer) {
    console.warn('Слайдер: не найдены элементы .slide или .slides-container');
    return;
  }
  function getSlideDuration(slide) {
    const video = slide.querySelector('video');
    return video ? 8000 : 6000; // 🎥 8 сек / 📸 6 сек
  }
  function stopAuto() {
    if (autoTimer) {
      clearTimeout(autoTimer);
      autoTimer = null;
    }
  }
  function startAuto() {
    stopAuto();
    const duration = getSlideDuration(slides[indextwo]);
    autoTimer = setTimeout(nextSlide, duration);
  }
  function showSlide(n) {
    indextwo = (n + slides.length) % slides.length;
    slidesContainer.style.transform = `translateX(-${indextwo * 100}%)`;
    if (dots.length) {
      dots.forEach(d => d.classList.remove('active-dot'));
      dots[indextwo].classList.add('active-dot');
    }
    slides.forEach(slide => {
      const video = slide.querySelector('video');
      if (video) {
        video.pause();
        video.currentTime = 0;
      }
    });
    const activeVideo = slides[indextwo].querySelector('video');
    if (activeVideo) {
      activeVideo.play();
    }
    startAuto();
  }
  function nextSlide() {
    showSlide(indextwo + 1);
  }
  if (dots.length) {
    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => {
        showSlide(i);
      });
    });
  }
  const hoverTarget = slider || slidesContainer;
  hoverTarget.addEventListener('mouseenter', stopAuto);
  hoverTarget.addEventListener('mouseleave', startAuto);
  showSlide(0);
});



window.addEventListener('load', function () {
  const wrapper = document.querySelector('.items-wrapper');
  const viewport = document.querySelector('.slider-viewport');
  if (!wrapper || !viewport) return;
  wrapper.innerHTML += wrapper.innerHTML;
  const step = wrapper.scrollWidth / 2;
  const duration = 50;
  const styleTag = document.createElement('style');
  styleTag.innerHTML = `
      @keyframes infiniteScroll {
        from { transform: translateX(0); }
        to { transform: translateX(-${step}px); }
      }
      .items-wrapper {
        display: inline-flex !important;
        animation: infiniteScroll ${duration}s linear infinite !important;
      }
      /* Остановка при наведении */
      .slider-viewport:hover .items-wrapper {
        animation-play-state: paused !important;
      }
    `;
  document.head.appendChild(styleTag);
});



document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll(".categories-section .category-card");
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
          entry.target.style.transitionDelay = `${index * 0.08}s`;
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0.2
    }
  );
  cards.forEach(card => observer.observe(card));
});



function toggleProductSelect() {
  const topic = document.getElementById('topic').value;
  const productSelectContainer = document.getElementById('product-select-container');
  if (topic === 'product-info') {
    productSelectContainer.style.display = 'block'; 
  } else {
    productSelectContainer.style.display = 'none'; 
  }
}



document.addEventListener('DOMContentLoaded', function () {
  const button = document.querySelector('.load-more');
  button.addEventListener('click', function () {
    window.location.href = 'catalog.html'; 
  });
});



document.addEventListener('DOMContentLoaded', () => {
  const cards = document.querySelectorAll('.category-card');
  cards.forEach(card => {
    card.addEventListener('click', () => {
      const category = card.dataset.category;
      window.location.href = `catalog.html#${category}`;
    });
  });
});