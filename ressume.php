<?php
$resumePath = './image/ResumeAkash.pdf';
$resumeVersion = file_exists($resumePath) ? filemtime($resumePath) : time();
$resumeUrl = $resumePath . '?v=' . $resumeVersion;
?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="glass-card p-7 sm:p-10 lg:p-12 text-center reveal" data-tilt data-tilt-max="4">
    <div class="relative z-10">
      <span class="section-pill">
        <i class="fa-solid fa-file-lines"></i>
        Curriculum Vitae
      </span>
      <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
        My <span class="text-gradient">Resume</span>
      </h2>
      <p class="mt-3 text-slate-400 max-w-lg mx-auto text-sm sm:text-base">
        Preview my education, technical stack, and project experience — or download a PDF copy directly.
      </p>

      <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
        <button id="toggleResumeBtn" type="button" onclick="toggleResume()" class="btn-3d-primary w-full sm:w-auto">
          <i class="fa-solid fa-eye"></i>
          <span>Preview Resume</span>
        </button>
        <a href="<?php echo $resumeUrl; ?>" download="Akash_Maurya_Resume.pdf" class="btn-3d-secondary w-full sm:w-auto">
          <i class="fa-solid fa-download"></i>
          <span>Download PDF</span>
        </a>
        <a href="<?php echo $resumeUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn-3d-secondary w-full sm:w-auto">
          <i class="fa-solid fa-arrow-up-right-from-square"></i>
          <span>Open in New Tab</span>
        </a>
      </div>

      <div id="resumeViewer" class="hidden mt-8">
        <iframe id="pdfIframe" class="resume-frame" title="Akash Maurya Resume PDF"></iframe>
      </div>
    </div>
  </div>
</div>

<script>
  var resumePdfUrl = <?php echo json_encode($resumeUrl); ?>;

  function toggleResume() {
    var viewer = document.getElementById('resumeViewer');
    var iframe = document.getElementById('pdfIframe');
    var btn = document.getElementById('toggleResumeBtn');

    if (window.innerWidth <= 768) {
      window.open(resumePdfUrl, '_blank', 'noopener,noreferrer');
      return;
    }

    var isHidden = viewer.classList.contains('hidden');
    if (isHidden) {
      iframe.src = resumePdfUrl;
      viewer.classList.remove('hidden');
      btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i><span>Hide Preview</span>';
    } else {
      viewer.classList.add('hidden');
      iframe.src = '';
      btn.innerHTML = '<i class="fa-solid fa-eye"></i><span>Preview Resume</span>';
    }
  }
</script>
