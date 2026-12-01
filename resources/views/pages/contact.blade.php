@extends('layouts.app')

@section('content')
  <!-- ==================== CONTACT ==================== -->
  <section id="contact" class="relative py-24 md:py-32 pt-40 md:pt-48">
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
            <a href="mailto:xyron.sandigan15@gmail.com" class="contact-item fade-up flex items-center justify-between py-6 border-b border-zinc-800/50 group">
              <div class="flex items-center gap-5">
                <div class="w-12 h-12 flex items-center justify-center border border-zinc-800 group-hover:border-zinc-600 transition-colors duration-150">
                  <span class="iconify text-zinc-400 group-hover:text-white transition-colors duration-150" data-icon="lucide:mail" data-width="20"></span>
                </div>
                <div>
                  <span class="block text-[10px] tracking-[0.05em] uppercase text-zinc-600 mb-1">Email</span>
                  <span class="block text-sm text-zinc-300 group-hover:text-white transition-colors duration-150">xyron.sandigan15@gmail.com</span>
                </div>
              </div>
              <span class="iconify text-zinc-700 group-hover:text-white group-hover:translate-x-1 transition-all duration-300" data-icon="lucide:arrow-right" data-width="18"></span>
            </a>

            <!-- Phone -->
            <a href="tel:+1234567890" class="contact-item fade-up flex items-center justify-between py-6 border-b border-zinc-800/50 group">
              <div class="flex items-center gap-5">
                <div class="w-12 h-12 flex items-center justify-center border border-zinc-800 group-hover:border-zinc-600 transition-colors duration-150">
                  <span class="iconify text-zinc-400 group-hover:text-white transition-colors duration-150" data-icon="lucide:phone" data-width="20"></span>
                </div>
                <div>
                  <span class="block text-[10px] tracking-[0.05em] uppercase text-zinc-600 mb-1">Phone</span>
                  <span class="block text-sm text-zinc-300 group-hover:text-white transition-colors duration-150">09391243219</span>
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
                  <span class="block text-sm text-zinc-300 group-hover:text-white transition-colors duration-150">Secret </span>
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
@endsection
