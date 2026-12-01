<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @unless (config('portfolio.static'))
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @endunless
  <title>Xyxy's Portfolio</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Space+Grotesk:wght@300;400;500;600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Space Grotesk', 'sans-serif'],
          }
        }
      }
    }
  </script>
  <style>
    body { background: #030303; }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    .noise-bg {
      position: fixed;
      inset: 0;
      z-index: 50;
      opacity: 0.03;
      pointer-events: none;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
      background-repeat: repeat;
      background-size: 256px 256px;
    }

    .reveal-text {
      clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%);
    }

    .reveal-text > span {
      display: inline-block;
      transform: translateY(100%);
      transition: transform 1s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .reveal-text.revealed > span {
      transform: translateY(0);
    }

    .fade-up {
      opacity: 0;
      transform: translateY(40px);
      transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .fade-up.visible {
      opacity: 1;
      transform: translateY(0);
    }

    .profile-ring {
      background: conic-gradient(from 0deg, #ffffff, #3f3f46, #ffffff, #3f3f46, #ffffff);
    }

    .profile-glow {
      box-shadow: 0 0 40px rgba(255,255,255,0.06), 0 0 80px rgba(255,255,255,0.03);
    }

    .project-card .card-image {
      transition: transform 700ms ease-out;
    }

    .project-card:hover .card-image {
      transform: scale(1.05);
    }

    .project-card .card-overlay {
      transition: opacity 500ms;
      pointer-events: none;
    }

    .project-card:hover .card-overlay {
      opacity: 0.4 !important;
    }



    .nav-link {
      position: relative;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 1px;
      background: #ffffff;
      transition: width 300ms ease;
    }

    .nav-link:hover::after,
    .nav-link.active::after {
      width: 100%;
    }

    .skill-bar {
      width: 0%;
      transition: width 1.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .skill-bar.animated {
      width: var(--target-width);
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(-25%); animation-timing-function: cubic-bezier(0.8,0,1,1); }
      50% { transform: none; animation-timing-function: cubic-bezier(0,0,0.2,1); }
    }

    .animate-bounce-custom {
      animation: bounce 1s infinite;
    }

    input:focus, textarea:focus {
      outline: none;
      border-color: #ffffff !important;
    }

    .mobile-menu {
      transform: translateX(100%);
      transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1);
    }

    .mobile-menu.open {
      transform: translateX(0);
    }

    .card-skills {
      transition: border-color 150ms ease, color 150ms ease;
    }

    .contact-item {
      transition: all 300ms ease;
    }

    .contact-item:hover {
      transform: translateX(6px);
    }

    /* Shared decorative styles (used by home and projects pages) */
    .hero-grid {
      background-image:
        linear-gradient(rgba(255,255,255,0.045) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.045) 1px, transparent 1px);
      background-size: 72px 72px;
      -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 40%, #000 20%, transparent 75%);
      mask-image: radial-gradient(ellipse 70% 60% at 50% 40%, #000 20%, transparent 75%);
    }
    .hero-orb { position: absolute; border-radius: 9999px; filter: blur(90px); will-change: transform; }
    .hero-gradient-text {
      background: linear-gradient(180deg, #ffffff 35%, #71717a 130%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }
    @keyframes hero-drift {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(3rem, 2rem) scale(1.1); }
    }
    @media (prefers-reduced-motion: reduce) {
      .hero-orb { animation: none !important; }
    }
  </style>
  @stack('styles')
</head>
<body class="font-sans text-white antialiased no-scrollbar">

  <!-- Noise Overlay -->
  <div class="noise-bg"></div>

  <!-- Navigation -->
  <nav id="navbar" class="fixed top-0 left-0 right-0 z-40 transition-all duration-300">
    <div class="max-w-screen-xl mx-auto px-6 py-6 flex items-center justify-between">
      <!-- Logo -->
      <a href="{{ route('home') }}" class="font-display text-lg font-medium tracking-tight">Xyxy's Portfolio</a>

      <!-- Desktop Nav -->
      <div class="hidden md:flex items-center gap-8">
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active text-white' : 'text-zinc-400' }} text-xs font-normal tracking-[0.1em] uppercase hover:text-white transition-colors duration-150" data-section="home">Home</a>
        <a href="{{ route('home') }}#about" class="nav-link {{ request()->routeIs('about') ? 'active text-white' : 'text-zinc-400' }} text-xs font-normal tracking-[0.1em] uppercase hover:text-white transition-colors duration-150" data-section="about">About</a>
        <a href="{{ route('home') }}#skills" class="nav-link text-zinc-400 text-xs font-normal tracking-[0.1em] uppercase hover:text-white transition-colors duration-150" data-section="skills">Skills</a>
        <a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects') ? 'active text-white' : 'text-zinc-400' }} text-xs font-normal tracking-[0.1em] uppercase hover:text-white transition-colors duration-150" data-section="projects">Projects</a>
        <a href="{{ route('certificates') }}" class="nav-link {{ request()->routeIs('certificates') ? 'active text-white' : 'text-zinc-400' }} text-xs font-normal tracking-[0.1em] uppercase hover:text-white transition-colors duration-150" data-section="certificates">Certificates</a>
        <a href="{{ route('home') }}#contact" class="nav-link {{ request()->routeIs('contact') ? 'active text-white' : 'text-zinc-400' }} text-xs font-normal tracking-[0.1em] uppercase hover:text-white transition-colors duration-150" data-section="contact">Contact</a>
      </div>

      <!-- Hamburger -->
      <button id="menuToggle" class="md:hidden w-8 h-8 flex flex-col items-center justify-center gap-1.5">
        <span id="menuLine1" class="block w-5 h-px bg-white transition-all duration-300"></span>
        <span id="menuLine2" class="block w-5 h-px bg-white transition-all duration-300"></span>
      </button>
    </div>
  </nav>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="mobile-menu fixed inset-0 z-30 bg-[#030303]/95 backdrop-blur-sm flex flex-col items-center justify-center gap-8">
    <a href="{{ route('home') }}" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors">Home</a>
    <a href="{{ route('home') }}#about" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors">About</a>
    <a href="{{ route('home') }}#skills" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors">Skills</a>
    <a href="{{ route('projects') }}" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors">Projects</a>
    <a href="{{ route('certificates') }}" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors">Certificates</a>
    <a href="{{ route('home') }}#contact" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors">Contact</a>
  </div>

  <!-- Page Content -->
  @yield('content')

  <!-- ==================== FOOTER ==================== -->
  <footer class="border-t border-zinc-800/50 py-12">
    <div class="max-w-screen-xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
      <span class="font-display text-sm text-zinc-600">© 2024 Xyxy's Portfolio</span>
      <div class="flex items-center gap-6">
        <a href="{{ route('home') }}" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">Home</a>
        <a href="{{ route('home') }}#about" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">About</a>
        <a href="{{ route('home') }}#skills" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">Skills</a>
        <a href="{{ route('projects') }}" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">Projects</a>
        <a href="{{ route('certificates') }}" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">Certificates</a>
        <a href="{{ route('home') }}#contact" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">Contact</a>
      </div>
      <a href="{{ route('home') }}" class="flex items-center gap-2 text-xs text-zinc-600 hover:text-white transition-colors duration-150 group">
        Back to top
        <span class="iconify transition-transform duration-300 group-hover:-translate-y-0.5" data-icon="lucide:arrow-up" data-width="12"></span>
      </a>
    </div>
  </footer>

  <!-- ==================== JAVASCRIPT ==================== -->
  <script>
    // --- Mobile Menu ---
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuLine1 = document.getElementById('menuLine1');
    const menuLine2 = document.getElementById('menuLine2');
    let menuOpen = false;

    menuToggle.addEventListener('click', () => {
      menuOpen = !menuOpen;
      mobileMenu.classList.toggle('open', menuOpen);
      if (menuOpen) {
        menuLine1.style.transform = 'rotate(45deg) translateY(3px)';
        menuLine2.style.transform = 'rotate(-45deg) translateY(-3px)';
      } else {
        menuLine1.style.transform = '';
        menuLine2.style.transform = '';
      }
    });

    document.querySelectorAll('.mobile-nav-link').forEach(link => {
      link.addEventListener('click', () => {
        menuOpen = false;
        mobileMenu.classList.remove('open');
        menuLine1.style.transform = '';
        menuLine2.style.transform = '';
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && menuOpen) {
        menuOpen = false;
        mobileMenu.classList.remove('open');
        menuLine1.style.transform = '';
        menuLine2.style.transform = '';
      }
    });

    // --- Navbar scroll effect ---
    const navbar = document.getElementById('navbar');

    window.addEventListener('scroll', () => {
      if (window.scrollY > 100) {
        navbar.style.background = 'rgba(3,3,3,0.85)';
        navbar.style.backdropFilter = 'blur(8px)';
        navbar.style.borderBottom = '1px solid rgba(63,63,70,0.3)';
      } else {
        navbar.style.background = 'transparent';
        navbar.style.backdropFilter = 'none';
        navbar.style.borderBottom = 'none';
      }
    });

    // --- Active nav link on scroll ---
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    function updateActiveNav() {
      const scrollY = window.scrollY + 200;
      let currentSection = 'home';

      sections.forEach(section => {
        const rect = section.getBoundingClientRect();
        const top = rect.top + window.scrollY;
        const height = rect.height;
        if (scrollY >= top && scrollY < top + height) {
          currentSection = section.getAttribute('id');
        }
      });

      navLinks.forEach(link => {
        const section = link.getAttribute('data-section');
        if (section === currentSection) {
          link.classList.add('active', 'text-white');
          link.classList.remove('text-zinc-400');
        } else {
          link.classList.remove('active', 'text-white');
          link.classList.add('text-zinc-400');
        }
      });
    }

    window.addEventListener('scroll', updateActiveNav);
    window.addEventListener('load', updateActiveNav);

    // --- Reveal Text Animation ---
    function revealTexts() {
      document.querySelectorAll('.reveal-text').forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight * 0.85) el.classList.add('revealed');
      });
    }

    // --- Fade Up Animation ---
    function fadeUps() {
      document.querySelectorAll('.fade-up').forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight * 0.9) el.classList.add('visible');
      });
    }

    // --- Skill Bar Animation ---
    function animateSkillBars() {
      document.querySelectorAll('.skill-bar').forEach(bar => {
        if (bar.getBoundingClientRect().top < window.innerHeight * 0.9) bar.classList.add('animated');
      });
    }

    window.addEventListener('scroll', () => { revealTexts(); fadeUps(); animateSkillBars(); });
    window.addEventListener('load', () => {
      setTimeout(revealTexts, 200);
      setTimeout(fadeUps, 400);
      setTimeout(animateSkillBars, 600);
    });
  </script>

  @stack('scripts')
</body>
</html>
