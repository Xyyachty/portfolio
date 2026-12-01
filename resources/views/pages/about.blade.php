@extends('layouts.app')

@section('content')
  <!-- ==================== ABOUT ==================== -->
  <section id="about" class="relative py-24 md:py-32 pt-40 md:pt-48">
    <div class="max-w-screen-xl mx-auto px-6">
      <div class="fade-up mb-4">
        <span class="text-[10px] font-normal tracking-[0.05em] uppercase text-zinc-600">01 — About</span>
      </div>

      <div class="grid md:grid-cols-12 gap-12 md:gap-12">
        <!-- Left Column -->
        <div class="md:col-span-6">
          <h2 class="fade-up font-display text-4xl md:text-6xl font-medium leading-none tracking-tighter mb-8">
            About Me  
          </h2>
          <div class="fade-up relative overflow-hidden aspect-[3/4] bg-zinc-900">
            <img src="{{ asset('Profile2.jpg') . '?v=' . filemtime(public_path('Profile2.jpg')) }}" alt="Xyxy" class="w-full h-full object-cover grayscale opacity-80 hover:scale-105 transition-transform duration-700 ease-out">
            <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(0,0,0,0.6), transparent)"></div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="md:col-span-6 flex flex-col justify-center">
          <p class="fade-up text-lg md:text-xl font-light leading-relaxed text-zinc-300 mb-6 text-justify">
            I'm Xyron Sandigan, a 4th-year Information Technology student who is passionate about Web Development. As I continue my journey in the IT field, I am constantly learning and improving my skills through academic projects, hands-on practice, and personal exploration. This portfolio showcases the school projects I have completed, along with my achievements and certificates, which reflect my dedication to continuous learning and growth.
          </p>
          <p class="fade-up text-lg md:text-xl font-light leading-relaxed text-zinc-400 mb-6 text-justify">
            Throughout my studies, I have gained experience in developing web applications and working with different technologies used in software development. While I am still learning and growing as a future IT professional, I enjoy creating functional, user-friendly, and well-designed applications. Every project I work on helps me improve my problem-solving, programming, and teamwork skills.
          </p>
          <p class="fade-up text-lg md:text-xl font-light leading-relaxed text-zinc-400 mb-10 text-justify">
            Aside from programming, I also enjoy video editing, where I can express my creativity and pay attention to visual details. Whether I'm building software or creating digital content, I always strive to do my best, learn from every experience, and continuously improve my skills. I am excited to keep growing, take on new challenges, and build projects that make a positive impact.
          </p>

          <!-- Skills -->
          <div class="fade-up space-y-6 mb-12">
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-normal text-zinc-300">Frontend Development</span>
                <span class="text-xs text-zinc-600">95%</span>
              </div>
              <div class="h-px bg-zinc-800 w-full">
                <div class="skill-bar h-full bg-white" style="--target-width: 95%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-normal text-zinc-300">UI/UX Design</span>
                <span class="text-xs text-zinc-600">88%</span>
              </div>
              <div class="h-px bg-zinc-800 w-full">
                <div class="skill-bar h-full bg-white" style="--target-width: 88%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-normal text-zinc-300">Backend & APIs</span>
                <span class="text-xs text-zinc-600">82%</span>
              </div>
              <div class="h-px bg-zinc-800 w-full">
                <div class="skill-bar h-full bg-white" style="--target-width: 82%"></div>
              </div>
            </div>
            <div>
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-normal text-zinc-300">Motion & Animation</span>
                <span class="text-xs text-zinc-600">78%</span>
              </div>
              <div class="h-px bg-zinc-800 w-full">
                <div class="skill-bar h-full bg-white" style="--target-width: 78%"></div>
              </div>
            </div>
          </div>

          <!-- Tech Stack -->
          <div class="fade-up">
            <span class="text-[10px] font-normal tracking-[0.05em] uppercase text-zinc-600 mb-4 block">Tech Stack</span>
            <div class="flex flex-wrap gap-3">
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="vscode-icons:file-type-html" data-width="20"></span>HTML
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="vscode-icons:file-type-css" data-width="20"></span>CSS
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="vscode-icons:file-type-js" data-width="20"></span>JavaScript
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="vscode-icons:file-type-python" data-width="20"></span>Python
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="vscode-icons:file-type-java" data-width="20"></span>Java
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="vscode-icons:file-type-tailwind" data-width="20"></span>Tailwind CSS
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="vscode-icons:file-type-php3" data-width="20"></span>PHP
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="logos:mysql" data-width="20"></span>MySQL
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="logos:laravel" data-width="20"></span>Laravel
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="logos:codeigniter" data-width="20"></span>CodeIgniter
              </span>
              <span class="flex items-center gap-2 px-4 py-2 border border-zinc-800 text-sm text-zinc-400 hover:border-zinc-600 hover:text-white transition-colors duration-150 cursor-default">
                <span class="iconify" data-icon="logos:adobe-photoshop" data-width="20"></span>Photoshoppppp
              </span>
            </div>
          </div>
        </div>
      </div>


