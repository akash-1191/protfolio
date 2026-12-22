<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center mb-12 reveal">
    <span class="section-pill">
      <i class="fa-solid fa-bolt"></i>
      Tech Stack
    </span>
    <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
      Professional <span class="text-gradient">Skills</span>
    </h2>
    <p class="mt-3 text-slate-400 max-w-xl mx-auto text-sm sm:text-base">
      Languages, frameworks, and databases I use to build scalable .NET Core, Angular, and full-stack web solutions.
    </p>
  </div>

  <?php
  $skills = [
    ['name' => 'C#', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/csharp/csharp-original.svg', 'class' => ''],
    ['name' => '.NET Core', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/dotnetcore/dotnetcore-original.svg', 'class' => ''],
    ['name' => 'Angular', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/angular/angular-original.svg', 'class' => ''],
    ['name' => 'TypeScript', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg', 'class' => 'rounded-lg'],
    ['name' => 'JavaScript', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg', 'class' => 'rounded-lg'],
    ['name' => 'HTML5', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg', 'class' => ''],
    ['name' => 'CSS3', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg', 'class' => ''],
    ['name' => 'Tailwind CSS', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg', 'class' => ''],
    ['name' => 'MySQL', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg', 'class' => ''],
    ['name' => 'PHP', 'img' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg', 'class' => ''],
  ];
  ?>

  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 sm:gap-5 reveal">
    <?php foreach ($skills as $skill): ?>
      <div class="skill-card" data-tilt data-tilt-max="12">
        <div class="skill-icon-wrap">
          <img src="<?php echo $skill['img']; ?>" alt="<?php echo $skill['name']; ?>" loading="lazy" class="<?php echo $skill['class']; ?>">
        </div>
        <span class="font-display text-sm sm:text-base font-semibold text-slate-100 text-center depth-layer">
          <?php echo $skill['name']; ?>
        </span>
      </div>
    <?php endforeach; ?>
  </div>
</div>
