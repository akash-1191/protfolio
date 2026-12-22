<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center mb-14 reveal">
    <span class="section-pill">
      <i class="fa-solid fa-rocket"></i>
      Featured Work
    </span>
    <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
      Built <span class="text-gradient">Projects</span>
    </h2>
    <p class="mt-3 text-slate-400 max-w-xl mx-auto text-sm sm:text-base">
      Full-stack applications built across .NET Core, Angular, Java EE, and PHP with clean architecture and responsive design.
    </p>
  </div>

  <?php
  $projects = [
    [
      'title' => 'EZRide — Vehicle Rental System',
      'img' => '',
      'banner_icon' => 'fa-car-side',
      'banner_gradient' => 'from-indigo-600/40 via-purple-600/30 to-cyan-600/40',
      'banner_label' => '.NET Core • Angular',
      'alt' => 'EZRide Vehicle Rental Management System',
      'desc' => 'Full-stack vehicle rental platform with per-KM, hourly, and daily billing, admin dashboard (50+ vehicles, 100+ monthly bookings), WhatsApp support, and REST APIs using Controller-Service-Repository architecture.',
      'tags' => ['.NET Core', 'Angular', 'SQL Server', 'REST API', 'Swagger'],
      'github' => 'https://github.com/akash-1191/EZRide_Angular',
      'btn_label' => 'View Code',
    ],
    [
      'title' => 'Career Bridge — Job Portal',
      'img' => '',
      'banner_icon' => 'fa-briefcase',
      'banner_gradient' => 'from-cyan-600/40 via-blue-600/30 to-indigo-600/40',
      'banner_label' => 'Java EE • REST API',
      'alt' => 'Career Bridge role-based job portal',
      'desc' => 'Role-based job portal connecting companies and job seekers with dedicated dashboards, full CRUD REST APIs, and session-based authentication.',
      'tags' => ['JSF', 'EJB', 'JPA', 'REST API'],
      'github' => 'https://github.com/akash-1191/Career_Bridge',
      'btn_label' => 'View Code',
    ],
    [
      'title' => 'BDCS — Blood Distribution & Collection',
      'img' => './image/BDCS.png',
      'alt' => 'BDCS Blood Distribution and Collection System screenshot',
      'desc' => 'Web-based blood donation management platform streamlining donor-recipient matching, real-time request tracking, and hospital blood stock management.',
      'tags' => ['PHP', 'MySQL', 'JavaScript', 'Tailwind CSS'],
      'github' => 'https://github.com/akash-1191',
      'btn_label' => 'GitHub Profile',
    ],
    [
      'title' => 'Reflector Photography',
      'img' => './image/reflector.png',
      'alt' => 'Reflector Photography website screenshot',
      'desc' => 'Responsive photography portfolio and booking showcase with dynamic galleries, smooth transitions, and mobile-first design for weddings, newborns, and matrimonial shoots.',
      'tags' => ['HTML', 'CSS', 'JavaScript', 'PHP'],
      'github' => 'https://github.com/akash-1191/Reflectorphotography',
      'btn_label' => 'View Code',
    ],
  ];
  ?>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto reveal">
    <?php foreach ($projects as $project): ?>
      <article class="glass-card flex flex-col h-full group" data-tilt data-tilt-max="7">
        <!-- Project Thumbnail or 3D Icon Banner -->
        <?php if (!empty($project['img'])): ?>
          <div class="relative overflow-hidden aspect-[16/10] bg-slate-900">
            <img src="<?php echo $project['img']; ?>" alt="<?php echo $project['alt']; ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent" aria-hidden="true"></div>
          </div>
        <?php else: ?>
          <div class="relative overflow-hidden aspect-[16/10] bg-gradient-to-br <?php echo $project['banner_gradient']; ?> flex flex-col items-center justify-center gap-3 border-b border-white/10">
            <div class="w-20 h-20 rounded-2xl bg-slate-950/70 border border-white/15 backdrop-blur-md flex items-center justify-center shadow-2xl transition-transform duration-500 group-hover:scale-110 group-hover:-translate-y-1">
              <i class="fa-solid <?php echo $project['banner_icon']; ?> text-4xl text-cyan-300"></i>
            </div>
            <span class="px-3.5 py-1 rounded-full text-xs font-semibold tracking-wide text-white bg-slate-950/65 border border-white/15 backdrop-blur-md">
              <?php echo $project['banner_label']; ?>
            </span>
          </div>
        <?php endif; ?>

        <!-- Card Body -->
        <div class="p-6 sm:p-7 flex flex-col flex-1 relative z-10 text-left">
          <h3 class="font-display text-xl sm:text-2xl font-bold text-white leading-snug">
            <?php echo $project['title']; ?>
          </h3>

          <p class="mt-3 text-slate-300 text-sm sm:text-base leading-relaxed flex-1">
            <?php echo $project['desc']; ?>
          </p>

          <!-- Tech Tags -->
          <div class="mt-5 flex flex-wrap gap-2">
            <?php foreach ($project['tags'] as $tag): ?>
              <span class="px-3 py-1 rounded-full text-xs font-medium text-cyan-300 bg-cyan-500/10 border border-cyan-400/25">
                <?php echo $tag; ?>
              </span>
            <?php endforeach; ?>
          </div>

          <!-- Action -->
          <div class="mt-6 pt-5 border-t border-slate-800/80">
            <a href="<?php echo $project['github']; ?>" target="_blank" rel="noopener noreferrer" class="btn-3d-primary w-full sm:w-auto">
              <i class="fa-brands fa-github text-lg"></i>
              <span><?php echo $project['btn_label']; ?></span>
            </a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>
