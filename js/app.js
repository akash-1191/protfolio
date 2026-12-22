// Refined lightweight particles.js configuration (desktop & mobile parity!)
(function () {
  var isMobile = window.innerWidth < 768;
  particlesJS('particles-js', {
    particles: {
      number: {
        value: isMobile ? 44 : 58,
        density: {
          enable: true,
          value_area: 850
        }
      },
      color: {
        value: ['#22d3ee', '#818cf8', '#c084fc']
      },
      shape: {
        type: 'circle'
      },
      opacity: {
        value: 0.48,
        random: true
      },
      size: {
        value: 3,
        random: true
      },
      line_linked: {
        enable: true,
        distance: isMobile ? 130 : 155,
        color: '#6366f1',
        opacity: 0.26,
        width: 1
      },
      move: {
        enable: true,
        speed: isMobile ? 1.9 : 2.2,
        direction: 'none',
        random: true,
        straight: false,
        out_mode: 'out',
        bounce: false
      }
    },
    interactivity: {
      detect_on: 'window',
      events: {
        onhover: {
          enable: !isMobile,
          mode: 'grab'
        },
        onclick: {
          enable: true,
          mode: 'push'
        },
        resize: true
      },
      modes: {
        grab: {
          distance: 160,
          line_linked: {
            opacity: 0.45
          }
        },
        push: {
          particles_nb: 2
        }
      }
    },
    retina_detect: true
  });
})();
