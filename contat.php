<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center mb-14 reveal">
    <span class="section-pill">
      <i class="fa-solid fa-paper-plane"></i>
      Get In Touch
    </span>
    <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
      Contact <span class="text-gradient">Me</span>
    </h2>
    <p class="mt-3 text-slate-400 max-w-xl mx-auto text-sm sm:text-base">
      Have a project, internship, or freelance idea? Send a message — I'll get back to you soon!
    </p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 max-w-6xl mx-auto items-stretch reveal">

    <!-- Left: Contact Details Cards -->
    <div class="lg:col-span-5 flex flex-col justify-center gap-4 sm:gap-5">
      <a href="tel:6355923492" class="glass-card p-5 sm:p-6 flex items-center gap-4 group" data-tilt data-tilt-max="8">
        <div class="shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-500/20 to-indigo-500/20 border border-cyan-400/30 flex items-center justify-center text-cyan-300 text-2xl group-hover:scale-110 transition-transform depth-layer">
          <i class="fa-solid fa-phone-volume"></i>
        </div>
        <div class="min-w-0 text-left relative z-10">
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Phone</p>
          <p class="mt-1 font-display text-lg font-bold text-white group-hover:text-cyan-300 transition-colors">+91 63559 23492</p>
        </div>
      </a>

      <a href="mailto:mauryaakash0198@gmail.com" class="glass-card p-5 sm:p-6 flex items-center gap-4 group" data-tilt data-tilt-max="8">
        <div class="shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-300 text-2xl group-hover:scale-110 transition-transform depth-layer">
          <i class="fa-solid fa-envelope"></i>
        </div>
        <div class="min-w-0 text-left relative z-10">
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email</p>
          <p class="mt-1 font-display text-base sm:text-lg font-bold text-white break-all group-hover:text-cyan-300 transition-colors">mauryaakash0198@gmail.com</p>
        </div>
      </a>

      <a href="https://www.google.com/maps/place/Mahadev+Nagar+Pandesara/@21.1551426,72.8208662,17z/data=!3m1!4b1!4m6!3m5!1s0x3be04f8d7862b29f:0x121cff71a555d13f!8m2!3d21.1551376!4d72.8234411!16s%2Fg%2F11gxvspwfl?entry=ttu" target="_blank" rel="noopener noreferrer" class="glass-card p-5 sm:p-6 flex items-center gap-4 group" data-tilt data-tilt-max="8">
        <div class="shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 border border-purple-400/30 flex items-center justify-center text-purple-300 text-2xl group-hover:scale-110 transition-transform depth-layer">
          <i class="fa-solid fa-location-dot"></i>
        </div>
        <div class="min-w-0 text-left relative z-10">
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Location</p>
          <p class="mt-1 font-display text-lg font-bold text-white group-hover:text-cyan-300 transition-colors">Pandesara, Surat 394221</p>
        </div>
      </a>
    </div>

    <!-- Right: Glassmorphic Contact Form (Web3Forms) -->
    <div class="lg:col-span-7">
      <div class="glass-card p-6 sm:p-8 lg:p-10 h-full" data-tilt data-tilt-max="3">
        <form method="POST" id="contactForm" action="https://api.web3forms.com/submit" onsubmit="return validForm(event)" class="relative z-10 space-y-5 text-left" novalidate>
          <input type="hidden" name="access_key" value="7c69dc19-a08a-4afa-84ab-4482fc243687">
          <input type="hidden" name="subject" id="emailSubject" value="Portfolio Message To Hiring">
          <input type="hidden" name="from_name" value="AM Portfolio Contact Form">
          <input type="checkbox" name="botcheck" class="hidden" style="display: none;" tabindex="-1" autocomplete="off">

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Full Name</label>
              <input type="text" class="form-input" name="name" id="name" placeholder="Enter your name" required>
            </div>
            <div>
              <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
              <input type="email" class="form-input" name="email" id="email" placeholder="you@example.com" required>
            </div>
          </div>

          <div>
            <div class="flex items-center justify-between mb-2">
              <label for="contact_number" class="block text-sm font-medium text-slate-300">Phone Number <span class="text-xs text-slate-500">(digits only)</span></label>
              <span id="phoneCount" class="text-xs font-semibold text-slate-500 tabular-nums transition-colors">0/10</span>
            </div>
            <input type="tel" class="form-input" name="Phone Number" id="contact_number" placeholder="10-digit mobile number" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" autocomplete="tel" required>
          </div>

          <div>
            <label for="message" class="block text-sm font-medium text-slate-300 mb-2">Message</label>
            <textarea name="message" rows="5" class="form-input resize-y" id="message" placeholder="Tell me about your project or opportunity..." required></textarea>
          </div>

          <!-- Inline Error Banner (success opens the animated Thank-You modal!) -->
          <div id="formStatus" class="hidden rounded-xl px-4 py-3 text-sm font-medium border" role="status" aria-live="polite"></div>

          <button type="submit" id="sendBtn" class="btn-3d-primary w-full !py-3.5 text-base">
            <i class="fa-solid fa-paper-plane"></i>
            <span>Send Message</span>
          </button>
        </form>
      </div>
    </div>

  </div>
