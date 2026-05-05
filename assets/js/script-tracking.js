/**
 * Лід-трекінг: зберігає utm/referrer у sessionStorage і заповнює приховані поля форм
 * (у т.ч. CF7 перед відправкою). Глобальний — форми є на всіх сторінках (попап).
 */
document.addEventListener('DOMContentLoaded', function () {
  const trackingFields = [
    'referrer',
    'landing_page',
    'current_page',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'utm_term',
    'utm_content',
    'utm_id',
    'gclid',
    'fbclid'
  ];

  const url = new URL(window.location.href);
  const storagePrefix = 'pbt_tracking_';

  function getStoredValue(name) {
    return sessionStorage.getItem(storagePrefix + name) || '';
  }

  function setStoredValue(name, value) {
    if (!value) return;

    if (!sessionStorage.getItem(storagePrefix + name)) {
      sessionStorage.setItem(storagePrefix + name, value);
    }
  }

  function initTrackingStorage() {
    setStoredValue('landing_page', window.location.href);
    setStoredValue('referrer', document.referrer);

    trackingFields.forEach(function (fieldName) {
      if (!fieldName.startsWith('utm_') && fieldName !== 'gclid' && fieldName !== 'fbclid') {
        return;
      }

      const value = url.searchParams.get(fieldName);

      if (value) {
        setStoredValue(fieldName, value);
      }
    });
  }

  function getTrackingValue(fieldName) {
    if (fieldName === 'current_page') {
      return window.location.href;
    }

    return getStoredValue(fieldName);
  }

  function fillTrackingFields(form) {
    trackingFields.forEach(function (fieldName) {
      const field = form.elements[fieldName];

      if (!field) return;

      field.value = getTrackingValue(fieldName);
    });
  }

  initTrackingStorage();

  document.querySelectorAll('form').forEach(function (form) {
    fillTrackingFields(form);

    form.addEventListener('submit', function () {
      fillTrackingFields(form);
    });
  });

  document.addEventListener('wpcf7beforesubmit', function (event) {
    if (!event.target) return;

    fillTrackingFields(event.target);
  });
});
