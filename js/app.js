// Refined lightweight particles.js configuration (3D cyber-mesh look)
(function () {
  var isMobile = window.innerWidth < 768;
  particlesJS('particles-js', {
    particles: {
      number: {
        value: isMobile ? 32 : 58,
        density: {
          enable: true,
          value_area: 900
        }
      },
      color: {
        value: ['#22d3ee', '#818cf8', '#c084fc']
      },
      shape: {
        type: 'circle'
      },
      opacity: {
        value: 0.45,
        random: true
      },
      size: {
        value: 3,
        random: true
      },
      line_linked: {
        enable: true,
        distance: isMobile ? 120 : 155,
        color: '#6366f1',
        opacity: 0.24,
        width: 1
      },
      move: {
        enable: true,
        speed: isMobile ? 1.4 : 2.2,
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
          enable: false
        },
        resize: true
      },
      modes: {
        grab: {
          distance: 160,
          line_linked: {
            opacity: 0.45
          }
        }
      }
    },
    retina_detect: true
  });
})();
