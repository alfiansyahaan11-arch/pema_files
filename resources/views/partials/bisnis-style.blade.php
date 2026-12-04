{{-- Gaya bersama halaman Bisnis (daftar bidang, daftar per bidang, detail). Warna aksen lewat variabel --c / --cs --}}
@once
@push('styles')
<style>
    .bs-wrap { background: #f6f8fb; padding: 3rem 0 5rem; }
    @media (min-width: 1024px) { .bs-wrap { padding: 3.5rem 0 6rem; } }

    /* Header */
    /* Latar header biru polos seperti halaman lain (tanpa ikon & cahaya) */
    .bs-hero { position: relative; overflow: hidden; padding: 8rem 0 3.5rem; background: #042c57; }
    @media (min-width: 1024px) { .bs-hero { padding: 9rem 0 4.5rem; } }
    .bs-hero__glow, .bs-hero__icon, .bs-hero__grid { display: none !important; }
    .bs-hero__grid { position: absolute; inset: 0; opacity: .03; background-image: linear-gradient(rgba(255,255,255,.6) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.6) 1px, transparent 1px); background-size: 60px 60px; }
    .bs-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem; margin-bottom: 1.5rem; font-size: .82rem; color: rgba(255,255,255,.55); }
    .bs-crumb a { display: inline-flex; align-items: center; gap: .35rem; color: rgba(255,255,255,.75); transition: color .15s; }
    .bs-crumb a:hover { color: #e8bf4a; }
    .bs-crumb i { display: flex; font-size: 12px; }
    .bs-crumb__now { color: rgba(255,255,255,.5); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 100%; }
    .bs-chip { display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .85rem; border-radius: 9999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); color: #e8bf4a; font-size: .8rem; font-weight: 600; -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .bs-chip i { display: flex; font-size: 13px; }
    .bs-title { font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 700; line-height: 1.2; color: #fff; margin-top: 1rem; }
    .bs-title span { background: linear-gradient(90deg, #e8bf4a, #f6d97a); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .bs-lead { font-size: 1.05rem; line-height: 1.7; color: rgba(255,255,255,.78); margin-top: 1rem; max-width: 42rem; }
    .bs-hero__icon { position: absolute; right: 2rem; bottom: -1.5rem; font-size: 13rem; color: rgba(255,255,255,.05); line-height: 1; pointer-events: none; }
    .bs-hero__icon i { display: flex; }
    @media (max-width: 1023px) { .bs-hero__icon { display: none; } }
    .bs-tags { display: flex; flex-wrap: wrap; gap: .45rem; margin-top: 1.25rem; }
    .bs-tag { padding: .3rem .75rem; border-radius: 9999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15); color: rgba(255,255,255,.85); font-size: .75rem; font-weight: 600; }

    /* Tab bidang */
    .bs-tabs { display: flex; flex-wrap: wrap; gap: .5rem; }
    .bs-tab { display: inline-flex; align-items: center; gap: .5rem; padding: .6rem 1rem; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; color: #475569; font-size: .85rem; font-weight: 600; transition: border-color .2s, color .2s, background-color .2s, box-shadow .2s; }
    .bs-tab i { display: flex; font-size: 14px; color: var(--c); }
    .bs-tab:hover { border-color: var(--c); color: var(--c); }
    .bs-tab.is-active { background: var(--c); border-color: var(--c); color: #fff; box-shadow: 0 10px 22px -12px var(--c); }
    .bs-tab.is-active i { color: #fff; }

    /* Toolbar cari */
    .bs-toolbar { display: flex; flex-wrap: wrap; gap: .65rem; align-items: center; margin-top: 1.25rem; padding: .75rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .bs-search { position: relative; flex: 1; min-width: 220px; }
    .bs-search i, .bs-select i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; display: flex; pointer-events: none; }
    .bs-search input, .bs-select select { width: 100%; height: 46px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .875rem; color: #0f172a; outline: none; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .bs-search input { padding: 0 14px 0 40px; }
    .bs-select { position: relative; }
    .bs-select select { padding: 0 34px 0 38px; min-width: 160px; cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 14px; }
    .bs-search input:focus, .bs-select select:focus { background-color: #fff; border-color: var(--c, #0A6AC9); box-shadow: 0 0 0 3px color-mix(in srgb, var(--c, #0A6AC9) 15%, transparent); }
    .bs-btn { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; height: 46px; padding: 0 1.25rem; border-radius: 12px; background: var(--c, #0A6AC9); color: #fff; font-size: .875rem; font-weight: 600; transition: filter .15s, box-shadow .15s; }
    .bs-btn:hover { filter: brightness(1.08); box-shadow: 0 10px 20px -10px var(--c, #0A6AC9); }
    .bs-btn i, .bs-reset i { display: flex; }
    .bs-reset { display: inline-flex; align-items: center; gap: .3rem; height: 46px; padding: 0 1rem; border-radius: 12px; border: 1px solid #e2e8f0; background: #fff; color: #475569; font-size: .85rem; font-weight: 600; }
    .bs-reset:hover { background: #f8fafc; }
    @media (max-width: 640px) { .bs-select { flex: 1; } .bs-select select { min-width: 0; } .bs-btn { flex: 1; } }
    .bs-info { margin: 1.75rem 0 1.25rem; font-size: .875rem; color: #64748b; }
    .bs-info b { color: #0f172a; }

    /* Kartu unit usaha */
    .bs-grid { display: grid; gap: 1.75rem; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
    .bs-card { position: relative; display: flex; flex-direction: column; padding: .6rem; background: #fff; border: 1px solid #eef0f3; border-radius: 1.5rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .45s cubic-bezier(.25,1,.5,1), box-shadow .45s cubic-bezier(.25,1,.5,1), border-color .3s; animation: bs-muncul .7s cubic-bezier(.25,1,.5,1) both; animation-delay: calc(var(--i, 0) * 70ms); will-change: transform; }
    .bs-card:hover { transform: translateY(-8px); border-color: color-mix(in srgb, var(--c) 25%, #eef0f3); box-shadow: 0 34px 60px -34px color-mix(in srgb, var(--c) 60%, transparent); }
    @keyframes bs-muncul { from { opacity: 0; translate: 0 18px; } to { opacity: 1; translate: 0 0; } }
    .bs-card__media { position: relative; overflow: hidden; aspect-ratio: 16 / 10; border-radius: 1.05rem; background: var(--cs); isolation: isolate; }
    .bs-card__media::after { content: ''; position: absolute; inset: 0; z-index: 1; background: linear-gradient(180deg, rgba(4,44,87,.35) 0%, transparent 40%); pointer-events: none; }
    .bs-card__media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(.25,1,.5,1); }
    .bs-card:hover .bs-card__media img { transform: scale(1.07); }
    .bs-card__noimg { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: var(--c); font-size: 2.5rem; }
    .bs-card__noimg i { display: flex; }
    .bs-glass { position: absolute; z-index: 2; top: .7rem; left: .7rem; display: inline-flex; align-items: center; gap: .35rem; padding: .32rem .7rem; border-radius: 9999px; font-size: .7rem; font-weight: 600; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.3); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .bs-glass i { display: flex; font-size: 11px; }
    .bs-card__body { position: relative; flex: 1; display: flex; flex-direction: column; padding: 1.15rem .85rem .7rem; }
    .bs-card__body::before { content: ''; position: absolute; top: 0; left: .85rem; width: 32px; height: 3px; border-radius: 9999px; background: var(--c); transition: width .45s cubic-bezier(.25,1,.5,1); }
    .bs-card:hover .bs-card__body::before { width: 72px; }
    .bs-card__title { font-size: 1.08rem; font-weight: 700; line-height: 1.4; color: #0f172a; margin-top: .5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .25s; }
    .bs-card:hover .bs-card__title { color: var(--c); }
    .bs-card__text { font-size: .86rem; line-height: 1.65; color: #64748b; margin-top: .5rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .bs-card__tags { display: flex; flex-wrap: wrap; gap: .35rem; margin-top: .85rem; }
    .bs-card__tag { padding: .2rem .55rem; border-radius: 8px; background: var(--cs); color: var(--c); font-size: .7rem; font-weight: 600; }
    .bs-card__foot { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: auto; padding-top: 1rem; border-top: 1px dashed #e8edf3; }
    .bs-card__body > :not(.bs-card__foot):last-of-type { margin-bottom: 1.1rem; }
    .bs-card__read { font-size: .84rem; font-weight: 600; color: #0f172a; transition: color .25s; }
    .bs-card:hover .bs-card__read { color: var(--c); }
    .bs-card__arrow { width: 38px; height: 38px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; background: var(--cs); color: var(--c); transition: background-color .3s, color .3s, transform .45s cubic-bezier(.25,1,.5,1); }
    .bs-card__arrow i { display: flex; font-size: 13px; }
    .bs-card:hover .bs-card__arrow { background: var(--c); color: #fff; transform: rotate(45deg); }
    @media (prefers-reduced-motion: reduce) { .bs-card { animation: none; } }

    .bs-empty { text-align: center; padding: 4rem 1.5rem; margin-top: 1.75rem; background: #fff; border: 1px dashed #cbd5e1; border-radius: 1.5rem; }
    .bs-empty__icon { width: 72px; height: 72px; margin: 0 auto 1.25rem; border-radius: 20px; background: var(--cs, #eef4fc); color: var(--c, #0A6AC9); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; }
    .bs-empty__icon i { display: flex; }
    .bs-empty h3 { font-size: 1.2rem; font-weight: 700; color: #0f172a; }
    .bs-empty p { color: #64748b; max-width: 28rem; margin: .5rem auto 0; line-height: 1.6; }
    .bs-pager { margin-top: 2.5rem; }
</style>
@endpush
@endonce
