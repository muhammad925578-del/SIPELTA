@extends('layouts.guru')

@section('title', 'SIPELTA | Riwayat Pelaporan')

@section('content')
    <div class="guru-page-heading guru-heading-compact">
        <div>
            <span class="guru-kicker">KEDISIPLINAN · RIWAYAT PELAPORAN</span>
            <h1>Riwayat Pelaporan</h1>
            <p>Catatan laporan pelanggaran yang disampaikan Tim OSIS dan Guru Piket.</p>
        </div>
        <button class="guru-button guru-button-light" data-toast="Rekap riwayat pelaporan siap diekspor.">⇩ Ekspor Riwayat</button>
    </div>

    <section class="guru-stat-grid guru-history-stats">
        <article class="guru-stat-card"><div class="guru-stat-title">Total Laporan Tercatat</div><strong>5 <small>Laporan</small></strong><p>Hari ini · 11 Maret 2026</p></article>
        <article class="guru-stat-card"><div class="guru-stat-title">Laporan dari OSIS</div><strong>3 <small>Laporan</small></strong><p>Temuan pemeriksaan siswa</p></article>
        <article class="guru-stat-card"><div class="guru-stat-title">Laporan Guru Piket</div><strong>2 <small>Laporan</small></strong><p>Hasil pencatatan piket</p></article>
    </section>

    <section class="guru-panel guru-history-filters guru-report-history-filters">
        <div class="guru-filter-grid">
            <label class="guru-inline-search">⌕ <input type="search" placeholder="Cari ID, siswa, atau pelapor..." data-table-search></label>
            <select aria-label="Filter sumber laporan" data-report-source-filter>
                <option value="">Semua Sumber</option>
                <option value="OSIS">Tim OSIS</option>
                <option value="Guru Piket">Guru Piket</option>
            </select>
            <select aria-label="Filter kelas"><option>Semua Kelas</option><option>XI IPA 2</option><option>XII IPS 1</option><option>X-1</option><option>X-3</option></select>
            <select aria-label="Kategori laporan"><option>Semua Kategori</option><option>Kerapihan &amp; Atribut</option><option>Keterlambatan</option><option>Barang Bawaan</option></select>
        </div>
    </section>

    <section class="guru-panel guru-table-panel">
        <div class="guru-panel-heading">
            <div><h2>Daftar Riwayat Laporan <span class="guru-count-badge">5 Laporan</span></h2><p>Arsip laporan OSIS dan hasil pencatatan Guru Piket</p></div>
            <span class="guru-live-label">Status: Tercatat</span>
        </div>
        <div class="guru-table-wrap">
            <table class="guru-table guru-history-table" data-filter-table>
                <thead><tr><th>Waktu &amp; ID Laporan</th><th>Siswa &amp; Kelas</th><th>Sumber &amp; Pelapor</th><th>Kategori</th><th>Uraian Laporan</th><th>Status</th></tr></thead>
                <tbody>
                    <tr data-report-source="OSIS"><td>11 Mar 2026<small>07:15 WIB · #LAP-OSIS-051</small></td><td><strong>Rizki Pratama</strong><small>XI IPA 2</small></td><td>Tim OSIS<small>Kevin Pratama</small></td><td>Kerapihan &amp; Atribut</td><td>Seragam tidak rapi</td><td><span class="guru-status guru-status-success">Tercatat</span></td></tr>
                    <tr data-report-source="OSIS"><td>11 Mar 2026<small>07:22 WIB · #LAP-OSIS-052</small></td><td><strong>Dimas Aditya</strong><small>XII IPS 1</small></td><td>Tim OSIS<small>Aulia Rahma</small></td><td>Kerapihan &amp; Atribut</td><td>Tidak memakai dasi</td><td><span class="guru-status guru-status-success">Tercatat</span></td></tr>
                    <tr data-report-source="OSIS"><td>11 Mar 2026<small>07:35 WIB · #LAP-OSIS-053</small></td><td><strong>Nadia Putri Lestari</strong><small>X-1</small></td><td>Tim OSIS<small>Siti Rahma</small></td><td>Kerapihan &amp; Atribut</td><td>Kaos kaki pendek</td><td><span class="guru-status guru-status-success">Tercatat</span></td></tr>
                    <tr data-report-source="Guru Piket"><td>11 Mar 2026<small>08:10 WIB · #LAP-PIKET-018</small></td><td><strong>Aldi Firmansyah</strong><small>X-3</small></td><td>Guru Piket<small>Budi Santoso</small></td><td>Barang Bawaan</td><td>Pemeriksaan barang bawaan</td><td><span class="guru-status guru-status-success">Tercatat</span></td></tr>
                    <tr data-report-source="Guru Piket"><td>11 Mar 2026<small>08:25 WIB · #LAP-PIKET-019</small></td><td><strong>Ahmad Fauzi</strong><small>XI IPS 3</small></td><td>Guru Piket<small>Bu Rina Marlina</small></td><td>Keterlambatan</td><td>Terlambat 18 menit di gerbang</td><td><span class="guru-status guru-status-success">Tercatat</span></td></tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
