document.addEventListener('DOMContentLoaded', function () {
  const btn = document.querySelector('.read-more-btn');
  const container = document.querySelector('.seo-text-container');

  if (!btn || !container) return;

  btn.addEventListener('click', function () {
    const isExpanded = container.classList.toggle('expanded');

    btn.textContent = isExpanded ? 'Згорнути' : 'Читати більше';
    btn.setAttribute('aria-expanded', isExpanded);
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const promoLinks = document.querySelectorAll('.laundry-systems-hero__promo');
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
