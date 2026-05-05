/**
 * Акордеон FAQ (блок faq-contakt). Потребує window.pbtSlide зі script-layout.js.
 */
document.addEventListener('DOMContentLoaded', function () {
  var heads = document.querySelectorAll('.faq-item__head');

  if (!heads.length || !window.pbtSlide) return;

  heads.forEach(function (head) {
    head.addEventListener('click', function () {
      var item = head.closest('.faq-item');

      if (!item) return;

      var body = item.querySelector('.faq-item__body');
      var icon = item.querySelector('.faq-item__icon');

      if (item.classList.contains('is-open')) {
        item.classList.remove('is-open');
        if (body) window.pbtSlide.up(body, 200);
        if (icon) icon.textContent = '+';
        return;
      }

      document.querySelectorAll('.faq-item.is-open').forEach(function (openItem) {
        openItem.classList.remove('is-open');
        var openBody = openItem.querySelector('.faq-item__body');
        var openIcon = openItem.querySelector('.faq-item__icon');
        if (openBody) window.pbtSlide.up(openBody, 200);
        if (openIcon) openIcon.textContent = '+';
      });

      item.classList.add('is-open');
      if (body) window.pbtSlide.down(body, 200);
      if (icon) icon.textContent = '×';
    });
  });
});
