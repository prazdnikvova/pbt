/**
 * Вертикальні таби «Наша екосистема» (блок vertical-tabs).
 */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.js-ecosystem-tabs').forEach(function (tabs) {
    const items = tabs.querySelectorAll('.ecosystem-item');

    items.forEach(function (item) {
      const button = item.querySelector('.ecosystem-tab');

      button.addEventListener('click', function () {
        items.forEach(function (currentItem) {
          const isActive = currentItem === item;
          const currentButton = currentItem.querySelector('.ecosystem-tab');
          const currentPanel = currentItem.querySelector('.ecosystem-panel');

          currentItem.classList.toggle('is-active', isActive);
          currentButton.setAttribute('aria-expanded', String(isActive));
          currentPanel.setAttribute('aria-hidden', String(!isActive));
        });
      });
    });
  });
});
