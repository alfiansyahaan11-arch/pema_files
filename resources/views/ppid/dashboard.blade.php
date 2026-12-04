@extends('admin.layouts.master')

@section('title', 'Dashboard PPID')
@section('page_title', 'Dashboard PPID')

@php
    $fmt = fn ($n) => number_format((int) $n, 0, ',', '.');
    $hex = ['success' => '#16a34a', 'warning' => '#d97706', 'error' => '#dc2626', 'brand' => '#0A6AC9', 'gray' => '#9ca3af'];
    $statusChart = [];
    foreach (array_keys($statusDefs) as $k) {
        $statusChart[$k] = [
            'labels' => array_values(array_map(fn ($d) => $d['label'], $statusDefs[$k])),
            'data'   => array_values(array_map(fn ($sKey) => $status[$k][$sKey] ?? 0, array_keys($statusDefs[$k]))),
            'colors' => array_values(array_map(fn ($d) => $hex[$d['color']] ?? '#9ca3af', $statusDefs[$k])),
        ];
    }
    $cardStyle = [
        'pemohon'   => ['tone' => 'blue',   'icon' => 'fi-rs-users'],
        'pengaduan' => ['tone' => 'amber',  'icon' => 'fi-rs-megaphone'],
        'keberatan' => ['tone' => 'purple', 'icon' => 'fi-rs-scale'],
    ];
    $kpMax = max(1, max(array_column($kategoriPemohon, 'total') ?: [0]));
    $csMax = max(1, max(array_column($caraSalinan, 'total') ?: [0]));
    $diproses = $status['pemohon']['disubmit'] ?? 0;
    $kbrProses = $status['keberatan']['disubmit'] ?? 0;
    $totalLayanan = array_sum(array_column($cards, 'total'));
    $jam = (int) now()->format('H');
    $sapa = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp

