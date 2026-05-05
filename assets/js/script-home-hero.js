/**
 * Hero головної: пауза анімації промо-бейджа при ховері/фокусі
 * та повага до prefers-reduced-motion (блок home-hero).
 */
document.addEventListener('DOMContentLoaded', function () {
  const promoLinks = document.querySelectorAll('.laundry-systems-hero__promo');

  if (!promoLinks.length) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  function updateMotionPreference() {
    promoLinks.forEach(function (link) {
      if (reduceMotion.matches) {
        link.classList.add('is-paused');
      } else {
        link.classList.remove('is-paused');
      }
    });
  }

  updateMotionPreference();

  if (typeof reduceMotion.addEventListener === 'function') {
    reduceMotion.addEventListener('change', updateMotionPreference);
  } else if (typeof reduceMotion.addListener === 'function') {
    reduceMotion.addListener(updateMotionPreference);
  }

  promoLinks.forEach(function (link) {
    link.addEventListener('mouseenter', function () {
      link.classList.add('is-paused');
    });

    link.addEventListener('mouseleave', function () {
      if (!reduceMotion.matches) {
        link.classList.remove('is-paused');
      }
    });

    link.addEventListener('focus', function () {
      link.classList.add('is-paused');
    });

    link.addEventListener('blur', function () {
      if (!reduceMotion.matches) {
        link.classList.remove('is-paused');
      }
    });
  });
});
