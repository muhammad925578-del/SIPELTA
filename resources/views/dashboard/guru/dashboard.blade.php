@extends('layouts.guru')

@section('title', 'SIPELTA | Dashboard Guru')

@section('content')
    <div class="guru-page-heading">
        <div>
            <div class="guru-date-line"><span>{{ now()->translatedFormat('l, d F Y') }}</span><span>Tahun Ajaran {{ now()->format('Y') }}/{{ now()->addYear()->format('Y') }} Genap</span></div>
            <h1>Selamat datang, {{ session('supabase_user.full_name', 'Bu Rina Marlina, S.Pd.') }}</h1>
            <p>Guru Bimbingan Konseling &amp; Koordinator Tim Tata Tertib Harian</p>
        </div>
    </div>

    @if (session('status'))
        <div class="notice success" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 8px; background: #e6f6ee; color: #166534;">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice error" style="margin-bottom: 16px; padding: 12px 16px; border-radius: 8px; background: #fef2f2; color: #991b1b;">{{ $errors->first() }}</div>
    @endif

    <section class="guru-stat-grid">
        <article class="guru-stat-card"><div class="guru-stat-title">Keterlambatan Hari Ini <span>◷</span></div><strong>{{ number_format($lateToday ?? 14) }} <small>Siswa</small></strong></article>
        <article class="guru-stat-card"><div class="guru-stat-title">Pemeriksaan Barang Hari Ini <span>▤</span></div><strong>{{ number_format($itemsToday ?? 6) }} <small>Siswa</small></strong></article>
        <article class="guru-stat-card guru-stat-warning"><div class="guru-stat-title">Prioritas Tindakan <span>!</span></div><strong>{{ number_format($pendingReports ?? 5) }} <small>Laporan Temuan</small></strong></article>
        <article class="guru-stat-card"><div class="guru-stat-title">Barang Sitaan Belum Diambil <span>♙</span></div><strong>{{ number_format($itemsHeld ?? 8) }} <small>Barang</small></strong></article>
    </section>

    <section class="guru-dashboard-columns guru-dashboard-columns-wide">
        <article class="guru-panel">
            <div class="guru-panel-heading"><div><h2>Pelaporan OSIS Terbaru</h2><p>Riwayat laporan pemeriksaan yang dikirim oleh tim OSIS.</p></div><a class="guru-button guru-button-primary" href="{{ route('guru.page', 'riwayat-pelaporan-osis') }}">Lihat Riwayat</a></div>
            <div class="guru-table-wrap">
                <table class="guru-table" data-filter-table>
                    <thead><tr><th>Waktu</th><th>Pelapor</th><th>Siswa</th><th>Kelas</th><th>Jenis Temuan</th></tr></thead>
                    <tbody>
                        @forelse ($reports ?? [] as $report)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($report->occurred_at)->format('H:i') }}</td>
                                <td>{{ $report->reporter_name ?? 'Petugas' }}</td>
                                <td>{{ $report->student_name }}</td>
                                <td>{{ $report->class_name ?? '—' }}</td>
                                <td>
                                    {{ $report->category_name }}
                                    @if ($report->inspection_id)
                                        <ul style="margin: 4px 0 0; padding-left: 16px; font-size: 0.72rem;">
                                            @foreach ($inspectionFindings->get($report->inspection_id, collect())->where('is_compliant', false) as $finding)
                                                <li>{{ $finding->criterion_label }}@if ($finding->details): {{ $finding->details }}@endif</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Belum ada riwayat pelaporan dari OSIS.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a class="guru-panel-link" href="{{ route('guru.page', 'riwayat-pelaporan-osis') }}">Buka riwayat lengkap →</a>
        </article>
    </section>

    {{-- Formulir Operasional Database Backend --}}
    <section class="dashboard-grid operation-forms" style="margin-top: 24px; display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">
        <article class="guru-panel" id="form-laporan">
            <div class="guru-panel-heading"><div><h2>Catat Laporan Pelanggaran</h2><p>Formulir pencatatan pelanggaran langsung ke database.</p></div></div>
            <form method="POST" action="{{ route('reports.store') }}" class="guru-form" style="display: grid; gap: 10px;">
                @csrf
                <label for="report-student">Siswa</label>
                <select id="report-student" name="student_id" required style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">
                    <option value="">Pilih siswa</option>
                    @foreach ($students ?? [] as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>{{ $student->full_name }} ({{ $student->nis }})</option>
                    @endforeach
                </select>
                <label for="report-category">Kategori</label>
                <select id="report-category" name="category_id" required style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories ?? [] as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }} ({{ $category->points }} poin)</option>
                    @endforeach
                </select>
                <label for="report-occurred-at">Waktu kejadian</label>
                <input id="report-occurred-at" name="occurred_at" type="datetime-local" value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}" required style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">
                <label for="report-description">Keterangan kejadian</label>
                <textarea id="report-description" name="description" rows="3" maxlength="5000" placeholder="Jelaskan kronologi kejadian..." style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">{{ old('description') }}</textarea>
                <button class="guru-button guru-button-primary" type="submit">Simpan Laporan</button>
            </form>
        </article>

        <article class="guru-panel" id="form-sitaan">
            <div class="guru-panel-heading"><div><h2>Catat Barang Sitaan</h2><p>Catat barang yang disita saat pemeriksaan.</p></div></div>
            <form method="POST" action="{{ route('confiscated-items.store') }}" class="guru-form" style="display: grid; gap: 10px;">
                @csrf
                <label for="confiscate-student">Siswa pemilik barang</label>
                <select id="confiscate-student" name="student_id" required style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">
                    <option value="">Pilih siswa</option>
                    @foreach ($students ?? [] as $student)
                        <option value="{{ $student->id }}">{{ $student->full_name }} ({{ $student->nis }})</option>
                    @endforeach
                </select>
                <label for="item-name">Nama barang</label>
                <input id="item-name" name="item_name" maxlength="255" placeholder="Contoh: Smartphone saat KBM" required style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">
                <label for="item-occurred-at">Waktu penyitaan</label>
                <input id="item-occurred-at" name="confiscated_at" type="datetime-local" value="{{ old('confiscated_at', now()->format('Y-m-d\TH:i')) }}" required style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">
                <label for="item-description">Keterangan / Lokasi penyimpanan</label>
                <textarea id="item-description" name="description" rows="2" maxlength="5000" placeholder="Contoh: Disimpan di lemari BK" style="padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;"></textarea>
                <button class="guru-button guru-button-primary" type="submit">Catat Barang Disita</button>
            </form>
        </article>
    </section>

    @if (!empty($heldItems) && $heldItems->isNotEmpty())
        <section class="guru-panel" style="margin-top: 24px;">
            <div class="guru-panel-heading"><div><h2>Barang Sitaan Aktif</h2><p>Daftar barang yang masih disimpan dan dapat dikembalikan.</p></div></div>
            <div class="guru-table-wrap">
                <table class="guru-table">
                    <thead><tr><th>Waktu</th><th>Nama Barang</th><th>Pemilik</th><th>Aksi Pengembalian</th></tr></thead>
                    <tbody>
                        @foreach ($heldItems as $item)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($item->confiscated_at)->format('d M Y H:i') }}</td>
                                <td><strong>{{ $item->item_name }}</strong></td>
                                <td>{{ $item->student_name }}</td>
                                <td>
                                    <form method="POST" action="{{ route('confiscated-items.return', $item->id) }}" style="display: flex; gap: 6px;">
                                        @csrf @method('PATCH')
                                        <input name="returned_to" placeholder="Nama penerima" required style="padding: 4px 8px; border-radius: 4px; border: 1px solid #cbd5e1; font-size: 0.72rem;">
                                        <button class="guru-button guru-button-light" type="submit" style="padding: 4px 8px; font-size: 0.72rem;">Kembalikan</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
