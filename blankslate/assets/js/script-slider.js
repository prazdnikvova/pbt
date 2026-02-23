document.addEventListener('DOMContentLoaded', () => {
    if (typeof Swiper === 'undefined') return;

    const galleries = document.querySelectorAll('.js-product-gallery');

    galleries.forEach((gallery) => {
      initProductGallery(gallery);
    });
});
function initProductGallery(gallery) {
    const mainEl = gallery.querySelector('.product-gallery__main');
    const thumbsEl = gallery.querySelector('.product-gallery__thumbs');

    if (!mainEl || !thumbsEl) return;

    const thumbsSwiper = new Swiper(thumbsEl, {
      watchSlidesProgress: true,
      watchOverflow: true,
      spaceBetween: 8,
      breakpoints: {
        0: {
          direction: 'horizontal',
          slidesPerView: 4.5,
          spaceBetween: 8
        },
        1200: {
          direction: 'vertical',
          slidesPerView: 4.5,
          spaceBetween: 12
        }
      }
    });

    const mainSwiper = new Swiper(mainEl, {
      slidesPerView: 1,
      spaceBetween: 12,
      speed: 500,
      watchOverflow: true,
      keyboard: {
        enabled: true,
        onlyInViewport: true
      },
      a11y: {
        enabled: true,
        containerMessage: 'Галерея товару',
        slideLabelMessage: '{{index}} з {{slidesLength}}'
      },
      thumbs: {
        swiper: thumbsSwiper
      },
    });
}
