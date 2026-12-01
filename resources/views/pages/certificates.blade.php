@extends('layouts.app')

@php
  /*
  |--------------------------------------------------------------------------
  | Certificates
  |--------------------------------------------------------------------------
  | category: 'recognition' (awards, wins, recognitions) or 'attendance'
  | (seminars, trainings, info sessions). Add new certificates here; the
  | tabs, counts and viewer update on their own.
  */
  $certificates = [
    [
      'image' => 'certifika.jpg', 'category' => 'recognition',
      'type' => 'Certificate of Recognition', 'title' => 'VIBE Coding Session',
      'alt' => 'Certificate of Recognition - VIBE Coding Session',
      'description' => 'Certificate of recognition for participating in the OpenAI VIBE Coding Session on November 18, 2025.',
      'issuer' => 'Certifika', 'date' => '2025-11-18',
    ],
    [
      'image' => 'Nexy_Certificate.jpg', 'category' => 'recognition',
      'type' => 'Certificate of Recognition', 'title' => "Nexy's Resto",
      'alt' => 'Nexy Certificate of Recognition',
      'description' => 'Awarded for the valuable contribution and insightful presentation of the "GUI Output: Restaurant Reservation System" project at the BSIT Assembly "The Public Viewing" on February 22, 2025.',
      'issuer' => 'Southern Philippines College', 'date' => '2025-02-22',
    ],
    [
      'image' => 'IOT.jpg', 'category' => 'recognition',
      'type' => 'Certificate of Recognition', 'title' => 'Best in IoT Innovation Award',
      'alt' => 'Best in IoT Innovation Award',
      'description' => 'In recognition of demonstrating creativity skill, successful integration and innovation in the field of Internet of Things (IoT) during the 2nd Semester of S.Y. 2025-2026 on May 8, 2026.',
      'issuer' => 'Southern Philippines College', 'date' => '2026-05-08',
    ],
    [
      'image' => 'Champion_EGame.jpg', 'category' => 'recognition',
      'type' => 'Certificate of Recognition', 'title' => 'Champion — E-Game: ML Tournament',
      'alt' => 'Certificate of Recognition - Champion, E-Game ML Tournament',
      'description' => 'Champion of the E-Game: ML Tournament during the Information Technology "I.T Days 2024" held at the Covered Court of Southern de Oro Philippines College on March 15, 2024.',
      'issuer' => 'Southern Philippines College', 'date' => '2024-03-15',
    ],
    [
      'image' => 'Certificate1.jpg', 'category' => 'attendance',
      'type' => 'Certificate of Attendance', 'title' => 'Fit to Code',
      'alt' => 'Certificate of Attendance - Fit to Code',
      'description' => 'Active participation in the IT Assembly Seminar entitled "FIT TO CODE: The Role of Physical Health in IT Productivity and Career Longevity" on February 14, 2026.',
      'issuer' => 'Southern Philippines College', 'date' => '2026-02-14',
    ],
    [
      'image' => 'Certificate2.jpg', 'category' => 'attendance',
      'type' => 'Certificate of Attendance', 'title' => 'Code Your Finances',
      'alt' => 'Certificate of Attendance - Code Your Finances',
      'description' => 'Active participation in the IT Assembly Seminar entitled "CODE YOUR FINANCES: Building Financial Health for Future IT Professionals" on February 14, 2026.',
      'issuer' => 'Southern Philippines College', 'date' => '2026-02-14',
    ],
    [
      'image' => 'Certificate3.jpg', 'category' => 'attendance',
      'type' => 'Certificate of Attendance', 'title' => 'VIBE Coding',
      'alt' => 'Certificate of Attendance - VIBE Coding',
      'description' => 'Attending the 4-hour Information Session on "Learning the Basics of VIBE Coding: An Introduction to Visual and Interactive Programming" organized by DICT Region X on November 18, 2025.',
      'issuer' => 'DICT Region X', 'date' => '2025-11-18',
    ],
    [
      'image' => 'Certificate4.jpg', 'category' => 'attendance',
      'type' => 'Certificate of Attendance', 'title' => 'Extended Reality',
      'alt' => 'Certificate of Attendance - Extended Reality',
      'description' => 'Attending the 4-hour Information Session on "Introduction to Extended Reality" organized by DICT Region X on November 18, 2025.',
      'issuer' => 'DICT Region X', 'date' => '2025-11-18',
    ],
    [
      'image' => 'Cert_Cybersecurity.jpg', 'category' => 'attendance',
      'type' => 'Certificate of Attendance', 'title' => 'Cybersecurity & Data Privacy',
      'alt' => 'Certificate of Attendance - Cybersecurity, Data Privacy, and Digital Responsibility',
      'description' => 'Active participation in the IT Assembly Seminar entitled "FUTURE: CYBERSECURITY AWARENESS, DATA PRIVACY, AND DIGITAL RESPONSIBILITY FOR FUTURE IT PROFESSIONALS" at Iñigo Private Resort, Cagayan de Oro City on August 20, 2026.',
      'issuer' => 'Southern de Oro Philippines College', 'date' => '2026-08-20',
    ],
    [
      'image' => 'Cert_AI_Career.jpg', 'category' => 'attendance',
      'type' => 'Certificate of Attendance', 'title' => 'IT Career in the Age of AI',
      'alt' => 'Certificate of Attendance - Building an IT Career in the Age of Artificial Intelligence',
      'description' => 'Active participation in the IT Assembly Seminar entitled "BUILDING AN IT CAREER IN THE AGE OF ARTIFICIAL INTELLIGENCE" at Iñigo Private Resort, Cagayan de Oro City on August 20, 2026.',
      'issuer' => 'Southern de Oro Philippines College', 'date' => '2026-08-20',
    ],
    [
      'image' => 'SEMINAR.jpg', 'category' => 'attendance',
      'type' => 'Certificate of Participation', 'title' => 'System Testing & Evaluation',
      'alt' => 'Certificate of Participation - System Testing and Evaluation Seminar-Workshop',
      'description' => 'For active participation and valuable completion of the "SYSTEM TESTING AND EVALUATION SEMINAR-WORKSHOP" held at the Computer Laboratory 1 of Southern de Oro Philippines College on September 24, 2026.',
      'issuer' => 'Southern Philippines College — College of Computer Studies', 'date' => '2026-09-24',
    ],
    [
      'image' => 'Cert_HTML_CSS.jpg', 'category' => 'attendance',
      'type' => 'Certificate of Completion', 'title' => 'HTML & CSS Training',
      'alt' => 'Certificate - HTML & CSS Training Course',
      'description' => 'For successfully completing the HTML & CSS Training Course, rendering 4 hours of training and education on the fundamental concepts of HTML and CSS on May 11, 2024.',
      'issuer' => 'Learn@Fligno & Erudithe', 'date' => '2024-05-11',
    ],
  ];

  $filters = [
    'all'         => ['label' => 'All',         'icon' => 'lucide:layers'],
    'recognition' => ['label' => 'Recognition', 'icon' => 'lucide:award'],
    'attendance'  => ['label' => 'Attendance',  'icon' => 'lucide:calendar-check'],
  ];
  $counts = ['all' => count($certificates)] + array_count_values(array_column($certificates, 'category'));

  // Data for the viewer.
  $viewerData = array_map(fn ($c, $i) => [
    'number' => str_pad($i + 1, 2, '0', STR_PAD_LEFT),
    'src' => asset($c['image']),
    'alt' => $c['alt'],
    'type' => $c['type'],
    'category' => $c['category'],
    'title' => $c['title'],
    'description' => $c['description'],
    'issuer' => $c['issuer'],
    'date' => \Carbon\Carbon::parse($c['date'])->format('F j, Y'),
  ], $certificates, array_keys($certificates));
