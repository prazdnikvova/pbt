/**
 * SEO-текст «Читати більше / Згорнути» (блок seo-text).
 */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.seo-block__content').forEach(function (content) {
    const btn = content.querySelector('.read-more-btn');
    const container = content.querySelector('.seo-text-container');

    if (!btn || !container) return;

    btn.addEventListener('click', function () {
      const isExpanded = container.classList.toggle('expanded');

      btn.textContent = isExpanded ? 'Згорнути' : 'Читати більше';
      btn.setAttribute('aria-expanded', isExpanded);
    });
  });
});
