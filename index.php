<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>AM | Akash Maurya — .NET &amp; Angular Full Stack Developer</title>
  <link rel="icon" href="./image/Amtab_logo.jpeg">
  <meta name="description" content="Akash R. Maurya — Full Stack Developer specializing in .NET Core, C#, Angular, TypeScript, REST APIs, and MySQL/SQL Server from Surat, Gujarat.">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#05070e">

  <!-- Modern Typography -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- Icons & Tailwind -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Custom 3D Glassmorphic Styles -->
  <link rel="stylesheet" href="./css/demo.css">
  <link rel="stylesheet" href="./css/style.css">
</head>

<body class="bg-[#05070e] text-slate-100 overflow-x-hidden">

  <!-- Scroll Progress Bar -->
  <div id="scroll-progress" aria-hidden="true"></div>

  <!-- Fixed Ambient 3D Grid + Glow Orbs -->
  <div class="ambient-bg" aria-hidden="true">
    <div class="ambient-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
  </div>

  <!-- Sleek Preloader -->
  <div id="preloader" class="fixed inset-0 z-[70] flex flex-col items-center justify-center gap-5 px-4" aria-label="Loading">
    <div class="font-display text-white text-2xl sm:text-3xl md:text-4xl font-bold tracking-[0.35em] sm:tracking-[0.55em]">
      <span class="loader-letter" style="animation-delay:0s">L</span>
      <span class="loader-letter" style="animation-delay:0.1s">O</span>
      <span class="loader-letter" style="animation-delay:0.2s">A</span>
      <span class="loader-letter" style="animation-delay:0.3s">D</span>
      <span class="loader-letter" style="animation-delay:0.4s">I</span>
      <span class="loader-letter" style="animation-delay:0.5s">N</span>
      <span class="loader-letter" style="animation-delay:0.6s">G</span>
    </div>
    <div class="w-36 h-1 rounded-full bg-slate-800 overflow-hidden">
      <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-cyan-400 via-indigo-500 to-purple-500 animate-pulse"></div>
    </div>
  </div>

  <!-- Sticky Glassmorphic Navbar -->
  <header id="site-navbar" class="fixed top-0 inset-x-0 z-50 bg-slate-950/55 backdrop-blur-xl border-b border-slate-800/50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      <!-- Brand -->
      <a href="#home" class="flex items-center gap-3 group">
        <img src="./image/AM_logo.png" class="h-10 w-auto object-contain rounded-md transition-transform duration-300 group-hover:scale-105" alt="AM Logo">
        <span class="font-display font-bold text-lg lg:text-xl tracking-tight text-white hidden sm:inline">Akash <span class="text-gradient">Maurya</span></span>
      </a>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex items-center md:gap-5 lg:gap-7" aria-label="Main navigation">
        <a href="#home" data-section="home" class="nav-link active md:text-sm lg:text-[15.5px]">Home</a>
        <a href="#about" data-section="about" class="nav-link md:text-sm lg:text-[15.5px]">About</a>
        <a href="#skills" data-section="skills" class="nav-link md:text-sm lg:text-[15.5px]">Skills</a>
        <a href="#ressume" data-section="ressume" class="nav-link md:text-sm lg:text-[15.5px]">Resume</a>
        <a href="#projects" data-section="projects" class="nav-link md:text-sm lg:text-[15.5px]">Projects</a>
        <a href="#certificate" data-section="certificate" class="nav-link md:text-sm lg:text-[15.5px]">Certificates</a>
        <a href="#contact" data-section="contact" class="nav-link md:text-sm lg:text-[15.5px]">Contact</a>
        <a href="https://github.com/akash-1191" target="_blank" rel="noopener noreferrer" class="btn-3d-primary !py-2 !px-4 md:text-sm lg:text-[15px] font-semibold !rounded-xl">
          <i class="fa-brands fa-github"></i>
          <span>GitHub</span>
        </a>
      </nav>

      <!-- Mobile Menu Toggle -->
      <button id="menu-toggle" type="button" class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl border border-slate-700/70 bg-slate-900/70 text-slate-100 hover:border-cyan-400/60 hover:text-cyan-300 transition" aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle navigation menu">
        <svg id="menu-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg id="menu-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Mobile Navigation Drawer -->
    <nav id="mobile-menu" class="hidden md:hidden px-4 pb-5 pt-2 bg-slate-950/95 backdrop-blur-2xl border-t border-slate-800/70" aria-label="Mobile navigation">
      <div class="flex flex-col gap-1">
        <a href="#home" class="px-4 py-3.5 text-base rounded-xl text-slate-200 hover:bg-slate-800/70 hover:text-cyan-300 font-medium transition">Home</a>
        <a href="#about" class="px-4 py-3.5 text-base rounded-xl text-slate-200 hover:bg-slate-800/70 hover:text-cyan-300 font-medium transition">About</a>
        <a href="#skills" class="px-4 py-3.5 text-base rounded-xl text-slate-200 hover:bg-slate-800/70 hover:text-cyan-300 font-medium transition">Skills</a>
        <a href="#ressume" class="px-4 py-3.5 text-base rounded-xl text-slate-200 hover:bg-slate-800/70 hover:text-cyan-300 font-medium transition">Resume</a>
        <a href="#projects" class="px-4 py-3.5 text-base rounded-xl text-slate-200 hover:bg-slate-800/70 hover:text-cyan-300 font-medium transition">Projects</a>
        <a href="#certificate" class="px-4 py-3.5 text-base rounded-xl text-slate-200 hover:bg-slate-800/70 hover:text-cyan-300 font-medium transition">Certificates</a>
        <a href="#contact" class="px-4 py-3.5 text-base rounded-xl text-slate-200 hover:bg-slate-800/70 hover:text-cyan-300 font-medium transition">Contact</a>
        <a href="https://github.com/akash-1191" target="_blank" rel="noopener noreferrer" class="btn-3d-primary mt-2 w-full text-base">
          <i class="fa-brands fa-github"></i>
          <span>Visit GitHub</span>
        </a>
      </div>
    </nav>
  </header>

  <!-- Main Content -->
  <main>
    <section id="home" class="overflow-x-clip">
      <?php include_once "mainpage.php"; ?>
    </section>

    <section id="about" class="py-20 sm:py-28">
      <?php include_once "About.php"; ?>
    </section>

    <section id="skills" class="py-20 sm:py-24">
      <?php include_once "Skills.php"; ?>
    </section>

    <section id="ressume" class="py-20 sm:py-24">
      <?php include_once "ressume.php"; ?>
    </section>

    <section id="projects" class="py-20 sm:py-24">
      <?php include_once "project.php"; ?>
    </section>

    <section id="certificate" class="py-20 sm:py-24">
      <?php include_once "certificate.php"; ?>
    </section>

    <section id="contact" class="py-20 sm:py-28">
      <?php include_once "contat.php"; ?>
    </section>
  </main>

  <?php include_once "footer.php"; ?>

  <!-- Floating Back-to-Top Button -->
  <button id="back-to-top" type="button" aria-label="Back to top" class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-40 w-12 h-12 rounded-2xl btn-3d-primary !p-0 opacity-0 pointer-events-none translate-y-4 transition-all duration-300">
    <i class="fa-solid fa-arrow-up"></i>
  </button>

  <!-- Scripts -->
  <script src="particles.js"></script>
  <script src="./js/app.js"></script>
  <script src="./js/script.js"></script>
</body>

</html>
