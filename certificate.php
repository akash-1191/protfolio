<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center mb-12 reveal">
    <span class="section-pill">
      <i class="fa-solid fa-award"></i>
      Achievements
    </span>
    <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
      Certificates &amp; <span class="text-gradient">Credentials</span>
    </h2>
    <p class="mt-3 text-slate-400 max-w-xl mx-auto text-sm sm:text-base">
      Tap any certificate to preview it in full resolution.
    </p>
  </div>

  <?php
  $certificates = [
    ['title' => 'Web Development', 'img' => './image/certificate/web_devlopment.jpg'],
    ['title' => 'Internship Certificate', 'img' => './image/certificate/internship.jpeg'],
    ['title' => 'CCC Certificate', 'img' => './image/certificate/CCC_Certificate.jpg'],
    ['title' => 'S.G.M. Achievement', 'img' => './image/certificate/S.G.M.jpeg'],
    ['title' => 'MongoDB Course', 'img' => './image/certificate/mongodb.jpg'],
    ['title' => 'Yoga Certificate', 'img' => './image/certificate/yoga.jpeg'],
    ['title' => 'Resonance Event', 'img' => './image/certificate/resonance.jpg'],
    ['title' => 'UI/UX Design', 'img' => './image/certificate/UIUX.jpg'],
  ];
  ?>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 reveal">
    <?php foreach ($certificates as $cert): ?>
      <button type="button" onclick="openCertModal('<?php echo $cert['img']; ?>', '<?php echo htmlspecialchars($cert['title'], ENT_QUOTES); ?>')" class="glass-card group text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-cyan-400" data-tilt data-tilt-max="9">
        <div class="relative aspect-[4/3] overflow-hidden bg-slate-900">
          <img src="<?php echo $cert['img']; ?>" alt="<?php echo $cert['title']; ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
          <div class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/45 transition-colors duration-300 flex items-center justify-center">
            <span class="opacity-0 group-hover:opacity-100 scale-90 group-hover:scale-100 transition-all duration-300 inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-950/85 border border-cyan-400/50 text-cyan-300 text-xs font-semibold">
              <i class="fa-solid fa-magnifying-glass-plus"></i>
              Preview
            </span>
          </div>
        </div>
        <div class="px-4 py-3.5 flex items-center justify-between gap-2 relative z-10">
          <span class="font-display text-sm font-semibold text-slate-100 truncate"><?php echo $cert['title']; ?></span>
          <i class="fa-solid fa-expand text-slate-500 group-hover:text-cyan-400 text-xs transition-colors"></i>
        </div>
      </button>
    <?php endforeach; ?>
  </div>
</div>

<!-- Lightbox Modal -->
<div id="certModal" class="hidden fixed inset-0 z-[80] bg-slate-950/90 backdrop-blur-md p-4 sm:p-8 flex items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="certModalTitle" onclick="if(event.target === this) closeCertModal()">
  <div class="cert-modal-panel relative max-w-4xl w-full bg-slate-900 border border-slate-700/80 rounded-2xl overflow-hidden shadow-2xl">
    <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-800">
      <h3 id="certModalTitle" class="font-display text-base sm:text-lg font-semibold text-white truncate">Certificate</h3>
      <div class="flex items-center gap-2">
        <a id="certModalLink" href="#" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-cyan-300 bg-cyan-500/10 border border-cyan-400/30 hover:bg-cyan-500/20 transition">
          Open Original
        </a>
        <button type="button" onclick="closeCertModal()" aria-label="Close modal" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 flex items-center justify-center transition">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
    </div>
    <div class="p-3 sm:p-5 bg-slate-950 flex justify-center">
      <img id="certModalImg" src="" alt="" class="max-h-[75vh] w-auto rounded-lg object-contain">
    </div>
  </div>
</div>

<script>
  function openCertModal(src, title) {
    var modal = document.getElementById('certModal');
    var img = document.getElementById('certModalImg');
    var titleEl = document.getElementById('certModalTitle');
    var link = document.getElementById('certModalLink');

    img.src = src;
    img.alt = title;
    titleEl.textContent = title;
    link.href = src;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeCertModal() {
    var modal = document.getElementById('certModal');
    modal.classList.add('hidden');
    document.getElementById('certModalImg').src = '';
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      var modal = document.getElementById('certModal');
      if (modal && !modal.classList.contains('hidden')) {
        closeCertModal();
      }
    }
  });
</script>
