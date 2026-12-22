/* =============================================================================
   AM | Portfolio — Pro Motion System (60fps, GPU-composited, A11y-safe)
   Features: Preloader cascade, smooth eased scroll, scroll parallax,
   3D tilt + glare, magnetic buttons, cursor spotlight, staggered 3D reveals,
   stat counters, and scroll-spy navigation.
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  // 1. Preloader dismiss + orchestrated Hero entrance trigger
  const preloader = document.getElementById('preloader');
  function revealHero() {
    document.body.classList.add('page-ready');
  }

  if (preloader) {
    setTimeout(function () {
      preloader.classList.add('loaded');
      revealHero();
      setTimeout(function () {
        preloader.style.display = 'none';
      }, 720);
    }, 820);
  } else {
    revealHero();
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

  // 3. Scroll Progress, Navbar Glass, Back-to-Top, Scroll-Spy & Subtle Parallax
  const progressBar = document.getElementById('scroll-progress');
  const navbar = document.getElementById('site-navbar');
  const backToTop = document.getElementById('back-to-top');
  const scrollIndicator = document.getElementById('scroll-indicator');
  const heroStage = document.querySelector('.hero-stage');
  const ambientGrid = document.querySelector('.ambient-grid');
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-link[data-section]');

  let parallaxTicking = false;
  function applyParallax(scrollY) {
    if (prefersReduced) return;
    if (heroStage && scrollY < 900) {
      heroStage.style.transform = 'translate3d(0,' + (scrollY * 0.08).toFixed(1) + 'px,0)';
    }
    if (ambientGrid) {
      const shift = Math.min(180, scrollY * 0.05);
      ambientGrid.style.transform =
        'perspective(700px) rotateX(60deg) translate3d(0,' + shift.toFixed(1) + 'px,0)';
    }
  }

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
    if (scrollIndicator) {
      scrollIndicator.style.opacity = scrollTop > 120 ? '0' : '1';
      scrollIndicator.style.pointerEvents = scrollTop > 120 ? 'none' : 'auto';
    }

    let currentId = 'home';
    sections.forEach(function (sec) {
      const rect = sec.getBoundingClientRect();
      if (rect.top <= 170) {
        currentId = sec.id;
      }
    });
    // Guarantee the final section (Contact) highlights when scrolled to the bottom
    if (sections.length > 0 && window.innerHeight + scrollTop >= document.documentElement.scrollHeight - 40) {
      currentId = sections[sections.length - 1].id;
    }
    navLinks.forEach(function (link) {
      link.classList.toggle('active', link.getAttribute('data-section') === currentId);
    });

    if (!parallaxTicking) {
      parallaxTicking = true;
      requestAnimationFrame(function () {
        applyParallax(scrollTop);
        parallaxTicking = false;
      });
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // 4. Custom Silky-Smooth Eased Scroll (Back-to-Top & Anchor Links)
  let scrollAnimId = null;

  function cancelSmoothScroll() {
    if (scrollAnimId !== null) {
      cancelAnimationFrame(scrollAnimId);
      scrollAnimId = null;
      document.documentElement.style.scrollBehavior = '';
    }
  }

  function smoothScrollTo(targetY, duration) {
    if (prefersReduced) {
      window.scrollTo(0, targetY);
      return;
    }
    cancelSmoothScroll();
    const startY = window.scrollY;
    const distance = targetY - startY;
    if (Math.abs(distance) < 2) return;

    const startTime = performance.now();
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

  // Expose smooth scroll-to-top for Thank-You modal button
  window.portfolioScrollToTop = function () {
    const distance = window.scrollY;
    const duration = Math.min(2800, Math.max(1800, distance * 0.72));
    smoothScrollTo(0, duration);
  };

  window.addEventListener('wheel', cancelSmoothScroll, { passive: true });
  window.addEventListener('touchstart', cancelSmoothScroll, { passive: true });

  if (backToTop) {
    backToTop.addEventListener('click', function () {
      const distance = window.scrollY;
      // Extra slow, cinematic glide up to top (2.2s to 3.2s scaled by distance)
      const duration = Math.min(3200, Math.max(2200, distance * 0.78));
      backToTop.classList.add('scale-95');
      setTimeout(function () {
        backToTop.classList.remove('scale-95');
      }, 220);
      smoothScrollTo(0, duration);
    });
  }

  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const href = anchor.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();

      // Use exact live navbar height so the section header never hides under it
      const navOffset = navbar ? navbar.offsetHeight : 80;
      const targetY =
        href === '#home'
          ? 0
          : Math.max(0, Math.round(target.getBoundingClientRect().top + window.scrollY - navOffset));

      // Immediately update active highlight on desktop nav
      const targetId = href.slice(1);
      navLinks.forEach(function (link) {
        link.classList.toggle('active', link.getAttribute('data-section') === targetId);
      });

      smoothScrollTo(targetY, 950);
    });
  });

  // Handle direct visits with a URL hash (e.g. /#projects) after layout settles
  if (window.location.hash && window.location.hash.length > 1) {
    const hashTarget = document.querySelector(window.location.hash);
    if (hashTarget) {
      setTimeout(function () {
        const navOffset = navbar ? navbar.offsetHeight : 80;
        const targetY = Math.max(0, Math.round(hashTarget.getBoundingClientRect().top + window.scrollY - navOffset));
        window.scrollTo(0, targetY);
      }, 900);
    }
  }

  // 5. Staggered 3D Scroll Reveal + Auto-Index Grid Children
  document.querySelectorAll('.reveal').forEach(function (container) {
    const items = container.querySelectorAll('.skill-card, article.glass-card, button.glass-card');
    if (items.length > 0) {
      items.forEach(function (item, idx) {
        item.classList.add('reveal-item');
        item.style.setProperty('--stagger-delay', Math.min(idx * 65, 520) + 'ms');
      });
    }
  });

  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !prefersReduced) {
    const observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      // Low threshold ensures tall stacked grids on mobile phones NEVER stay stuck hidden
      { threshold: 0.04, rootMargin: '0px 0px -10px 0px' }
    );
    reveals.forEach(function (el) {
      observer.observe(el);
    });
    // Safety net: reveal any element already near or above the viewport on load/resize
    setTimeout(function () {
      reveals.forEach(function (el) {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 1.15) {
          el.classList.add('is-visible');
        }
      });
    }, 950);
  } else {
    reveals.forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  // 6. Animated Stat Counters (data-count-to)
  const counters = document.querySelectorAll('[data-count-to]');
  if (counters.length > 0 && 'IntersectionObserver' in window) {
    const counterObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          const endVal = parseInt(el.getAttribute('data-count-to'), 10) || 0;
          const suffix = el.getAttribute('data-suffix') || '';
          const duration = 1100;
          const startTime = performance.now();

          function update(now) {
            const p = Math.min(1, (now - startTime) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(endVal * eased) + suffix;
            if (p < 1) {
              requestAnimationFrame(update);
            } else {
              el.textContent = endVal + suffix;
            }
          }
          requestAnimationFrame(update);
          counterObserver.unobserve(el);
        });
      },
      { threshold: 0.4 }
    );
    counters.forEach(function (c) {
      counterObserver.observe(c);
    });
  }

  // 7. Interactive 3D Tilt + Ambient Glow Spotlight (Desktop mouse AND Mobile touch!)
  if (!prefersReduced) {
    // 7a. Ambient spotlight (follows mouse on desktop; gently orbits on touch mobile)
    const glow = document.createElement('div');
    glow.id = 'cursor-glow';
    glow.setAttribute('aria-hidden', 'true');
    document.body.appendChild(glow);

    let mouseX = window.innerWidth / 2;
    let mouseY = window.innerHeight / 2;
    let glowX = mouseX;
    let glowY = mouseY;
    let glowActive = false;

    if (isFinePointer) {
      document.addEventListener(
        'mousemove',
        function (e) {
          mouseX = e.clientX;
          mouseY = e.clientY;
          if (!glowActive) {
            glowActive = true;
            glow.style.opacity = '1';
          }
        },
        { passive: true }
      );
      document.addEventListener('mouseleave', function () {
        glowActive = false;
        glow.style.opacity = '0';
      });
    } else {
      // Soft ambient spotlight drift on mobile phones
      glow.style.opacity = '0.85';
      let t = 0;
      setInterval(function () {
        t += 0.04;
        mouseX = window.innerWidth * (0.5 + Math.sin(t) * 0.32);
        mouseY = window.innerHeight * (0.45 + Math.cos(t * 0.8) * 0.25);
      }, 40);
    }

    function animateGlow() {
      glowX += (mouseX - glowX) * 0.1;
      glowY += (mouseY - glowY) * 0.1;
      glow.style.transform = 'translate3d(' + (glowX - 260).toFixed(1) + 'px,' + (glowY - 260).toFixed(1) + 'px,0)';
      requestAnimationFrame(animateGlow);
    }
    requestAnimationFrame(animateGlow);

    // 7b. 3D Pointer Tilt + Specular Glare (Mouse hover + Mobile touch drag!)
    document.querySelectorAll('[data-tilt]').forEach(function (card) {
      const maxTilt = parseFloat(card.getAttribute('data-tilt-max') || '10');
      const glare = document.createElement('div');
      glare.className = 'tilt-glare';
      card.appendChild(glare);

      function applyTilt(clientX, clientY) {
        const rect = card.getBoundingClientRect();
        const px = Math.min(1, Math.max(0, (clientX - rect.left) / rect.width));
        const py = Math.min(1, Math.max(0, (clientY - rect.top) / rect.height));
        const rotateY = (px - 0.5) * (maxTilt * 2);
        const rotateX = (0.5 - py) * (maxTilt * 2);

        card.style.transform =
          'perspective(1000px) rotateX(' +
          rotateX.toFixed(2) +
          'deg) rotateY(' +
          rotateY.toFixed(2) +
          'deg) translateZ(8px)';

        glare.style.opacity = '1';
        glare.style.background =
          'radial-gradient(circle at ' +
          (px * 100).toFixed(1) +
          '% ' +
          (py * 100).toFixed(1) +
          '%, rgba(34, 211, 238, 0.22), transparent 55%)';
      }

      function resetTilt() {
        card.style.transform = '';
        glare.style.opacity = '0';
      }

      card.addEventListener('mousemove', function (e) {
        applyTilt(e.clientX, e.clientY);
      });
      card.addEventListener('mouseleave', resetTilt);

      card.addEventListener(
        'touchstart',
        function (e) {
          if (e.touches && e.touches[0]) {
            applyTilt(e.touches[0].clientX, e.touches[0].clientY);
          }
        },
        { passive: true }
      );
      card.addEventListener(
        'touchmove',
        function (e) {
          if (e.touches && e.touches[0]) {
            applyTilt(e.touches[0].clientX, e.touches[0].clientY);
          }
        },
        { passive: true }
      );
      card.addEventListener('touchend', resetTilt, { passive: true });
      card.addEventListener('touchcancel', resetTilt, { passive: true });
    });

    // 7c. Magnetic pull effect on desktop primary buttons & social chips
    if (isFinePointer) {
      document.querySelectorAll('.btn-3d-primary, .social-chip').forEach(function (btn) {
        btn.addEventListener('mousemove', function (e) {
          const rect = btn.getBoundingClientRect();
          const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.18;
          const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.22;
          btn.style.transform = 'translate3d(' + dx.toFixed(1) + 'px,' + dy.toFixed(1) + 'px,0)';
        });
        btn.addEventListener('mouseleave', function () {
          btn.style.transform = '';
        });
      });
    }
  }
});
