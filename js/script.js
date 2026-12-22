/* =============================================================================
   AM | Portfolio — Interactive 3D Tilt, Scroll Progress, Navigation & Reveal
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  // 1. Preloader dismiss (fast, never blocks scroll if JS runs late)
  const preloader = document.getElementById('preloader');
  if (preloader) {
    setTimeout(function () {
      preloader.classList.add('loaded');
      setTimeout(function () {
        preloader.style.display = 'none';
      }, 750);
    }, 850);
  }

  // 2. Mobile Navigation Drawer
  const menuToggle = document.getElementById('menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  const menuIconOpen = document.getElementById('menu-icon-open');
  const menuIconClose = document.getElementById('menu-icon-close');

  function closeMobileMenu() {
    if (!mobileMenu || !menuToggle) return;
    mobileMenu.classList.add('hidden');
    menuToggle.setAttribute('aria-expanded', 'false');
    if (menuIconOpen) menuIconOpen.classList.remove('hidden');
    if (menuIconClose) menuIconClose.classList.add('hidden');
  }

  if (menuToggle && mobileMenu) {
    menuToggle.addEventListener('click', function () {
      const isHidden = mobileMenu.classList.toggle('hidden');
      menuToggle.setAttribute('aria-expanded', String(!isHidden));
      if (menuIconOpen) menuIconOpen.classList.toggle('hidden', !isHidden);
      if (menuIconClose) menuIconClose.classList.toggle('hidden', isHidden);
    });

    mobileMenu.querySelectorAll('a[href^="#"]').forEach(function (link) {
      link.addEventListener('click', closeMobileMenu);
    });

    document.addEventListener('click', function (e) {
      if (
        !mobileMenu.classList.contains('hidden') &&
        !mobileMenu.contains(e.target) &&
        !menuToggle.contains(e.target)
      ) {
        closeMobileMenu();
      }
    });
  }

  // 3. Scroll Progress Bar + Navbar backdrop + Back-to-Top + Active Scroll-Spy
  const progressBar = document.getElementById('scroll-progress');
  const navbar = document.getElementById('site-navbar');
  const backToTop = document.getElementById('back-to-top');
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-link[data-section]');

  function onScroll() {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    if (progressBar) {
      const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
      progressBar.style.width = pct + '%';
    }
    if (navbar) {
      if (scrollTop > 36) {
        navbar.classList.add('shadow-2xl', 'border-slate-700/60', 'bg-slate-950/85');
        navbar.classList.remove('bg-slate-950/55', 'border-slate-800/50');
      } else {
        navbar.classList.remove('shadow-2xl', 'border-slate-700/60', 'bg-slate-950/85');
        navbar.classList.add('bg-slate-950/55', 'border-slate-800/50');
      }
    }
    if (backToTop) {
      if (scrollTop > 480) {
        backToTop.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
        backToTop.classList.add('opacity-100', 'translate-y-0');
      } else {
        backToTop.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
        backToTop.classList.remove('opacity-100', 'translate-y-0');
      }
    }

    let currentId = 'home';
    sections.forEach(function (sec) {
      const rect = sec.getBoundingClientRect();
      if (rect.top <= 160) {
        currentId = sec.id;
      }
    });
    navLinks.forEach(function (link) {
      if (link.getAttribute('data-section') === currentId) {
        link.classList.add('active');
      } else {
        link.classList.remove('active');
      }
    });
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Custom silky-smooth eased scroll helper (cancels if user scrolls manually)
  let scrollAnimId = null;

  function cancelSmoothScroll() {
    if (scrollAnimId !== null) {
      cancelAnimationFrame(scrollAnimId);
      scrollAnimId = null;
      document.documentElement.style.scrollBehavior = '';
    }
  }

  function smoothScrollTo(targetY, duration) {
    cancelSmoothScroll();
    const startY = window.scrollY;
    const distance = targetY - startY;
    if (Math.abs(distance) < 2) return;

    const startTime = performance.now();
    // Temporarily disable native CSS smooth scrolling so rAF stays buttery smooth
    document.documentElement.style.scrollBehavior = 'auto';

    function easeInOutCubic(t) {
      return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    function step(now) {
      const elapsed = now - startTime;
      const progress = Math.min(1, elapsed / duration);
      const eased = easeInOutCubic(progress);
      window.scrollTo(0, startY + distance * eased);

      if (progress < 1) {
        scrollAnimId = requestAnimationFrame(step);
      } else {
        scrollAnimId = null;
        document.documentElement.style.scrollBehavior = '';
      }
    }

    scrollAnimId = requestAnimationFrame(step);
  }

  window.addEventListener('wheel', cancelSmoothScroll, { passive: true });
  window.addEventListener('touchstart', cancelSmoothScroll, { passive: true });

  if (backToTop) {
    backToTop.addEventListener('click', function () {
      const distance = window.scrollY;
      // Gentle cinematic glide scaled by scroll depth (1.0s to 1.6s)
      const duration = Math.min(1600, Math.max(1000, distance * 0.45));
      backToTop.classList.add('scale-95');
      setTimeout(function () {
        backToTop.classList.remove('scale-95');
      }, 220);
      smoothScrollTo(0, duration);
    });
  }

  // Smooth eased scrolling for all navbar & CTA anchor links
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const href = anchor.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      const navOffset = 78;
      const targetY = Math.max(0, target.getBoundingClientRect().top + window.scrollY - navOffset);
      smoothScrollTo(targetY, 950);
    });
  });

  // 4. Scroll Reveal via IntersectionObserver
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );
    reveals.forEach(function (el) {
      observer.observe(el);
    });
  } else {
    reveals.forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  // 5. Lightweight 3D Pointer Tilt + Specular Glare (desktop / fine pointer only)
  const canTilt =
    window.matchMedia('(hover: hover) and (pointer: fine)').matches &&
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (canTilt) {
    document.querySelectorAll('[data-tilt]').forEach(function (card) {
      const maxTilt = parseFloat(card.getAttribute('data-tilt-max') || '10');
      const glare = document.createElement('div');
      glare.className = 'tilt-glare';
      card.appendChild(glare);

      card.addEventListener('mousemove', function (e) {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const px = x / rect.width;
        const py = y / rect.height;
        const rotateY = (px - 0.5) * (maxTilt * 2);
        const rotateX = (0.5 - py) * (maxTilt * 2);

        card.style.transform =
          'perspective(1000px) rotateX(' +
          rotateX.toFixed(2) +
          'deg) rotateY(' +
          rotateY.toFixed(2) +
          'deg) translateZ(6px)';

        glare.style.background =
          'radial-gradient(circle at ' +
          (px * 100).toFixed(1) +
          '% ' +
          (py * 100).toFixed(1) +
          '%, rgba(34, 211, 238, 0.16), transparent 55%)';
      });

      card.addEventListener('mouseleave', function () {
        card.style.transform = '';
      });
    });
  }
});