</div>

<!-- Unique Animated 3D Thank-You Overlay Modal -->
<div id="thankYouModal" class="hidden fixed inset-0 z-[90] bg-slate-950/85 backdrop-blur-md p-4 flex items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="thankYouHeading" onclick="if(event.target === this) closeThankYou()">
  <div class="thankyou-panel relative max-w-md w-full rounded-3xl bg-gradient-to-br from-slate-900/95 via-slate-950/95 to-indigo-950/90 border border-cyan-400/35 shadow-[0_30px_90px_-15px_rgba(34,211,238,0.4)] overflow-hidden text-center p-8 sm:p-10">

    <!-- Soft ambient corner glow -->
    <div class="pointer-events-none absolute -top-24 -right-24 w-56 h-56 rounded-full bg-cyan-500/20 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-56 h-56 rounded-full bg-purple-500/20 blur-3xl" aria-hidden="true"></div>

    <!-- Animated Confetti Container -->
    <div id="tyConfettiWrap" class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true"></div>

    <!-- Animated Drawing Checkmark Circle -->
    <div class="relative mx-auto w-24 h-24 flex items-center justify-center mb-6">
      <span class="ty-ring-pulse absolute inset-0 rounded-full border-2 border-emerald-400/50"></span>
      <svg class="relative w-24 h-24" viewBox="0 0 52 52" fill="none" aria-hidden="true">
        <defs>
          <linearGradient id="tyGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#22d3ee" />
            <stop offset="55%" stop-color="#34d399" />
            <stop offset="100%" stop-color="#a855f7" />
          </linearGradient>
        </defs>
        <circle class="ty-check-circle" cx="26" cy="26" r="24" stroke="url(#tyGrad)" stroke-width="3" stroke-linecap="round" fill="rgba(16, 185, 129, 0.1)" />
        <path class="ty-check-mark" d="M15 27.5l7 7 15-16" stroke="url(#tyGrad)" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </div>

    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-300 bg-emerald-500/10 border border-emerald-400/30">
      <i class="fa-solid fa-wand-magic-sparkles"></i>
      Message Delivered
    </span>

    <h3 id="thankYouHeading" class="mt-4 font-display text-2xl sm:text-3xl font-bold text-white leading-tight">
      Thank You, <span id="tySenderName" class="text-gradient">Friend</span>!
    </h3>

    <p class="mt-3 text-slate-300 text-sm sm:text-base leading-relaxed">
      Your message has landed safely in Akash's inbox. I'll review it and reply back to you very soon!
    </p>

    <button type="button" onclick="closeThankYou(true)" class="btn-3d-primary mt-7 w-full">
      <i class="fa-solid fa-house"></i>
      <span>Awesome, Back to Home!</span>
    </button>

    <!-- Draining auto-close countdown bar -->
    <div class="absolute bottom-0 inset-x-0 h-1 bg-slate-800/80">
      <div id="tyProgress" class="h-full bg-gradient-to-r from-cyan-400 via-emerald-400 to-purple-500"></div>
    </div>
  </div>
</div>

