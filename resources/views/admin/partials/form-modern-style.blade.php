{{-- Gaya form admin modern (kartu, kolom berikon, saklar, tab, unggah foto). Pakai: @include('admin.partials.form-modern-style') --}}
@once
@push('styles')
<style>
    .mf-wrap { max-width: 56rem; }
    .mf-stack { display: flex; flex-direction: column; gap: 1.25rem; }
    .mf-card { background: #fff; border: 1px solid #f1f5f9; border-radius: 1.25rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    .mf-card__head { display: flex; align-items: center; gap: .75rem; padding: 1rem 1.25rem; border-bottom: 1px solid #f1f5f9; }
    .mf-card__icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .mf-card__body { padding: 1.25rem; }
    .mf-label { display: block; font-size: .8125rem; font-weight: 600; color: #334155; margin-bottom: .4rem; }
    .mf-hint { font-size: .75rem; color: #94a3b8; margin-top: .35rem; }
    .mf-error { font-size: .75rem; color: #dc2626; margin-top: .35rem; }

    .mf-field { position: relative; display: flex; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .mf-field:hover { border-color: #cbd5e1; }
    .mf-field:focus-within { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
    .mf-field.is-invalid { border-color: #fca5a5; background: #fef2f2; }
    .mf-field__icon { position: absolute; left: 14px; color: #94a3b8; font-size: 15px; display: flex; pointer-events: none; transition: color .15s; }
    .mf-field:focus-within .mf-field__icon { color: #0A6AC9; }
    .mf-field__input { width: 100%; height: 46px; padding: 0 14px 0 42px; border: 0 !important; background: transparent; border-radius: 12px; font-size: .9rem; color: #0f172a; outline: none !important; box-shadow: none !important; }
    .mf-field__input::placeholder { color: #94a3b8; }

    /* Pilihan berbentuk kartu (mis. kategori) */
    .mf-options { display: grid; gap: .6rem; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); }
    .mf-option { display: flex; align-items: center; gap: .6rem; padding: .7rem .85rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; cursor: pointer; font-size: .875rem; font-weight: 500; color: #334155; transition: border-color .12s, background-color .12s, box-shadow .12s; }
    .mf-option:hover { border-color: #93c5fd; }
    .mf-option.is-active { border-color: #0A6AC9; background: #f0f6fd; color: #0A6AC9; box-shadow: 0 0 0 3px rgba(10,106,201,.1); }
    .mf-option__icon { width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

    /* Editor Trix */
    .mf-editor trix-toolbar { background: #f8fafc; border: 1px solid #e2e8f0; border-bottom: 0; border-radius: 12px 12px 0 0; padding: 6px 8px; }
    .mf-editor trix-toolbar .trix-button-group { border-color: #e2e8f0 !important; border-radius: 8px; background: #fff; margin-bottom: 0; }
    .mf-editor trix-editor.trix-content { min-height: 260px; max-height: 560px; border: 1px solid #e2e8f0; border-radius: 0 0 12px 12px; padding: 1rem 1.1rem; font-size: .925rem; line-height: 1.7; background: #fff; }
    .mf-editor trix-editor.trix-content:focus { border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); outline: none; }
    .mf-preview { min-height: 260px; padding: 1rem 1.1rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; font-size: .925rem; line-height: 1.7; color: #374151; }
    .mf-tabs { display: inline-flex; padding: 3px; background: #f1f5f9; border-radius: 10px; gap: 2px; }
    .mf-tab { padding: .3rem .75rem; border-radius: 8px; font-size: .75rem; font-weight: 600; color: #64748b; display: inline-flex; align-items: center; gap: .35rem; }
    .mf-tab.is-active { background: #fff; color: #0A6AC9; box-shadow: 0 1px 2px rgba(16,24,40,.08); }

    /* Foto (banyak) */
    .mf-photos { display: grid; gap: .75rem; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); }
    .mf-photo { position: relative; aspect-ratio: 4 / 3; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; background: #f8fafc; }
    .mf-photo img { width: 100%; height: 100%; object-fit: cover; }
    .mf-photo__badge { position: absolute; left: 6px; bottom: 6px; padding: 1px 7px; border-radius: 9999px; font-size: 10px; font-weight: 600; background: rgba(15,23,42,.6); color: #fff; }
    .mf-photo__remove { position: absolute; top: 6px; right: 6px; width: 26px; height: 26px; border-radius: 9999px; background: rgba(255,255,255,.92); color: #dc2626; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,.2); transition: background-color .12s, color .12s; }
    .mf-photo__remove:hover { background: #dc2626; color: #fff; }
    .mf-photo-add { aspect-ratio: 4 / 3; border: 2px dashed #cbd5e1; border-radius: 12px; background: #f8fafc; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .25rem; color: #64748b; font-size: .75rem; font-weight: 500; cursor: pointer; transition: border-color .15s, background-color .15s; text-align: center; padding: .5rem; }
    .mf-photo-add:hover, .mf-photo-add.is-drag { border-color: #0A6AC9; background: #f0f6fd; color: #0A6AC9; }

    /* Chip (tags) */
    .mf-chips { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .5rem; }
    .mf-chip { display: inline-flex; align-items: center; gap: .3rem; padding: .25rem .65rem; border-radius: 9999px; background: #eef4fc; color: #0A6AC9; font-size: .75rem; font-weight: 500; }

    /* Kotak gambar yang mengikuti ukuran gambar (logo, foto) */
    .mf-media { display: flex; flex-wrap: wrap; align-items: center; gap: 1.25rem; }
    .mf-media__info { flex: 1; min-width: 200px; }
    .mf-media__box { position: relative; width: 150px; height: 110px; flex-shrink: 0; border: 2px dashed #cbd5e1; border-radius: 14px; background: #f8fafc; overflow: hidden; cursor: pointer; transition: border-color .15s, background-color .15s; }
    .mf-media__box:hover, .mf-media__box.is-drag { border-color: #0A6AC9; background: #f0f6fd; }
    .mf-media__box.has-img { width: auto; height: auto; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; padding: .6rem; box-shadow: 0 1px 3px rgba(16,24,40,.08); }
    .mf-media__box.has-img img { display: block; width: auto; height: auto; max-width: 220px; max-height: 120px; object-fit: contain; }
    .mf-media__empty { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .3rem; color: #94a3b8; text-align: center; padding: .5rem; font-size: .75rem; font-weight: 500; }
    .mf-media__overlay { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; gap: .4rem; background: rgba(15,23,42,.45); color: #fff; font-size: .78rem; font-weight: 600; opacity: 0; transition: opacity .15s; border-radius: inherit; }
    .mf-media__box:hover .mf-media__overlay { opacity: 1; }
    .mf-btn-soft { display: inline-flex; align-items: center; gap: .4rem; padding: .45rem .8rem; border-radius: 8px; font-size: .75rem; font-weight: 600; transition: background-color .12s; }

    /* Teks panjang */
    .mf-textarea { width: 100%; padding: .8rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: .9rem; line-height: 1.6; color: #0f172a; resize: vertical; outline: none; transition: border-color .15s, box-shadow .15s, background-color .15s; }
    .mf-textarea:focus { background: #fff; border-color: #0A6AC9; box-shadow: 0 0 0 4px rgba(10,106,201,.12); }
    .mf-textarea.is-invalid { border-color: #fca5a5; background: #fef2f2; }

    /* Urutan: tombol - / + dan pratinjau posisi */
    .mf-stepper { display: inline-flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; overflow: hidden; }
    .mf-stepper button { width: 42px; height: 44px; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 16px; transition: background-color .12s, color .12s; }
    .mf-stepper button:hover:not(:disabled) { background: #eef2f7; color: #0A6AC9; }
    .mf-stepper button:disabled { opacity: .35; cursor: default; }
    .mf-stepper input { width: 64px; height: 44px; text-align: center; border: 0 !important; border-left: 1px solid #e2e8f0 !important; border-right: 1px solid #e2e8f0 !important; background: #fff; font-size: .95rem; font-weight: 600; color: #0f172a; outline: none !important; box-shadow: none !important; -moz-appearance: textfield; }
    .mf-stepper input::-webkit-outer-spin-button, .mf-stepper input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .mf-pos { display: flex; flex-direction: column; gap: .35rem; margin-top: .75rem; max-height: 320px; overflow-y: auto; }
    .mf-pos__row { display: flex; align-items: center; gap: .5rem; font-size: .8rem; color: #475569; padding: .45rem .7rem; border-radius: 10px; background: #f8fafc; border: 1px solid #f1f5f9; }
    .mf-pos__row.is-self { background: #eef4fc; border-color: #bcd6f5; color: #0A6AC9; font-weight: 600; }
    .mf-pos__num { width: 22px; height: 22px; border-radius: 6px; background: #fff; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: .7rem; font-weight: 700; flex-shrink: 0; }

    .mf-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .75rem; padding: 1rem 1.25rem; }
    .mf-alert { border-radius: .75rem; padding: .75rem 1rem; font-size: .875rem; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
</style>
@endpush
@endonce
