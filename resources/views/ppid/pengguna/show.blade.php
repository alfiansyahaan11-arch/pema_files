@extends('admin.layouts.master')

@section('title', 'Detail Pemohon')
@section('page_title', 'Detail Pemohon')

@php
    $fmt = fn ($n) => number_format((int) $n, 0, ',', '.');
    $hex = ['success' => '#16a34a', 'warning' => '#d97706', 'error' => '#dc2626', 'brand' => '#0A6AC9', 'gray' => '#9ca3af'];
    $initials = collect(preg_split('/\s+/', trim($item->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $tiles = [
        ['label' => 'Permohonan',     'value' => $stats['permohonan'], 'icon' => 'fi-rs-document',      'tone' => 'blue'],
        ['label' => 'Keberatan',      'value' => $stats['keberatan'],  'icon' => 'fi-rs-scale',         'tone' => 'purple'],
        ['label' => 'Selesai',        'value' => $stats['selesai'],    'icon' => 'fi-rs-check-circle',  'tone' => 'green'],
        ['label' => 'Masih berjalan', 'value' => $stats['berjalan'],   'icon' => 'fi-rs-hourglass-end', 'tone' => 'amber'],
    ];
    $dataDiri = [
        ['fi-rs-user', 'Nama', $item->name],
        ['fi-rs-id-badge', 'No. KTP', $item->no_ktp],
        ['fi-rs-tags', 'Kategori', $item->kategori?->kategori_pemohon],
        ['fi-rs-envelope', 'Email', $item->email],
        ['fi-rs-phone-call', 'Telepon', $item->telepon],
    ];
    $alamat = [
        ['Kelurahan / desa', $item->kelurahan_desa],
        ['Kecamatan', $item->kecamatan],
        ['Kabupaten / kota', $item->kabupaten_kota],
        ['Provinsi', $item->provinsi],
        ['Kode pos', $item->kode_pos],
    ];
    $alamatLengkap = collect([$item->kelurahan_desa, $item->kecamatan, $item->kabupaten_kota, $item->provinsi, $item->kode_pos])->filter()->implode(', ');
@endphp

@section('content')
<div class="ud">

    <a href="{{ route('ppid.akun.index') }}" class="ud-back"><i class="fi fi-rs-arrow-small-left"></i> Kembali ke daftar pemohon</a>

    {{-- ================= HERO PROFIL ================= --}}
    <section class="ud-hero">
        <div class="ud-hero__top">
            <div class="ud-hero__who">
                <span class="ud-avatar">{{ $initials ?: '?' }}<i class="{{ $item->active ? 'is-on' : '' }}"></i></span>
                <div class="ud-hero__txt">
                    <h1>{{ $item->name }}</h1>
                    <div class="ud-badges">
                        <span class="ud-badge {{ $item->active ? 'is-ok' : '' }}"><i class="fi {{ $item->active ? 'fi-rs-check-circle' : 'fi-rs-ban' }}"></i> {{ $item->active ? 'Akun aktif' : 'Akun nonaktif' }}</span>
                        @if ($item->kategori)
                            <span class="ud-badge is-gold"><i class="fi fi-rs-tags"></i> {{ $item->kategori->kategori_pemohon }}</span>
                        @endif
                        @if ($stats['terlambat'] > 0)
                            <span class="ud-badge is-bad"><i class="fi fi-rs-alarm-clock"></i> {{ $stats['terlambat'] }} lewat batas waktu</span>
                        @endif
                    </div>
                    <p class="ud-hero__meta"><i class="fi fi-rs-calendar"></i> Terdaftar {{ $item->created_at?->translatedFormat('d F Y') }} · {{ $item->created_at?->diffForHumans() }}</p>
                </div>
            </div>
            <div class="ud-actions">
                <a href="mailto:{{ $item->email }}" class="ud-act"><i class="fi fi-rs-envelope"></i> Email</a>
                @if ($item->telepon)
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $item->telepon) }}" class="ud-act"><i class="fi fi-rs-phone-call"></i> Telepon</a>
                @endif
                @if ($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="ud-act is-wa"><i class="fi fi-brands-whatsapp"></i> WhatsApp</a>
                @endif
            </div>
        </div>

        <div class="ud-tiles">
            @foreach ($tiles as $t)
                <div class="ud-tile ud-tile--{{ $t['tone'] }}">
                    <span class="ud-tile__ic"><i class="fi {{ $t['icon'] }}"></i></span>
                    <div><small>{{ $t['label'] }}</small><b>{{ $fmt($t['value']) }}</b></div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="ud-grid">
        {{-- ================= KOLOM KIRI ================= --}}
        <div class="ud-col">
            <section class="ud-panel">
                <div class="ud-panel__head">
                    <span class="ud-ic ud-ic--blue"><i class="fi fi-rs-user"></i></span>
                    <h2>Data Diri</h2>
                </div>
                <ul class="ud-info">
                    @foreach ($dataDiri as [$ic, $label, $val])
                        <li>
                            <span class="ud-info__ic"><i class="fi {{ $ic }}"></i></span>
                            <div><small>{{ $label }}</small><b class="{{ $val ? '' : 'is-empty' }}">{{ $val ?: 'Belum diisi' }}</b></div>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="ud-panel">
                <div class="ud-panel__head">
                    <span class="ud-ic ud-ic--amber"><i class="fi fi-rs-marker"></i></span>
                    <h2>Alamat</h2>
                </div>
                <div class="ud-panel__body">
                    @if ($alamatLengkap)
                        <p class="ud-addr">{{ $alamatLengkap }}</p>
                    @endif
                    <dl class="ud-addr-grid">
                        @foreach ($alamat as [$label, $val])
                            <div><dt>{{ $label }}</dt><dd class="{{ $val ? '' : 'is-empty' }}">{{ $val ?: '—' }}</dd></div>
                        @endforeach
                    </dl>
                </div>
            </section>

            <section class="ud-panel">
                <div class="ud-panel__head">
                    <span class="ud-ic ud-ic--navy"><i class="fi fi-rs-folder"></i></span>
                    <h2>Dokumen</h2>
                </div>
                <div class="ud-panel__body">
                    <ul class="ud-docs">
                        @foreach (['ktp' => ['KTP', $item->file_ktp, 'fi-rs-id-badge'], 'surat' => ['Surat pengantar', $item->file_surat_pengantar, 'fi-rs-document']] as $jenis => [$label, $file, $ic])
                            <li class="ud-doc {{ $file ? '' : 'is-none' }}">
                                <span class="ud-doc__ic"><i class="fi {{ $ic }}"></i></span>
                                <div class="ud-doc__txt">
                                    <b>{{ $label }}</b>
                                    <small title="{{ $file }}">{{ $file ? basename($file) : 'Tidak diunggah' }}</small>
                                </div>
                                @if ($file)
                                    <a href="{{ route('ppid.pengguna.dokumen', [$item->id, $jenis]) }}" target="_blank" rel="noopener" class="ud-doc__btn" title="Lihat"><i class="fi fi-rs-eye"></i></a>
                                    <a href="{{ route('ppid.pengguna.dokumen', [$item->id, $jenis, 'unduh' => 1]) }}" class="ud-doc__btn is-primary" title="Unduh"><i class="fi fi-rs-download"></i></a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <p class="ud-note"><i class="fi fi-rs-shield-check"></i> File diambil dari server portal PPID. Akses dokumen dicatat di log aktivitas.</p>
                </div>
            </section>
        </div>

        {{-- ================= KOLOM KANAN ================= --}}
        <div class="ud-col">
            <section class="ud-panel" x-data="{ tab: 'permohonan' }">
                <div class="ud-panel__head">
                    <span class="ud-ic ud-ic--blue"><i class="fi fi-rs-inbox-in"></i></span>
                    <h2>Pengajuan</h2>
                    <div class="ud-seg" role="group" aria-label="Pilih jenis pengajuan">
                        <button type="button" @click="tab = 'permohonan'" :class="tab === 'permohonan' && 'is-on'" :aria-pressed="tab === 'permohonan'">Permohonan <span>{{ $stats['permohonan'] }}</span></button>
                        <button type="button" @click="tab = 'keberatan'" :class="tab === 'keberatan' && 'is-on'" :aria-pressed="tab === 'keberatan'">Keberatan <span>{{ $stats['keberatan'] }}</span></button>
                    </div>
                </div>

                <div x-show="tab === 'permohonan'">
                    @forelse ($item->permohonan as $r)
                        <a href="{{ route('ppid.pemohon.show', $r->id) }}" class="ud-req {{ $r->terlambat ? 'is-late' : '' }}" style="--st: {{ $hex[$r->status_color] ?? '#9ca3af' }}">
                            <div class="ud-req__main">
                                <span class="ud-req__no">{{ $r->no_permohonan }}</span>
                                <p>{{ $r->rincian_informasi }}</p>
                                <small>
                                    <i class="fi fi-rs-calendar"></i> Masuk {{ $r->created_at->translatedFormat('d M Y') }}
                                    @if ($r->tanggal_selesai)
                                        · selesai {{ $r->tanggal_selesai->translatedFormat('d M Y') }}
                                    @else
                                        · batas {{ $r->batas_waktu->translatedFormat('d M Y') }}
                                    @endif
                                </small>
                            </div>
                            <div class="ud-req__side">
                                @include('ppid.partials.status-badge', ['label' => $r->status_label, 'color' => $r->status_color])
                                @if ($r->terlambat)
                                    <span class="ud-late"><i class="fi fi-rs-alarm-clock"></i> Lewat batas</span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="ud-empty"><span><i class="fi fi-rs-document"></i></span><p>Belum pernah mengajukan permohonan informasi.</p></div>
                    @endforelse
                </div>

                <div x-show="tab === 'keberatan'" x-cloak>
                    @forelse ($item->keberatan as $r)
                        <a href="{{ route('ppid.keberatan.show', $r->id) }}" class="ud-req" style="--st: {{ $hex[$r->status_color] ?? '#9ca3af' }}">
                            <div class="ud-req__main">
                                <span class="ud-req__no is-purple">Keberatan atas {{ $r->no_permohonan }}</span>
                                <p>{{ $r->alasan_pengajuan_keberatan }}</p>
                                <small><i class="fi fi-rs-calendar"></i> Masuk {{ $r->created_at->translatedFormat('d M Y') }}</small>
                            </div>
                            <div class="ud-req__side">
                                @include('ppid.partials.status-badge', ['label' => $r->status_label, 'color' => $r->status_color])
                            </div>
                        </a>
                    @empty
                        <div class="ud-empty"><span><i class="fi fi-rs-scale"></i></span><p>Belum pernah mengajukan keberatan.</p></div>
                    @endforelse
                </div>
            </section>

            <section class="ud-panel">
                <div class="ud-panel__head">
                    <span class="ud-ic ud-ic--green"><i class="fi fi-rs-time-past"></i></span>
                    <h2>Riwayat Aktivitas</h2>
                    @if ($aktivitas->isNotEmpty())<span class="ud-count">{{ $aktivitas->count() }}</span>@endif
                </div>
                @if ($aktivitas->isEmpty())
                    <div class="ud-empty"><span><i class="fi fi-rs-time-past"></i></span><p>Belum ada aktivitas.</p></div>
                @else
                    <div class="ud-panel__body ud-scroll">
                        <ol class="ud-tl">
                            @foreach ($aktivitas as $a)
                                <li style="--st: {{ $hex[$a['color']] ?? '#9ca3af' }}">
                                    <span class="ud-tl__dot" aria-hidden="true"></span>
                                    <div class="ud-tl__card">
                                        <div class="ud-tl__top">
                                            @include('ppid.partials.status-badge', ['label' => $a['label'], 'color' => $a['color']])
                                            <a href="{{ $a['url'] }}">{{ $a['jenis'] }} {{ $a['nomor'] }}</a>
                                        </div>
                                        @if ($a['info'])<p>{{ $a['info'] }}</p>@endif
                                        <small><i class="fi fi-rs-clock"></i> {{ $a['date']?->translatedFormat('d F Y, H:i') }} · oleh {{ $a['oleh'] }}</small>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-brands/css/uicons-brands.css">
<style>
.ud { padding: 1.5rem; display: grid; gap: 1.1rem; }
@media (max-width: 640px) { .ud { padding: 1rem; } }
.ud i.fi { display: inline-flex; line-height: 1; }
.ud-back { justify-self: start; display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .7rem .35rem .45rem; border-radius: 9999px; font-size: .8rem; font-weight: 600; color: #64748b; transition: background-color .2s, color .2s; }
.ud-back:hover { background: #fff; color: #042c57; box-shadow: 0 1px 3px rgba(16,24,40,.08); }
.ud-back i { font-size: 15px; transition: transform .2s; }
.ud-back:hover i { transform: translateX(-2px); }

/* Hero */
.ud-hero { position: relative; isolation: isolate; overflow: hidden; padding: 1.5rem 1.6rem 1.3rem; border-radius: 1.25rem; color: #fff; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); box-shadow: 0 24px 48px -30px rgba(4,44,87,.7); }
.ud-hero::before { content: ''; position: absolute; z-index: -1; width: 24rem; aspect-ratio: 1; right: -6rem; top: -5rem; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .08; }
.ud-hero::after { content: ''; position: absolute; z-index: -1; width: 20rem; height: 20rem; left: -8rem; top: -10rem; border-radius: 9999px; background: rgba(10,106,201,.45); filter: blur(90px); }
.ud-hero__top { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
.ud-hero__who { display: flex; align-items: center; gap: 1rem; min-width: 0; }
.ud-avatar { position: relative; width: 64px; height: 64px; flex-shrink: 0; border-radius: 18px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.35rem; font-weight: 800; box-shadow: 0 14px 28px -14px rgba(232,191,74,.9); }
.ud-avatar i { position: absolute; right: -3px; bottom: -3px; width: 16px; height: 16px; border-radius: 9999px; background: #94a3b8; border: 3px solid #042c57; }
.ud-avatar i.is-on { background: #22c55e; }
.ud-hero__txt { min-width: 0; }
.ud-hero__txt h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.4rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ud-badges { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .4rem; }
.ud-badge { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .6rem; border-radius: 9999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); font-size: .72rem; font-weight: 600; color: rgba(255,255,255,.85); }
.ud-badge i { font-size: 10px; }
.ud-badge.is-ok { background: rgba(34,197,94,.18); border-color: rgba(134,239,172,.4); color: #bbf7d0; }
.ud-badge.is-gold { background: rgba(232,191,74,.16); border-color: rgba(232,191,74,.38); color: #f3d27a; }
.ud-badge.is-bad { background: rgba(239,68,68,.22); border-color: rgba(252,165,165,.45); color: #fecaca; }
.ud-hero__meta { display: flex; align-items: center; gap: .35rem; margin-top: .45rem; font-size: .76rem; color: rgba(255,255,255,.6); }
.ud-hero__meta i { font-size: 11px; }
.ud-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
.ud-act { display: inline-flex; align-items: center; gap: .4rem; height: 38px; padding: 0 .9rem; border-radius: 11px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.22); color: #fff; font-size: .8rem; font-weight: 600; transition: background-color .2s, color .2s, border-color .2s, transform .2s; }
.ud-act:hover { background: #e8bf4a; border-color: #e8bf4a; color: #042c57; transform: translateY(-1px); }
.ud-act.is-wa { background: #16a34a; border-color: #16a34a; }
.ud-act.is-wa:hover { background: #15803d; border-color: #15803d; color: #fff; }
.ud-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .65rem; margin-top: 1.25rem; }
@media (max-width: 900px) { .ud-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.ud-tile { --c: #93c5fd; display: flex; align-items: center; gap: .7rem; padding: .7rem .85rem; border-radius: .95rem; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.13); }
.ud-tile__ic { width: 36px; height: 36px; flex-shrink: 0; border-radius: 11px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.1); color: var(--c); font-size: 15px; }
.ud-tile small { display: block; font-size: .7rem; color: rgba(255,255,255,.62); }
.ud-tile b { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.25rem; font-weight: 700; line-height: 1.15; font-variant-numeric: tabular-nums; }
.ud-tile--purple { --c: #c4b5fd; } .ud-tile--green { --c: #86efac; } .ud-tile--amber { --c: #fcd34d; }

/* Layout */
.ud-grid { display: grid; gap: 1.1rem; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); align-items: start; }
@media (max-width: 1199px) { .ud-grid { grid-template-columns: minmax(0, 1fr); } }
.ud-col { display: grid; gap: 1.1rem; min-width: 0; }
.ud-panel { min-width: 0; background: #fff; border: 1px solid #eef0f3; border-radius: 1.1rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); overflow: hidden; }
.ud-panel__head { display: flex; align-items: center; gap: .65rem; flex-wrap: wrap; padding: .85rem 1.1rem; border-bottom: 1px solid #f1f3f6; }
.ud-panel__head h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .9rem; font-weight: 600; color: #0f172a; }
.ud-panel__body { padding: 1rem 1.1rem; }
.ud-ic { width: 32px; height: 32px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 13px; }
.ud-ic--blue { background: #eff6ff; color: #2563eb; } .ud-ic--amber { background: #fffbeb; color: #d97706; } .ud-ic--green { background: #f0fdf4; color: #16a34a; } .ud-ic--navy { background: #042c57; color: #e8bf4a; }
.ud-count { margin-left: auto; padding: .1rem .5rem; border-radius: 9999px; background: #f1f5f9; color: #64748b; font-size: .72rem; font-weight: 700; }

/* Data diri */
.ud-info { display: grid; }
.ud-info li { display: flex; align-items: center; gap: .75rem; padding: .7rem 1.1rem; border-bottom: 1px solid #f5f6f8; }
.ud-info li:last-child { border-bottom: 0; }
.ud-info__ic { width: 32px; height: 32px; flex-shrink: 0; border-radius: 9px; display: flex; align-items: center; justify-content: center; background: #f8fafc; color: #64748b; font-size: 12px; }
.ud-info small { display: block; font-size: .7rem; color: #94a3b8; }
.ud-info b { display: block; font-size: .84rem; font-weight: 600; color: #0f172a; word-break: break-word; }
.ud-info b.is-empty, .ud-addr-grid dd.is-empty { color: #cbd5e1; font-weight: 500; font-style: italic; }

/* Alamat */
.ud-addr { margin-bottom: .8rem; padding: .7rem .85rem; border-radius: .8rem; background: #fdf8ec; border: 1px dashed #f1dca8; font-size: .82rem; line-height: 1.55; color: #78350f; }
.ud-addr-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem 1rem; }
.ud-addr-grid dt { font-size: .7rem; color: #94a3b8; }
.ud-addr-grid dd { font-size: .82rem; font-weight: 600; color: #0f172a; }

/* Dokumen */
.ud-docs { display: grid; gap: .5rem; }
.ud-doc { display: flex; align-items: center; gap: .7rem; padding: .6rem .7rem; border-radius: .85rem; border: 1px solid #eef0f3; transition: border-color .2s, background-color .2s; }
.ud-doc:hover { border-color: #bfdbfe; background: #f8fbff; }
.ud-doc__ic { width: 36px; height: 36px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: #eff6ff; color: #2563eb; font-size: 14px; }
.ud-doc.is-none .ud-doc__ic { background: #f8fafc; color: #cbd5e1; }
.ud-doc__txt { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.ud-doc__txt b { font-size: .82rem; font-weight: 600; color: #0f172a; }
.ud-doc__txt small { font-size: .7rem; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ud-doc__btn { width: 32px; height: 32px; flex-shrink: 0; border-radius: 9px; display: flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0; background: #fff; color: #475569; font-size: 13px; transition: background-color .2s, color .2s, border-color .2s; }
.ud-doc__btn:hover { border-color: #0A6AC9; color: #0A6AC9; }
.ud-doc__btn.is-primary { background: #042c57; border-color: #042c57; color: #fff; }
.ud-doc__btn.is-primary:hover { background: #0A6AC9; border-color: #0A6AC9; color: #fff; }
.ud-note { display: flex; gap: .4rem; margin-top: .75rem; font-size: .72rem; line-height: 1.5; color: #94a3b8; }
.ud-note i { margin-top: .15rem; color: #16a34a; }

/* Pengajuan */
.ud-seg { margin-left: auto; display: inline-flex; gap: 2px; padding: 3px; border-radius: 10px; background: #f1f5f9; }
.ud-seg button { display: inline-flex; align-items: center; gap: .35rem; height: 28px; padding: 0 .7rem; border-radius: 8px; font-size: .74rem; font-weight: 600; color: #64748b; transition: background-color .2s, color .2s, box-shadow .2s; }
.ud-seg button span { min-width: 18px; padding: 0 .3rem; border-radius: 9999px; background: #e2e8f0; font-size: .66rem; text-align: center; }
.ud-seg button.is-on { background: #fff; color: #042c57; box-shadow: 0 1px 3px rgba(16,24,40,.12); }
.ud-seg button.is-on span { background: #042c57; color: #e8bf4a; }
.ud-req { position: relative; display: flex; align-items: flex-start; justify-content: space-between; gap: .9rem; padding: .85rem 1.1rem .85rem 1.25rem; border-bottom: 1px solid #f5f6f8; transition: background-color .2s; }
.ud-req:last-child { border-bottom: 0; }
.ud-req::before { content: ''; position: absolute; left: 0; top: 18%; bottom: 18%; width: 3px; border-radius: 0 3px 3px 0; background: var(--st); }
.ud-req:hover { background: #f8fafc; }
.ud-req.is-late { background: linear-gradient(90deg, #fef2f2, transparent 50%); }
.ud-req__main { min-width: 0; }
.ud-req__no { display: inline-block; padding: .1rem .45rem; border-radius: 6px; background: #eff6ff; color: #1d4ed8; font-size: .7rem; font-weight: 700; font-variant-numeric: tabular-nums; }
.ud-req__no.is-purple { background: #f5f3ff; color: #6d28d9; }
.ud-req__main p { margin-top: .35rem; font-size: .82rem; line-height: 1.5; color: #334155; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.ud-req__main small { display: flex; align-items: center; gap: .3rem; margin-top: .3rem; font-size: .7rem; color: #94a3b8; }
.ud-req__main small i { font-size: 10px; }
.ud-req__side { display: flex; flex-direction: column; align-items: flex-end; gap: .3rem; flex-shrink: 0; }
.ud-late { display: inline-flex; align-items: center; gap: .25rem; padding: .1rem .5rem; border-radius: 9999px; background: #dc2626; color: #fff; font-size: .66rem; font-weight: 600; }
.ud-late i { font-size: 9px; }
.ud-empty { padding: 2.2rem 1rem; text-align: center; font-size: .8rem; color: #94a3b8; }
.ud-empty span { width: 48px; height: 48px; margin: 0 auto .6rem; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: #f8fafc; color: #cbd5e1; font-size: 19px; }

/* Linimasa */
.ud-scroll { max-height: 520px; overflow-y: auto; }
.ud-tl { position: relative; display: grid; gap: .75rem; padding-left: 1.4rem; }
.ud-tl::before { content: ''; position: absolute; left: .4rem; top: .4rem; bottom: .4rem; width: 2px; border-radius: 2px; background: #eef0f3; }
.ud-tl li { position: relative; }
.ud-tl__dot { position: absolute; left: -1.38rem; top: .85rem; width: 12px; height: 12px; border-radius: 9999px; background: var(--st); box-shadow: 0 0 0 4px #fff, 0 0 0 5px color-mix(in srgb, var(--st) 30%, transparent); }
.ud-tl__card { padding: .65rem .8rem; border-radius: .85rem; border: 1px solid #f1f3f6; background: #fbfcfd; transition: border-color .2s, background-color .2s; }
.ud-tl__card:hover { border-color: #e2e8f0; background: #fff; }
.ud-tl__top { display: flex; flex-wrap: wrap; align-items: center; gap: .45rem; }
.ud-tl__top a { font-size: .8rem; font-weight: 600; color: #0f172a; }
.ud-tl__top a:hover { color: #0A6AC9; }
.ud-tl__card p { margin-top: .35rem; font-size: .8rem; line-height: 1.5; color: #475569; }
.ud-tl__card small { display: flex; align-items: center; gap: .3rem; margin-top: .35rem; font-size: .7rem; color: #94a3b8; }
.ud-tl__card small i { font-size: 10px; }
@media (max-width: 640px) { .ud-hero { padding: 1.2rem; } .ud-avatar { width: 54px; height: 54px; font-size: 1.1rem; } .ud-hero__txt h1 { font-size: 1.15rem; white-space: normal; } .ud-seg { margin-left: 0; } }
</style>
@endpush