@section('content')
<div class="pd">

    {{-- ================= HERO ================= --}}
    <section class="pd-hero">
        <div class="pd-hero__main">
            <span class="pd-hero__eyebrow"><i class="fi fi-rs-shield-check"></i> Layanan Informasi Publik</span>
            <h1 class="pd-hero__title">Dashboard PPID</h1>
            <p class="pd-hero__lead">{{ $sapa }}, {{ auth()->user()->name ?? 'Admin' }}. Berikut rekap layanan informasi publik PT PEMA tahun {{ $year }}.</p>
        </div>
        <div class="pd-hero__side">
            <form method="GET" action="{{ route('ppid.dashboard') }}" class="pd-year">
                <i class="fi fi-rs-calendar"></i>
                <label for="tahun" class="sr-only">Tahun</label>
                <select id="tahun" name="tahun" onchange="this.form.submit()">
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected($y === $year)>Tahun {{ $y }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit">Tampilkan</button></noscript>
            </form>
            <a href="{{ route('ppid.pemohon.export', ['tahun' => $year]) }}" class="pd-hero__btn">
                <i class="fi fi-rs-download"></i> Ekspor Data
            </a>
        </div>
        <div class="pd-hero__chips">
            <span class="pd-chip"><b>{{ $fmt($totalLayanan) }}</b> layanan masuk</span>
            <span class="pd-chip"><b>{{ $fmt($diproses + $kbrProses) }}</b> menunggu diproses</span>
            <span class="pd-chip {{ $terlambat > 0 ? 'is-alert' : '' }}"><b>{{ $fmt($terlambat) }}</b> lewat batas waktu</span>
        </div>
    </section>

    {{-- ================= AKSES CEPAT ================= --}}
    <div class="pd-quick">
        <a href="{{ route('ppid.pemohon.index', ['tahun' => $year]) }}" class="pd-q pd-q--blue">
            <span class="pd-q__ic"><i class="fi fi-rs-users"></i></span>
            <span class="pd-q__body"><b data-countup="{{ (int) $cards[0]['total'] }}">{{ $fmt($cards[0]['total']) }}</b><small>Jumlah Pemohon</small></span>
            <i class="fi fi-rs-angle-small-right pd-q__go"></i>
        </a>
        <a href="{{ route('ppid.pemohon.index', ['status' => 'disubmit']) }}" class="pd-q pd-q--amber">
            <span class="pd-q__ic"><i class="fi fi-rs-hourglass-end"></i></span>
            <span class="pd-q__body"><b data-countup="{{ (int) $diproses }}">{{ $fmt($diproses) }}</b><small>Permohonan Baru</small></span>
            <i class="fi fi-rs-angle-small-right pd-q__go"></i>
        </a>
        <a href="{{ route('ppid.pengguna.index') }}" class="pd-q pd-q--rose">
            <span class="pd-q__ic"><i class="fi fi-rs-id-badge"></i></span>
            <span class="pd-q__body"><b>{{ $akun['total'] ? $fmt($akun['total']) : '–' }}</b><small>Pemohon Informasi</small></span>
            <i class="fi fi-rs-angle-small-right pd-q__go"></i>
        </a>
        <a href="{{ route('ppid.keberatan.index', ['status' => 'disubmit']) }}" class="pd-q pd-q--purple">
            <span class="pd-q__ic"><i class="fi fi-rs-scale"></i></span>
            <span class="pd-q__body"><b data-countup="{{ (int) $kbrProses }}">{{ $fmt($kbrProses) }}</b><small>Keberatan Baru</small></span>
            <i class="fi fi-rs-angle-small-right pd-q__go"></i>
        </a>
        <a href="{{ route('ppid.pemohon.index', ['status' => 'diproses']) }}" class="pd-q {{ $terlambat > 0 ? 'pd-q--red' : 'pd-q--slate' }}">
            <span class="pd-q__ic"><i class="fi fi-rs-alarm-clock"></i></span>
            <span class="pd-q__body"><b data-countup="{{ (int) $terlambat }}">{{ $fmt($terlambat) }}</b><small>Lewat Batas Waktu</small></span>
            <i class="fi fi-rs-angle-small-right pd-q__go"></i>
        </a>
    </div>

    @if ($terlambat > 0)
        <a href="{{ route('ppid.pemohon.index', ['status' => 'diproses']) }}" class="pd-alert">
            <span class="pd-alert__ic"><i class="fi fi-rs-exclamation"></i></span>
            <span class="pd-alert__txt"><strong>{{ $fmt($terlambat) }} permohonan</strong> sudah melewati batas jawaban 10 hari kerja dan masih diproses.</span>
            <span class="pd-alert__cta">Tinjau sekarang <i class="fi fi-rs-arrow-right"></i></span>
        </a>
    @endif

    {{-- ================= KARTU RINGKASAN ================= --}}
    <div class="pd-cards">
        @foreach ($cards as $card)
            @php $st = $cardStyle[$card['key']]; @endphp
            <a href="{{ $card['route'] }}" class="pd-card pd-card--{{ $st['tone'] }}">
                <div class="pd-card__top">
                    <span class="pd-card__ic"><i class="fi {{ $st['icon'] }}"></i></span>
                    <div class="pd-card__meta">
                        <p>{{ $card['label'] }} {{ $year }}</p>
                        <b data-countup="{{ (int) $card['total'] }}">{{ $fmt($card['total']) }}</b>
                    </div>
                    <i class="fi fi-rs-arrow-small-right pd-card__go"></i>
                </div>
                <div class="pd-card__foot">
                    @if (!is_null($card['growth']))
                        <span class="pd-trend {{ $card['growth'] >= 0 ? 'is-up' : 'is-down' }}">
                            <i class="fi {{ $card['growth'] >= 0 ? 'fi-rs-arrow-trend-up' : 'fi-rs-arrow-trend-down' }}"></i>
                            {{ abs($card['growth']) }}% vs bulan lalu
                        </span>
                    @else
                        <span class="pd-muted">Bulan ini: {{ $fmt($card['monthNow']) }}</span>
                    @endif
                    <span class="pd-pill {{ $card['pending'] > 0 ? 'is-warn' : 'is-ok' }}">
                        {{ $card['pending'] > 0 ? $fmt($card['pending']) . ' ' . $card['pendingLabel'] : 'Semua tertangani' }}
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    {{-- ================= GRAFIK ================= --}}
    <div class="pd-grid-3">
        <div class="pd-panel pd-span-2">
            <div class="pd-panel__head">
                <div class="pd-panel__title">
                    <span class="pd-ic pd-ic--blue"><i class="fi fi-rs-chart-histogram"></i></span>
                    <div>
                        <h3>Layanan Masuk per Bulan</h3>
                        <p id="ppidChartSub">Permohonan dan keberatan tahun {{ $year }}</p>
                    </div>
                </div>
                <div class="pd-tools">
                    <div class="pd-seg" role="group" aria-label="Pilih data grafik">
                        <button type="button" data-ppid-tab="all" class="chart-tab chart-tab-active" aria-pressed="true">Semua</button>
                        <button type="button" data-ppid-tab="pemohon" class="chart-tab" aria-pressed="false">Permohonan</button>
                        <button type="button" data-ppid-tab="keberatan" class="chart-tab" aria-pressed="false">Keberatan</button>
                    </div>
                    <div class="pd-seg" role="group" aria-label="Jenis grafik">
                        <button type="button" data-ppid-type="bar" class="chart-tab chart-tab-active" aria-pressed="true" title="Grafik batang"><i class="fi fi-rs-chart-histogram"></i></button>
                        <button type="button" data-ppid-type="line" class="chart-tab" aria-pressed="false" title="Grafik garis"><i class="fi fi-rs-chart-line-up"></i></button>
                    </div>
                </div>
            </div>
            <div class="pd-panel__body">
                <div class="pd-total">Total <strong id="ppidChartTotal">{{ $fmt($totalLayanan) }}</strong> layanan</div>
                <div class="pd-chart">
                    <canvas id="ppidMonthlyChart" role="img" aria-label="Grafik jumlah layanan PPID per bulan tahun {{ $year }}"></canvas>
                </div>
            </div>
        </div>

        <div class="pd-panel">
            <div class="pd-panel__head">
                <div class="pd-panel__title">
                    <span class="pd-ic pd-ic--green"><i class="fi fi-rs-chart-pie-alt"></i></span>
                    <div>
                        <h3>Status Penanganan</h3>
                        <p>Pilih jenis layanan</p>
                    </div>
                </div>
            </div>
            <div class="pd-panel__body">
                <div class="pd-seg pd-seg--full" role="group" aria-label="Pilih jenis layanan">
                    <button type="button" data-status-tab="pemohon" class="status-tab status-tab-active" aria-pressed="true">Permohonan</button>
                    <button type="button" data-status-tab="keberatan" class="status-tab" aria-pressed="false">Keberatan</button>
                </div>
                <div class="pd-donut">
                    <canvas id="ppidStatusChart" role="img" aria-label="Diagram status penanganan"></canvas>
                    <div class="pd-donut__c">
                        <b id="ppidStatusTotal">0</b>
                        <span>total</span>
                    </div>
                </div>
                <ul id="ppidStatusLegend" class="pd-legend"></ul>
            </div>
        </div>
    </div>

    {{-- ================= REKAP BULANAN MASUK & KELUAR ================= --}}
    @php
        $jenisLabel = ['pemohon' => 'Permohonan', 'keberatan' => 'Keberatan'];
        $dotHex = $hex;
        $nowMonth = $year === (int) now()->format('Y') ? (int) now()->format('n') : 13;
    @endphp
    <div class="pd-panel" x-data="{ jenis: 'pemohon' }">
        <div class="pd-panel__head">
            <div class="pd-panel__title">
                <span class="pd-ic pd-ic--navy"><i class="fi fi-rs-table-list"></i></span>
                <div>
                    <h3>Rekap Bulanan Data Masuk &amp; Keluar</h3>
                    <p>Masuk = tanggal diterima · Keluar = tanggal selesai · tahun {{ $year }}</p>
                </div>
            </div>
            <div class="pd-tools">
                <div class="pd-seg" role="group" aria-label="Pilih jenis layanan">
                    @foreach ($jenisLabel as $jk => $jl)
                        <button type="button" @click="jenis = '{{ $jk }}'" :class="jenis === '{{ $jk }}' ? 'chart-tab chart-tab-active' : 'chart-tab'" :aria-pressed="jenis === '{{ $jk }}'">{{ $jl }}</button>
                    @endforeach
                </div>
                <button type="button" class="pd-btn" @click="window.ppidRekapCsv(jenis)" title="Unduh rekap sebagai CSV">
                    <i class="fi fi-rs-download"></i> Unduh CSV
                </button>
            </div>
        </div>

        @foreach ($jenisLabel as $jk => $jl)
            @php
                $rk = $rekap[$jk]; $cols = count($rk['final']);
                $rate = $rk['total']['masuk'] ? round(($rk['total']['masuk'] - $rk['total']['belum']) / $rk['total']['masuk'] * 100) : 0;
            @endphp
            <div x-show="jenis === '{{ $jk }}'" @if ($jk !== 'pemohon') x-cloak @endif>
                <div class="pd-mini">
                    <div class="pd-mini__i pd-mini__i--blue"><i class="fi fi-rs-inbox-in"></i><div><small>Total masuk</small><b>{{ $fmt($rk['total']['masuk']) }}</b></div></div>
                    <div class="pd-mini__i pd-mini__i--green"><i class="fi fi-rs-check-circle"></i><div><small>Total keluar (selesai)</small><b>{{ $fmt($rk['total']['total_keluar']) }}</b></div></div>
                    <div class="pd-mini__i pd-mini__i--amber"><i class="fi fi-rs-hourglass-end"></i><div><small>Belum selesai</small><b>{{ $fmt($rk['total']['belum']) }}</b></div></div>
                    <div class="pd-mini__i pd-mini__i--slate">
                        <i class="fi fi-rs-chart-line-up"></i>
                        <div class="pd-mini__grow"><small>Tingkat penyelesaian</small><b>{{ $rate }}%</b>
                            <span class="pd-mini__bar"><span class="ppid-bar" style="--w: {{ $rate }}%"></span></span>
                        </div>
                    </div>
                </div>

                <div class="pd-table-wrap">
                    <table class="pd-table">
                        <thead>
                            <tr>
                                <th scope="col" rowspan="2" class="is-left">Bulan</th>
                                <th scope="col" rowspan="2" class="is-blue">Masuk</th>
                                <th scope="colgroup" colspan="{{ $cols + 1 }}" class="is-green is-center">Keluar (selesai) per status</th>
                                <th scope="col" rowspan="2" class="is-amber">Belum selesai</th>
                                <th scope="col" rowspan="2" class="is-left" style="min-width:140px">Penyelesaian</th>
                            </tr>
                            <tr>
                                @foreach ($rk['final'] as $f)
                                    <th scope="col" class="is-sub">
                                        <span class="pd-dot" style="background: {{ $dotHex[$f['color']] ?? '#9ca3af' }}"></span>{{ $f['label'] }}
                                    </th>
                                @endforeach
                                <th scope="col" class="is-sub is-green">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rk['rows'] as $r)
                                @php
                                    $future = $r['m'] > $nowMonth;
                                    $isNow = $r['m'] === $nowMonth;
                                    $pct = $r['masuk'] ? round(($r['masuk'] - $r['belum']) / $r['masuk'] * 100) : null;
                                @endphp
                                <tr class="{{ $isNow ? 'is-now' : '' }} {{ $future ? 'is-future' : '' }}">
                                    <td class="is-left is-month">
                                        {{ $r['bulan'] }}
                                        @if ($isNow)<span class="pd-now">Bulan ini</span>@endif
                                    </td>
                                    <td class="is-num is-blue {{ $r['masuk'] ? 'has' : '' }}">{{ $r['masuk'] ?: '–' }}</td>
                                    @foreach ($rk['final'] as $f)
                                        @php $v = $r['keluar'][$f['key']]; @endphp
                                        <td class="is-num" @if($v) style="color: {{ $dotHex[$f['color']] ?? '#374151' }}; font-weight:600" @endif>{{ $v ?: '–' }}</td>
                                    @endforeach
                                    <td class="is-num is-green {{ $r['total_keluar'] ? 'has' : '' }}">{{ $r['total_keluar'] ?: '–' }}</td>
                                    <td class="is-num is-amber {{ $r['belum'] ? 'has' : '' }}">{{ $r['belum'] ?: '–' }}</td>
                                    <td>
                                        @if (!is_null($pct))
                                            <div class="pd-prog">
                                                <span class="pd-prog__bar"><span class="ppid-bar {{ $pct === 100 ? 'is-full' : '' }}" style="--w: {{ $pct }}%"></span></span>
                                                <span class="pd-prog__v">{{ $pct }}%</span>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row" class="is-left">Total {{ $year }}</th>
                                <td class="is-num is-blue has">{{ $fmt($rk['total']['masuk']) }}</td>
                                @foreach ($rk['final'] as $f)
                                    <td class="is-num" style="color: {{ $dotHex[$f['color']] ?? '#374151' }}">{{ $fmt($rk['total']['keluar'][$f['key']]) }}</td>
                                @endforeach
                                <td class="is-num is-green has">{{ $fmt($rk['total']['total_keluar']) }}</td>
                                <td class="is-num is-amber has">{{ $fmt($rk['total']['belum']) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <p class="pd-note"><i class="fi fi-rs-info"></i> “Belum selesai” dihitung dari data yang masuk pada bulan tersebut dan statusnya belum final. “Keluar” dihitung pada bulan permohonan diselesaikan, sehingga bisa berbeda bulan dengan tanggal masuk.</p>
            </div>
        @endforeach
    </div>

    {{-- ================= KATEGORI ================= --}}
    <div class="pd-grid-2">
        <div class="pd-panel">
            <div class="pd-panel__head">
                <div class="pd-panel__title">
                    <span class="pd-ic pd-ic--blue"><i class="fi fi-rs-users"></i></span>
                    <div><h3>Kategori Pemohon</h3><p>Sebaran jenis pemohon tahun {{ $year }}</p></div>
                </div>
            </div>
            <div class="pd-panel__body pd-bars">
                @foreach ($kategoriPemohon as $k)
                    <div class="pd-bars__row">
                        <div class="pd-bars__lbl"><span>{{ $k['label'] }}</span><b>{{ $fmt($k['total']) }}</b></div>
                        <span class="pd-bars__track"><span class="ppid-bar pd-bars__fill--blue" style="--w: {{ round($k['total'] / $kpMax * 100, 1) }}%"></span></span>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="pd-panel">
            <div class="pd-panel__head">
                <div class="pd-panel__title">
                    <span class="pd-ic pd-ic--amber"><i class="fi fi-rs-envelope"></i></span>
                    <div><h3>Cara Mendapatkan Salinan</h3><p>Pilihan pemohon tahun {{ $year }}</p></div>
                </div>
            </div>
            <div class="pd-panel__body pd-bars">
                @forelse ($caraSalinan as $k)
                    <div class="pd-bars__row">
                        <div class="pd-bars__lbl"><span>{{ $k['label'] }}</span><b>{{ $fmt($k['total']) }}</b></div>
                        <span class="pd-bars__track"><span class="ppid-bar pd-bars__fill--amber" style="--w: {{ round($k['total'] / $csMax * 100, 1) }}%"></span></span>
                    </div>
                @empty
                    <div class="pd-empty"><i class="fi fi-rs-inbox"></i><p>Belum ada permohonan tahun {{ $year }}.</p></div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ================= MASUK TERBARU + AKUN PENGGUNA ================= --}}
    <div class="pd-grid-2 pd-grid-2--wide">
        <div class="pd-panel" x-data="{ filter: 'all' }">
            <div class="pd-panel__head">
                <div class="pd-panel__title">
                    <span class="pd-ic pd-ic--navy"><i class="fi fi-rs-clock"></i></span>
                    <div><h3>Masuk Terbaru</h3><p>Permohonan &amp; keberatan terakhir</p></div>
                </div>
                <div class="pd-seg" role="group" aria-label="Saring jenis">
                    <button type="button" @click="filter = 'all'" :class="filter === 'all' ? 'chart-tab chart-tab-active' : 'chart-tab'" :aria-pressed="filter === 'all'">Semua</button>
                    <button type="button" @click="filter = 'pemohon'" :class="filter === 'pemohon' ? 'chart-tab chart-tab-active' : 'chart-tab'" :aria-pressed="filter === 'pemohon'">Permohonan</button>
                    <button type="button" @click="filter = 'keberatan'" :class="filter === 'keberatan' ? 'chart-tab chart-tab-active' : 'chart-tab'" :aria-pressed="filter === 'keberatan'">Keberatan</button>
                </div>
            </div>
            <div class="pd-panel__body">
                @php
                    $dot = ['pemohon' => 'pd-av--blue', 'keberatan' => 'pd-av--purple'];
                    $kosong = ['all' => 'Belum ada permohonan atau keberatan.', 'pemohon' => 'Belum ada permohonan.', 'keberatan' => 'Belum ada keberatan.'];
                @endphp
                @foreach ($recent as $tab => $rows)
                    <div x-show="filter === '{{ $tab }}'" @if ($tab !== 'all') x-cloak @endif>
                        @if ($rows->isEmpty())
                            <div class="pd-empty"><i class="fi fi-rs-inbox"></i><p>{{ $kosong[$tab] }}</p></div>
                        @else
                            <div class="pd-feed">
                                @foreach ($rows as $row)
                                    <a href="{{ $row['url'] }}" class="pd-feed__i">
                                        <span class="pd-av {{ $dot[$row['key']] ?? 'pd-av--blue' }}">{{ strtoupper(mb_substr($row['nama'], 0, 1)) }}</span>
                                        <span class="pd-feed__txt">
                                            <span class="pd-feed__t"><b>{{ $row['nama'] }}</b> mengajukan {{ strtolower($row['type']) }}</span>
                                            <small>{{ $row['nomor'] }} · {{ $row['date']->diffForHumans() }}</small>
                                        </span>
                                        @include('ppid.partials.status-badge', ['label' => $row['status'], 'color' => $row['color']])
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
                <a href="{{ route('ppid.masuk.index') }}" class="pd-more">Lihat semua data masuk <i class="fi fi-rs-arrow-small-right"></i></a>
            </div>
        </div>

        <div class="pd-panel">
            <div class="pd-panel__head">
                <div class="pd-panel__title">
                    <span class="pd-ic pd-ic--rose"><i class="fi fi-rs-user-add"></i></span>
                    <div><h3>Akun Pengguna Terdaftar</h3><p>Akun pemohon di portal PPID</p></div>
                </div>
                @if ($akun['fetchedAt'])
                    <span class="pd-muted pd-upd"><i class="fi fi-rs-refresh"></i> {{ $akun['fetchedAt']->timezone(config('app.timezone'))->diffForHumans() }}</span>
                @endif
            </div>

            @if (! $akun['configured'])
                <div class="pd-empty"><i class="fi fi-rs-plug"></i><p>API akun pengguna belum dikonfigurasi. Isi <code>PPID_API_USERS_URL</code> di file <code>.env</code>.</p></div>
            @elseif ($akun['error'])
                <div class="pd-empty is-error"><i class="fi fi-rs-exclamation"></i><p>{{ $akun['error'] }}</p></div>
            @else
                <div class="pd-acc">
                    <div class="pd-acc__i"><small>Total akun</small><b data-countup="{{ (int) $akun['total'] }}">{{ $fmt($akun['total']) }}</b></div>
                    <div class="pd-acc__i is-green"><small>Akun aktif</small><b data-countup="{{ (int) $akun['aktif'] }}">{{ $fmt($akun['aktif']) }}</b></div>
                    <div class="pd-acc__i is-gold"><small>Daftar bulan ini</small><b data-countup="{{ (int) $akun['bulanIni'] }}">{{ $fmt($akun['bulanIni']) }}</b></div>
                </div>

                @if (empty($akun['terbaru']))
                    <div class="pd-empty"><i class="fi fi-rs-user"></i><p>Belum ada akun terdaftar.</p></div>
                @else
                    <div class="pd-users">
                        @foreach ($akun['terbaru'] as $u)
                            <div class="pd-user">
                                <span class="pd-av pd-av--navy">{{ strtoupper(mb_substr($u['name'], 0, 1)) }}</span>
                                <div class="pd-user__txt">
                                    <b>{{ $u['name'] }}</b>
                                    <small>{{ $u['email'] }}@if($u['telepon']) · {{ $u['telepon'] }}@endif</small>
                                    <small class="pd-user__date"><i class="fi fi-rs-calendar"></i> {{ $u['created'] ? $u['created']->translatedFormat('d M Y, H:i') : '-' }}</small>
                                </div>
                                @include('ppid.partials.status-badge', ['label' => $u['active'] ? 'Aktif' : 'Nonaktif', 'color' => $u['active'] ? 'success' : 'gray'])
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.pd { padding: 1.5rem; display: grid; gap: 1.25rem; }
@media (max-width: 640px) { .pd { padding: 1rem; gap: 1rem; } }
.pd i.fi { display: inline-flex; line-height: 1; }
.pd .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); }

