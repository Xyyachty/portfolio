@extends('layouts.app')

@php
  /*
  |--------------------------------------------------------------------------
  | Teams
  |--------------------------------------------------------------------------
  | Put your teammates here. Each entry can be a plain name, or
  | ['name' => 'Juan Dela Cruz', 'role' => 'Editor'] to show a role in the
  | project details. Leave the list empty ([]) for solo projects.
  */
  $teams = [
    'simbahan'   => [],
    'almost-you' => [],
    'jumpy'      => [],
    'baranggay'  => [],
    'pad'        => [],
    'nexy'       => [],
    'capstone'   => [],
    'snapshot'   => [],
  ];

  /*
  |--------------------------------------------------------------------------
  | Projects
  |--------------------------------------------------------------------------
  | action: 'modal' opens the details window, 'poster' opens the image
  | full screen, null means the card is not clickable.
  */
  $projects = [
    'simbahan-poster' => [
      'number' => '01', 'type' => 'Poster', 'title' => 'The Simbahan',
      'description' => 'Movie poster for a short film produced as part of a 3rd year multimedia project.',
      'image' => 'poster1.png', 'action' => 'poster', 'team' => $teams['simbahan'],
    ],
    'simbahan-trailer' => [
      'number' => '01', 'type' => 'Trailer', 'title' => 'The Simbahan',
      'description' => 'Official trailer for a short film produced as part of a 3rd year multimedia project.',
      'video' => 'simbahan-trailer.mp4', 'poster' => 'poster1.png', 'team' => $teams['simbahan'],
    ],
    'almost-you-poster' => [
      'number' => '02', 'type' => 'Poster', 'title' => 'ALMOST YOU',
      'description' => 'Movie poster for a short film produced as part of a 3rd year multimedia project.',
      'image' => 'POSTER-2ND MOVIE-RecoveredFINALLLLLL.png', 'action' => 'poster', 'team' => $teams['almost-you'],
    ],
    'almost-you-trailer' => [
      'number' => '02', 'type' => 'Trailer', 'title' => 'ALMOST YOU',
      'description' => 'Official trailer for a short film produced as part of a 3rd year multimedia project.',
      'video' => 'almost-you-trailer.mp4', 'poster' => 'POSTER-2ND MOVIE-RecoveredFINALLLLLL.png', 'team' => $teams['almost-you'],
    ],
    'jumpy' => [
      'number' => '03', 'type' => 'Event-driven programming', 'title' => 'Jumpy Game',
      'description' => 'A fun jumping game developed as part of a 3rd year multimedia project.',
      'image' => 'jumpy.png', 'tech' => ['Python', 'Pygame'], 'game' => true, 'team' => $teams['jumpy'],
    ],
    'baranggay' => [
      'number' => '04', 'type' => 'Software Development', 'title' => 'Baranggay System',
      'description' => 'A baranggay management system developed as part of a 3rd year software development output.',
      'details' => 'A baranggay management system developed as part of a 3rd year software development output.',
      'image' => 'baranggay.png', 'tech' => ['Laravel', 'MySQL'],
      'action' => 'modal', 'cta' => 'View Project', 'team' => $teams['baranggay'],
    ],
    'pad' => [
      'number' => '05', 'type' => 'Software Development', 'title' => 'PAD System',
      'description' => 'A system project integrated with IoT devices developed as part of a 3rd year software development output.',
      'details' => 'A system project integrated with IoT devices developed as part of a 3rd year software development output. Features smart rice cooker monitoring (KAMOLO) with temperature sensors and LCD display, and smart house automation (BUO) with keypad and fingerprint access control. This project won the Best in IoT Innovation Award at Southern Philippines College during the 2nd Semester of S.Y. 2025-2026, recognizing creativity, successful integration, and innovation in the field of Internet of Things (IoT).',
      'image' => 'pad.png', 'tech' => ['Laravel', 'MySQL', 'IoT'], 'modalTech' => ['Laravel', 'MySQL', 'IoT', 'Arduino'],
      'action' => 'modal', 'cta' => 'View More', 'team' => $teams['pad'],
      'award' => 'Best in IoT Innovation Award - Southern Philippines College (S.Y. 2025-2026)',
      'iot' => [
        ['image' => 'IOT_KAMOLO.jpg', 'title' => 'IOT KAMOLO', 'alt' => 'IOT KAMOLO - Smart Rice Cooker'],
        ['image' => 'IOT_BUO.jpg',    'title' => 'IOT BUO',    'alt' => 'IOT BUO - Smart House'],
      ],
    ],
    'nexy' => [
      'number' => '07', 'type' => 'System', 'title' => "Nexy's Resto",
      'description' => 'Online restaurant reservation system with table booking, menu ordering, and reservation history.',
      'details' => "Online restaurant reservation system for Nexy's Resto featuring table booking with real-time availability, menu browsing with prices, online ordering, reservation history tracking, and customer feedback. Designed to make dining reservations quick and convenient.",
      'image' => 'Nexy.png', 'tech' => ['Java', 'MySQL', 'NetBeans'], 'modalTech' => ['Java', 'MySQL', 'NetBeans', 'Swing GUI'],
      'gallery' => ['Nexy.png', 'Nexy 1.png', 'Nexy 2 .png', 'Nexy 3.png', 'Nexy 4.png', 'Nexy 5.png'],
      'action' => 'modal', 'team' => $teams['nexy'],
    ],
    'capstone' => [
      'number' => '08', 'type' => 'Capstone Project', 'title' => 'SPC Hotel — Hotel Management System',
      'description' => 'A web-based simulation platform where hospitality students build hotel concepts, manage real operations, and collaborate across departments with faculty guidance.',
      'details' => 'Hotel Management System: A Web-Based Simulation Platform for Hospitality Students. Built for the College of Hospitality & Tourism Management, it gives students an interactive space to build hotel concepts, manage real operations, and collaborate across departments with faculty guidance. Students experience real-world hotel workflows and scenarios, apply what they learn through hands-on simulation, and work together in a safe, risk-free environment while building skills for a career in hospitality.',
      'image' => 'landingpage-hms-capstone.png', 'tech' => [],
      'link' => 'https://hms-9ojw.onrender.com/',
      'sections' => [
        ['heading' => 'System Deployment', 'items' => [
          ['image' => 'System_Deployment_HMS.jpg', 'title' => 'Deployment Day', 'alt' => 'System deployment of the SPC Hotel Hotel Management System'],
        ]],
        ['heading' => 'User Testing', 'items' => [
          ['image' => 'User_Testing.jpg',  'title' => 'User Testing 1', 'alt' => 'User testing session of the SPC Hotel Hotel Management System'],
          ['image' => 'User_Testing1.jpg', 'title' => 'User Testing 2', 'alt' => 'User testing session of the SPC Hotel faculty dashboard'],
        ]],
      ],
      'action' => 'modal', 'cta' => 'View Project', 'team' => $teams['capstone'],
    ],
    'snapshot' => [
      'number' => '09', 'type' => 'Mobile & Desktop App', 'title' => 'Snapshot — Photobooth Booking App',
      'description' => 'A photobooth booking app for mobile and desktop: choose a package, reserve your date, and make your event more fun and memorable.',
      'details' => 'Snapshot is a photobooth booking app built with Ionic that runs on both mobile and desktop and lets customers book a photobooth in seconds. Users choose a package, reserve their event date, track their booking status and downpayment (GCash, bank, or card), and get AI-assisted package suggestions plus a built-in assistant to help along the way.',
      'image' => 'ionic deskstop mdoe.png', 'inset' => 'ionic-mobile.png', 'tech' => ['Ionic'],
      'gallery' => [
        ['src' => 'ionic deskstop mdoe.png', 'fit' => 'cover'],
        ['src' => 'ionic-mobile.png', 'fit' => 'contain'],
      ],
      'action' => 'modal', 'cta' => 'View Project', 'team' => $teams['snapshot'],
    ],
  ];

  // Normalize team members: name, role, initials, avatar hue.
  foreach ($projects as &$project) {
    $project['team'] = array_map(function ($m) {
      $m = is_array($m) ? $m : ['name' => $m];
      $words = preg_split('/\s+/', trim($m['name']));
      $initials = strtoupper(mb_substr($words[0], 0, 1) . (count($words) > 1 ? mb_substr(end($words), 0, 1) : ''));
      return [
        'name' => $m['name'],
        'role' => $m['role'] ?? null,
        'initials' => $initials,
        'hue' => crc32($m['name']) % 360,
      ];
    }, $project['team'] ?? []);
  }
  unset($project);

  // Year / category layout.
  $years = [
    '4th' => ['label' => '4th Year', 'items' => ['capstone', 'snapshot']],
    '3rd' => ['label' => '3rd Year', 'categories' => [
      'movies' => ['label' => 'Multimedia', 'items' => ['simbahan-poster', 'simbahan-trailer', 'almost-you-poster', 'almost-you-trailer']],
      'game'   => ['label' => 'Event-driven programming', 'items' => ['jumpy']],
      'system' => ['label' => 'System', 'items' => ['baranggay', 'pad']],
    ]],
    '2nd' => ['label' => '2nd Year', 'items' => ['nexy']],
    '1st' => ['label' => '1st Year', 'empty' => '1st year projects are still being gathered — check back soon.'],
  ];

  // Data for the details window.
  $modalData = [];
  foreach ($projects as $key => $p) {
    if (($p['action'] ?? null) !== 'modal') continue;
    $modalData[$key] = [
      'number' => $p['number'],
      'type' => $p['type'],
      'title' => $p['title'],
      'details' => $p['details'] ?? $p['description'],
      'image' => asset($p['image']),
      'fit' => $p['fit'] ?? 'cover',
      // Gallery entries: a file name, or ['src' => file, 'fit' => 'cover'|'contain'].
      'gallery' => array_map(fn ($g) => is_array($g)
        ? ['src' => asset($g['src']), 'fit' => $g['fit'] ?? 'cover']
        : ['src' => asset($g), 'fit' => 'cover'], $p['gallery'] ?? []),
      'tech' => $p['modalTech'] ?? $p['tech'] ?? [],
      'team' => $p['team'],
      'award' => $p['award'] ?? null,
      'link' => $p['link'] ?? null,
      // Photo sections shown under the details (IoT devices, deployment, testing, ...).
      'sections' => array_map(fn ($sec) => [
        'heading' => $sec['heading'],
        'items' => array_map(fn ($i) => ['image' => asset($i['image']), 'title' => $i['title'], 'alt' => $i['alt']], $sec['items']),
      ], array_merge(
        !empty($p['iot']) ? [['heading' => 'IoT Integration', 'items' => $p['iot']]] : [],
        $p['sections'] ?? []
      )),
    ];
  }
