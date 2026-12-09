@extends('layouts.app')

@push('styles')
<style>
  /* .hero-grid, .hero-orb, .hero-gradient-text and hero-drift live in layouts/app.blade.php */
  .hero-orb-1 {
    width: 40rem; height: 40rem; top: -14rem; right: -10rem;
    background: radial-gradient(circle, rgba(255,255,255,0.10), transparent 70%);
    animation: hero-drift 18s ease-in-out infinite;
  }
  .hero-orb-2 {
    width: 34rem; height: 34rem; bottom: -16rem; left: -12rem;
    background: radial-gradient(circle, rgba(161,161,170,0.14), transparent 70%);
    animation: hero-drift 24s ease-in-out infinite reverse;
  }
  .hero-spotlight {
    background: radial-gradient(600px circle at var(--mx, 70%) var(--my, 40%), rgba(255,255,255,0.06), transparent 45%);
  }
  .hero-ring { animation: hero-spin 8s linear infinite; }
  .hero-spin-slow { animation: hero-spin 30s linear infinite; }
  .hero-spin-reverse { animation: hero-spin 50s linear infinite reverse; }
  .hero-portrait-glow {
    background: radial-gradient(circle, rgba(255,255,255,0.10), transparent 65%);
    filter: blur(24px);
  }
  .hero-orbit-dot {
    position: absolute; top: -4px; left: 50%;
    width: 8px; height: 8px; margin-left: -4px; border-radius: 9999px;
    background: #fff;
    box-shadow: 0 0 14px 3px rgba(255,255,255,0.55);
  }
  .hero-badge {
    display: flex; align-items: center; justify-content: center;
    width: 3.5rem; height: 3.5rem; border-radius: 1rem;
    background: rgba(24,24,27,0.55);
    border: 1px solid rgba(63,63,70,0.6);
    -webkit-backdrop-filter: blur(12px);
    backdrop-filter: blur(12px);
    box-shadow: 0 12px 30px -10px rgba(0,0,0,0.9), inset 0 1px 0 rgba(255,255,255,0.05);
    animation: hero-float 6s ease-in-out infinite;
  }
  .hero-wheel { animation: hero-wheel 1.8s ease-in-out infinite; }
  .hero-btn-primary { transition: background-color 150ms, box-shadow 300ms; }
  .hero-btn-primary:hover { box-shadow: 0 0 40px rgba(255,255,255,0.22); }

  /* About */
  .about-orb {
    width: 34rem; height: 34rem; top: 15%; left: -16rem;
    background: radial-gradient(circle, rgba(255,255,255,0.07), transparent 70%);
    animation: hero-drift 26s ease-in-out infinite;
  }
  .about-corner {
    position: absolute; width: 18px; height: 18px;
    border-color: rgba(255,255,255,0.75); border-style: solid; border-width: 0;
    transition: all 400ms cubic-bezier(0.16, 1, 0.3, 1);
    pointer-events: none;
  }
  .about-corner-tl { top: 14px; left: 14px; border-top-width: 1px; border-left-width: 1px; }
  .about-corner-tr { top: 14px; right: 14px; border-top-width: 1px; border-right-width: 1px; }
  .about-corner-bl { bottom: 14px; left: 14px; border-bottom-width: 1px; border-left-width: 1px; }
  .about-corner-br { bottom: 14px; right: 14px; border-bottom-width: 1px; border-right-width: 1px; }
  .about-photo:hover .about-corner { width: 32px; height: 32px; }
  .about-photo:hover .about-corner-tl { top: 8px; left: 8px; }
  .about-photo:hover .about-corner-tr { top: 8px; right: 8px; }
  .about-photo:hover .about-corner-bl { bottom: 8px; left: 8px; }
  .about-photo:hover .about-corner-br { bottom: 8px; right: 8px; }
  .about-card {
    transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                border-color 300ms ease, background-color 300ms ease;
  }

  /* Skills */
  .skills-grid { opacity: 0.6; }
  .skills-orb {
    width: 36rem; height: 36rem; top: 20%; right: -18rem;
    background: radial-gradient(circle, rgba(255,255,255,0.07), transparent 70%);
    animation: hero-drift 22s ease-in-out infinite reverse;
  }
  .skill-card {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    height: 100%;
    cursor: default;
    border: 1px solid rgba(39,39,42,0.9);
    background: rgba(24,24,27,0.35);
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
    transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1), border-color 300ms ease,
                background-color 300ms ease, box-shadow 400ms ease;
  }
  .skill-card::before {
    content: '';
    position: absolute; inset: 0; z-index: -1;
    background: radial-gradient(260px circle at var(--x, 50%) var(--y, 50%), rgba(var(--c), 0.16), transparent 60%);
    opacity: 0;
    transition: opacity 300ms ease;
    pointer-events: none;
  }
  .skill-card:hover {
    transform: translateY(-6px);
    border-color: rgba(var(--c), 0.45);
    background-color: rgba(24,24,27,0.6);
    box-shadow: 0 24px 40px -24px rgba(var(--c), 0.55);
  }
  .skill-card:hover::before { opacity: 1; }
  .skill-icon {
    position: relative;
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    border: 1px solid rgba(63,63,70,0.6);
    background: rgba(9,9,11,0.7);
    transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1), border-color 300ms ease;
  }
  .skill-icon::after {
    content: '';
    position: absolute; inset: -40%; z-index: -1;
    background: radial-gradient(circle, rgba(var(--c), 0.4), transparent 65%);
    filter: blur(14px);
    opacity: 0;
    transition: opacity 300ms ease;
  }
  .skill-card:hover .skill-icon { transform: scale(1.08) rotate(-4deg); border-color: rgba(var(--c), 0.5); }
  .skill-card:hover .skill-icon::after { opacity: 1; }
  .skill-label { color: #a1a1aa; transition: color 300ms ease; }
  .skill-card:hover .skill-label { color: #ffffff; }
  .skill-watermark {
    position: absolute; right: -2rem; bottom: -2.5rem; z-index: -1;
    opacity: 0.05;
    filter: grayscale(1);
    transform: rotate(-12deg);
    transition: opacity 500ms ease, transform 600ms cubic-bezier(0.16, 1, 0.3, 1), filter 500ms ease;
    pointer-events: none;
  }
  .skill-card:hover .skill-watermark { opacity: 0.14; filter: grayscale(0); transform: rotate(-4deg) scale(1.08); }

  /* Contact */
  .contact-grid { opacity: 0.5; }
  .contact-orb {
    width: 40rem; height: 40rem; bottom: -14rem; left: 20%;
    background: radial-gradient(circle, rgba(255,255,255,0.08), transparent 70%);
    animation: hero-drift 24s ease-in-out infinite;
  }
  .social-btn {
    border: 1px solid rgba(39,39,42,0.9);
    background: rgba(24,24,27,0.4);
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
    color: #a1a1aa;
    transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1), color 300ms ease,
                border-color 300ms ease, box-shadow 400ms ease, background-color 300ms ease;
  }
  .social-btn:hover {
    transform: translateY(-4px);
    color: rgb(var(--c));
    border-color: rgba(var(--c), 0.5);
    background-color: rgba(var(--c), 0.08);
    box-shadow: 0 16px 30px -14px rgba(var(--c), 0.6);
  }
  .contact-card {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    height: 100%;
    border: 1px solid rgba(39,39,42,0.9);
    background: rgba(24,24,27,0.35);
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
    transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1), border-color 300ms ease,
                background-color 300ms ease, box-shadow 400ms ease;
  }
  .contact-card::before {
    content: '';
    position: absolute; inset: 0; z-index: -1;
    background: radial-gradient(320px circle at var(--x, 50%) var(--y, 50%), rgba(var(--c), 0.12), transparent 60%);
    opacity: 0;
    transition: opacity 300ms ease;
    pointer-events: none;
  }
  .contact-card:hover {
    transform: translateY(-4px);
    border-color: rgba(var(--c), 0.4);
    background-color: rgba(24,24,27,0.6);
    box-shadow: 0 24px 40px -24px rgba(var(--c), 0.5);
  }
  .contact-card:hover::before { opacity: 1; }
  .contact-icon {
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    border: 1px solid rgba(63,63,70,0.6);
    background: rgba(9,9,11,0.7);
    color: #a1a1aa;
    transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1), color 300ms ease, border-color 300ms ease;
  }
  .contact-card:hover .contact-icon { transform: scale(1.08); color: rgb(var(--c)); border-color: rgba(var(--c), 0.5); }
  .contact-value { transition: color 300ms ease; }
  .contact-card:hover .contact-value { color: #ffffff; }
  .contact-arrow {
    border: 1px solid rgba(39,39,42,0.9);
    color: #52525b;
    transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1), color 300ms ease,
                background-color 300ms ease, border-color 300ms ease;
  }
  .contact-card:hover .contact-arrow {
    transform: rotate(45deg);
    color: #030303;
    background-color: #ffffff;
    border-color: #ffffff;
  }

  /* CV button + viewer */
  .cv-btn { transition: border-color 200ms ease, background-color 200ms ease, box-shadow 300ms ease; }
  .cv-btn:hover { border-color: #a1a1aa; background-color: rgba(24,24,27,0.7); box-shadow: 0 0 30px rgba(255,255,255,0.08); }
  .cv-modal {
    padding: 0; border: 0; margin: 0;
    width: 100%; height: 100%; max-width: 100%; max-height: 100%;
    background: transparent; color: #fff;
  }
  .cv-modal::backdrop { background: rgba(3,3,3,0); transition: background 250ms ease; }
  .cv-modal.cv-show::backdrop { background: rgba(3,3,3,0.82); }
  .cv-panel {
    opacity: 0;
    transform: translateY(24px) scale(0.97);
    transition: opacity 300ms cubic-bezier(0.16, 1, 0.3, 1), transform 400ms cubic-bezier(0.16, 1, 0.3, 1);
  }
  .cv-modal.cv-show .cv-panel { opacity: 1; transform: none; }
  .cv-modal-bg {
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
  }
  .cv-stage {
    background-color: #0a0a0b;
    background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px);
    background-size: 18px 18px;
  }
  .cv-paper { box-shadow: 0 30px 80px -20px rgba(0,0,0,0.9), 0 0 0 1px rgba(255,255,255,0.06); }
  .cv-icon-btn {
    width: 2.5rem; height: 2.5rem;
    display: inline-flex; align-items: center; justify-content: center;
    border: 1px solid rgba(63,63,70,0.8); color: #a1a1aa;
    transition: color 200ms ease, border-color 200ms ease, background-color 200ms ease;
  }
  .cv-icon-btn:hover { color: #fff; border-color: #a1a1aa; background-color: rgba(39,39,42,0.6); }

  /* Location map viewer (reuses .cv-modal / .cv-panel animation) */
  .map-stage { position: relative; height: 70vh; min-height: 320px; background: #0a0a0b; }
  @media (min-width: 640px) { .map-stage { height: 62vh; } }
  .map-stage > #map-canvas, .map-stage > iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
  .map-loading { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: #71717a; font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; pointer-events: none; }
  .map-info { color: #09090b; font-family: inherit; padding: 2px 4px; }
  .map-info strong { display: block; font-size: 0.875rem; margin-bottom: 2px; }
  .map-info span { font-size: 0.75rem; color: #52525b; }

  /* Phone sheet */
  .phone-action {
    position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.6rem;
    padding: 1.25rem 0.5rem; border: 1px solid rgba(39,39,42,0.9); background: rgba(24,24,27,0.4); color: #d4d4d8;
    font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase;
    transition: color 200ms ease, border-color 200ms ease, background-color 200ms ease, box-shadow 300ms ease, transform 200ms ease;
  }
  .phone-action .phone-action-icon { color: rgb(var(--c)); transition: transform 300ms cubic-bezier(0.16, 1, 0.3, 1); }
  .phone-action:hover {
    color: #fff; border-color: rgba(var(--c), 0.6); background: rgba(var(--c), 0.08);
    box-shadow: 0 0 30px rgba(var(--c), 0.15); transform: translateY(-2px);
  }
  .phone-action:hover .phone-action-icon { transform: scale(1.15); }
  .phone-pulse { position: relative; }
  .phone-pulse::before {
    content: ''; position: absolute; inset: -6px; border: 1px solid rgba(34,197,94,0.5);
    animation: phone-ring 2s ease-out infinite;
  }
  @keyframes phone-ring { 0% { opacity: 0.9; transform: scale(0.85); } 100% { opacity: 0; transform: scale(1.35); } }
  @media (prefers-reduced-motion: reduce) { .phone-pulse::before { animation: none; } }

  /* Contact form window (reuses .cv-modal / .cv-panel animation) */
  .cf-label {
    display: flex; justify-content: space-between; align-items: baseline;
    font-size: 10px; letter-spacing: 0.15em; text-transform: uppercase;
    color: #a1a1aa; margin-bottom: 0.5rem;
  }
  .cf-input {
    width: 100%;
    background: rgba(9,9,11,0.7);
    border: 1px solid #27272a;
    border-radius: 0;
    color: #fff;
    padding: 0.85rem 1rem;
    font-size: 0.95rem;
    line-height: 1.5;
    transition: border-color 200ms ease, background-color 200ms ease, box-shadow 200ms ease;
  }
  .cf-input::placeholder { color: #52525b; }
  .cf-input:hover { border-color: #3f3f46; }
  .cf-input:focus { outline: none; border-color: #fff; background-color: rgba(24,24,27,0.85); box-shadow: 0 0 0 4px rgba(255,255,255,0.06); }
  textarea.cf-input { resize: vertical; min-height: 9rem; }
  .cf-field.has-error .cf-input { border-color: rgba(248,113,113,0.7); }
  .cf-field.has-error .cf-input:focus { box-shadow: 0 0 0 4px rgba(248,113,113,0.12); }
  .cf-field.has-error .cf-label { color: #fca5a5; }
  .cf-error { font-size: 0.75rem; color: #f87171; margin-top: 0.45rem; }
  .cf-error:empty { display: none; }
  .cf-hp { position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden; }
  .cf-submit { transition: background-color 150ms ease, box-shadow 300ms ease, opacity 200ms ease; }
  .cf-submit:not(:disabled):hover { background-color: #e4e4e7; box-shadow: 0 0 40px rgba(255,255,255,0.18); }
  .cf-submit:disabled { opacity: 0.75; cursor: progress; }
  .cf-spinner {
    width: 14px; height: 14px; border-radius: 9999px;
    border: 2px solid rgba(0,0,0,0.2); border-top-color: #000;
    animation: hero-spin 0.7s linear infinite;
  }
  .cf-pop { animation: cf-pop 500ms cubic-bezier(0.16, 1, 0.3, 1) both; }
  .cf-check { stroke-dasharray: 30; stroke-dashoffset: 30; animation: cf-draw 500ms 200ms ease forwards; }
  .cf-shake { animation: cf-shake 400ms ease; }
  @keyframes cf-pop { from { opacity: 0; transform: scale(0.6); } to { opacity: 1; transform: none; } }
  @keyframes cf-draw { to { stroke-dashoffset: 0; } }
  @keyframes cf-shake { 0%, 100% { transform: none; } 25% { transform: translateX(-6px); } 75% { transform: translateX(6px); } }

  @keyframes hero-spin { to { transform: rotate(360deg); } }
  @keyframes hero-float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
  }
  @keyframes hero-wheel {
    0% { opacity: 0; transform: translateY(0); }
    30% { opacity: 1; }
    100% { opacity: 0; transform: translateY(10px); }
  }

  @media (prefers-reduced-motion: reduce) {
    .hero-orb, .about-orb, .skills-orb, .contact-orb, .hero-ring, .hero-spin-slow, .hero-spin-reverse, .hero-badge, .hero-wheel { animation: none; }
  }
</style>
@endpush

@section('content')
  <!-- ==================== HOME ==================== -->
  <section id="home" class="relative min-h-screen flex items-center overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
      <video class="w-full h-full object-cover opacity-[0.08] grayscale contrast-125" autoplay muted loop playsinline poster="https://picsum.photos/seed/portfolio-hero-dark/1920/1080.jpg">
        <source src="" type="video/mp4">
      </video>
      <div class="hero-grid absolute inset-0"></div>
      <div class="hero-orb hero-orb-1"></div>
      <div class="hero-orb hero-orb-2"></div>
      <div id="hero-spotlight" class="hero-spotlight absolute inset-0"></div>
      <div class="absolute inset-0" style="background: linear-gradient(to top, #030303 0%, transparent 35%, transparent 75%, rgba(3,3,3,0.7) 100%)"></div>
    </div>

    <div class="relative z-10 max-w-screen-xl mx-auto px-6 pt-32 pb-28 md:pt-40 md:pb-32 w-full">
      <div class="grid lg:grid-cols-12 gap-16 lg:gap-10 items-center">

        <!-- Left: Text -->
        <div class="lg:col-span-7 order-2 lg:order-1 text-center lg:text-left">
          <!-- Status -->
          <div class="fade-up inline-flex items-center gap-3 mb-8 px-4 py-2 rounded-full border border-zinc-800 bg-zinc-900/40 backdrop-blur-md">
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-60"></span>
              <span class="relative inline-flex h-2 w-2 rounded-full bg-green-500" style="box-shadow: 0 0 8px rgba(34,197,94,0.6)"></span>
            </span>
            <span class="text-[10px] font-normal tracking-[0.15em] uppercase text-zinc-400">Available for work</span>
          </div>

          <h2 class="fade-up font-display text-lg md:text-2xl font-light tracking-tight text-zinc-400 mb-5">
            Hi, <span class="text-white font-medium">Xyron Sandigan.</span>
          </h2>

          <!-- Main Heading -->
          <h1 class="font-display font-medium leading-[0.95] tracking-tighter mb-8">
            <div class="reveal-text pb-3 text-5xl sm:text-6xl md:text-7xl xl:text-8xl"><span class="hero-gradient-text">Hi, Call me Xyxy</span></div>
            <div class="flex items-center justify-center lg:justify-start gap-4 mt-5 text-xl md:text-3xl lg:text-[2rem] text-zinc-300 font-light tracking-tight min-h-[2.5rem]">
              <span class="hidden sm:block w-10 h-px bg-gradient-to-r from-zinc-600 to-transparent flex-shrink-0"></span>
              <span><span id="typed-text"></span><span id="typed-cursor" class="inline-block w-[2px] h-[1em] bg-white align-middle ml-0.5 animate-pulse"></span></span>
            </div>
          </h1>

          <!-- Description -->
          <div class="fade-up max-w-md mx-auto lg:mx-0 mb-12">
            <p class="text-base md:text-xl font-light leading-relaxed text-zinc-400">
              I craft immersive digital experiences that live at the intersection of design, code, and motion.
            </p>
          </div>

          <!-- CTA Buttons -->
          <div class="fade-up flex flex-wrap items-center justify-center lg:justify-start gap-4">
            <a href="{{ route('projects') }}" class="hero-btn-primary inline-flex items-center gap-2 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-8 py-4 hover:bg-zinc-200 group">
              View Projects
              <span class="iconify transition-transform duration-300 group-hover:translate-x-1" data-icon="lucide:arrow-right" data-width="14"></span>
            </a>
            <button type="button" data-cv-open class="cv-btn inline-flex items-center gap-2 border border-zinc-700 bg-zinc-900/40 backdrop-blur-md text-white text-xs font-medium tracking-[0.1em] uppercase px-8 py-4 group">
              <span class="iconify transition-transform duration-300 group-hover:-translate-y-0.5" data-icon="lucide:file-text" data-width="14"></span>
              View CV
            </button>
            <a href="#about" class="inline-flex items-center gap-2 border border-zinc-800 bg-zinc-900/30 backdrop-blur-md text-white text-xs font-medium tracking-[0.1em] uppercase px-8 py-4 hover:border-zinc-500 hover:bg-zinc-900/60 transition-colors duration-200">
              About Me
            </a>
          </div>
        </div>

        <!-- Right: Portrait -->
        <div class="lg:col-span-5 order-1 lg:order-2 flex justify-center lg:justify-end">
          <div class="fade-up relative w-56 h-56 sm:w-72 sm:h-72 lg:w-[22rem] lg:h-[22rem] xl:w-[25rem] xl:h-[25rem]">
            <!-- Glow -->
            <div class="absolute -inset-12 rounded-full hero-portrait-glow"></div>

            <!-- Orbits -->
            <div class="absolute -inset-14 rounded-full border border-dashed border-zinc-800/60 hero-spin-reverse"></div>
            <div class="absolute -inset-6 rounded-full border border-zinc-800 hero-spin-slow">
              <span class="hero-orbit-dot"></span>
            </div>

            <!-- Ring + Photo -->
            <div class="profile-ring hero-ring absolute inset-0 rounded-full"></div>
            <div class="absolute inset-[3px] rounded-full overflow-hidden bg-[#030303]">
              <img src="{{ asset('Profile.jpg') }}" alt="Xyxy" class="w-full h-full object-cover transition-transform duration-700 ease-out hover:scale-105">
              <div class="absolute inset-0 pointer-events-none rounded-full" style="background: linear-gradient(to top, rgba(3,3,3,0.45), transparent 50%); box-shadow: inset 0 0 40px rgba(0,0,0,0.6)"></div>
            </div>

            <!-- Floating Badges -->
            <div class="hero-badge absolute top-2 -left-6 sm:-left-10" style="animation-delay: 0s">
              <span class="iconify" data-icon="vscode-icons:file-type-html" data-width="26"></span>
            </div>
            <div class="hero-badge absolute top-1/2 -right-8 sm:-right-12" style="animation-delay: -1.5s">
              <span class="iconify" data-icon="vscode-icons:file-type-js" data-width="26"></span>
            </div>
            <div class="hero-badge absolute -bottom-2 left-2 sm:left-0" style="animation-delay: -3s">
              <span class="iconify" data-icon="vscode-icons:file-type-php3" data-width="26"></span>
            </div>
            <div class="hero-badge hidden sm:flex absolute -top-6 right-8" style="animation-delay: -4.5s">
              <span class="iconify" data-icon="vscode-icons:file-type-tailwind" data-width="26"></span>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute z-10 bottom-8 left-1/2 -translate-x-1/2 hidden md:block">
    <a href="#about" class="fade-up flex flex-col items-center gap-3 group">
      <div class="w-5 h-8 rounded-full border border-zinc-700 group-hover:border-zinc-400 transition-colors duration-200 flex justify-center pt-1.5">
        <span class="hero-wheel block w-0.5 h-1.5 rounded-full bg-zinc-400"></span>
      </div>
      <span class="text-[10px] tracking-[0.15em] uppercase text-zinc-600 group-hover:text-zinc-400 transition-colors duration-200">Scroll</span>
    </a>
    </div>
  </section>

  <!-- ==================== ABOUT ==================== -->
  <section id="about" class="relative py-24 md:py-32 overflow-clip">
    <!-- Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
      <div class="hero-orb about-orb"></div>
    </div>

    <div class="relative z-10 max-w-screen-xl mx-auto px-6">
      <div class="fade-up flex items-center gap-4 mb-6">
        <span class="w-10 h-px bg-gradient-to-r from-zinc-500 to-zinc-800"></span>
        <span class="text-[10px] font-normal tracking-[0.15em] uppercase text-zinc-500">01 — About</span>
      </div>

      <h2 class="fade-up font-display text-4xl md:text-6xl lg:text-7xl font-medium leading-none tracking-tighter mb-14 md:mb-20">
        <span class="hero-gradient-text inline-block pb-2">About Xyxy</span>
      </h2>

      <div class="grid md:grid-cols-12 gap-14 lg:gap-20 items-start">
        <!-- Left: Photo -->
        <div class="md:col-span-5 md:sticky md:top-28">
          <div class="fade-up relative max-w-sm mx-auto md:max-w-none">
            <!-- Offset frame -->
            <div class="absolute inset-0 translate-x-4 translate-y-4 border border-zinc-800"></div>

            <div class="about-photo group relative aspect-[4/5] overflow-hidden bg-zinc-900">
              <img src="{{ asset('Profile2.jpg') . '?v=' . filemtime(public_path('Profile2.jpg')) }}" alt="Xyxy" class="absolute inset-0 w-full h-full object-cover opacity-85 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700 ease-out">
              <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(3,3,3,0.75), transparent 55%)"></div>
              <span class="about-corner about-corner-tl"></span>
              <span class="about-corner about-corner-tr"></span>
              <span class="about-corner about-corner-bl"></span>
              <span class="about-corner about-corner-br"></span>
            </div>

            <!-- Floating Badge -->
            <div class="hero-badge absolute -bottom-6 -left-3 md:-left-6 text-white">
              <span class="iconify" data-icon="lucide:graduation-cap" data-width="24"></span>
            </div>
          </div>
        </div>

        <!-- Right: Text -->
        <div class="md:col-span-7">
          <p class="fade-up border-l-2 border-white/80 pl-6 text-lg md:text-2xl font-light leading-relaxed text-zinc-200 mb-10">
            I'm Xyron Sandigan, a 4th-year Information Technology student who is passionate about Web Development. As I continue my journey in the IT field, I am constantly learning and improving my skills through academic projects, hands-on practice, and personal exploration. This portfolio showcases the school projects I have completed, along with my achievements and certificates, which reflect my dedication to continuous learning and growth.
          </p>

          <div class="space-y-5">
            <div class="fade-up about-card group flex flex-col sm:flex-row gap-5 p-6 md:p-8 border border-zinc-800/80 bg-zinc-900/30 backdrop-blur-sm hover:border-zinc-600 hover:bg-zinc-900/60">
              <div class="flex-shrink-0 w-11 h-11 flex items-center justify-center border border-zinc-800 text-zinc-400 group-hover:border-zinc-500 group-hover:text-white transition-colors duration-300">
                <span class="iconify" data-icon="lucide:code-xml" data-width="20"></span>
              </div>
              <p class="text-base md:text-lg font-light leading-relaxed text-zinc-400 group-hover:text-zinc-300 transition-colors duration-300">
                Throughout my studies, I have gained experience in developing web applications and working with different technologies used in software development. While I am still learning and growing as a future IT professional, I enjoy creating functional, user-friendly, and well-designed applications. Every project I work on helps me improve my problem-solving, programming, and teamwork skills.
              </p>
            </div>

            <div class="fade-up about-card group flex flex-col sm:flex-row gap-5 p-6 md:p-8 border border-zinc-800/80 bg-zinc-900/30 backdrop-blur-sm hover:border-zinc-600 hover:bg-zinc-900/60">
              <div class="flex-shrink-0 w-11 h-11 flex items-center justify-center border border-zinc-800 text-zinc-400 group-hover:border-zinc-500 group-hover:text-white transition-colors duration-300">
                <span class="iconify" data-icon="lucide:clapperboard" data-width="20"></span>
              </div>
              <p class="text-base md:text-lg font-light leading-relaxed text-zinc-400 group-hover:text-zinc-300 transition-colors duration-300">
                Aside from programming, I also enjoy video editing, where I can express my creativity and pay attention to visual details. Whether I'm building software or creating digital content, I always strive to do my best, learn from every experience, and continuously improve my skills. I am excited to keep growing, take on new challenges, and build projects that make a positive impact.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== SKILLS ==================== -->
  @php
    $skills = [
      ['name' => 'HTML',         'icon' => 'vscode-icons:file-type-html',     'rgb' => '227,79,38'],
      ['name' => 'CSS',          'icon' => 'vscode-icons:file-type-css',      'rgb' => '41,101,241'],
      ['name' => 'JavaScript',   'icon' => 'vscode-icons:file-type-js',       'rgb' => '247,223,30'],
      ['name' => 'Python',       'icon' => 'vscode-icons:file-type-python',   'rgb' => '55,118,171'],
      ['name' => 'Java',         'icon' => 'vscode-icons:file-type-java',     'rgb' => '248,152,32'],
      ['name' => 'Tailwind CSS', 'icon' => 'vscode-icons:file-type-tailwind', 'rgb' => '56,189,248'],
      ['name' => 'PHP',          'icon' => 'vscode-icons:file-type-php3',     'rgb' => '119,123,180'],
      ['name' => 'MySQL',        'icon' => 'logos:mysql',                     'rgb' => '68,121,161'],
      ['name' => 'Photoshop',    'icon' => 'logos:adobe-photoshop',           'rgb' => '49,168,255'],
    ];
  @endphp
  <section id="skills" class="relative py-24 md:py-32 scroll-mt-28 overflow-clip">
    <!-- Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
      <div class="hero-grid skills-grid absolute inset-0"></div>
      <div class="hero-orb skills-orb"></div>
    </div>

    <div class="relative z-10 max-w-screen-xl mx-auto px-6">
      <div class="fade-up flex items-center gap-4 mb-6">
        <span class="w-10 h-px bg-gradient-to-r from-zinc-500 to-zinc-800"></span>
        <span class="text-[10px] font-normal tracking-[0.15em] uppercase text-zinc-500">02 — Skills</span>
      </div>

      <h2 class="fade-up font-display text-4xl md:text-6xl lg:text-7xl font-medium leading-none tracking-tighter mb-14 md:mb-20">
        <span class="hero-gradient-text inline-block pb-2">Skills</span>
      </h2>

      <div class="grid grid-cols-3 gap-4 sm:gap-5 md:gap-6">
        @foreach ($skills as $i => $skill)
          <div class="fade-up" style="transition-delay: {{ ($i % 3) * 90 }}ms">
            <div class="skill-card group flex flex-col sm:flex-row items-center gap-3 sm:gap-6 p-3 sm:p-7 md:p-9 lg:p-10 min-h-[9rem] sm:min-h-[8rem] md:min-h-[10rem]" style="--c: {{ $skill['rgb'] }}">
              <div class="skill-icon w-14 h-14 md:w-20 md:h-20">
                <span class="iconify" data-icon="{{ $skill['icon'] }}" data-width="40"></span>
              </div>
              <span class="skill-label font-display font-medium text-sm sm:text-lg md:text-xl lg:text-2xl tracking-tight text-center sm:text-left">{{ $skill['name'] }}</span>
              <span class="skill-watermark hidden md:block" aria-hidden="true"><span class="iconify" data-icon="{{ $skill['icon'] }}" data-width="170"></span></span>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ==================== CONTACT ==================== -->
  @php
    $socials = [
      ['icon' => 'mdi:github',   'href' => 'https://github.com/Xyyachty', 'rgb' => '255,255,255'],
      ['icon' => 'mdi:linkedin', 'href' => 'https://www.linkedin.com/in/xyron-sandigan-938336450/', 'rgb' => '10,102,194'],
      ['icon' => 'lucide:mail',    'href' => 'mailto:xyron.sandigan15@gmail.com', 'rgb' => '255,255,255', 'label' => 'Email'],
      ['icon' => 'lucide:map-pin', 'href' => 'https://www.google.com/maps/search/?api=1&query=8.4913,124.6457', 'rgb' => '239,68,68', 'label' => 'Location', 'map' => true],    ];
    $contacts = [
      ['label' => 'Email',       'value' => 'xyron.sandigan15@gmail.com',       'href' => 'mailto:xyron.sandigan15@gmail.com', 'icon' => 'lucide:mail',         'rgb' => '255,255,255', 'wide' => true, 'form' => true],
      ['label' => 'Phone',       'value' => '+63 939 124 3219',               'href' => 'tel:+639391243219',                   'icon' => 'lucide:phone',        'rgb' => '34,197,94',   'wide' => false, 'phone' => true],
      ['label' => 'Location',    'value' => 'Consolacion, Cagayan de Oro City', 'href' => 'https://www.google.com/maps/search/?api=1&query=8.4913,124.6457', 'icon' => 'lucide:map-pin', 'rgb' => '239,68,68', 'wide' => false, 'map' => true],
      ['label' => 'GitHub',      'value' => 'Xyron Sandigan',                   'href' => 'https://github.com/Xyyachty', 'icon' => 'mdi:github',          'rgb' => '255,255,255', 'wide' => false],
      ['label' => 'LinkedIn',    'value' => 'Xyron Sandigan',                   'href' => 'https://www.linkedin.com/in/xyron-sandigan-938336450/', 'icon' => 'mdi:linkedin',        'rgb' => '10,102,194',  'wide' => false],
    ];
  @endphp
  <section id="contact" class="relative py-24 md:py-32 overflow-clip">
    <!-- Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
      <div class="hero-orb contact-orb"></div>
      <div class="hero-grid contact-grid absolute inset-0"></div>
    </div>

    <div class="relative z-10 max-w-screen-xl mx-auto px-6">
      <div class="fade-up flex items-center gap-4 mb-6">
        <span class="w-10 h-px bg-gradient-to-r from-zinc-500 to-zinc-800"></span>
        <span class="text-[10px] font-normal tracking-[0.15em] uppercase text-zinc-500">03 — Contact</span>
      </div>

      <div class="grid md:grid-cols-12 gap-14 lg:gap-16 items-start">
        <!-- Left -->
        <div class="md:col-span-5 md:sticky md:top-28">
          <h2 class="fade-up font-display text-5xl md:text-7xl lg:text-8xl font-medium leading-[0.95] tracking-tighter mb-8">
            <span class="hero-gradient-text inline-block pb-2">Get in<br>touch</span>
          </h2>
          <p class="fade-up border-l-2 border-white/80 pl-6 text-lg md:text-xl font-light leading-relaxed text-zinc-300 mb-12 max-w-md">
            Have a project in mind or just want to say hello? I'd love to hear from you.
          </p>

          <!-- Socials -->
          <div class="fade-up flex flex-wrap items-center gap-4">
            @foreach ($socials as $social)
              <a href="{{ $social['href'] }}" @if(str_starts_with($social['href'], 'http')) target="_blank" rel="noopener noreferrer" @endif @if(!empty($social['map'])) data-map-open @endif @isset($social['label']) aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}" @endisset class="social-btn w-14 h-14 flex items-center justify-center" style="--c: {{ $social['rgb'] }}">
                <span class="iconify" data-icon="{{ $social['icon'] }}" data-width="22"></span>
              </a>
            @endforeach
          </div>
        </div>

        <!-- Right — Contact Details -->
        <div class="md:col-span-7">
          <div class="grid xl:grid-cols-2 gap-4 md:gap-5">
            @foreach ($contacts as $i => $contact)
              <div class="fade-up {{ $contact['wide'] ? 'xl:col-span-2' : '' }}" style="transition-delay: {{ $contact['wide'] ? 0 : (($i - 1) % 2) * 90 }}ms">
                <a href="{{ $contact['href'] }}" @if(str_starts_with($contact['href'], 'http')) target="_blank" rel="noopener noreferrer" @endif @if(!empty($contact['map'])) data-map-open @endif @if(!empty($contact['phone'])) data-phone-open @endif @if(!empty($contact['form'])) data-contact-open @endif class="contact-card group flex items-center gap-5 {{ $contact['wide'] ? 'p-6 md:p-9' : 'p-6 md:p-7' }}" style="--c: {{ $contact['rgb'] }}">
                  <div class="contact-icon {{ $contact['wide'] ? 'w-14 h-14 md:w-16 md:h-16' : 'w-12 h-12 md:w-14 md:h-14' }}">
                    <span class="iconify" data-icon="{{ $contact['icon'] }}" data-width="{{ $contact['wide'] ? 26 : 22 }}"></span>
                  </div>
                  <div class="min-w-0 flex-1">
                    <span class="block text-[10px] tracking-[0.15em] uppercase text-zinc-500 mb-1.5">{{ $contact['label'] }}</span>
                    <span class="contact-value block font-display {{ $contact['wide'] ? 'text-lg sm:text-xl md:text-2xl' : 'text-base md:text-lg' }} text-zinc-200 break-words">{{ $contact['value'] }}</span>
                  </div>
                  <span class="contact-arrow flex-shrink-0 w-10 h-10 flex items-center justify-center">
                    <span class="iconify" data-icon="lucide:arrow-up-right" data-width="18"></span>
                  </span>
                </a>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== CV VIEWER ==================== -->
  @php $cvFile = 'CV_RESUME_xyronsandigan.pdf'; @endphp
  <dialog id="cv-modal" class="cv-modal" aria-labelledby="cv-title">
    <div class="cv-modal-bg w-full h-full flex items-center justify-center p-0 sm:p-6" data-cv-backdrop>
      <div class="cv-panel w-full h-full sm:h-auto sm:max-h-[92vh] max-w-3xl flex flex-col border border-zinc-800 bg-[#09090b]/95 shadow-2xl">
        <!-- Toolbar -->
        <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-zinc-800">
          <div class="flex items-center gap-3 min-w-0">
            <span class="w-9 h-9 flex-shrink-0 flex items-center justify-center border border-zinc-800 text-zinc-300">
              <span class="iconify" data-icon="lucide:file-text" data-width="16"></span>
            </span>
            <h3 id="cv-title" class="font-display text-base md:text-lg font-medium tracking-tight truncate">Curriculum Vitae</h3>
          </div>
          <div class="flex items-center gap-2 flex-shrink-0">
            <a href="{{ asset($cvFile) }}" target="_blank" rel="noopener" class="cv-icon-btn" title="Open in new tab" aria-label="Open in new tab">
              <span class="iconify" data-icon="lucide:external-link" data-width="16"></span>
            </a>
            <a href="{{ asset($cvFile) }}" download="CV_RESUME_xyronsandigan.pdf" class="hero-btn-primary inline-flex items-center gap-2 h-10 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-4 sm:px-5 hover:bg-zinc-200">
              <span class="iconify" data-icon="lucide:download" data-width="14"></span>
              <span class="hidden sm:inline">Download</span>
            </a>
            <button type="button" data-cv-close class="cv-icon-btn" title="Close" aria-label="Close">
              <span class="iconify" data-icon="lucide:x" data-width="18"></span>
            </button>
          </div>
        </div>

        <!-- Document -->
        <div class="cv-stage flex-1 overflow-auto p-4 sm:p-8 md:p-10">
          <iframe src="{{ asset($cvFile) . '?v=' . filemtime(public_path($cvFile)) }}" title="Curriculum Vitae of Xyron Sandigan" class="cv-paper block w-full h-[70vh] max-w-[640px] mx-auto border-0 bg-white"></iframe>
        </div>
      </div>
    </div>
  </dialog>

  <!-- ==================== LOCATION MAP ==================== -->
  @php
    $mapPlace = ['lat' => 8.4913, 'lng' => 124.6457, 'name' => 'Consolacion', 'area' => 'Cagayan de Oro City, Philippines'];
    $mapOpenUrl = 'https://www.google.com/maps/search/?api=1&query=' . $mapPlace['lat'] . ',' . $mapPlace['lng'];
    $mapDirUrl  = 'https://www.google.com/maps/dir/?api=1&destination=' . $mapPlace['lat'] . ',' . $mapPlace['lng'];
  @endphp
  <dialog id="map-modal" class="cv-modal" aria-labelledby="map-title">
    <div class="cv-modal-bg w-full h-full flex items-center justify-center p-0 sm:p-6" data-map-backdrop>
      <div class="cv-panel w-full h-full sm:h-auto max-w-4xl flex flex-col border border-zinc-800 bg-[#09090b]/95 shadow-2xl">
        <!-- Toolbar -->
        <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-zinc-800">
          <div class="flex items-center gap-3 min-w-0">
            <span class="w-9 h-9 flex-shrink-0 flex items-center justify-center border border-zinc-800 text-red-400">
              <span class="iconify" data-icon="lucide:map-pin" data-width="16"></span>
            </span>
            <div class="min-w-0">
              <h3 id="map-title" class="font-display text-base md:text-lg font-medium tracking-tight truncate">{{ $mapPlace['name'] }}</h3>
              <p class="text-[10px] tracking-[0.15em] uppercase text-zinc-500 truncate">{{ $mapPlace['area'] }}</p>
            </div>
          </div>
          <div class="flex items-center gap-2 flex-shrink-0">
            <a href="{{ $mapOpenUrl }}" target="_blank" rel="noopener noreferrer" class="cv-icon-btn" title="Open in Google Maps" aria-label="Open in Google Maps">
              <span class="iconify" data-icon="lucide:external-link" data-width="16"></span>
            </a>
            <a href="{{ $mapDirUrl }}" target="_blank" rel="noopener noreferrer" class="hero-btn-primary inline-flex items-center gap-2 h-10 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-4 sm:px-5 hover:bg-zinc-200">
              <span class="iconify" data-icon="lucide:navigation" data-width="14"></span>
              <span class="hidden sm:inline">Directions</span>
            </a>
            <button type="button" data-map-close class="cv-icon-btn" title="Close" aria-label="Close">
              <span class="iconify" data-icon="lucide:x" data-width="18"></span>
            </button>
          </div>
        </div>

        <!-- Map -->
        <div class="map-stage flex-1 sm:flex-none" id="map-stage">
          <div class="map-loading" id="map-loading">Loading map…</div>
          <div id="map-canvas"></div>
        </div>
      </div>
    </div>
  </dialog>

  <!-- ==================== PHONE SHEET ==================== -->
  @php
    $phone = ['display' => '+63 939 124 3219', 'e164' => '+639391243219', 'digits' => '639391243219'];
    $phoneActions = [
      ['label' => 'Call',     'href' => 'tel:' . $phone['e164'],                          'icon' => 'lucide:phone-call',     'rgb' => '34,197,94',  'external' => false],
      ['label' => 'Text',     'href' => 'sms:' . $phone['e164'],                          'icon' => 'lucide:message-square', 'rgb' => '59,130,246', 'external' => false],
      ['label' => 'WhatsApp', 'href' => 'https://wa.me/' . $phone['digits'],              'icon' => 'mdi:whatsapp',          'rgb' => '37,211,102', 'external' => true],    ];
  @endphp
  <dialog id="phone-modal" class="cv-modal" aria-labelledby="phone-title">
    <div class="cv-modal-bg w-full h-full flex items-end sm:items-center justify-center p-0 sm:p-6" data-phone-backdrop>
      <div class="cv-panel w-full max-w-md flex flex-col border border-zinc-800 bg-[#09090b]/95 shadow-2xl">
        <!-- Header -->
        <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-zinc-800">
          <span class="text-[10px] tracking-[0.15em] uppercase text-zinc-500">Get in touch</span>
          <button type="button" data-phone-close class="cv-icon-btn" title="Close" aria-label="Close">
            <span class="iconify" data-icon="lucide:x" data-width="18"></span>
          </button>
        </div>

        <!-- Number -->
        <div class="flex flex-col items-center text-center px-6 pt-8 pb-6">
          <span class="phone-pulse w-16 h-16 flex items-center justify-center border border-green-500/40 bg-green-500/10 text-green-400 mb-5">
            <span class="iconify" data-icon="lucide:phone" data-width="26"></span>
          </span>
          <h3 id="phone-title" class="font-display text-2xl md:text-3xl font-medium tracking-tight mb-1">{{ $phone['display'] }}</h3>
          <p class="text-xs text-zinc-500">Xyron Sandigan · Philippines</p>
        </div>

        <!-- Actions -->
        <div class="grid grid-cols-3 gap-2 px-5">
          @foreach ($phoneActions as $action)
            <a href="{{ $action['href'] }}" @if($action['external']) target="_blank" rel="noopener noreferrer" @endif class="phone-action" style="--c: {{ $action['rgb'] }}">
              <span class="phone-action-icon iconify" data-icon="{{ $action['icon'] }}" data-width="22"></span>
              {{ $action['label'] }}
            </a>
          @endforeach
        </div>

        <!-- Copy -->
        <div class="p-5">
          <button type="button" data-phone-copy="{{ $phone['e164'] }}" class="w-full h-12 inline-flex items-center justify-center gap-2 border border-zinc-800 text-zinc-300 text-xs font-medium tracking-[0.1em] uppercase hover:text-white hover:border-zinc-600 transition-colors">
            <span class="iconify" data-icon="lucide:copy" data-width="14" data-phone-copy-icon></span>
            <span data-phone-copy-label>Copy number</span>
          </button>
        </div>
      </div>
    </div>
  </dialog>

  <!-- ==================== CONTACT FORM ==================== -->
  <dialog id="contact-modal" class="cv-modal" aria-labelledby="contact-title">
    <div class="cv-modal-bg w-full h-full flex items-center justify-center p-0 sm:p-6" data-contact-backdrop>
      <div class="cv-panel w-full h-full sm:h-auto sm:max-h-[94vh] max-w-xl flex flex-col border border-zinc-800 bg-[#09090b]/95 shadow-2xl">
        <!-- Toolbar -->
        <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-zinc-800">
          <div class="flex items-center gap-3 min-w-0">
            <span class="w-9 h-9 flex-shrink-0 flex items-center justify-center border border-zinc-800 text-zinc-300">
              <span class="iconify" data-icon="lucide:mail" data-width="16"></span>
            </span>
            <div class="min-w-0">
              <h3 id="contact-title" class="font-display text-base md:text-lg font-medium tracking-tight truncate">Send me a message</h3>
              <p class="text-[10px] tracking-[0.15em] uppercase text-zinc-500 truncate">Goes straight to my inbox</p>
            </div>
          </div>
          <button type="button" data-contact-close class="cv-icon-btn flex-shrink-0" title="Close" aria-label="Close">
            <span class="iconify" data-icon="lucide:x" data-width="18"></span>
          </button>
        </div>

        <div class="flex-1 overflow-y-auto">
          <!-- Form -->
          {{-- Static export (GitHub Pages) posts to Formspree, or falls back to mailto: when no endpoint is set. --}}
          @php($staticSite = config('portfolio.static'))
          <form id="contact-form" action="{{ $staticSite ? (config('portfolio.formspree') ?: 'mailto:xyron.sandigan15@gmail.com') : route('contact.send') }}" method="POST" novalidate class="p-5 sm:p-8 space-y-5">
            @unless ($staticSite)
              @csrf
              <input type="hidden" name="_started" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
            @endunless
            <div class="cf-hp" aria-hidden="true">
              <label for="cf-website">Website</label>
              <input type="text" id="cf-website" name="{{ $staticSite ? '_gotcha' : 'website' }}" tabindex="-1" autocomplete="off">
            </div>

            <div id="cf-alert" class="hidden items-start gap-3 p-4 border border-red-500/30 bg-red-500/5 text-sm text-red-300" role="alert">
              <span class="iconify flex-shrink-0 mt-0.5" data-icon="lucide:circle-alert" data-width="16"></span>
              <span id="cf-alert-text"></span>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
              <div class="cf-field" data-field="name">
                <label for="cf-name" class="cf-label">Name</label>
                <input id="cf-name" name="name" type="text" class="cf-input" placeholder="Xyron G. Sandigan" autocomplete="name" maxlength="100" required aria-describedby="cf-name-error">
                <p id="cf-name-error" class="cf-error"></p>
              </div>
              <div class="cf-field" data-field="email">
                <label for="cf-email" class="cf-label">Email Address</label>
                <input id="cf-email" name="email" type="email" class="cf-input" placeholder="yourMail@example.com" autocomplete="email" maxlength="150" required aria-describedby="cf-email-error">
                <p id="cf-email-error" class="cf-error"></p>
              </div>
            </div>

            <div class="cf-field" data-field="subject">
              <label for="cf-subject" class="cf-label">Subject</label>
              <input id="cf-subject" name="subject" type="text" class="cf-input" placeholder="Project inquiry, collaboration, or just hello" maxlength="150" required aria-describedby="cf-subject-error">
              <p id="cf-subject-error" class="cf-error"></p>
            </div>

            <div class="cf-field" data-field="message">
              <label for="cf-message" class="cf-label">
                Message
                <span id="cf-count" class="normal-case tracking-normal text-zinc-600">0 / 5000</span>
              </label>
              <textarea id="cf-message" name="message" rows="6" class="cf-input" placeholder="Tell me a bit about what you have in mind…" maxlength="5000" required aria-describedby="cf-message-error"></textarea>
              <p id="cf-message-error" class="cf-error"></p>
            </div>

            <button type="submit" id="cf-submit" class="cf-submit w-full inline-flex items-center justify-center gap-2.5 bg-white text-black text-xs font-medium tracking-[0.12em] uppercase px-8 py-4">
              <span id="cf-submit-icon" class="inline-flex"><span class="iconify" data-icon="lucide:send" data-width="14"></span></span>
              <span id="cf-submit-spinner" class="cf-spinner hidden"></span>
              <span id="cf-submit-label">Send Message</span>
            </button>
          </form>

          <!-- Success -->
          <div id="cf-success" class="hidden flex-col items-center text-center px-6 py-14 sm:px-10 sm:py-16" role="status" aria-live="polite">
            <div class="cf-pop w-16 h-16 mb-6 flex items-center justify-center rounded-full border border-white/20 bg-white/5">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline class="cf-check" points="5 12.5 10 17.5 19 7.5"></polyline>
              </svg>
            </div>
            <h4 class="font-display text-2xl md:text-3xl font-medium tracking-tight mb-3">Message sent</h4>
            <p class="text-zinc-400 font-light leading-relaxed max-w-sm mb-8">
              Thanks, <span id="cf-success-name" class="text-white"></span>. I'll get back to you at
              <span id="cf-success-email" class="text-white break-all"></span> as soon as I can.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
              <button type="button" id="cf-again" class="inline-flex items-center gap-2 border border-zinc-700 text-white text-xs font-medium tracking-[0.1em] uppercase px-6 py-3 hover:border-zinc-400 transition-colors">
                <span class="iconify" data-icon="lucide:rotate-ccw" data-width="14"></span>
                Send another
              </button>
              <button type="button" data-contact-close class="hero-btn-primary inline-flex items-center gap-2 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-6 py-3 hover:bg-zinc-200">
                Close
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </dialog>
@endsection

@push('scripts')
<script>
  const typedText = document.getElementById('typed-text');
  const cursor = document.getElementById('typed-cursor');
  const phrases = [
    'I am a 4th Year BSIT student.',
    'I build web applications.',
    'I design digital experiences.',
  ];
  let phraseIndex = 0, charIndex = 0, deleting = false;

  function type() {
    const current = phrases[phraseIndex];
    if (!deleting) {
      typedText.textContent = current.slice(0, ++charIndex);
      if (charIndex === current.length) {
        deleting = true;
        setTimeout(type, 2000);
        return;
      }
    } else {
      typedText.textContent = current.slice(0, --charIndex);
      if (charIndex === 0) {
        deleting = false;
        phraseIndex = (phraseIndex + 1) % phrases.length;
      }
    }
    setTimeout(type, deleting ? 40 : 70);
  }

  setTimeout(type, 1200);

  // Hero spotlight follows the cursor
  const hero = document.getElementById('home');
  const spotlight = document.getElementById('hero-spotlight');
  if (hero && spotlight && window.matchMedia('(pointer: fine)').matches) {
    hero.addEventListener('mousemove', (e) => {
      const rect = hero.getBoundingClientRect();
      spotlight.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
      spotlight.style.setProperty('--my', (e.clientY - rect.top) + 'px');
    });
  }

  // Skill cards glow follows the cursor
  // CV viewer
  const cvModal = document.getElementById('cv-modal');
  if (cvModal && typeof cvModal.showModal === 'function') {
    const openCv = () => {
      cvModal.showModal();
      document.documentElement.style.overflow = 'hidden';
      requestAnimationFrame(() => cvModal.classList.add('cv-show'));
    };
    const closeCv = () => {
      cvModal.classList.remove('cv-show');
      setTimeout(() => {
        cvModal.close();
        document.documentElement.style.overflow = '';
      }, 250);
    };
    document.querySelectorAll('[data-cv-open]').forEach((btn) => btn.addEventListener('click', openCv));
    cvModal.querySelectorAll('[data-cv-close]').forEach((btn) => btn.addEventListener('click', closeCv));
    cvModal.addEventListener('click', (e) => { if (e.target.hasAttribute('data-cv-backdrop')) closeCv(); });
    cvModal.addEventListener('cancel', (e) => { e.preventDefault(); closeCv(); });
  } else {
    // Old browsers without <dialog>: open the file directly
    document.querySelectorAll('[data-cv-open]').forEach((btn) =>
      btn.addEventListener('click', () => window.open('{{ asset($cvFile) }}', '_blank')));
  }

  // Location map (Google Maps Platform — Maps JavaScript API)
  const mapModal = document.getElementById('map-modal');
  const mapConfig = {
    key: @json(config('services.google_maps.key')),
    mapId: @json(config('services.google_maps.map_id')),
    place: @json($mapPlace),
  };
  if (mapModal && typeof mapModal.showModal === 'function') {
    const stage = document.getElementById('map-stage');
    const canvas = document.getElementById('map-canvas');
    const loading = document.getElementById('map-loading');
    let mapReady = false;

    // Keyless embed — used when no API key is set or the key is rejected
    const showEmbed = () => {
      if (stage.querySelector('iframe')) return;
      canvas.remove();
      const { lat, lng } = mapConfig.place;
      const frame = document.createElement('iframe');
      frame.src = `https://maps.google.com/maps?q=${lat},${lng}&z=15&output=embed`;
      frame.loading = 'lazy';
      frame.referrerPolicy = 'no-referrer-when-downgrade';
      frame.title = 'Map of ' + mapConfig.place.name;
      frame.addEventListener('load', () => loading.remove());
      stage.appendChild(frame);
    };

    const loadMapsApi = () => new Promise((resolve, reject) => {
      if (window.google?.maps?.importLibrary) return resolve();
      window.__portfolioMapInit = resolve;
      window.gm_authFailure = showEmbed; // invalid key / referrer not allowed
      const s = document.createElement('script');
      s.src = 'https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(mapConfig.key)
        + '&v=weekly&loading=async&callback=__portfolioMapInit';
      s.async = true;
      s.onerror = reject;
      document.head.appendChild(s);
    });

    const initMap = async () => {
      if (mapReady) return;
      mapReady = true;
      if (!mapConfig.key) return showEmbed();
      try {
        await loadMapsApi();
        const { Map, InfoWindow } = await google.maps.importLibrary('maps');
        const { AdvancedMarkerElement, PinElement } = await google.maps.importLibrary('marker');
        const { lat, lng, name, area } = mapConfig.place;
        const position = { lat, lng };

        const map = new Map(canvas, {
          center: position,
          zoom: 15,
          mapId: mapConfig.mapId,
          colorScheme: google.maps.ColorScheme?.DARK ?? 'DARK',
          mapTypeControl: false,
          streetViewControl: false,
          fullscreenControl: true,
          gestureHandling: 'greedy',
        });

        const pin = new PinElement({ background: '#ef4444', borderColor: '#7f1d1d', glyphColor: '#ffffff', scale: 1.2 });
        const marker = new AdvancedMarkerElement({ map, position, title: name, content: pin.element, gmpClickable: true });

        const info = new InfoWindow({
          content: `<div class="map-info"><strong>${name}</strong><span>${area}</span></div>`,
          headerDisabled: true,
        });
        info.open({ map, anchor: marker });
        marker.addListener('gmp-click', () => info.open({ map, anchor: marker }));

        google.maps.event.addListenerOnce(map, 'tilesloaded', () => loading.remove());
      } catch (err) {
        console.error('Google Maps failed to load:', err);
        showEmbed();
      }
    };

    const openMap = (e) => {
      e.preventDefault();
      mapModal.showModal();
      document.documentElement.style.overflow = 'hidden';
      requestAnimationFrame(() => mapModal.classList.add('cv-show'));
      initMap();
    };
    const closeMap = () => {
      mapModal.classList.remove('cv-show');
      setTimeout(() => {
        mapModal.close();
        document.documentElement.style.overflow = '';
      }, 250);
    };
    document.querySelectorAll('[data-map-open]').forEach((el) => el.addEventListener('click', openMap));
    mapModal.querySelectorAll('[data-map-close]').forEach((btn) => btn.addEventListener('click', closeMap));
    mapModal.addEventListener('click', (e) => { if (e.target.hasAttribute('data-map-backdrop')) closeMap(); });
    mapModal.addEventListener('cancel', (e) => { e.preventDefault(); closeMap(); });
  }
  // No <dialog> support: the Location link opens Google Maps in a new tab.

  // Contact form window
  const contactModal = document.getElementById('contact-modal');
  if (contactModal && typeof contactModal.showModal === 'function') {
    const form = document.getElementById('contact-form');
    const success = document.getElementById('cf-success');
    const alertBox = document.getElementById('cf-alert');
    const alertText = document.getElementById('cf-alert-text');
    const submitBtn = document.getElementById('cf-submit');
    const submitIcon = document.getElementById('cf-submit-icon');
    const submitSpinner = document.getElementById('cf-submit-spinner');
    const submitLabel = document.getElementById('cf-submit-label');
    const counter = document.getElementById('cf-count');
    const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const rules = {
      name: (v) => !v ? 'Please enter your name.' : v.length < 2 ? 'Your name looks too short.' : '',
      email: (v) => !v ? 'Please enter your email address.' : !EMAIL_RE.test(v) ? 'Please enter a valid email address.' : '',
      subject: (v) => !v ? 'Please add a subject.' : v.length < 3 ? 'The subject is too short.' : '',
      message: (v) => !v ? 'Please write a message.'
        : v.length < 10 ? 'Your message should be at least 10 characters.'
        : v.length > 5000 ? 'Your message can be up to 5000 characters.' : '',
    };
    let attempted = false;
    let sending = false;

    const input = (name) => form.elements[name];
    const setError = (name, msg) => {
      const field = form.querySelector(`[data-field="${name}"]`);
      field.classList.toggle('has-error', !!msg);
      field.querySelector('.cf-error').textContent = msg || '';
      input(name).setAttribute('aria-invalid', msg ? 'true' : 'false');
    };
    const validateField = (name) => {
      const msg = rules[name](input(name).value.trim());
      setError(name, msg);
      return !msg;
    };
    const validateAll = () => Object.keys(rules).filter((name) => !validateField(name));
    const showAlert = (msg) => {
      alertText.textContent = msg;
      alertBox.classList.remove('hidden');
      alertBox.classList.add('flex');
    };
    const hideAlert = () => {
      alertBox.classList.add('hidden');
      alertBox.classList.remove('flex');
    };
    const setSending = (on) => {
      sending = on;
      submitBtn.disabled = on;
      submitIcon.classList.toggle('hidden', on);
      submitSpinner.classList.toggle('hidden', !on);
      submitLabel.textContent = on ? 'Sending…' : 'Send Message';
    };
    const updateCount = () => { counter.textContent = `${input('message').value.length} / 5000`; };
    const shake = () => {
      submitBtn.classList.remove('cf-shake');
      void submitBtn.offsetWidth;
      submitBtn.classList.add('cf-shake');
    };
    const showForm = () => {
      form.reset();
      attempted = false;
      Object.keys(rules).forEach((name) => setError(name, ''));
      hideAlert();
      updateCount();
      success.classList.add('hidden');
      success.classList.remove('flex');
      form.classList.remove('hidden');
    };
    const showSuccess = () => {
      document.getElementById('cf-success-name').textContent = input('name').value.trim().split(/\s+/)[0];
      document.getElementById('cf-success-email').textContent = input('email').value.trim();
      form.classList.add('hidden');
      success.classList.remove('hidden');
      success.classList.add('flex');
      // Restart the check-mark animation.
      success.querySelectorAll('.cf-pop, .cf-check').forEach((n) => { n.style.animation = 'none'; void n.offsetWidth; n.style.animation = ''; });
    };

    Object.keys(rules).forEach((name) => {
      input(name).addEventListener('input', () => {
        if (name === 'message') updateCount();
        if (attempted) validateField(name);
      });
      input(name).addEventListener('blur', () => { if (attempted) validateField(name); });
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (sending) return;
      attempted = true;
      hideAlert();

      const invalid = validateAll();
      if (invalid.length) {
        input(invalid[0]).focus();
        shake();
        return;
      }

      const action = form.getAttribute('action');
      if (action.startsWith('mailto:')) {
        const body = `${input('message').value.trim()}\n\n— ${input('name').value.trim()} <${input('email').value.trim()}>`;
        window.location.href = `${action}?subject=${encodeURIComponent(input('subject').value.trim())}&body=${encodeURIComponent(body)}`;
        showSuccess();
        return;
      }

      setSending(true);
      try {
        const headers = { 'Accept': 'application/json' };
        const csrf = document.querySelector('meta[name="csrf-token"]');
        if (csrf) headers['X-CSRF-TOKEN'] = csrf.content;
        const res = await fetch(action, {
          method: 'POST',
          headers,
          body: new FormData(form),
        });
        const data = await res.json().catch(() => ({}));

        if (res.ok && data.ok) {
          showSuccess();
        } else if (res.status === 422 && data.errors) {
          const names = Object.keys(data.errors).filter((n) => rules[n]);
          names.forEach((n) => setError(n, data.errors[n][0]));
          if (names.length) input(names[0]).focus();
          showAlert('Please check the highlighted fields and try again.');
          shake();
        } else if (res.status === 419) {
          showAlert('Your session has expired. Refresh the page and try again — your message was not sent.');
        } else {
          showAlert(data.message || "Sorry, your message couldn't be sent right now. Please try again.");
          shake();
        }
      } catch (err) {
        showAlert("Couldn't reach the server. Check your internet connection and try again.");
        shake();
      } finally {
        setSending(false);
      }
    });

    document.getElementById('cf-again').addEventListener('click', () => {
      showForm();
      input('name').focus();
    });

    const openContact = (e) => {
      e.preventDefault();
      if (!success.classList.contains('hidden')) showForm();
      contactModal.showModal();
      document.documentElement.style.overflow = 'hidden';
      requestAnimationFrame(() => contactModal.classList.add('cv-show'));
      setTimeout(() => input('name').focus(), 80);
    };
    const closeContact = () => {
      contactModal.classList.remove('cv-show');
      setTimeout(() => {
        contactModal.close();
        document.documentElement.style.overflow = '';
      }, 250);
    };
    document.querySelectorAll('[data-contact-open]').forEach((el) => el.addEventListener('click', openContact));
    contactModal.querySelectorAll('[data-contact-close]').forEach((btn) => btn.addEventListener('click', closeContact));
    contactModal.addEventListener('click', (e) => { if (e.target.hasAttribute('data-contact-backdrop')) closeContact(); });
    contactModal.addEventListener('cancel', (e) => { e.preventDefault(); closeContact(); });
  }
  // No <dialog> support: the Email card falls back to its mailto: link.

  // Phone sheet — Call / Text / WhatsApp / Copy
  const phoneModal = document.getElementById('phone-modal');
  if (phoneModal && typeof phoneModal.showModal === 'function') {
    const openPhone = (e) => {
      e.preventDefault();
      phoneModal.showModal();
      document.documentElement.style.overflow = 'hidden';
      requestAnimationFrame(() => phoneModal.classList.add('cv-show'));
    };
    const closePhone = () => {
      phoneModal.classList.remove('cv-show');
      setTimeout(() => {
        phoneModal.close();
        document.documentElement.style.overflow = '';
      }, 250);
    };
    document.querySelectorAll('[data-phone-open]').forEach((el) => el.addEventListener('click', openPhone));
    phoneModal.querySelectorAll('[data-phone-close]').forEach((btn) => btn.addEventListener('click', closePhone));
    phoneModal.addEventListener('click', (e) => { if (e.target.hasAttribute('data-phone-backdrop')) closePhone(); });
    phoneModal.addEventListener('cancel', (e) => { e.preventDefault(); closePhone(); });

    const copyBtn = phoneModal.querySelector('[data-phone-copy]');
    const copyLabel = copyBtn.querySelector('[data-phone-copy-label]');
    let copyTimer;
    copyBtn.addEventListener('click', async () => {
      const number = copyBtn.dataset.phoneCopy;
      try {
        await navigator.clipboard.writeText(number);
      } catch {
        // Fallback for non-secure contexts (plain http)
        const tmp = document.createElement('textarea');
        tmp.value = number;
        tmp.style.position = 'fixed';
        tmp.style.opacity = '0';
        phoneModal.appendChild(tmp);
        tmp.select();
        document.execCommand('copy');
        tmp.remove();
      }
      copyLabel.textContent = 'Copied!';
      copyBtn.classList.add('text-green-400', 'border-green-500/50');
      clearTimeout(copyTimer);
      copyTimer = setTimeout(() => {
        copyLabel.textContent = 'Copy number';
        copyBtn.classList.remove('text-green-400', 'border-green-500/50');
      }, 1800);
    });
  }
  // No <dialog> support: the Phone link falls back to tel:.

  document.querySelectorAll('.skill-card, .contact-card').forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--x', (e.clientX - rect.left) + 'px');
      card.style.setProperty('--y', (e.clientY - rect.top) + 'px');
    });
  });
</script>
@endpush
