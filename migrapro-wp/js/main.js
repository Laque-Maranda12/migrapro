/**
 * MIGRAPRO — Main JS
 * Mobile menu, accordion navigation, smooth interactions
 */
document.addEventListener('DOMContentLoaded', () => {
  const burger = document.getElementById('burger');
  const nav = document.getElementById('nav');
  const navClose = document.getElementById('navClose');
  const overlay = document.getElementById('overlay');
  const body = document.body;

  // --- Mobile menu open/close ---
  function openMenu() {
    nav.classList.add('open');
    overlay.classList.add('active');
    body.style.overflow = 'hidden';
    burger.setAttribute('aria-expanded', 'true');
  }

  function closeMenu() {
    nav.classList.remove('open');
    overlay.classList.remove('active');
    body.style.overflow = '';
    burger.setAttribute('aria-expanded', 'false');
  }

  burger.addEventListener('click', openMenu);
  navClose.addEventListener('click', closeMenu);
  overlay.addEventListener('click', closeMenu);

  // --- Mobile accordion navigation ---
  const navItems = document.querySelectorAll('.nav__item[data-dropdown]');

  navItems.forEach(item => {
    const btn = item.querySelector('.nav__link');

    btn.addEventListener('click', () => {
      // Only accordion behavior on mobile
      if (window.innerWidth > 768) return;

      const isOpen = item.classList.contains('open');

      // Close all
      navItems.forEach(other => other.classList.remove('open'));

      // Toggle current
      if (!isOpen) {
        item.classList.add('open');
      }
    });
  });

  // --- Reset on resize ---
  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      if (window.innerWidth > 768) {
        closeMenu();
        navItems.forEach(item => item.classList.remove('open'));
      }
    }, 100);
  });

  // --- Escape key ---
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeMenu();
  });
});
