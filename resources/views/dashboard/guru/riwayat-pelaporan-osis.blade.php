@extends('layouts.guru')

@section('title', 'SIPELTA | Riwayat Pelaporan OSIS')

@section('content')
    <div class="guru-page-heading guru-heading-compact">
        <div><span class="guru-kicker">KEDISIPLINAN · LAPORAN OSIS</span><h1>Riwayat Pelaporan dari OSIS</h1><p>Daftar laporan pemeriksaan yang dikirim oleh tim OSIS.</p></div>
    </div>
    @if (session('status'))<div class="notice success">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="notice error">{{ $errors->first() }}</div>@endif

    <section class="guru-panel guru-filter-panel">
        <label class="guru-inline-search">⌕ <input type="search" placeholder="Cari nama, NIS, kategori, atau catatan..." data-table-search></label>
    </section>

    <section class="guru-panel guru-table-panel">
        <div class="guru-panel-heading"><div><h2>Riwayat Laporan OSIS</h2><p>Menampilkan maksimal 100 laporan terbaru, diurutkan berdasarkan waktu kejadian.</p></div><span class="guru-count-badge">{{ $reports->count() }}</span></div>
        <div class="guru-table-wrap">
            <table class="guru-table guru-queue-table" data-filter-table>
                <thead><tr><th>Waktu</th><th>Siswa</th><th>Pelapor</th><th>Kategori &amp; Temuan</th><th>Bukti</th></tr></thead>
                <tbody>
                    @forelse ($reports as $report)
                        @php($reportFindings = $report->inspection_id ? $inspectionFindings->get($report->inspection_id, collect()) : collect())
                        @php($reportEvidence = $report->inspection_id ? $inspectionEvidence->get($report->inspection_id, collect()) : collect())
                        <tr data-report-status="{{ $report->status }}">
                            <td>{{ \Illuminate\Support\Carbon::parse($report->occurred_at)->format('d M Y H:i') }}<small>#{{ $report->id }}</small></td>
                            <td><strong>{{ $report->student_name }}</strong><small>{{ $report->class_name ?? '—' }} · NIS {{ $report->nis }}</small></td>
                            <td>{{ $report->reporter_name ?? '—' }}</td>
                            <td><strong>{{ $report->category_name }}</strong><small>{{ $report->description ?: '—' }}</small>
                                @foreach ($reportFindings->where('is_compliant', false) as $finding)<small>{{ $finding->criterion_label }}@if ($finding->details): {{ $finding->details }}@endif</small>@endforeach
                                <span class="guru-point-badge">+{{ number_format($report->points) }} poin</span>
                            </td>
                            <td>
                                @forelse ($reportEvidence as $photo)
                                    <a class="guru-text-button" href="{{ route('inspection-evidence.show', $photo->id) }}" target="_blank" rel="noopener">{{ $photo->original_name }}</a>
                                @empty
                                    —
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada riwayat pelaporan dari OSIS.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