@endphp

@push('styles')
<style>
  .projects-orb-1 {
    width: 40rem; height: 40rem; top: -12rem; right: -12rem;
    background: radial-gradient(circle, rgba(255,255,255,0.08), transparent 70%);
    animation: hero-drift 22s ease-in-out infinite;
  }
  .projects-orb-2 {
    width: 34rem; height: 34rem; top: 45%; left: -16rem;
    background: radial-gradient(circle, rgba(161,161,170,0.10), transparent 70%);
    animation: hero-drift 26s ease-in-out infinite reverse;
  }

</style>
@include('partials.card-styles')
<style>
  /* Team */
  .team-avatar {
    width: 2rem; height: 2rem; border-radius: 9999px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 10px; font-weight: 600; letter-spacing: 0.02em; color: #fff;
    background: hsl(var(--h, 0) 35% 30%);
    border: 2px solid #0c0c0e;
  }
  .team-avatar-more { background: #27272a; color: #a1a1aa; }
  .team-chip {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.6rem 0.9rem 0.6rem 0.6rem;
    border: 1px solid rgba(39,39,42,0.9);
    background: rgba(24,24,27,0.5);
  }
</style>
@endpush

@section('content')
  <!-- ==================== PROJECTS ==================== -->
  <section id="projects" class="relative pt-40 md:pt-48 pb-24 md:pb-32 overflow-clip">
    <!-- Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
      <div class="hero-grid absolute inset-0 opacity-70"></div>
      <div class="hero-orb projects-orb-1"></div>
      <div class="hero-orb projects-orb-2"></div>
    </div>

    <div class="relative z-10 max-w-screen-xl mx-auto px-6">
      <!-- Header -->
      <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8 mb-14 md:mb-16">
        <div>
          <div class="fade-up flex items-center gap-4 mb-6">
            <span class="w-10 h-px bg-gradient-to-r from-zinc-500 to-zinc-800"></span>
            <span class="text-[10px] font-normal tracking-[0.15em] uppercase text-zinc-500">Projects</span>
          </div>
          <h2 class="fade-up font-display text-5xl md:text-7xl lg:text-8xl font-medium leading-[0.95] tracking-tighter">
            <span class="hero-gradient-text inline-block pb-2">My Projects</span>
          </h2>
        </div>
        <p class="fade-up border-l-2 border-white/80 pl-6 text-zinc-400 font-light text-base md:text-lg leading-relaxed max-w-md">
          Here are some of the projects I've worked on during my academic journey. Each project showcases my skills in software development, problem-solving, and creativity. From web applications to mobile apps, these projects reflect my dedication to learning and growing as a developer.
        </p>
      </div>

      <!-- Year Tabs -->
      <div class="fade-up mb-10 md:mb-12 overflow-x-auto no-scrollbar">
        <div class="inline-flex gap-1 p-1 border border-zinc-800 bg-zinc-900/40 backdrop-blur-md" role="tablist">
          @foreach ($years as $yearKey => $year)
            <button type="button" role="tab" data-year-tab="{{ $yearKey }}" class="year-tab {{ $loop->first ? 'is-active' : '' }} px-4 sm:px-6 py-2.5 text-xs sm:text-sm font-medium tracking-wide">
              {{ $year['label'] }}
            </button>
          @endforeach
        </div>
      </div>

      <!-- Year Panels -->
      @foreach ($years as $yearKey => $year)
        <div data-year-panel="{{ $yearKey }}" class="year-panel {{ $loop->first ? '' : 'hidden' }}">

          @if (!empty($year['empty']))
            <div class="flex flex-col items-center justify-center py-24 px-6 text-center border border-dashed border-zinc-800 bg-zinc-900/20">
              <span class="w-16 h-16 flex items-center justify-center border border-zinc-800 text-zinc-500 mb-5">
                <span class="iconify" data-icon="lucide:folder-open" data-width="28"></span>
              </span>
              <p class="text-zinc-500 text-sm tracking-wide">{{ $year['empty'] }}</p>
            </div>

          @elseif (!empty($year['categories']))
            <!-- Category Tabs -->
            <div class="mb-10 overflow-x-auto no-scrollbar">
              <div class="inline-flex gap-2" role="tablist">
                @foreach ($year['categories'] as $catKey => $cat)
                  <button type="button" role="tab" data-cat-tab="{{ $yearKey }}-{{ $catKey }}" data-cat-group="{{ $yearKey }}" class="cat-tab {{ $loop->first ? 'is-active' : '' }} inline-flex items-center gap-2.5 px-4 py-2.5 text-xs sm:text-sm font-medium tracking-wide">
                    {{ $cat['label'] }}
                    <span class="tab-count">{{ count($cat['items']) }}</span>
                  </button>
                @endforeach
              </div>
            </div>

            @foreach ($year['categories'] as $catKey => $cat)
              <div data-cat-panel="{{ $yearKey }}-{{ $catKey }}" data-cat-group="{{ $yearKey }}" class="cat-panel {{ $loop->first ? '' : 'hidden' }}">
                <div class="grid md:grid-cols-2 gap-6 md:gap-8">
                  @foreach ($cat['items'] as $key)
                    @include('partials.project-card', ['key' => $key, 'p' => $projects[$key]])
                  @endforeach
                </div>
              </div>
            @endforeach

          @else
            <div class="grid md:grid-cols-2 gap-6 md:gap-8">
              @foreach ($year['items'] as $key)
                @include('partials.project-card', ['key' => $key, 'p' => $projects[$key]])
              @endforeach
            </div>
          @endif

        </div>
      @endforeach
    </div>
  </section>

  <!-- ==================== PROJECT DETAILS WINDOW ==================== -->
  <div id="projectModal" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="pm-backdrop absolute inset-0 bg-black/80 backdrop-blur-md" data-modal-close></div>
    <div class="relative z-10 h-full overflow-y-auto no-scrollbar" data-modal-close-area>
      <div class="min-h-full flex items-center justify-center p-0 sm:p-6" data-modal-close-area>
        <div class="pm-panel relative max-w-4xl w-full bg-[#09090b] border border-zinc-800 shadow-2xl">
          <!-- Media -->
          <div class="relative aspect-video bg-zinc-900 overflow-hidden">
            <img id="modalImg" src="" alt="" class="w-full h-full object-cover">
            <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, #09090b, transparent 45%)"></div>
            <span id="modalNumber" class="project-badge absolute top-4 left-4"></span>
            <button type="button" class="pm-close absolute top-4 right-4" data-modal-close aria-label="Close">
              <span class="iconify" data-icon="lucide:x" data-width="18"></span>
            </button>
          </div>
          <div id="modalGallery" class="hidden px-6 md:px-10 -mt-8 relative z-10">
            <div class="flex gap-2 overflow-x-auto no-scrollbar pb-1"></div>
          </div>

          <!-- Content -->
          <div class="p-6 md:p-10">
            <span id="modalType" class="block text-[10px] tracking-[0.15em] uppercase text-zinc-500 mb-3"></span>
            <h3 id="modalTitle" class="font-display text-3xl md:text-5xl font-medium tracking-tighter mb-5"></h3>
            <p id="modalDescription" class="text-zinc-400 font-light leading-relaxed md:text-lg mb-8"></p>

            <a id="modalLink" href="#" target="_blank" rel="noopener noreferrer" class="hero-btn-primary hidden items-center gap-2 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-6 py-3.5 hover:bg-zinc-200 mb-8">
              <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-500 opacity-60"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-green-600"></span>
              </span>
              Visit Live Site
              <span class="iconify" data-icon="lucide:arrow-up-right" data-width="14"></span>
            </a>

            <div id="modalAward" class="hidden mb-8 p-5 border border-amber-400/30 bg-amber-400/5">
              <div class="flex items-center gap-4">
                <span class="w-11 h-11 flex-shrink-0 flex items-center justify-center border border-amber-400/40 text-amber-400">
                  <span class="iconify" data-icon="lucide:award" data-width="22"></span>
                </span>
                <div>
                  <span class="block text-[10px] font-medium tracking-[0.15em] text-amber-400 uppercase mb-0.5">Award</span>
                  <p id="modalAwardText" class="text-sm text-zinc-200"></p>
                </div>
              </div>
            </div>

            <div id="modalTechWrap" class="mb-8">
              <h4 class="text-[10px] tracking-[0.15em] uppercase text-zinc-500 mb-3">Built with</h4>
              <div id="modalTech" class="flex flex-wrap gap-2"></div>
            </div>

            <div id="modalTeamWrap" class="hidden mb-8">
              <h4 class="text-[10px] tracking-[0.15em] uppercase text-zinc-500 mb-3">With my team</h4>
              <div id="modalTeam" class="grid sm:grid-cols-2 gap-3"></div>
            </div>

            <div id="modalSections" class="space-y-8"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ==================== POSTER WINDOW ==================== -->
  <div id="posterModal" class="fixed inset-0 z-[70] hidden" role="dialog" aria-modal="true">
    <div class="pm-backdrop absolute inset-0 bg-black/90 backdrop-blur-md" data-poster-close></div>
    <div class="relative z-10 h-full flex items-center justify-center p-6" data-poster-close>
      <button type="button" class="pm-close absolute top-6 right-6" data-poster-close aria-label="Close">
        <span class="iconify" data-icon="lucide:x" data-width="20"></span>
      </button>
      <img id="posterModalImg" src="" alt="" class="pm-panel max-h-[90vh] max-w-full object-contain shadow-2xl">
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const PROJECTS = @json($modalData);

  // ---------- Tabs ----------
  document.querySelectorAll('[data-year-tab]').forEach((tab) => {
    tab.addEventListener('click', () => {
      const year = tab.dataset.yearTab;
      document.querySelectorAll('[data-year-tab]').forEach((t) => t.classList.toggle('is-active', t === tab));
      document.querySelectorAll('[data-year-panel]').forEach((panel) => {
        const show = panel.dataset.yearPanel === year;
        panel.classList.toggle('hidden', !show);
        if (show) replayIn(panel);
      });
    });
  });

  document.querySelectorAll('[data-cat-tab]').forEach((tab) => {
    tab.addEventListener('click', () => {
      const group = tab.dataset.catGroup;
      const target = tab.dataset.catTab;
      document.querySelectorAll(`[data-cat-tab][data-cat-group="${group}"]`).forEach((t) => t.classList.toggle('is-active', t === tab));
      document.querySelectorAll(`[data-cat-panel][data-cat-group="${group}"]`).forEach((panel) => {
        const show = panel.dataset.catPanel === target;
        panel.classList.toggle('hidden', !show);
        if (show) replayIn(panel);
      });
    });
  });

  function replayIn(el) {
    el.classList.remove('panel-in');
    void el.offsetWidth;
    el.classList.add('panel-in');
    el.querySelectorAll('.fade-up').forEach((f) => f.classList.add('visible'));
  }

  // ---------- Helpers ----------
  function el(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
  }

  function showWindow(win) {
    win.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => requestAnimationFrame(() => win.classList.add('is-open')));
  }

  function hideWindow(win) {
    if (win.classList.contains('hidden')) return;
    win.classList.remove('is-open');
    setTimeout(() => {
      win.classList.add('hidden');
      if (document.querySelectorAll('#projectModal:not(.hidden), #posterModal:not(.hidden)').length === 0) {
        document.body.style.overflow = '';
      }
    }, 250);
  }

  // ---------- Project details window ----------
  const projectModal = document.getElementById('projectModal');

  function openProjectModal(key) {
    const p = PROJECTS[key];
    if (!p) return;

    const img = document.getElementById('modalImg');
    img.src = p.image;
    img.className = p.fit === 'contain' ? 'w-full h-full object-contain p-6' : 'w-full h-full object-cover';
    img.alt = p.title;
    document.getElementById('modalNumber').textContent = `Project ${p.number}`;
    document.getElementById('modalType').textContent = p.type;
    document.getElementById('modalTitle').textContent = p.title;
    document.getElementById('modalDescription').textContent = p.details;

    // Gallery
    const gallery = document.getElementById('modalGallery');
    const strip = gallery.firstElementChild;
    strip.innerHTML = '';
    gallery.classList.toggle('hidden', p.gallery.length < 2);
    p.gallery.forEach(({ src, fit }, i) => {
      const btn = el('button', 'pm-thumb flex-shrink-0 w-24 md:w-28 aspect-video overflow-hidden bg-zinc-900' + (i === 0 ? ' is-active' : ''));
      btn.type = 'button';
      const t = el('img', fit === 'contain' ? 'w-full h-full object-contain p-1' : 'w-full h-full object-cover');
      t.src = src;
      t.alt = `${p.title} screenshot ${i + 1}`;
      t.loading = 'lazy';
      btn.appendChild(t);
      btn.addEventListener('click', () => {
        img.src = src;
        img.className = fit === 'contain' ? 'w-full h-full object-contain p-6' : 'w-full h-full object-cover';
        strip.querySelectorAll('.pm-thumb').forEach((b) => b.classList.toggle('is-active', b === btn));
      });
      strip.appendChild(btn);
    });

    // Tech
    const tech = document.getElementById('modalTech');
    tech.innerHTML = '';
    p.tech.forEach((t) => tech.appendChild(el('span', 'tech-chip', t)));
    document.getElementById('modalTechWrap').classList.toggle('hidden', p.tech.length === 0);

    // Team
    const team = document.getElementById('modalTeam');
    team.innerHTML = '';
    p.team.forEach((m) => {
      const chip = el('div', 'team-chip');
      const avatar = el('span', 'team-avatar w-10 h-10 text-xs', m.initials);
      avatar.style.setProperty('--h', m.hue);
      const info = el('div', 'min-w-0');
      info.appendChild(el('span', 'block text-sm text-zinc-200 truncate', m.name));
      if (m.role) info.appendChild(el('span', 'block text-[11px] text-zinc-500 truncate', m.role));
      chip.append(avatar, info);
      team.appendChild(chip);
    });
    document.getElementById('modalTeamWrap').classList.toggle('hidden', p.team.length === 0);

    // Award
    document.getElementById('modalAward').classList.toggle('hidden', !p.award);
    document.getElementById('modalAwardText').textContent = p.award || '';

    // Live site
    const link = document.getElementById('modalLink');
    link.classList.toggle('hidden', !p.link);
    link.classList.toggle('inline-flex', !!p.link);
    if (p.link) link.href = p.link;

    // Photo sections (IoT devices, deployment, user testing, ...)
    const sections = document.getElementById('modalSections');
    sections.innerHTML = '';
    p.sections.forEach((section) => {
      const wrap = el('div');
      wrap.appendChild(el('h4', 'text-[10px] tracking-[0.15em] uppercase text-zinc-500 mb-3', section.heading));
      const grid = el('div', 'grid gap-4 ' + (section.items.length === 1 ? 'grid-cols-1' : 'grid-cols-2'));
      section.items.forEach((item) => {
        const card = el('button', 'group text-left');
        card.type = 'button';
        const frame = el('div', 'relative overflow-hidden bg-zinc-800 mb-2 border border-zinc-800 ' + (section.items.length === 1 ? 'aspect-[16/9]' : 'aspect-[4/3]'));
        const pic = el('img', 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500');
        pic.src = item.image;
        pic.alt = item.alt;
        pic.loading = 'lazy';
        const zoom = el('span', 'absolute top-3 right-3 w-8 h-8 flex items-center justify-center bg-black/60 border border-white/15 text-white opacity-0 group-hover:opacity-100 transition-opacity');
        zoom.innerHTML = '<span class="iconify" data-icon="lucide:maximize-2" data-width="14"></span>';
        frame.append(pic, zoom);
        card.append(frame, el('span', 'text-[10px] tracking-[0.12em] uppercase text-zinc-500 group-hover:text-white transition-colors', item.title));
        card.addEventListener('click', () => openPosterModal(item.image, item.alt));
        grid.appendChild(card);
      });
      wrap.appendChild(grid);
      sections.appendChild(wrap);
    });

    projectModal.querySelector('.overflow-y-auto').scrollTop = 0;
    showWindow(projectModal);
  }

  function closeProjectModal() { hideWindow(projectModal); }

  projectModal.addEventListener('click', (e) => {
    if (e.target.closest('[data-modal-close]') || e.target.hasAttribute('data-modal-close-area')) closeProjectModal();
  });

  // ---------- Poster window ----------
  const posterModal = document.getElementById('posterModal');

  function openPosterModal(src, alt) {
    const img = document.getElementById('posterModalImg');
    img.src = src;
    img.alt = alt;
    showWindow(posterModal);
  }

  function closePosterModal() { hideWindow(posterModal); }

  posterModal.addEventListener('click', (e) => {
    if (e.target.closest('[data-poster-close]') && e.target.id !== 'posterModalImg') closePosterModal();
  });

  // ---------- Card clicks ----------
  function activateCard(card) {
    if (card.dataset.projectOpen) openProjectModal(card.dataset.projectOpen);
    else if (card.dataset.posterOpen) openPosterModal(card.dataset.posterOpen, card.dataset.posterAlt || '');
  }

  document.querySelectorAll('[data-project-open], [data-poster-open]').forEach((card) => {
    card.addEventListener('click', (e) => {
      if (e.target.closest('video, a, button')) return;
      activateCard(card);
    });
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        activateCard(card);
      }
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    if (!posterModal.classList.contains('hidden')) closePosterModal();
    else closeProjectModal();
  });

  @unless (config('portfolio.static'))
  // ---------- Jumpy Game launcher ----------
  function launchGame() {
    const btn = document.getElementById('playBtn');
    const btnText = document.getElementById('playBtnText');
    const btnIcon = document.getElementById('playBtnIcon');
    const status = document.getElementById('gameStatus');

    btn.disabled = true;
    btnText.textContent = 'Launching...';
    btnIcon.setAttribute('data-icon', 'lucide:loader');
    status.textContent = 'Starting game...';
    status.className = 'text-[10px] text-zinc-400 mt-2';

    fetch('{{ route("game.launch") }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        btnText.textContent = 'Game Launched!';
        btnIcon.setAttribute('data-icon', 'lucide:check-circle');
        status.textContent = 'The game should open in a new window. Select a character and click START GAME to play.';
        status.className = 'text-[10px] text-emerald-400 mt-2';
        setTimeout(() => {
          btnText.textContent = 'Play Game';
          btnIcon.setAttribute('data-icon', 'lucide:play');
          btn.disabled = false;
        }, 3000);
      } else {
        throw new Error(data.error || 'Failed to launch game');
      }
    })
    .catch(err => {
      btnText.textContent = 'Play Game';
      btnIcon.setAttribute('data-icon', 'lucide:play');
      btn.disabled = false;
      status.textContent = err.message || 'Error: Could not launch game. Make sure Python & Pygame are installed.';
      status.className = 'text-[10px] text-red-400 mt-2';
    });
  }
  @endunless
</script>
@endpush