/* ---------- Hero ---------- */
.pd-hero { position: relative; isolation: isolate; overflow: hidden; display: grid; grid-template-columns: 1fr auto; gap: 1rem 1.5rem; align-items: center; padding: 1.6rem 1.75rem; border-radius: 1.25rem; color: #fff; background: linear-gradient(135deg, #053468 0%, #042c57 55%, #031f40 100%); box-shadow: 0 24px 48px -30px rgba(4,44,87,.7); }
.pd-hero::before { content: ''; position: absolute; z-index: -1; width: 26rem; aspect-ratio: 1; right: -7rem; top: 50%; translate: 0 -50%; background: url('{{ asset('img/pattern/motif-pema.png') }}') center / contain no-repeat; opacity: .08; }
.pd-hero::after { content: ''; position: absolute; z-index: -1; width: 22rem; height: 22rem; left: -8rem; top: -10rem; border-radius: 9999px; background: rgba(10,106,201,.45); filter: blur(90px); }
.pd-hero__eyebrow { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .7rem; border-radius: 9999px; background: rgba(232,191,74,.14); border: 1px solid rgba(232,191,74,.3); color: #f3d27a; font-size: .7rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
.pd-hero__title { margin-top: .6rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.5rem; font-weight: 700; letter-spacing: -.01em; }
.pd-hero__lead { margin-top: .3rem; font-size: .88rem; color: rgba(255,255,255,.72); max-width: 44rem; }
.pd-hero__side { display: flex; align-items: center; gap: .6rem; flex-wrap: wrap; justify-content: flex-end; }
.pd-year { position: relative; display: flex; align-items: center; }
.pd-year > i { position: absolute; left: .8rem; font-size: 13px; color: #f3d27a; pointer-events: none; }
.pd-year select { height: 40px; padding: 0 2.2rem 0 2.2rem; border-radius: 11px; border: 1px solid rgba(255,255,255,.22); background: rgba(255,255,255,.1) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2.5'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right .75rem center; color: #fff; font-size: .84rem; font-weight: 600; appearance: none; cursor: pointer; outline: none; transition: background-color .2s, border-color .2s; }
.pd-year select:hover, .pd-year select:focus { background-color: rgba(255,255,255,.16); border-color: rgba(232,191,74,.6); }
.pd-year option { color: #111827; }
.pd-hero__btn { display: inline-flex; align-items: center; gap: .45rem; height: 40px; padding: 0 1rem; border-radius: 11px; background: linear-gradient(135deg, #d4a73a, #e8bf4a); color: #042c57; font-size: .84rem; font-weight: 700; box-shadow: 0 12px 24px -14px rgba(232,191,74,.9); transition: filter .2s, transform .2s; }
.pd-hero__btn:hover { filter: brightness(1.06); transform: translateY(-1px); }
.pd-hero__chips { grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: .5rem; }
.pd-chip { display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .75rem; border-radius: 9999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); font-size: .76rem; color: rgba(255,255,255,.75); }
.pd-chip b { color: #fff; font-weight: 700; }
.pd-chip.is-alert { background: rgba(239,68,68,.2); border-color: rgba(252,165,165,.45); color: #fecaca; }
@media (max-width: 767px) { .pd-hero { grid-template-columns: 1fr; padding: 1.3rem; } .pd-hero__side { justify-content: flex-start; } .pd-hero__title { font-size: 1.3rem; } }

/* ---------- Akses cepat ---------- */
.pd-quick { display: grid; gap: .8rem; grid-template-columns: repeat(5, minmax(0, 1fr)); }
@media (max-width: 1279px) { .pd-quick { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 639px)  { .pd-quick { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.pd-q { --c: #2563eb; --s: #eff6ff; position: relative; display: flex; align-items: center; gap: .75rem; padding: .9rem 1rem; border-radius: 1rem; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .25s cubic-bezier(.25,1,.5,1), box-shadow .25s, border-color .25s; overflow: hidden; }
.pd-q::before { content: ''; position: absolute; left: 0; top: 18%; bottom: 18%; width: 3px; border-radius: 0 3px 3px 0; background: var(--c); opacity: 0; transition: opacity .25s; }
.pd-q:hover { transform: translateY(-3px); border-color: color-mix(in srgb, var(--c) 30%, transparent); box-shadow: 0 14px 28px -18px color-mix(in srgb, var(--c) 60%, transparent); }
.pd-q:hover::before { opacity: 1; }
.pd-q__ic { width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: var(--s); color: var(--c); font-size: 16px; transition: background-color .25s, color .25s; }
.pd-q:hover .pd-q__ic { background: var(--c); color: #fff; }
.pd-q__body { min-width: 0; display: flex; flex-direction: column; }
.pd-q__body b { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.2rem; font-weight: 700; color: #0f172a; line-height: 1.15; font-variant-numeric: tabular-nums; }
.pd-q__body small { margin-top: .1rem; font-size: .74rem; line-height: 1.25; color: #64748b; }
.pd-q__go { margin-left: auto; color: #cbd5e1; font-size: 14px; transition: transform .25s, color .25s; }
.pd-q:hover .pd-q__go { color: var(--c); transform: translateX(3px); }
.pd-q--blue   { --c: #2563eb; --s: #eff6ff; }
.pd-q--amber  { --c: #d97706; --s: #fffbeb; }
.pd-q--rose   { --c: #e11d48; --s: #fff1f2; }
.pd-q--purple { --c: #7c3aed; --s: #f5f3ff; }
.pd-q--slate  { --c: #475569; --s: #f1f5f9; }
.pd-q--red    { --c: #dc2626; --s: #fef2f2; border-color: #fecaca; }

/* ---------- Peringatan ---------- */
.pd-alert { display: flex; align-items: center; gap: .8rem; flex-wrap: wrap; padding: .8rem 1rem; border-radius: 1rem; background: linear-gradient(90deg, #fef2f2, #fff); border: 1px solid #fecaca; font-size: .84rem; color: #991b1b; transition: box-shadow .2s; }
.pd-alert:hover { box-shadow: 0 10px 24px -16px rgba(220,38,38,.6); }
.pd-alert__ic { width: 32px; height: 32px; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: #dc2626; color: #fff; font-size: 13px; flex-shrink: 0; }
.pd-alert__txt { flex: 1; min-width: 200px; }
.pd-alert__cta { display: inline-flex; align-items: center; gap: .35rem; font-weight: 700; color: #dc2626; }
.pd-alert__cta i { font-size: 11px; transition: transform .2s; }
.pd-alert:hover .pd-alert__cta i { transform: translateX(3px); }

/* ---------- Kartu ringkasan ---------- */
.pd-cards { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
.pd-card { --c: #2563eb; --s: #eff6ff; position: relative; overflow: hidden; display: block; padding: 1.1rem 1.2rem; border-radius: 1.1rem; background: #fff; border: 1px solid #eef0f3; box-shadow: 0 1px 2px rgba(16,24,40,.04); transition: transform .25s cubic-bezier(.25,1,.5,1), box-shadow .25s, border-color .25s; }
.pd-card::after { content: ''; position: absolute; right: -40px; top: -40px; width: 130px; height: 130px; border-radius: 9999px; background: radial-gradient(circle, var(--s), transparent 70%); pointer-events: none; }
.pd-card:hover { transform: translateY(-3px); border-color: color-mix(in srgb, var(--c) 28%, transparent); box-shadow: 0 16px 32px -20px color-mix(in srgb, var(--c) 55%, transparent); }
.pd-card--blue { --c: #2563eb; --s: #dbeafe; }
.pd-card--amber { --c: #d97706; --s: #fef3c7; }
.pd-card--purple { --c: #7c3aed; --s: #ede9fe; }
.pd-card__top { position: relative; display: flex; align-items: center; gap: .85rem; }
.pd-card__ic { width: 46px; height: 46px; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: var(--c); color: #fff; font-size: 18px; box-shadow: 0 10px 20px -12px var(--c); }
.pd-card__meta p { font-size: .76rem; color: #64748b; }
.pd-card__meta b { display: block; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.6rem; font-weight: 700; color: #0f172a; line-height: 1.15; font-variant-numeric: tabular-nums; }
.pd-card__go { margin-left: auto; width: 32px; height: 32px; border-radius: 10px; display: flex !important; align-items: center; justify-content: center; background: #f8fafc; color: #94a3b8; font-size: 14px; transition: background-color .25s, color .25s, transform .25s; }
.pd-card:hover .pd-card__go { background: var(--c); color: #fff; transform: translateX(2px); }
.pd-card__foot { position: relative; display: flex; align-items: center; justify-content: space-between; gap: .5rem; flex-wrap: wrap; margin-top: .9rem; padding-top: .8rem; border-top: 1px dashed #e5e7eb; font-size: .76rem; }
.pd-trend { display: inline-flex; align-items: center; gap: .3rem; font-weight: 600; }
.pd-trend.is-up { color: #16a34a; } .pd-trend.is-down { color: #dc2626; }
.pd-muted { color: #94a3b8; font-size: .76rem; }
.pd-pill { padding: .2rem .6rem; border-radius: 9999px; font-weight: 600; font-size: .72rem; }
.pd-pill.is-warn { background: #fffbeb; color: #b45309; }
.pd-pill.is-ok { background: #f0fdf4; color: #15803d; }

/* ---------- Panel ---------- */
.pd-grid-3 { display: grid; gap: 1rem; grid-template-columns: repeat(3, minmax(0, 1fr)); }
.pd-span-2 { grid-column: span 2; }
.pd-grid-2 { display: grid; gap: 1rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
@media (max-width: 1023px) { .pd-grid-3, .pd-grid-2 { grid-template-columns: minmax(0, 1fr); } .pd-span-2 { grid-column: auto; } }
.pd-panel { min-width: 0; background: #fff; border: 1px solid #eef0f3; border-radius: 1.1rem; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
.pd-panel__head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; flex-wrap: wrap; padding: .95rem 1.15rem; border-bottom: 1px solid #f1f3f6; }
.pd-panel__title { display: flex; align-items: center; gap: .7rem; min-width: 0; }
.pd-panel__title h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .9rem; font-weight: 600; color: #0f172a; }
.pd-panel__title p { margin-top: .1rem; font-size: .74rem; color: #94a3b8; }
.pd-panel__body { padding: 1.1rem 1.15rem; }
.pd-ic { width: 34px; height: 34px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 14px; }
.pd-ic--blue { background: #eff6ff; color: #2563eb; } .pd-ic--green { background: #f0fdf4; color: #16a34a; } .pd-ic--amber { background: #fffbeb; color: #d97706; }
.pd-ic--navy { background: #042c57; color: #e8bf4a; } .pd-ic--rose { background: #fff1f2; color: #e11d48; }
.pd-tools { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

/* Segmented control (kelas chart-tab / status-tab dipakai oleh JS) */
.pd-seg { display: inline-flex; gap: 2px; padding: 3px; border-radius: 10px; background: #f1f5f9; }
.pd-seg--full { display: flex; width: 100%; }
.pd-seg--full > * { flex: 1; }
.chart-tab, .status-tab { display: inline-flex; align-items: center; justify-content: center; gap: .35rem; height: 28px; padding: 0 .75rem; border-radius: 8px; font-size: .74rem; font-weight: 600; color: #64748b; background: transparent; cursor: pointer; transition: background-color .2s, color .2s, box-shadow .2s; }
.chart-tab:hover, .status-tab:hover { color: #0f172a; }
.chart-tab-active, .chart-tab-active:hover, .status-tab-active { background: #fff; color: #042c57; box-shadow: 0 1px 3px rgba(16,24,40,.12); }
.chart-tab:focus-visible, .status-tab:focus-visible, .pd-btn:focus-visible { outline: 3px solid #93c5fd; outline-offset: 2px; }
.pd-btn { display: inline-flex; align-items: center; gap: .4rem; height: 34px; padding: 0 .85rem; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; font-size: .76rem; font-weight: 600; color: #334155; transition: border-color .2s, color .2s, background-color .2s; }
.pd-btn:hover { border-color: #042c57; background: #042c57; color: #fff; }

/* Grafik */
.pd-total { margin-bottom: .4rem; font-size: .76rem; color: #94a3b8; text-align: right; }
.pd-total strong { font-size: .95rem; color: #0f172a; }
.pd-chart { position: relative; height: 290px; }
.pd-donut { position: relative; height: 190px; margin: 1rem 0; }
.pd-donut__c { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none; }
.pd-donut__c b { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.6rem; font-weight: 700; color: #0f172a; }
.pd-donut__c span { font-size: .72rem; color: #94a3b8; }
.pd-legend { display: grid; gap: .35rem; }
.pd-legend li { display: flex; align-items: center; justify-content: space-between; padding: .4rem .55rem; border-radius: 8px; font-size: .8rem; transition: background-color .2s; }
.pd-legend li:hover { background: #f8fafc; }

/* Rekap */
.pd-mini { display: grid; gap: .7rem; grid-template-columns: repeat(4, minmax(0, 1fr)); padding: 1.1rem 1.15rem 0; }
@media (max-width: 1023px) { .pd-mini { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.pd-mini__i { --c: #2563eb; --s: #eff6ff; display: flex; align-items: center; gap: .7rem; padding: .75rem .85rem; border-radius: .9rem; background: var(--s); }
.pd-mini__i > i { width: 34px; height: 34px; flex-shrink: 0; border-radius: 10px; display: flex !important; align-items: center; justify-content: center; background: #fff; color: var(--c); font-size: 14px; }
.pd-mini__i small { display: block; font-size: .7rem; color: var(--c); font-weight: 600; }
.pd-mini__i b { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.15rem; font-weight: 700; color: #0f172a; font-variant-numeric: tabular-nums; }
.pd-mini__i--green { --c: #15803d; --s: #f0fdf4; } .pd-mini__i--amber { --c: #b45309; --s: #fffbeb; } .pd-mini__i--slate { --c: #475569; --s: #f8fafc; }
.pd-mini__grow { flex: 1; min-width: 0; }
.pd-mini__bar { display: block; height: 4px; margin-top: .3rem; border-radius: 9999px; background: #e2e8f0; overflow: hidden; }
.pd-mini__bar .ppid-bar { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #0A6AC9, #16a34a); }
.pd-table-wrap { margin: 1rem 1.15rem 0; overflow-x: auto; border: 1px solid #f1f3f6; border-radius: .9rem; }
.pd-table { width: 100%; min-width: 760px; border-collapse: collapse; font-size: .8rem; }
.pd-table th, .pd-table td { padding: .55rem .75rem; text-align: right; white-space: nowrap; }
.pd-table thead th { background: #f8fafc; font-size: .7rem; font-weight: 600; color: #64748b; border-bottom: 1px solid #eef0f3; }
.pd-table thead th.is-sub { font-weight: 500; }
.pd-table .is-left { text-align: left; }
.pd-table .is-center { text-align: center; }
.pd-table thead .is-blue { color: #1d4ed8; background: #eff6ff; } .pd-table thead .is-green { color: #15803d; background: #f0fdf4; } .pd-table thead .is-amber { color: #b45309; background: #fffbeb; }
.pd-dot { display: inline-block; width: 7px; height: 7px; margin-right: .35rem; border-radius: 9999px; vertical-align: middle; }
.pd-table tbody tr { border-bottom: 1px solid #f5f6f8; transition: background-color .15s; }
.pd-table tbody tr:hover { background: #f8fafc; }
.pd-table tbody td { color: #94a3b8; font-variant-numeric: tabular-nums; }
.pd-table tbody td.is-month { color: #0f172a; font-weight: 600; }
.pd-table td.has.is-blue { color: #1d4ed8; font-weight: 700; } .pd-table td.has.is-green { color: #15803d; font-weight: 700; } .pd-table td.has.is-amber { color: #b45309; font-weight: 700; background: #fffbeb80; }
.pd-table tr.is-now { background: #eff6ff80; }
.pd-table tr.is-now td.is-month { color: #042c57; }
.pd-table tr.is-future td { color: #d1d5db !important; font-weight: 400 !important; background: transparent !important; }
.pd-now { margin-left: .4rem; padding: .1rem .45rem; border-radius: 9999px; background: #042c57; color: #e8bf4a; font-size: .62rem; font-weight: 700; vertical-align: middle; }
.pd-table tfoot th, .pd-table tfoot td { padding: .7rem .75rem; background: #f8fafc; border-top: 2px solid #eef0f3; font-weight: 700; color: #0f172a; }
.pd-prog { display: flex; align-items: center; gap: .5rem; }
.pd-prog__bar { flex: 1; height: 6px; border-radius: 9999px; background: #f1f5f9; overflow: hidden; }
.pd-prog__bar .ppid-bar { display: block; height: 100%; border-radius: inherit; background: #0A6AC9; }
.pd-prog__bar .ppid-bar.is-full { background: #16a34a; }
.pd-prog__v { width: 2.4rem; text-align: right; font-size: .72rem; color: #64748b; }
.pd-note { display: flex; gap: .45rem; margin: .8rem 1.15rem 1.1rem; font-size: .72rem; line-height: 1.55; color: #94a3b8; }
.pd-note i { margin-top: .15rem; }

/* Kategori */
.pd-bars { display: grid; gap: .9rem; }
.pd-bars__lbl { display: flex; justify-content: space-between; gap: .5rem; margin-bottom: .35rem; font-size: .82rem; color: #475569; }
.pd-bars__lbl b { color: #0f172a; font-variant-numeric: tabular-nums; }
.pd-bars__track { display: block; height: 8px; border-radius: 9999px; background: #f1f5f9; overflow: hidden; }
.pd-bars__track .ppid-bar { display: block; height: 100%; border-radius: inherit; }
.pd-bars__fill--blue { background: linear-gradient(90deg, #0A6AC9, #3b82f6); }
.pd-bars__fill--amber { background: linear-gradient(90deg, #d4a73a, #f59e0b); }

/* Feed & akun */
.pd-feed { display: grid; gap: .25rem; }
.pd-feed__i { display: flex; align-items: center; gap: .7rem; padding: .55rem .6rem; margin: 0 -.6rem; border-radius: .8rem; transition: background-color .2s; }
.pd-feed__i:hover { background: #f8fafc; }
.pd-feed__txt { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.pd-feed__t { font-size: .82rem; color: #475569; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pd-feed__t b { color: #0f172a; font-weight: 600; }
.pd-feed__txt small, .pd-user__txt small { font-size: .72rem; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pd-av { width: 36px; height: 36px; flex-shrink: 0; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: .8rem; font-weight: 700; }
.pd-av--blue { background: #eff6ff; color: #1d4ed8; } .pd-av--purple { background: #f5f3ff; color: #6d28d9; } .pd-av--navy { background: #042c57; color: #e8bf4a; }
.pd-more { display: flex; align-items: center; justify-content: center; gap: .3rem; margin-top: .8rem; height: 38px; border-radius: 10px; border: 1px dashed #dbe3ee; font-size: .8rem; font-weight: 600; color: #0A6AC9; transition: background-color .2s, border-color .2s; }
.pd-more:hover { background: #eff6ff; border-color: #bfdbfe; }
.pd-upd { display: inline-flex; align-items: center; gap: .3rem; font-size: .72rem; }
.pd-acc { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .6rem; padding: 1rem 1.15rem 0; }
.pd-acc__i { padding: .65rem .8rem; border-radius: .85rem; background: #eff6ff; }
.pd-acc__i small { display: block; font-size: .7rem; font-weight: 600; color: #1d4ed8; }
.pd-acc__i b { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.1rem; font-weight: 700; color: #0f172a; }
.pd-acc__i.is-green { background: #f0fdf4; } .pd-acc__i.is-green small { color: #15803d; }
.pd-acc__i.is-gold { background: #fdf8ec; } .pd-acc__i.is-gold small { color: #a16207; }
.pd-users { display: grid; gap: .2rem; padding: .7rem 1.15rem 1rem; max-height: 340px; overflow-y: auto; }
.pd-user { display: flex; align-items: center; gap: .7rem; padding: .55rem .6rem; margin: 0 -.6rem; border-radius: .8rem; transition: background-color .2s; }
.pd-user:hover { background: #f8fafc; }
.pd-user__txt { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.pd-user__txt b { font-size: .82rem; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pd-user__date { display: inline-flex; align-items: center; gap: .25rem; }
.pd-user__date i { font-size: 10px; }
.pd-empty { padding: 1.6rem 1rem; text-align: center; color: #94a3b8; font-size: .8rem; }
.pd-empty i { font-size: 1.6rem; color: #cbd5e1; margin-bottom: .4rem; }
.pd-empty.is-error, .pd-empty.is-error i { color: #dc2626; }
.pd-empty code { padding: .05rem .3rem; border-radius: 4px; background: #f1f5f9; color: #475569; }

/* Animasi bilah */
.ppid-bar { width: 0; transition: width .9s cubic-bezier(.22,1,.36,1); }
.ppid-bar.is-in { width: var(--w); }
@media (prefers-reduced-motion: reduce) {
    .pd-q, .pd-q:hover, .pd-card, .pd-card:hover { transform: none; transition: none; }
    .ppid-bar { transition: none; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var monthly = @json($monthly);
    var statusData = @json($statusChart);
    var labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    var series = [
        { key: 'pemohon',   label: 'Permohonan', color: '#0A6AC9' },
        { key: 'keberatan', label: 'Keberatan',  color: '#7c3aed' }
    ];
    var fmt = function (n) { return Number(n).toLocaleString('id-ID'); };

    // Animasi bilah
    requestAnimationFrame(function () {
        document.querySelectorAll('.ppid-bar').forEach(function (el) { el.classList.add('is-in'); });
    });

    // Angka berjalan
    if (!reduce) {
        document.querySelectorAll('[data-countup]').forEach(function (el) {
            var target = parseInt(el.dataset.countup, 10) || 0, start = null;
            var step = function (ts) {
                if (!start) start = ts;
                var p = Math.min(1, (ts - start) / 900);
                el.textContent = fmt(Math.round(target * (1 - Math.pow(1 - p, 3))));
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
    }

    // ── Unduh rekap bulanan (CSV) ─────────────────
    var rekap = @json($rekap);
    var jenisNama = { pemohon: 'permohonan', pengaduan: 'pengaduan', keberatan: 'keberatan' };
    window.ppidRekapCsv = function (jenis) {
        var rk = rekap[jenis]; if (!rk) return;
        var head = ['Bulan', 'Masuk'].concat(rk.final.map(function (f) { return 'Keluar - ' + f.label; }), ['Total Keluar', 'Belum Selesai']);
        var lines = [head];
        rk.rows.forEach(function (r) {
            lines.push([r.bulan, r.masuk].concat(rk.final.map(function (f) { return r.keluar[f.key]; }), [r.total_keluar, r.belum]));
        });
        lines.push(['Total {{ $year }}', rk.total.masuk].concat(rk.final.map(function (f) { return rk.total.keluar[f.key]; }), [rk.total.total_keluar, rk.total.belum]));
        var csv = '﻿' + lines.map(function (row) { return row.map(function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; }).join(';'); }).join('\r\n');
        var a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
        a.download = 'rekap-bulanan-' + jenisNama[jenis] + '-{{ $year }}.csv';
        document.body.appendChild(a); a.click(); a.remove();
    };

    if (!window.Chart) return;
    Chart.defaults.font.family = "'Instrument Sans', ui-sans-serif, system-ui, sans-serif";
    Chart.defaults.color = '#94a3b8';

    // ── Grafik bulanan ─────────────────────────────
    var current = 'all', chartType = 'bar', monthlyChart;
    var sub = document.getElementById('ppidChartSub');
    var totalEl = document.getElementById('ppidChartTotal');
    var canvas = document.getElementById('ppidMonthlyChart');

    function gradient(color) {
        var ctx = canvas.getContext('2d'), g = ctx.createLinearGradient(0, 0, 0, canvas.clientHeight || 290);
        g.addColorStop(0, color + '55'); g.addColorStop(1, color + '00');
        return g;
    }

    function buildMonthly() {
        if (monthlyChart) monthlyChart.destroy();
        var active = series.filter(function (s) { return current === 'all' || current === s.key; });
        monthlyChart = new Chart(canvas, {
            type: chartType,
            data: {
                labels: labels,
                datasets: active.map(function (s) {
                    return {
                        label: s.label, data: monthly[s.key],
                        backgroundColor: chartType === 'bar' ? s.color : gradient(s.color),
                        hoverBackgroundColor: s.color,
                        borderColor: s.color, borderWidth: chartType === 'bar' ? 0 : 2.5, borderRadius: 7, borderSkipped: false, maxBarThickness: 18,
                        tension: 0.4, fill: chartType === 'line', pointRadius: 0, pointHoverRadius: 5,
                        pointBackgroundColor: '#fff', pointBorderColor: s.color, pointBorderWidth: 2
                    };
                })
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                animation: reduce ? false : { duration: 700 },
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', align: 'end', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 7, boxHeight: 7, font: { size: 11 } } },
                    tooltip: { backgroundColor: '#042c57', padding: 10, cornerRadius: 10, titleFont: { weight: '600' },
                               callbacks: { label: function (c) { return ' ' + c.dataset.label + ': ' + fmt(c.parsed.y) + ' masuk'; } } }
                },
                scales: {
                    x: { grid: { display: false }, border: { display: false } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, border: { display: false }, grid: { color: 'rgba(148,163,184,.15)' } }
                }
            }
        });
        var total = active.reduce(function (sum, s) { return sum + monthly[s.key].reduce(function (a, b) { return a + b; }, 0); }, 0);
        totalEl.textContent = fmt(total);
        sub.textContent = (current === 'all' ? 'Permohonan dan keberatan' : active[0].label) + ' tahun {{ $year }}';
    }

    function setActive(selector, btn) {
        document.querySelectorAll(selector).forEach(function (b) {
            b.classList.toggle('chart-tab-active', b === btn);
            b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
        });
    }
    document.querySelectorAll('[data-ppid-tab]').forEach(function (btn) {
        btn.addEventListener('click', function () { current = btn.dataset.ppidTab; setActive('[data-ppid-tab]', btn); buildMonthly(); });
    });
    document.querySelectorAll('[data-ppid-type]').forEach(function (btn) {
        btn.addEventListener('click', function () { chartType = btn.dataset.ppidType; setActive('[data-ppid-type]', btn); buildMonthly(); });
    });
    buildMonthly();

    // ── Diagram status ─────────────────────────────
    var statusChart, legend = document.getElementById('ppidStatusLegend'), statusTotal = document.getElementById('ppidStatusTotal');
    function buildStatus(key) {
        var d = statusData[key], total = d.data.reduce(function (a, b) { return a + b; }, 0);
        if (statusChart) statusChart.destroy();
        statusChart = new Chart(document.getElementById('ppidStatusChart'), {
            type: 'doughnut',
            data: { labels: d.labels, datasets: [{ data: total ? d.data : [1], backgroundColor: total ? d.colors : ['#e5e7eb'], borderWidth: 3, borderColor: '#fff', borderRadius: 6, hoverOffset: 6 }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '74%', animation: reduce ? false : { duration: 600 },
                plugins: { legend: { display: false }, tooltip: { enabled: total > 0, backgroundColor: '#042c57', cornerRadius: 10 } } }
        });
        statusTotal.textContent = fmt(total);
        legend.innerHTML = d.labels.map(function (l, i) {
            var pct = total ? Math.round(d.data[i] / total * 100) : 0;
            return '<li><span style="display:flex;align-items:center;gap:.5rem;color:#475569">'
                + '<span style="width:9px;height:9px;border-radius:3px;background:' + d.colors[i] + '"></span>' + l + '</span>'
                + '<span style="font-variant-numeric:tabular-nums"><strong style="color:#0f172a">' + fmt(d.data[i]) + '</strong> <span style="color:#94a3b8;font-size:.72rem">(' + pct + '%)</span></span></li>';
        }).join('');
    }
    document.querySelectorAll('[data-status-tab]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('[data-status-tab]').forEach(function (b) {
                b.classList.toggle('status-tab-active', b === btn);
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
            buildStatus(btn.dataset.statusTab);
        });
    });
    buildStatus('pemohon');
})();
</script>
@endpush