<script>
  // Strictly allow ONLY digits (0-9, max 10) in Phone Number field (typing, keys & paste)
  (function () {
    var phoneInput = document.getElementById('contact_number');
    var phoneCount = document.getElementById('phoneCount');
    if (!phoneInput) return;

    function updatePhoneUI() {
      var cleaned = phoneInput.value.replace(/\D/g, '').slice(0, 10);
      if (phoneInput.value !== cleaned) {
        phoneInput.value = cleaned;
      }
      if (phoneCount) {
        phoneCount.textContent = cleaned.length === 10 ? '10/10 ✓' : cleaned.length + '/10';
        phoneCount.className =
          'text-xs font-semibold tabular-nums transition-colors ' +
          (cleaned.length === 10 ? 'text-emerald-400' : 'text-slate-500');
      }
    }

    phoneInput.addEventListener('keydown', function (e) {
      var allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Home', 'End'];
      if (allowedKeys.indexOf(e.key) !== -1 || e.ctrlKey || e.metaKey) return;
      if (!/^[0-9]$/.test(e.key)) {
        e.preventDefault();
      }
    });

    phoneInput.addEventListener('input', updatePhoneUI);
    phoneInput.addEventListener('paste', function () {
      setTimeout(updatePhoneUI, 0);
    });
  })();

  var tyAutoTimer = null;

  function spawnConfettiBurst() {
    var wrap = document.getElementById('tyConfettiWrap');
    if (!wrap) return;
    wrap.innerHTML = '';
    var colors = ['#22d3ee', '#34d399', '#818cf8', '#c084fc', '#f472b6', '#fbbf24'];
    var total = 18;
    for (var i = 0; i < total; i++) {
      var dot = document.createElement('span');
      dot.className = 'ty-confetti';
      var angle = (Math.PI * 2 * i) / total + (Math.random() - 0.5) * 0.35;
      var dist = 95 + Math.random() * 85;
      var cx = Math.cos(angle) * dist;
      var cy = Math.sin(angle) * dist - 20;
      var size = 6 + Math.round(Math.random() * 5);
      dot.style.width = size + 'px';
      dot.style.height = size + 'px';
      dot.style.borderRadius = i % 2 === 0 ? '999px' : '2px';
      dot.style.background = colors[i % colors.length];
      dot.style.setProperty('--cx', cx.toFixed(1) + 'px');
      dot.style.setProperty('--cy', cy.toFixed(1) + 'px');
      dot.style.setProperty('--cr', Math.round(Math.random() * 360) + 'deg');
      dot.style.setProperty('--c-delay', (0.08 + Math.random() * 0.2).toFixed(2) + 's');
      wrap.appendChild(dot);
    }
  }

  function openThankYou(senderName) {
    var modal = document.getElementById('thankYouModal');
    var nameTarget = document.getElementById('tySenderName');
    var progress = document.getElementById('tyProgress');
    if (!modal) return;

    // Safely insert user name with textContent (no XSS)
    if (nameTarget) {
      nameTarget.textContent = senderName ? senderName.split(/\s+/)[0] : 'Friend';
    }

    // Restart progress bar animation cleanly
    if (progress) {
      progress.classList.remove('ty-progress-bar');
      void progress.offsetWidth;
      progress.classList.add('ty-progress-bar');
    }

    // Restart panel + SVG checkmark draw animations cleanly on repeat sends
    var panel = modal.querySelector('.thankyou-panel');
    if (panel) {
      panel.style.animation = 'none';
      void panel.offsetWidth;
      panel.style.animation = '';
    }
    var svg = modal.querySelector('svg');
    if (svg && svg.parentNode) {
      svg.parentNode.replaceChild(svg.cloneNode(true), svg);
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    spawnConfettiBurst();

    if (tyAutoTimer) clearTimeout(tyAutoTimer);
    tyAutoTimer = setTimeout(closeThankYou, 5500);
  }

  function closeThankYou(goHome) {
    var modal = document.getElementById('thankYouModal');
    if (!modal || modal.classList.contains('hidden')) return;
    if (tyAutoTimer) {
      clearTimeout(tyAutoTimer);
      tyAutoTimer = null;
    }
    modal.classList.add('hidden');
    document.body.style.overflow = '';

    if (goHome) {
      if (typeof window.portfolioScrollToTop === 'function') {
        window.portfolioScrollToTop();
      } else {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    }
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeThankYou();
    }
  });

  function showFormError(message) {
    var box = document.getElementById('formStatus');
    if (!box) return;
    box.className = 'rounded-xl px-4 py-3 text-sm font-medium border bg-rose-500/15 border-rose-400/40 text-rose-200 form-shake';
    box.textContent = message;
  }

  function hideFormError() {
    var box = document.getElementById('formStatus');
    if (!box) return;
    box.className = 'hidden rounded-xl px-4 py-3 text-sm font-medium border';
    box.textContent = '';
  }

  function validForm(e) {
    e.preventDefault();
    hideFormError();

    var nameEl = document.getElementById('name');
    var emailEl = document.getElementById('email');
    var phoneEl = document.getElementById('contact_number');
    var messageEl = document.getElementById('message');
    var subjectEl = document.getElementById('emailSubject');

    // Enforce digits-only right before submit too
    phoneEl.value = phoneEl.value.replace(/\D/g, '').slice(0, 10);

    var name = nameEl.value.trim();
    var email = emailEl.value.trim();
    var contact_number = phoneEl.value;
    var message = messageEl.value.trim();
    var mailFormat = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var contactFormat = /^\d{10}$/;

    if (!name) {
      showFormError('Please enter your name.');
      nameEl.focus();
      return false;
    }
    if (!email || !mailFormat.test(email)) {
      showFormError('Please enter a valid email address.');
      emailEl.focus();
      return false;
    }
    if (!contactFormat.test(contact_number)) {
      showFormError('Please enter a valid 10-digit phone number (digits only).');
      phoneEl.focus();
      return false;
    }
    if (!message) {
      showFormError('Please write a message before sending.');
      messageEl.focus();
      return false;
    }

    if (subjectEl) {
      subjectEl.value = 'Portfolio Inquiry from ' + name;
    }

    var form = e.target;
    var submitBtn = document.getElementById('sendBtn');
    var originalHTML = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Sending...</span>';

    fetch(form.action, {
      method: 'POST',
      body: new FormData(form)
    })
      .then(function (response) {
        return response.json();
      })
      .then(function (data) {
        if (data.success) {
          form.reset();
          var phoneCount = document.getElementById('phoneCount');
          if (phoneCount) {
            phoneCount.textContent = '0/10';
            phoneCount.className = 'text-xs font-semibold text-slate-500 tabular-nums transition-colors';
          }
          openThankYou(name);
        } else {
          showFormError(data.message || 'Message could not be sent. Please try again.');
        }
      })
      .catch(function () {
        showFormError('Network error. Please check your connection and try again.');
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHTML;
      });

    return false;
  }
</script>
