<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
      animation: ring-spin 8s linear infinite;
    }

    @keyframes ring-spin {
      to { transform: rotate(360deg); }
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

    .contact-item {
      transition: all 300ms ease;
    }

    .contact-item:hover {
      transform: translateX(6px);
    }
  </style>
</head>
<body class="font-sans text-white antialiased no-scrollbar">

  <!-- Noise Overlay -->
  <div class="noise-bg"></div>

  <!-- Navigation -->
  <nav id="navbar" class="fixed top-0 left-0 right-0 z-40 transition-all duration-300">
    <div class="max-w-screen-xl mx-auto px-6 py-6 flex items-center justify-between">
      <!-- Logo -->
      <a href="#home" class="font-display text-lg font-medium tracking-tight">Xyxy's Portfolio</a>

      <!-- Desktop Nav -->
      <div class="hidden md:flex items-center gap-8">
        <a href="#home" class="nav-link active text-xs font-normal tracking-[0.1em] uppercase text-zinc-400 hover:text-white transition-colors duration-150" data-section="home">Home</a>
        <a href="#about" class="nav-link text-xs font-normal tracking-[0.1em] uppercase text-zinc-400 hover:text-white transition-colors duration-150" data-section="about">About</a>
        <a href="#projects" class="nav-link text-xs font-normal tracking-[0.1em] uppercase text-zinc-400 hover:text-white transition-colors duration-150" data-section="projects">Projects</a>
        <a href="#contact" class="nav-link text-xs font-normal tracking-[0.1em] uppercase text-zinc-400 hover:text-white transition-colors duration-150" data-section="contact">Contact</a>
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
    <a href="#home" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors" data-section="home">Home</a>
    <a href="#about" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors" data-section="about">About</a>
    <a href="#projects" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors" data-section="projects">Projects</a>
    <a href="#contact" class="mobile-nav-link text-2xl font-display font-medium tracking-tight text-zinc-400 hover:text-white transition-colors" data-section="contact">Contact</a>
  </div>

  <!-- ==================== HOME ==================== -->
  <section id="home" class="relative min-h-screen flex flex-col justify-center overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 z-0">
      <video class="w-full h-full object-cover opacity-20 grayscale contrast-125" autoplay muted loop playsinline poster="https://picsum.photos/seed/portfolio-hero-dark/1920/1080.jpg">
        <source src="" type="video/mp4">
      </video>
      <div class="absolute inset-0" style="background: linear-gradient(to top, #030303, transparent 50%, rgba(3,3,3,0.8))"></div>
    </div>

    <div class="relative z-10 max-w-screen-xl mx-auto px-6 pt-32 pb-12 md:pt-48 md:pb-24 w-full">
      <!-- Top Row: Profile Picture + Label -->
      <div class="fade-up flex items-center gap-6 mb-10">
        <div class="relative flex-shrink-0">
          <div class="profile-ring w-20 h-20 md:w-24 md:h-24 rounded-full p-[3px]">
            <div class="w-full h-full rounded-full overflow-hidden bg-[#030303]">
              <img src="{{ asset('Profile.jpg') }}" alt="Xyxy" class="w-full h-full object-cover">
            </div>
          </div>
          <div class="absolute inset-0 rounded-full profile-glow -z-10"></div>
        </div>
        <div>
          <div class="flex items-center gap-3 mb-1">
            <div class="w-2 h-2 rounded-full bg-green-500" style="box-shadow: 0 0 8px rgba(34,197,94,0.5)"></div>
            <span class="text-[10px] font-normal tracking-[0.05em] uppercase text-zinc-500">Available for work</span>
          </div>
          <h2 class="font-display text-xl md:text-2xl font-medium tracking-tight">Xyxy</h2>
        </div>
      </div>

      <!-- Main Heading -->
      <h1 class="font-display font-medium leading-[0.9] tracking-tighter mb-8">
        <div class="reveal-text text-5xl md:text-7xl lg:text-8xl"><span>Creative</span></div>
        <div class="reveal-text text-5xl md:text-7xl lg:text-8xl mt-1 md:mt-2"><span>Developer &</span></div>
        <div class="reveal-text text-5xl md:text-7xl lg:text-8xl mt-1 md:mt-2"><span class="text-zinc-500">Designer</span></div>
      </h1>

      <!-- Description -->
      <div class="fade-up max-w-md mb-12">
        <p class="text-lg md:text-xl font-light leading-relaxed text-zinc-400">
          I craft immersive digital experiences that live at the intersection of design, code, and motion.
        </p>
      </div>

      <!-- CTA Buttons -->
      <div class="fade-up flex flex-wrap items-center gap-4">
        <a href="#projects" class="inline-flex items-center gap-2 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-7 py-3.5 hover:bg-zinc-200 transition-colors duration-150 group">
          View Projects
          <span class="iconify transition-transform duration-300 group-hover:translate-x-0.5" data-icon="lucide:arrow-right" data-width="14"></span>
        </a>
        <a href="#about" class="inline-flex items-center gap-2 border border-zinc-800 text-white text-xs font-medium tracking-[0.1em] uppercase px-7 py-3.5 hover:border-zinc-600 transition-colors duration-150">
          About Me
        </a>
      </div>

      <!-- Scroll Indicator -->
      <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 fade-up">
        <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">Scroll</span>
        <div class="animate-bounce-custom">
          <span class="iconify text-zinc-600" data-icon="lucide:arrow-down" data-width="16"></span>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== ABOUT ==================== -->
  <section id="about" class="relative py-24 md:py-32">
    <div class="max-w-screen-xl mx-auto px-6">
      <div class="fade-up mb-4">
        <span class="text-[10px] font-normal tracking-[0.05em] uppercase text-zinc-600">01 — About</span>
      </div>

      <div class="grid md:grid-cols-12 gap-12 md:gap-12">
        <!-- Left Column -->
        <div class="md:col-span-5">
          <h2 class="fade-up font-display text-4xl md:text-6xl font-medium leading-none tracking-tighter mb-8">
            About Xyxy
          </h2>
          <div class="fade-up relative overflow-hidden aspect-[3/4] bg-zinc-900 md:-mt-24">
            <img src="{{ asset('Profile.jpg') }}" alt="Xyxy" class="w-full h-full object-cover grayscale opacity-80 hover:scale-105 transition-transform duration-700 ease-out">
            <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(0,0,0,0.6), transparent)"></div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="md:col-span-7 flex flex-col justify-start">
          <p class="fade-up text-lg md:text-xl font-light leading-relaxed text-zinc-300 mb-6">
            I'm Xyron Sandigan, a 4th-year Information Technology student who is passionate about Web Development. As I continue my journey in the IT field, I am constantly learning and improving my skills through academic projects, hands-on practice, and personal exploration. This portfolio showcases the school projects I have completed, along with my achievements and certificates, which reflect my dedication to continuous learning and growth.
          </p>
          <p class="fade-up text-lg md:text-xl font-light leading-relaxed text-zinc-400 mb-6">
            Throughout my studies, I have gained experience in developing web applications and working with different technologies used in software development. While I am still learning and growing as a future IT professional, I enjoy creating functional, user-friendly, and well-designed applications. Every project I work on helps me improve my problem-solving, programming, and teamwork skills.
          </p>
          <p class="fade-up text-lg md:text-xl font-light leading-relaxed text-zinc-400 mb-10">
            Aside from programming, I also enjoy video editing, where I can express my creativity and pay attention to visual details. Whether I'm building software or creating digital content, I always strive to do my best, learn from every experience, and continuously improve my skills. I am excited to keep growing, take on new challenges, and build projects that make a positive impact.
          </p>

          <!-- Skills -->
          <div class="fade-up space-y-7 mb-12">
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm md:text-base font-normal text-zinc-300">Frontend Development</span>
                <span class="text-xs md:text-sm text-zinc-600">95%</span>
              </div>
              <div class="h-0.5 bg-zinc-800 w-full">
                <div class="skill-bar h-full bg-white" style="--target-width: 95%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm md:text-base font-normal text-zinc-300">UI/UX Design</span>
                <span class="text-xs md:text-sm text-zinc-600">88%</span>
              </div>
              <div class="h-0.5 bg-zinc-800 w-full">
                <div class="skill-bar h-full bg-white" style="--target-width: 88%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm md:text-base font-normal text-zinc-300">Backend & APIs</span>
                <span class="text-xs md:text-sm text-zinc-600">82%</span>
              </div>
              <div class="h-0.5 bg-zinc-800 w-full">
                <div class="skill-bar h-full bg-white" style="--target-width: 82%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm md:text-base font-normal text-zinc-300">Motion & Animation</span>
                <span class="text-xs md:text-sm text-zinc-600">78%</span>
              </div>
              <div class="h-0.5 bg-zinc-800 w-full">
                <div class="skill-bar h-full bg-white" style="--target-width: 78%"></div>
              </div>
            </div>
          </div>

          <!-- Tech Stack -->
          <div class="fade-up">
            <span class="text-xs font-normal tracking-[0.05em] uppercase text-zinc-600 mb-4 block">Tech Stack</span>
            <div class="flex flex-wrap gap-2">
              <span class="px-3 md:px-3.5 py-1.5 md:py-2 border border-zinc-800 text-xs md:text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">React</span>
              <span class="px-3 md:px-3.5 py-1.5 md:py-2 border border-zinc-800 text-xs md:text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">Next.js</span>
              <span class="px-3 md:px-3.5 py-1.5 md:py-2 border border-zinc-800 text-xs md:text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">TypeScript</span>
              <span class="px-3 md:px-3.5 py-1.5 md:py-2 border border-zinc-800 text-xs md:text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">Tailwind CSS</span>
              <span class="px-3 md:px-3.5 py-1.5 md:py-2 border border-zinc-800 text-xs md:text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">Node.js</span>
              <span class="px-3 md:px-3.5 py-1.5 md:py-2 border border-zinc-800 text-xs md:text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">Figma</span>
              <span class="px-3 md:px-3.5 py-1.5 md:py-2 border border-zinc-800 text-xs md:text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">PostgreSQL</span>
              <span class="px-3 md:px-3.5 py-1.5 md:py-2 border border-zinc-800 text-xs md:text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">GSAP</span>
            </div>
          </div>
        </div>
      </div>

     

  <!-- ==================== PROJECTS ==================== -->
  <section id="projects" class="relative py-24 md:py-32">
    <div class="max-w-screen-xl mx-auto px-6">
      <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-16">
        <div>
          <div class="fade-up mb-4">
            <span class="text-[10px] font-normal tracking-[0.05em] uppercase text-zinc-600">02 — Projects</span>
          </div>
          <h2 class="fade-up font-display text-4xl md:text-6xl font-medium leading-none tracking-tighter">
            Selected<br>work
          </h2>
        </div>
        <p class="fade-up text-zinc-400 font-light text-lg max-w-sm">
          A curated collection of projects that showcase my range and craft.
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-x-8 gap-y-16">
        <!-- Project 1 -->
        <div class="fade-up project-card group cursor-pointer" onclick="openProjectModal(0)">
          <div class="relative overflow-hidden aspect-[4/3] bg-zinc-900 mb-5">
            <img src="https://picsum.photos/seed/project-noir/800/600.jpg" alt="Noir Studio" class="card-image w-full h-full object-cover">
            <div class="card-overlay absolute inset-0 bg-black opacity-0"></div>

            <div class="absolute top-4 left-4"><span class="text-[10px] tracking-[0.05em] uppercase text-zinc-500">01</span></div>
          </div>
          <div class="flex items-start justify-between gap-4">
            <div>
              <h3 class="font-display text-2xl font-medium tracking-tight mb-1.5">Noir Studio</h3>
              <p class="text-sm text-zinc-500 font-light">E-commerce platform for a luxury fashion brand with immersive product experiences.</p>
            </div>
            <span class="iconify text-zinc-600 mt-1 flex-shrink-0 group-hover:text-white transition-colors duration-150" data-icon="lucide:arrow-up-right" data-width="20"></span>
          </div>
          <div class="flex flex-wrap gap-2 mt-4">
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">Next.js</span>
            <span class="text-zinc-800">·</span>
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">Shopify</span>
            <span class="text-zinc-800">·</span>
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">GSAP</span>
          </div>
        </div>

        <!-- Project 2 -->
        <div class="fade-up project-card group cursor-pointer" onclick="openProjectModal(1)">
          <div class="relative overflow-hidden aspect-[4/3] bg-zinc-900 mb-5">
            <img src="https://picsum.photos/seed/project-zenith/800/600.jpg" alt="Zenith Dashboard" class="card-image w-full h-full object-cover">
            <div class="card-overlay absolute inset-0 bg-black opacity-0"></div>

            <div class="absolute top-4 left-4"><span class="text-[10px] tracking-[0.05em] uppercase text-zinc-500">02</span></div>
          </div>
          <div class="flex items-start justify-between gap-4">
            <div>
              <h3 class="font-display text-2xl font-medium tracking-tight mb-1.5">Zenith Dashboard</h3>
              <p class="text-sm text-zinc-500 font-light">Real-time analytics dashboard with complex data visualizations and dark mode interface.</p>
            </div>
            <span class="iconify text-zinc-600 mt-1 flex-shrink-0 group-hover:text-white transition-colors duration-150" data-icon="lucide:arrow-up-right" data-width="20"></span>
          </div>
          <div class="flex flex-wrap gap-2 mt-4">
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">React</span>
            <span class="text-zinc-800">·</span>
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">D3.js</span>
            <span class="text-zinc-800">·</span>
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">WebSocket</span>
          </div>
        </div>

        <!-- Project 3 -->
        <div class="fade-up project-card group cursor-pointer" onclick="openProjectModal(2)">
          <div class="relative overflow-hidden aspect-[4/3] bg-zinc-900 mb-5">
            <img src="https://picsum.photos/seed/project-aura/800/600.jpg" alt="Aura App" class="card-image w-full h-full object-cover">
            <div class="card-overlay absolute inset-0 bg-black opacity-0"></div>

            <div class="absolute top-4 left-4"><span class="text-[10px] tracking-[0.05em] uppercase text-zinc-500">03</span></div>
          </div>
          <div class="flex items-start justify-between gap-4">
            <div>
              <h3 class="font-display text-2xl font-medium tracking-tight mb-1.5">Aura App</h3>
              <p class="text-sm text-zinc-500 font-light">Meditation and wellness mobile app with personalized sessions and ambient soundscapes.</p>
            </div>
            <span class="iconify text-zinc-600 mt-1 flex-shrink-0 group-hover:text-white transition-colors duration-150" data-icon="lucide:arrow-up-right" data-width="20"></span>
          </div>
          <div class="flex flex-wrap gap-2 mt-4">
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">React Native</span>
            <span class="text-zinc-800">·</span>
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">Node.js</span>
            <span class="text-zinc-800">·</span>
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">Firebase</span>
          </div>
        </div>

        <!-- Project 4 -->
        <div class="fade-up project-card group cursor-pointer" onclick="openProjectModal(3)">
          <div class="relative overflow-hidden aspect-[4/3] bg-zinc-900 mb-5">
            <img src="https://picsum.photos/seed/project-forma/800/600.jpg" alt="Forma Agency" class="card-image w-full h-full object-cover">
            <div class="card-overlay absolute inset-0 bg-black opacity-0"></div>

            <div class="absolute top-4 left-4"><span class="text-[10px] tracking-[0.05em] uppercase text-zinc-500">04</span></div>
          </div>
          <div class="flex items-start justify-between gap-4">
            <div>
              <h3 class="font-display text-2xl font-medium tracking-tight mb-1.5">Forma Agency</h3>
              <p class="text-sm text-zinc-500 font-light">Award-winning agency website with custom scroll animations and immersive case studies.</p>
            </div>
            <span class="iconify text-zinc-600 mt-1 flex-shrink-0 group-hover:text-white transition-colors duration-150" data-icon="lucide:arrow-up-right" data-width="20"></span>
          </div>
          <div class="flex flex-wrap gap-2 mt-4">
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">Astro</span>
            <span class="text-zinc-800">·</span>
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">Three.js</span>
            <span class="text-zinc-800">·</span>
            <span class="text-[10px] tracking-[0.05em] uppercase text-zinc-600">GSAP</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== CONTACT ==================== -->
  <section id="contact" class="relative py-24 md:py-32">
    <div class="max-w-screen-xl mx-auto px-6">
      <div class="fade-up mb-4">
        <span class="text-[10px] font-normal tracking-[0.05em] uppercase text-zinc-600">03 — Contact</span>
      </div>

      <div class="grid md:grid-cols-12 gap-12 md:gap-16">
        <!-- Left -->
        <div class="md:col-span-5">
          <h2 class="fade-up font-display text-4xl md:text-6xl font-medium leading-none tracking-tighter mb-8">
            Get in<br>touch
          </h2>
          <p class="fade-up text-lg font-light leading-relaxed text-zinc-400 mb-10">
            Have a project in mind or just want to say hello? I'd love to hear from you.
          </p>

          <!-- Socials -->
          <div class="fade-up flex items-center gap-4">
            <a href="https://github.com/Xyyachty" target="_blank" rel="noopener noreferrer" class="w-10 h-10 flex items-center justify-center border border-zinc-800 text-zinc-500 hover:text-white hover:border-zinc-600 transition-colors duration-150">
              <span class="iconify" data-icon="mdi:github" data-width="18"></span>
            </a>
            <a href="https://www.linkedin.com/in/xyron-sandigan-938336450/" target="_blank" rel="noopener noreferrer" class="w-10 h-10 flex items-center justify-center border border-zinc-800 text-zinc-500 hover:text-white hover:border-zinc-600 transition-colors duration-150">
              <span class="iconify" data-icon="mdi:linkedin" data-width="18"></span>
            </a>
            <a href="#" class="w-10 h-10 flex items-center justify-center border border-zinc-800 text-zinc-500 hover:text-white hover:border-zinc-600 transition-colors duration-150">
              <span class="iconify" data-icon="mdi:twitter" data-width="18"></span>
            </a>
            <a href="#" class="w-10 h-10 flex items-center justify-center border border-zinc-800 text-zinc-500 hover:text-white hover:border-zinc-600 transition-colors duration-150">
              <span class="iconify" data-icon="mdi:dribbble" data-width="18"></span>
            </a>
          </div>
        </div>

        <!-- Right — Contact Details -->
        <div class="md:col-span-7 flex flex-col justify-center">
          <div class="space-y-0">

            <!-- Email -->
            <a href="mailto:hello@xyxy.dev" class="contact-item fade-up flex items-center justify-between py-6 border-b border-zinc-800/50 group">
              <div class="flex items-center gap-5">
                <div class="w-12 h-12 flex items-center justify-center border border-zinc-800 group-hover:border-zinc-600 transition-colors duration-150">
                  <span class="iconify text-zinc-400 group-hover:text-white transition-colors duration-150" data-icon="lucide:mail" data-width="20"></span>
                </div>
                <div>
                  <span class="block text-[10px] tracking-[0.05em] uppercase text-zinc-600 mb-1">Email</span>
                  <span class="block text-sm text-zinc-300 group-hover:text-white transition-colors duration-150">hello@xyxy.dev</span>
                </div>
              </div>
              <span class="iconify text-zinc-700 group-hover:text-white group-hover:translate-x-1 transition-all duration-300" data-icon="lucide:arrow-right" data-width="18"></span>
            </a>

            <!-- Phone -->
            <a href="tel:+639391243219" class="contact-item fade-up flex items-center justify-between py-6 border-b border-zinc-800/50 group">
              <div class="flex items-center gap-5">
                <div class="w-12 h-12 flex items-center justify-center border border-zinc-800 group-hover:border-zinc-600 transition-colors duration-150">
                  <span class="iconify text-zinc-400 group-hover:text-white transition-colors duration-150" data-icon="lucide:phone" data-width="20"></span>
                </div>
                <div>
                  <span class="block text-[10px] tracking-[0.05em] uppercase text-zinc-600 mb-1">Phone</span>
                  <span class="block text-sm text-zinc-300 group-hover:text-white transition-colors duration-150">63+ 9391243219</span>
                </div>
              </div> 
              <span class="iconify text-zinc-700 group-hover:text-white group-hover:translate-x-1 transition-all duration-300" data-icon="lucide:arrow-right" data-width="18"></span>
            </a>

            <!-- Location -->
            <a href="#" class="contact-item fade-up flex items-center justify-between py-6 border-b border-zinc-800/50 group">
              <div class="flex items-center gap-5">
                <div class="w-12 h-12 flex items-center justify-center border border-zinc-800 group-hover:border-zinc-600 transition-colors duration-150">
                  <span class="iconify text-zinc-400 group-hover:text-white transition-colors duration-150" data-icon="lucide:map-pin" data-width="20"></span>
                </div>
                <div>
                  <span class="block text-[10px] tracking-[0.05em] uppercase text-zinc-600 mb-1">Location</span>
                  <span class="block text-sm text-zinc-300 group-hover:text-white transition-colors duration-150">Consolacion, Cagayan de Oro City</span>
                </div>
              </div>
              <span class="iconify text-zinc-700 group-hover:text-white group-hover:translate-x-1 transition-all duration-300" data-icon="lucide:arrow-right" data-width="18"></span>
            </a>

            <!-- Discord -->
            <a href="#" class="contact-item fade-up flex items-center justify-between py-6 border-b border-zinc-800/50 group">
              <div class="flex items-center gap-5">
                <div class="w-12 h-12 flex items-center justify-center border border-zinc-800 group-hover:border-zinc-600 transition-colors duration-150">
                  <span class="iconify text-zinc-400 group-hover:text-white transition-colors duration-150" data-icon="ic:baseline-discord" data-width="20"></span>
                </div>
                <div>
                  <span class="block text-[10px] tracking-[0.05em] uppercase text-zinc-600 mb-1">Discord</span>
                  <span class="block text-sm text-zinc-300 group-hover:text-white transition-colors duration-150">xyxy</span>
                </div>
              </div>
              <span class="iconify text-zinc-700 group-hover:text-white group-hover:translate-x-1 transition-all duration-300" data-icon="lucide:arrow-right" data-width="18"></span>
            </a>

            <!-- Twitter / X -->
            <a href="#" class="contact-item fade-up flex items-center justify-between py-6 group">
              <div class="flex items-center gap-5">
                <div class="w-12 h-12 flex items-center justify-center border border-zinc-800 group-hover:border-zinc-600 transition-colors duration-150">
                  <span class="iconify text-zinc-400 group-hover:text-white transition-colors duration-150" data-icon="ri:twitter-x-fill" data-width="18"></span>
                </div>
                <div>
                  <span class="block text-[10px] tracking-[0.05em] uppercase text-zinc-600 mb-1">Twitter / X</span>
                  <span class="block text-sm text-zinc-300 group-hover:text-white transition-colors duration-150">@xyxy</span>
                </div>
              </div>
              <span class="iconify text-zinc-700 group-hover:text-white group-hover:translate-x-1 transition-all duration-300" data-icon="lucide:arrow-right" data-width="18"></span>
            </a>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== FOOTER ==================== -->
  <footer class="border-t border-zinc-800/50 py-12">
    <div class="max-w-screen-xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
      <span class="font-display text-sm text-zinc-600">© 2026 Xyxy's Portfolio</span>
      <div class="flex items-center gap-6">
        <a href="#home" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">Home</a>
        <a href="#about" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">About</a>
        <a href="#projects" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">Projects</a>
        <a href="#contact" class="text-xs text-zinc-600 hover:text-white transition-colors duration-150">Contact</a>
      </div>
      <a href="#home" class="flex items-center gap-2 text-xs text-zinc-600 hover:text-white transition-colors duration-150 group">
        Back to top
        <span class="iconify transition-transform duration-300 group-hover:-translate-y-0.5" data-icon="lucide:arrow-up" data-width="12"></span>
      </a>
    </div>
  </footer>

  <!-- ==================== PROJECT MODAL ==================== -->
  <div id="projectModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeProjectModal()"></div>
    <div class="relative z-10 h-full overflow-y-auto no-scrollbar">
      <div class="min-h-screen flex items-center justify-center p-6">
        <div class="relative max-w-3xl w-full bg-zinc-900 border border-zinc-800 p-8 md:p-12">
          <button onclick="closeProjectModal()" class="absolute top-4 right-4 w-10 h-10 flex items-center justify-center text-zinc-500 hover:text-white transition-colors">
            <span class="iconify" data-icon="lucide:x" data-width="20"></span>
          </button>
          <div class="mb-6">
            <span id="modalNumber" class="text-[10px] tracking-[0.05em] uppercase text-zinc-600"></span>
          </div>
          <h3 id="modalTitle" class="font-display text-3xl md:text-4xl font-medium tracking-tight mb-4"></h3>
          <p id="modalDescription" class="text-zinc-400 font-light leading-relaxed mb-8"></p>
          <div id="modalImage" class="w-full aspect-video bg-zinc-800 overflow-hidden mb-8">
            <img src="" alt="" class="w-full h-full object-cover">
          </div>
          <div id="modalTech" class="flex flex-wrap gap-2 mb-8"></div>
          <div class="flex gap-4">
            <a href="#" class="inline-flex items-center gap-2 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-6 py-3 hover:bg-zinc-200 transition-colors">
              Live Site
              <span class="iconify" data-icon="lucide:arrow-up-right" data-width="14"></span>
            </a>
            <a href="#" class="inline-flex items-center gap-2 border border-zinc-700 text-white text-xs font-medium tracking-[0.1em] uppercase px-6 py-3 hover:border-zinc-500 transition-colors">
              Source Code
              <span class="iconify" data-icon="mdi:github" data-width="14"></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ==================== JAVASCRIPT ==================== -->
  <script>
    const projects = [
      {
        number: '01',
        title: 'Noir Studio',
        description: 'A premium e-commerce platform designed for a luxury fashion house. The experience features full-screen product showcases, smooth page transitions, and a bespoke checkout flow. Built with performance and elegance in mind, achieving a Lighthouse score of 98+.',
        image: 'https://picsum.photos/seed/project-noir/1200/675.jpg',
        tech: ['Next.js', 'Shopify Storefront API', 'GSAP', 'Tailwind CSS', 'Vercel']
      },
      {
        number: '02',
        title: 'Zenith Dashboard',
        description: 'A comprehensive real-time analytics dashboard for a SaaS company. Features live data streaming via WebSockets, interactive D3.js charts, custom theming engine, and role-based access control. Handles 100K+ data points with smooth 60fps rendering.',
        image: 'https://picsum.photos/seed/project-zenith/1200/675.jpg',
        tech: ['React', 'TypeScript', 'D3.js', 'WebSocket', 'Node.js', 'PostgreSQL']
      },
      {
        number: '03',
        title: 'Aura App',
        description: 'A mindfulness and meditation mobile application that adapts to user behavior. Features AI-powered session recommendations, binaural beat audio engine, progress tracking, and a community platform. Reached 50K+ downloads in the first month.',
        image: 'https://picsum.photos/seed/project-aura/1200/675.jpg',
        tech: ['React Native', 'Expo', 'Node.js', 'Firebase', 'TensorFlow Lite']
      },
      {
        number: '04',
        title: 'Forma Agency',
        description: 'An award-winning creative agency website featuring custom scroll-driven animations, 3D interactive elements with Three.js, and immersive case study layouts. Won three Awwwards including Site of the Day. Pushes the boundaries of web experiences.',
        image: 'https://picsum.photos/seed/project-forma/1200/675.jpg',
        tech: ['Astro', 'Three.js', 'GSAP ScrollTrigger', 'Tailwind CSS', 'Netlify']
      }
    ];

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

    // --- Navbar scroll effect ---
    const navbar = document.getElementById('navbar');

    window.addEventListener('scroll', () => {
      const currentScroll = window.scrollY;
      if (currentScroll > 100) {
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
      sections.forEach(section => {
        const top = section.offsetTop;
        const height = section.offsetHeight;
        const id = section.getAttribute('id');
        if (scrollY >= top && scrollY < top + height) {
          navLinks.forEach(link => {
            link.classList.remove('active', 'text-white');
            link.classList.add('text-zinc-400');
            if (link.getAttribute('data-section') === id) {
              link.classList.add('active', 'text-white');
              link.classList.remove('text-zinc-400');
            }
          });
        }
      });
    }

    window.addEventListener('scroll', updateActiveNav);

    // --- Reveal Text Animation ---
    function revealTexts() {
      document.querySelectorAll('.reveal-text').forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.85) {
          el.classList.add('revealed');
        }
      });
    }

    // --- Fade Up Animation ---
    function fadeUps() {
      document.querySelectorAll('.fade-up').forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.9) {
          el.classList.add('visible');
        }
      });
    }

    // --- Skill Bar Animation ---
    function animateSkillBars() {
      document.querySelectorAll('.skill-bar').forEach(bar => {
        const rect = bar.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.9) {
          bar.classList.add('animated');
        }
      });
    }

    window.addEventListener('scroll', () => {
      revealTexts();
      fadeUps();
      animateSkillBars();
    });

    window.addEventListener('load', () => {
      setTimeout(revealTexts, 200);
      setTimeout(fadeUps, 400);
      setTimeout(animateSkillBars, 600);
    });

    // --- Project Modal ---
    function openProjectModal(index) {
      const project = projects[index];
      document.getElementById('modalNumber').textContent = `Project ${project.number}`;
      document.getElementById('modalTitle').textContent = project.title;
      document.getElementById('modalDescription').textContent = project.description;
      document.getElementById('modalImage').querySelector('img').src = project.image;
      document.getElementById('modalImage').querySelector('img').alt = project.title;

      const techContainer = document.getElementById('modalTech');
      techContainer.innerHTML = project.tech.map(t =>
        `<span class="px-3 py-1.5 border border-zinc-700 text-xs text-zinc-400">${t}</span>`
      ).join('');

      const modal = document.getElementById('projectModal');
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    function closeProjectModal() {
      document.getElementById('projectModal').classList.add('hidden');
      document.body.style.overflow = '';
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeProjectModal();
    });
  </script>
</body>
</html>