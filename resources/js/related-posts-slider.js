import Swiper from 'swiper';
import { A11y, Navigation } from 'swiper/modules';

export function initRelatedPostsSlider(carousel) {
  const swiper = new Swiper(carousel.querySelector('.swiper'), {
    modules: [A11y, Navigation],
    slidesPerView: 1,
    spaceBetween: 16,
    speed: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300,
    navigation: {
      prevEl: carousel.querySelector('.article-related-prev'),
      nextEl: carousel.querySelector('.article-related-next'),
    },
    breakpoints: {
      640: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
      1280: { slidesPerView: 4 },
    },
  });

  return () => swiper.destroy(true, true);
}
