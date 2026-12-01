{{-- Shared styles for tabbed card galleries (projects + certificates pages). --}}
<style>
  /* Tabs */
  .year-tab { color: #a1a1aa; transition: color 200ms ease, background-color 200ms ease; white-space: nowrap; }
  .year-tab:not(.is-active):hover { color: #fff; background-color: rgba(39,39,42,0.6); }
  .year-tab.is-active { color: #000; background-color: #fff; }
  .cat-tab {
    border: 1px solid rgba(39,39,42,0.9); color: #a1a1aa; white-space: nowrap;
    transition: color 200ms ease, border-color 200ms ease, background-color 200ms ease;
  }
  .cat-tab:not(.is-active):hover { color: #fff; border-color: #52525b; }
  .cat-tab.is-active { color: #fff; border-color: #fff; background-color: rgba(255,255,255,0.06); }
  .tab-count {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 1.25rem; height: 1.25rem; padding: 0 0.3rem;
    font-size: 10px; border: 1px solid currentColor; opacity: 0.6;
  }
  .panel-in { animation: panel-in 500ms cubic-bezier(0.16, 1, 0.3, 1) both; }
  @keyframes panel-in { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }

  /* Cards */
  .project-tile {
    position: relative;
    display: flex; flex-direction: column; height: 100%;
    overflow: hidden;
    border: 1px solid rgba(39,39,42,0.9);
    background: rgba(24,24,27,0.35);
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
    transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1), border-color 300ms ease,
                background-color 300ms ease, box-shadow 400ms ease;
  }
  .project-tile[role="button"] { cursor: pointer; }
  .project-tile:hover {
    transform: translateY(-6px);
    border-color: rgba(161,161,170,0.45);
    background-color: rgba(24,24,27,0.6);
    box-shadow: 0 30px 60px -30px rgba(0,0,0,0.9), 0 0 50px -20px rgba(255,255,255,0.08);
  }
  .project-tile:focus-visible { outline: 2px solid #fff; outline-offset: 3px; }
  .project-img { transition: transform 900ms cubic-bezier(0.16, 1, 0.3, 1); }
  .project-tile:hover .project-img { transform: scale(1.06); }
  .project-inset {
    filter: drop-shadow(0 18px 30px rgba(0,0,0,0.6));
    transform: translateY(6%);
    transition: transform 700ms cubic-bezier(0.16, 1, 0.3, 1);
  }
  .project-tile:hover .project-inset { transform: translateY(0) rotate(-2deg); }
  .project-cta { opacity: 0; background: rgba(3,3,3,0.35); transition: opacity 300ms ease; }
  .project-cta > span { transform: translateY(10px); transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1); }
  .project-tile:hover .project-cta { opacity: 1; }
  .project-tile:hover .project-cta > span { transform: none; }
  .project-badge {
    display: inline-flex; align-items: center; gap: 0.35rem;
    padding: 0.3rem 0.6rem;
    font-size: 10px; letter-spacing: 0.12em; text-transform: uppercase;
    color: #e4e4e7;
    background: rgba(3,3,3,0.55);
    border: 1px solid rgba(255,255,255,0.12);
    -webkit-backdrop-filter: blur(8px);
    backdrop-filter: blur(8px);
  }
  .project-badge-award { color: #fbbf24; border-color: rgba(251,191,36,0.4); }
  .project-arrow {
    border: 1px solid rgba(39,39,42,0.9); color: #71717a;
    transition: transform 400ms cubic-bezier(0.16, 1, 0.3, 1), color 300ms ease, background-color 300ms ease, border-color 300ms ease;
  }
  .project-tile:hover .project-arrow { transform: rotate(45deg); color: #030303; background-color: #fff; border-color: #fff; }
  .tech-chip {
    padding: 0.3rem 0.65rem;
    font-size: 10px; letter-spacing: 0.1em; text-transform: uppercase;
    color: #a1a1aa;
    border: 1px solid rgba(63,63,70,0.7);
    background: rgba(9,9,11,0.5);
  }

  /* Windows */
  .pm-backdrop { opacity: 0; transition: opacity 250ms ease; }
  .pm-panel { opacity: 0; transform: translateY(24px) scale(0.98); transition: opacity 300ms cubic-bezier(0.16, 1, 0.3, 1), transform 400ms cubic-bezier(0.16, 1, 0.3, 1); }
  .is-open .pm-backdrop { opacity: 1; }
  .is-open .pm-panel { opacity: 1; transform: none; }
  .pm-close {
    width: 2.5rem; height: 2.5rem;
    display: inline-flex; align-items: center; justify-content: center;
    color: #d4d4d8;
    background: rgba(3,3,3,0.6);
    border: 1px solid rgba(255,255,255,0.15);
    -webkit-backdrop-filter: blur(8px);
    backdrop-filter: blur(8px);
    transition: color 200ms ease, background-color 200ms ease;
  }
  .pm-close:hover { color: #000; background: #fff; }
  .pm-thumb { border: 1px solid rgba(39,39,42,0.9); opacity: 0.55; transition: opacity 200ms ease, border-color 200ms ease; }
  .pm-thumb:hover { opacity: 0.9; }
  .pm-thumb.is-active { opacity: 1; border-color: #fff; }

  @media (prefers-reduced-motion: reduce) {
    .panel-in { animation: none; }
  }
</style>
