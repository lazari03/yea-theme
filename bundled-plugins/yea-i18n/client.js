(() => {
  'use strict';
  const messages = window.yeaTranslations || {};
  window.yeaI18n = Object.freeze({
    t(key, variables = {}) {
      let text = messages[key] || key;
      Object.entries(variables).forEach(([name, value]) => { text = text.split('{{' + name + '}}').join(String(value)); });
      return text;
    }
  });
})();

// Native details and links also work without scripting.
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.yea-language-switcher').forEach(menu => {
    document.addEventListener('click', event => {
      if (!menu.contains(event.target)) menu.open = false;
    });
    menu.addEventListener('keydown', event => {
      if (event.key === 'Escape' && menu.open) {
        event.stopPropagation();
        menu.open = false;
        menu.querySelector('summary').focus();
      }
    });
    menu.addEventListener('focusout', event => {
      if (event.relatedTarget && !menu.contains(event.relatedTarget)) menu.open = false;
    });
    menu.querySelectorAll('a[hreflang]').forEach(link => {
      link.addEventListener('click', () => { link.hash = location.hash; });
    });
  });
});
