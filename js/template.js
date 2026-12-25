document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.querySelector('.mobile-toggle');
  const nav = document.querySelector('.main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!expanded));
      toggle.setAttribute('aria-label', expanded ? 'Open navigation' : 'Close navigation');
      nav.classList.toggle('is-open', !expanded);
    });
  }

  // Make dropdown parent links keyboard-friendly on touch devices.
  document.querySelectorAll('.nav-menu li.parent > a').forEach(function (link) {
    link.addEventListener('focus', function () {
      const submenu = link.parentElement.querySelector(':scope > ul');
      if (submenu) submenu.style.display = 'block';
    });
  });
});