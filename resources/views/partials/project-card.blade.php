{{--
  Project card.
  Expects: $key (string), $p (array) with keys:
    number, type, title, description, image | (video + poster), tech[], team[] (normalized),
    action ('modal' | 'poster' | null), cta, game (bool)
--}}
@php
  $action = $p['action'] ?? null;
  $clickable = in_array($action, ['modal', 'poster'], true);
  $team = $p['team'] ?? [];
  $tech = $p['tech'] ?? [];
  $names = array_column($team, 'name');
  $nameText = count($names) > 1
    ? implode(', ', array_slice($names, 0, -1)) . ' & ' . end($names)
    : ($names[0] ?? '');
@endphp
<article class="fade-up h-full">
  <div class="project-tile group"
    @if ($action === 'modal') data-project-open="{{ $key }}" @endif
    @if ($action === 'poster') data-poster-open="{{ asset($p['image']) }}" data-poster-alt="{{ $p['title'] }}" @endif
    @if ($clickable) role="button" tabindex="0" aria-label="{{ $p['title'] }}" @endif>

    <!-- Media -->
    <div class="relative overflow-hidden aspect-video bg-zinc-900">
      @if (!empty($p['video']))
        <video class="w-full h-full object-cover bg-black" controls preload="metadata" poster="{{ asset($p['poster']) }}">
          <source src="{{ asset($p['video']) }}" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      @else
        @if (($p['fit'] ?? 'cover') === 'contain')
          {{-- Tall images (phone mockups) are shown whole on a soft backdrop instead of cropped. --}}
          <div class="absolute inset-0" style="background: radial-gradient(circle at 50% 60%, rgba(255,255,255,0.08), transparent 65%)"></div>
          <img src="{{ asset($p['image']) }}" alt="{{ $p['title'] }}" loading="lazy" class="project-img relative w-full h-full object-contain p-4">
        @else
          <img src="{{ asset($p['image']) }}" alt="{{ $p['title'] }}" loading="lazy" class="project-img w-full h-full object-cover">
        @endif
        @if (!empty($p['inset']))
          {{-- Second view (e.g. mobile mockup) layered over the main screenshot. --}}
          <img src="{{ asset($p['inset']) }}" alt="{{ $p['title'] }} mobile view" loading="lazy" class="project-inset absolute bottom-0 right-3 sm:right-6 h-[88%] w-auto object-contain pointer-events-none">
        @endif
        <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(3,3,3,0.65), transparent 55%)"></div>

        @if ($clickable)
          <div class="project-cta absolute inset-0 flex items-center justify-center pointer-events-none">
            <span class="inline-flex items-center gap-2 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-5 py-3">
              <span class="iconify" data-icon="{{ $action === 'poster' ? 'lucide:maximize-2' : 'lucide:arrow-up-right' }}" data-width="14"></span>
              {{ $p['cta'] ?? ($action === 'poster' ? 'View Poster' : 'View Project') }}
            </span>
          </div>
        @endif
      @endif

      <div class="absolute top-4 left-4 pointer-events-none">
        <span class="project-badge">{{ $p['number'] }}</span>
      </div>
      @if (!empty($p['link']) && empty($p['award']))
        <div class="absolute top-4 right-4 pointer-events-none">
          <span class="project-badge">
            <span class="relative flex h-1.5 w-1.5">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-70"></span>
              <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-green-400"></span>
            </span>
            Live
          </span>
        </div>
      @endif
      @if (!empty($p['award']))
        <div class="absolute top-4 right-4 pointer-events-none">
          <span class="project-badge project-badge-award">
            <span class="iconify" data-icon="lucide:award" data-width="12"></span>
            Award
          </span>
        </div>
      @endif
    </div>

    <!-- Body -->
    <div class="flex flex-col flex-1 p-6 md:p-7">
      <span class="text-[10px] tracking-[0.15em] uppercase text-zinc-500 mb-2">{{ $p['type'] }}</span>
      <div class="flex items-start justify-between gap-4 mb-2">
        <h3 class="font-display text-xl md:text-2xl font-medium tracking-tight">{{ $p['title'] }}</h3>
        @if ($clickable)
          <span class="project-arrow flex-shrink-0 w-9 h-9 flex items-center justify-center">
            <span class="iconify" data-icon="lucide:arrow-up-right" data-width="16"></span>
          </span>
        @endif
      </div>
      <p class="text-sm md:text-[15px] text-zinc-400 font-light leading-relaxed">{{ $p['description'] }}</p>

      @if (count($tech))
        <div class="flex flex-wrap gap-2 mt-5">
          @foreach ($tech as $t)
            <span class="tech-chip">{{ $t }}</span>
          @endforeach
        </div>
      @endif

      @if (!empty($p['link']))
        <div class="mt-6">
          <a href="{{ $p['link'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 border border-zinc-700 text-white text-xs font-medium tracking-[0.1em] uppercase px-5 py-3 hover:border-white hover:bg-white hover:text-black transition-colors">
            Visit Live Site
            <span class="iconify" data-icon="lucide:arrow-up-right" data-width="14"></span>
          </a>
        </div>
      @endif

      @if (!empty($p['game']))
        <div class="mt-6 flex flex-wrap gap-3 items-center">
          @if (config('portfolio.static'))
          <a href="{{ asset('jumpy-game.html') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-6 py-3 hover:bg-zinc-200 transition-colors">
            Play Game
            <span class="iconify" data-icon="lucide:play" data-width="14"></span>
          </a>
          @else
          <button type="button" onclick="launchGame()" id="playBtn" class="inline-flex items-center gap-2 bg-white text-black text-xs font-medium tracking-[0.1em] uppercase px-6 py-3 hover:bg-zinc-200 transition-colors">
            <span id="playBtnText">Play Game</span>
            <span id="playBtnIcon" class="iconify" data-icon="lucide:play" data-width="14"></span>
          </button>
          @endif
          <a href="{{ asset('jumpy-game-main/JumpyGame.py') }}" download class="inline-flex items-center gap-2 border border-zinc-700 text-white text-xs font-medium tracking-[0.1em] uppercase px-6 py-3 hover:border-zinc-500 transition-colors">
            Download .py
            <span class="iconify" data-icon="lucide:download" data-width="14"></span>
          </a>
        </div>
        <p id="gameStatus" class="text-[10px] text-zinc-500 mt-2">{{ config('portfolio.static') ? 'Plays in your browser. The .py version needs Python & Pygame.' : 'Click to launch the game. Requires Python & Pygame installed.' }}</p>
      @endif

      @if (count($team))
        <div class="mt-auto pt-6">
          <div class="flex items-center gap-3 pt-5 border-t border-zinc-800/80">
            <div class="flex -space-x-2 flex-shrink-0">
              @foreach (array_slice($team, 0, 4) as $m)
                <span class="team-avatar" style="--h: {{ $m['hue'] }}" title="{{ $m['name'] }}">{{ $m['initials'] }}</span>
              @endforeach
              @if (count($team) > 4)
                <span class="team-avatar team-avatar-more">+{{ count($team) - 4 }}</span>
              @endif
            </div>
            <div class="min-w-0">
              <span class="block text-[10px] tracking-[0.15em] uppercase text-zinc-500">With my team</span>
              <span class="block text-sm text-zinc-300 truncate" title="{{ $nameText }}">{{ $nameText }}</span>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</article>