@endphp

@push('styles')
@include('partials.card-styles')
<style>
  .certs-orb-1 {
    width: 40rem; height: 40rem; top: -12rem; left: -14rem;
    background: radial-gradient(circle, rgba(255,255,255,0.08), transparent 70%);
    animation: hero-drift 24s ease-in-out infinite;
  }
  .certs-orb-2 {
    width: 34rem; height: 34rem; top: 50%; right: -16rem;
    background: radial-gradient(circle, rgba(161,161,170,0.10), transparent 70%);
    animation: hero-drift 28s ease-in-out infinite reverse;
  }

  /* Recognition cards get a faint gold accent on hover. */
  .cert-recognition:hover { border-color: rgba(251,191,36,0.4); box-shadow: 0 30px 60px -30px rgba(0,0,0,0.9), 0 0 50px -24px rgba(251,191,36,0.25); }
  .cert-recognition:hover .project-arrow { background-color: #fbbf24; border-color: #fbbf24; }

  .stat-card {
    border: 1px solid rgba(39,39,42,0.9);
    background: rgba(24,24,27,0.35);
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
  }

  /* Viewer */
  .cv-nav {
    width: 3rem; height: 3rem;
    display: inline-flex; align-items: center; justify-content: center;
    color: #e4e4e7;
    background: rgba(3,3,3,0.6);
    border: 1px solid rgba(255,255,255,0.15);
    -webkit-backdrop-filter: blur(8px);
    backdrop-filter: blur(8px);
    transition: color 200ms ease, background-color 200ms ease, transform 300ms cubic-bezier(0.16, 1, 0.3, 1);
  }
  .cv-nav:hover { color: #000; background: #fff; }
  .cv-nav-prev:hover { transform: translateX(-3px); }
  .cv-nav-next:hover { transform: translateX(3px); }
  .cv-img { transition: opacity 200ms ease, transform 300ms cubic-bezier(0.16, 1, 0.3, 1); }
  .cv-img.is-swapping { opacity: 0; transform: scale(0.98); }
</style>
@endpush

@section('content')
  <!-- ==================== CERTIFICATES ==================== -->
  <section id="certificates" class="relative pt-40 md:pt-48 pb-24 md:pb-32 overflow-clip">
    <!-- Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
      <div class="hero-grid absolute inset-0 opacity-70"></div>
      <div class="hero-orb certs-orb-1"></div>
      <div class="hero-orb certs-orb-2"></div>
    </div>

    <div class="relative z-10 max-w-screen-xl mx-auto px-6">
      <!-- Header -->
      <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8 mb-12 md:mb-14">
        <div>
          <div class="fade-up flex items-center gap-4 mb-6">
            <span class="w-10 h-px bg-gradient-to-r from-zinc-500 to-zinc-800"></span>
            <span class="text-[10px] font-normal tracking-[0.15em] uppercase text-zinc-500">Certificates</span>
          </div>
          <h2 class="fade-up font-display text-5xl md:text-7xl lg:text-8xl font-medium leading-[0.95] tracking-tighter">
            <span class="hero-gradient-text inline-block pb-2">My Certificates</span>
          </h2>
        </div>
        <p class="fade-up border-l-2 border-white/80 pl-6 text-zinc-400 font-light text-base md:text-lg leading-relaxed max-w-md">
          Certifications and awards I've received throughout my academic journey, recognizing my works.
        </p>
      </div>

      <!-- Stats -->
      <div class="fade-up grid grid-cols-3 gap-3 sm:gap-4 mb-10 md:mb-12">
        @foreach ($filters as $key => $filter)
          <div class="stat-card flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 p-4 sm:p-5">
            <span class="w-10 h-10 sm:w-12 sm:h-12 flex-shrink-0 flex items-center justify-center border border-zinc-800 {{ $key === 'recognition' ? 'text-amber-400' : 'text-zinc-300' }}">
              <span class="iconify" data-icon="{{ $filter['icon'] }}" data-width="20"></span>
            </span>
            <div>
              <span class="block font-display text-2xl sm:text-3xl font-medium tracking-tight leading-none">{{ $counts[$key] ?? 0 }}</span>
              <span class="block text-[10px] tracking-[0.15em] uppercase text-zinc-500 mt-1.5">{{ $key === 'all' ? 'Total' : $filter['label'] }}</span>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Filter Tabs -->
      <div class="fade-up mb-10 md:mb-12 overflow-x-auto no-scrollbar">
        <div class="inline-flex gap-1 p-1 border border-zinc-800 bg-zinc-900/40 backdrop-blur-md" role="tablist" aria-label="Filter certificates">
          @foreach ($filters as $key => $filter)
            <button type="button" role="tab" data-cert-filter="{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" class="year-tab {{ $loop->first ? 'is-active' : '' }} inline-flex items-center gap-2.5 px-4 sm:px-6 py-2.5 text-xs sm:text-sm font-medium tracking-wide">
              <span class="iconify" data-icon="{{ $filter['icon'] }}" data-width="14"></span>
              {{ $filter['label'] }}
              <span class="tab-count">{{ $counts[$key] ?? 0 }}</span>
            </button>
          @endforeach
        </div>
      </div>

      <!-- Grid -->
      <div id="certGrid" class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 md:gap-8">
        @foreach ($certificates as $i => $c)
          @php $isRecognition = $c['category'] === 'recognition'; @endphp
          <article class="fade-up h-full" data-cert-item data-category="{{ $c['category'] }}">
            <div class="project-tile group {{ $isRecognition ? 'cert-recognition' : '' }}" role="button" tabindex="0" data-cert-open="{{ $i }}" aria-label="View {{ $c['alt'] }}">
              <!-- Image -->
              <div class="relative overflow-hidden aspect-[4/3] bg-zinc-900">
                <img src="{{ asset($c['image']) }}" alt="{{ $c['alt'] }}" loading="lazy" class="project-img w-full h-full object-cover">
                <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(3,3,3,0.6), transparent 50%)"></div>
                <div class="project-cta absolute inset-0 flex items-center justify-center pointer-events-none">
                  <span class="inline-flex items-center gap-2 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-5 py-3">
                    <span class="iconify" data-icon="lucide:maximize-2" data-width="14"></span>
                    View Certificate
                  </span>
                </div>
                <div class="absolute top-4 left-4 pointer-events-none">
                  <span class="project-badge">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="absolute top-4 right-4 pointer-events-none">
                  <span class="project-badge {{ $isRecognition ? 'project-badge-award' : '' }}">
                    <span class="iconify" data-icon="{{ $isRecognition ? 'lucide:award' : 'lucide:calendar-check' }}" data-width="12"></span>
                    {{ $isRecognition ? 'Recognition' : 'Attendance' }}
                  </span>
                </div>
              </div>

              <!-- Body -->
              <div class="flex flex-col flex-1 p-6 md:p-7">
                <span class="text-[10px] tracking-[0.15em] uppercase {{ $isRecognition ? 'text-amber-400/80' : 'text-zinc-500' }} mb-2">{{ $c['type'] }}</span>
                <div class="flex items-start justify-between gap-4 mb-2">
                  <h3 class="font-display text-xl md:text-2xl font-medium tracking-tight">{{ $c['title'] }}</h3>
                  <span class="project-arrow flex-shrink-0 w-9 h-9 flex items-center justify-center">
                    <span class="iconify" data-icon="lucide:arrow-up-right" data-width="16"></span>
                  </span>
                </div>
                <p class="text-sm text-zinc-400 font-light leading-relaxed line-clamp-3">{{ $c['description'] }}</p>

                <div class="mt-auto pt-6">
                  <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-5 border-t border-zinc-800/80 text-xs text-zinc-500">
                    <span class="inline-flex items-center gap-2 min-w-0">
                      <span class="iconify flex-shrink-0" data-icon="lucide:building-2" data-width="14"></span>
                      <span class="truncate">{{ $c['issuer'] }}</span>
                    </span>
                    <span class="inline-flex items-center gap-2">
                      <span class="iconify flex-shrink-0" data-icon="lucide:calendar" data-width="14"></span>
                      {{ \Carbon\Carbon::parse($c['date'])->format('M Y') }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ==================== CERTIFICATE VIEWER ==================== -->
  <div id="certViewer" class="fixed inset-0 z-[70] hidden" role="dialog" aria-modal="true" aria-labelledby="cvTitle">
    <div class="pm-backdrop absolute inset-0 bg-black/90 backdrop-blur-md"></div>
    <div class="pm-panel relative z-10 h-full flex flex-col lg:flex-row">
      <!-- Image stage -->
      <div id="cvStage" class="relative flex-1 min-h-0 flex items-center justify-center p-4 sm:p-10 lg:p-14" data-viewer-close-area>
        <img id="cvImg" src="" alt="" class="cv-img max-h-full max-w-full object-contain shadow-2xl">
        <button type="button" class="cv-nav cv-nav-prev absolute left-3 sm:left-6 top-1/2 -translate-y-1/2" data-viewer-prev aria-label="Previous certificate">
          <span class="iconify" data-icon="lucide:chevron-left" data-width="22"></span>
        </button>
        <button type="button" class="cv-nav cv-nav-next absolute right-3 sm:right-6 top-1/2 -translate-y-1/2" data-viewer-next aria-label="Next certificate">
          <span class="iconify" data-icon="lucide:chevron-right" data-width="22"></span>
        </button>
      </div>

      <!-- Details -->
      <aside class="w-full lg:w-[24rem] max-h-[42vh] lg:max-h-none overflow-y-auto border-t lg:border-t-0 lg:border-l border-zinc-800 bg-[#09090b]/95 p-6 sm:p-8">
        <div class="flex items-center justify-between gap-4 mb-8">
          <span id="cvCounter" class="text-[10px] tracking-[0.15em] uppercase text-zinc-500"></span>
          <div class="flex items-center gap-2">
            <a id="cvOpen" href="#" target="_blank" rel="noopener" class="pm-close" title="Open full size in new tab" aria-label="Open full size in new tab">
              <span class="iconify" data-icon="lucide:external-link" data-width="16"></span>
            </a>
            <button type="button" class="pm-close" data-viewer-close aria-label="Close">
              <span class="iconify" data-icon="lucide:x" data-width="18"></span>
            </button>
          </div>
        </div>

        <span id="cvBadge" class="project-badge mb-4"></span>
        <h3 id="cvTitle" class="font-display text-2xl md:text-3xl font-medium tracking-tight mb-2"></h3>
        <span id="cvType" class="block text-[10px] tracking-[0.15em] uppercase text-zinc-500 mb-5"></span>
        <p id="cvDescription" class="text-sm md:text-[15px] text-zinc-400 font-light leading-relaxed mb-8"></p>

        <dl class="space-y-4 text-sm">
          <div class="flex items-start gap-3">
            <span class="w-9 h-9 flex-shrink-0 flex items-center justify-center border border-zinc-800 text-zinc-400">
              <span class="iconify" data-icon="lucide:building-2" data-width="16"></span>
            </span>
            <div>
              <dt class="text-[10px] tracking-[0.15em] uppercase text-zinc-500">Issued by</dt>
              <dd id="cvIssuer" class="text-zinc-200"></dd>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <span class="w-9 h-9 flex-shrink-0 flex items-center justify-center border border-zinc-800 text-zinc-400">
              <span class="iconify" data-icon="lucide:calendar" data-width="16"></span>
            </span>
            <div>
              <dt class="text-[10px] tracking-[0.15em] uppercase text-zinc-500">Date</dt>
              <dd id="cvDate" class="text-zinc-200"></dd>
            </div>
          </div>
        </dl>
      </aside>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const CERTS = @json($viewerData);

  // ---------- Filter tabs ----------
  const grid = document.getElementById('certGrid');
  const items = [...document.querySelectorAll('[data-cert-item]')];
  const tabs = [...document.querySelectorAll('[data-cert-filter]')];

  function applyFilter(filter, updateHash = true) {
    if (!tabs.some((t) => t.dataset.certFilter === filter)) filter = 'all';
    tabs.forEach((t) => {
      const on = t.dataset.certFilter === filter;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    items.forEach((item) => {
      item.classList.toggle('hidden', filter !== 'all' && item.dataset.category !== filter);
      item.classList.add('visible');
    });
    grid.classList.remove('panel-in');
    void grid.offsetWidth;
    grid.classList.add('panel-in');
    if (updateHash) history.replaceState(null, '', filter === 'all' ? location.pathname : '#' + filter);
  }

  tabs.forEach((tab) => tab.addEventListener('click', () => applyFilter(tab.dataset.certFilter)));
  if (location.hash) applyFilter(location.hash.slice(1), false);

  // ---------- Viewer ----------
  const viewer = document.getElementById('certViewer');
  const img = document.getElementById('cvImg');
  let list = [];
  let pos = 0;

  const visibleIndexes = () => items
    .filter((item) => !item.classList.contains('hidden'))
    .map((item) => Number(item.querySelector('[data-cert-open]').dataset.certOpen));

  function render(animate) {
    const c = CERTS[list[pos]];
    const apply = () => {
      img.src = c.src;
      img.alt = c.alt;
      img.classList.remove('is-swapping');
    };
    if (animate) {
      img.classList.add('is-swapping');
      setTimeout(apply, 150);
    } else {
      apply();
    }

    const isRec = c.category === 'recognition';
    const badge = document.getElementById('cvBadge');
    badge.className = 'project-badge mb-4' + (isRec ? ' project-badge-award' : '');
    badge.textContent = isRec ? 'Recognition' : 'Attendance';
    document.getElementById('cvCounter').textContent = `${String(pos + 1).padStart(2, '0')} / ${String(list.length).padStart(2, '0')}`;
    document.getElementById('cvTitle').textContent = c.title;
    document.getElementById('cvType').textContent = c.type;
    document.getElementById('cvDescription').textContent = c.description;
    document.getElementById('cvIssuer').textContent = c.issuer;
    document.getElementById('cvDate').textContent = c.date;
    document.getElementById('cvOpen').href = c.src;

    const single = list.length < 2;
    viewer.querySelectorAll('[data-viewer-prev], [data-viewer-next]').forEach((b) => b.classList.toggle('hidden', single));
  }

  function openViewer(index) {
    list = visibleIndexes();
    pos = Math.max(0, list.indexOf(index));
    render(false);
    viewer.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => requestAnimationFrame(() => viewer.classList.add('is-open')));
  }

  function closeViewer() {
    if (viewer.classList.contains('hidden')) return;
    viewer.classList.remove('is-open');
    setTimeout(() => {
      viewer.classList.add('hidden');
      document.body.style.overflow = '';
    }, 250);
  }

  function step(dir) {
    if (list.length < 2) return;
    pos = (pos + dir + list.length) % list.length;
    render(true);
  }

  document.querySelectorAll('[data-cert-open]').forEach((card) => {
    card.addEventListener('click', () => openViewer(Number(card.dataset.certOpen)));
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openViewer(Number(card.dataset.certOpen));
      }
    });
  });

  viewer.querySelector('[data-viewer-prev]').addEventListener('click', () => step(-1));
  viewer.querySelector('[data-viewer-next]').addEventListener('click', () => step(1));
  viewer.querySelector('[data-viewer-close]').addEventListener('click', closeViewer);
  viewer.addEventListener('click', (e) => { if (e.target.hasAttribute('data-viewer-close-area')) closeViewer(); });

  document.addEventListener('keydown', (e) => {
    if (viewer.classList.contains('hidden')) return;
    if (e.key === 'Escape') closeViewer();
    else if (e.key === 'ArrowLeft') step(-1);
    else if (e.key === 'ArrowRight') step(1);
  });

  // Swipe left/right on touch screens.
  let touchX = null;
  const stage = document.getElementById('cvStage');
  stage.addEventListener('touchstart', (e) => { touchX = e.touches[0].clientX; }, { passive: true });
  stage.addEventListener('touchend', (e) => {
    if (touchX === null) return;
    const dx = e.changedTouches[0].clientX - touchX;
    if (Math.abs(dx) > 50) step(dx < 0 ? 1 : -1);
    touchX = null;
  });
</script>
@endpush
