/**
 * Розгортання груп рядків у таблиці порівняння тарифів (блок comparison-table).
 */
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
