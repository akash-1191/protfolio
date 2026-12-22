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
            <label for="contact_number" class="block text-sm font-medium text-slate-300 mb-2">Phone Number</label>
            <input type="tel" class="form-input" name="Phone Number" id="contact_number" placeholder="10-digit mobile number" inputmode="numeric" maxlength="10" required>
          </div>

          <div>
            <label for="message" class="block text-sm font-medium text-slate-300 mb-2">Message</label>
            <textarea name="message" rows="5" class="form-input resize-y" id="message" placeholder="Tell me about your project or opportunity..." required></textarea>
          </div>

          <!-- Inline Status Banner -->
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

<script>
  function showFormStatus(message, type) {
    var box = document.getElementById('formStatus');
    if (!box) return;
    box.className = 'rounded-xl px-4 py-3 text-sm font-medium border ';
    if (type === 'success') {
      box.className += 'bg-emerald-500/15 border-emerald-400/40 text-emerald-200';
    } else {
      box.className += 'bg-rose-500/15 border-rose-400/40 text-rose-200';
    }
    box.textContent = message;
  }

  function validForm(e) {
    e.preventDefault();

    var nameEl = document.getElementById('name');
    var emailEl = document.getElementById('email');
    var phoneEl = document.getElementById('contact_number');
    var messageEl = document.getElementById('message');
    var subjectEl = document.getElementById('emailSubject');

    var name = nameEl.value.trim();
    var email = emailEl.value.trim();
    var contact_number = phoneEl.value.trim();
    var message = messageEl.value.trim();
    var mailFormat = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var contactFormat = /^\d{10}$/;

    if (!name) {
      showFormStatus('Please enter your name.', 'error');
      nameEl.focus();
      return false;
    }
    if (!email || !mailFormat.test(email)) {
      showFormStatus('Please enter a valid email address.', 'error');
      emailEl.focus();
      return false;
    }
    if (!contactFormat.test(contact_number)) {
      showFormStatus('Please enter a valid 10-digit phone number.', 'error');
      phoneEl.focus();
      return false;
    }
    if (!message) {
      showFormStatus('Please write a message before sending.', 'error');
      messageEl.focus();
      return false;
    }

    // Dynamic email subject for cleaner inbox view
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
          showFormStatus('Message sent successfully! Thank you for reaching out.', 'success');
          form.reset();
        } else {
          showFormStatus(data.message || 'Message could not be sent. Please try again.', 'error');
        }
      })
      .catch(function () {
        showFormStatus('Network error. Please check your connection and try again.', 'error');
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHTML;
      });

    return false;
  }
</script>
