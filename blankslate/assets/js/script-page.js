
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

document.addEventListener('DOMContentLoaded', function () {
  const toggles = document.querySelectorAll('.plans-table__toggle');

  toggles.forEach(function (toggle) {
    toggle.addEventListener('click', function () {
      const targetId = toggle.getAttribute('aria-controls');
      const rows = document.getElementById(targetId);

      if (!rows) return;

      const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

      toggle.setAttribute('aria-expanded', String(!isExpanded));
      rows.hidden = isExpanded;
    });
  });
});
