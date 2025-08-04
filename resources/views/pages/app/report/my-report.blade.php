@extends('layouts.app')

@section('title', 'laporanmu')

@section('content')

<ul class="nav nav-tabs" id="filter-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ request('status', 'delivered') === 'delivered' ? 'active' : '' }}"
           href="{{ url()->current() }}?status=delivered" 
           id="terkirim-tab" 
           role="tab">
            Terkirim
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ request('status') === 'in_process' ? 'active' : '' }}"
           href="{{ url()->current() }}?status=in_process" 
           id="diproses-tab" 
           role="tab">
            Diproses
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ request('status') === 'completed' ? 'active' : '' }}"
           href="{{ url()->current() }}?status=completed" 
           id="selesai-tab" 
           role="tab">
            Selesai
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ request('status') === 'rejected' ? 'active' : '' }}"
           href="{{ url()->current() }}?status=rejected" 
           id="ditolak-tab" 
           role="tab">
            Ditolak
        </a>
    </li>
</ul>

<div class="tab-content" id="myTabContent">
    {{-- Memuat card laporan yang bisa digunakan kembali --}}
    @php
    $reportCard = function($report) {
        $lastStatus = $report->reportStatuses->last();
        
        $html = '<div class="card p-3 mb-3">';
        
        if ($report->image) {
            $html .= '<img src="' . e(asset('storage/' . $report->image)) . '" class="card-img-top" alt="Foto Laporan">';
        }
        
        $html .= '<h5 class="card-title mt-3">' . e($report->title) . '</h5>
                  <p class="card-text">' . e($report->description) . '</p>';
        
        if ($lastStatus && $lastStatus->image) {
            $html .= '<hr>
                     <p class="card-text"><small class="text-muted">Gambar Hasil:</small></p>
                     <img src="' . e(asset('storage/' . $lastStatus->image)) . '" class="card-img-bottom" alt="Gambar Hasil">';
        }
        
        $html .= '<p class="card-text mt-3"><small class="text-muted">Status: ' . e($lastStatus->status ?? 'N/A') . '</small></p>
                 <p class="card-text"><small class="text-muted">Tanggal: ' . $report->created_at->format('d M Y') . '</small></p>
                 </div>';
        
        return $html;
    };
    @endphp

    <div class="tab-pane fade {{ request('status', 'delivered') === 'delivered' ? 'show active' : '' }}" id="terkirim-tab-pane" role="tabpanel" aria-labelledby="terkirim-tab" tabindex="0">
        <div class="d-flex flex-column gap-3 mt-3">
            @forelse ($reports as $report)
                {!! $reportCard($report) !!}
            @empty
                <div class="d-flex flex-column justify-content-center align-items-center" style="height: 75vh" id="no-reports">
                    <div id="lottie"></div>
                    <h5 class="mt-3">Belum ada laporan</h5>
                    <a href="{{ route('report.create') }}" class="btn btn-primary py-2 px-4 mt-3">
                        Buat Laporan
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <div class="tab-pane fade {{ request('status') === 'in_process' ? 'show active' : '' }}" id="diproses-tab-pane" role="tabpanel" aria-labelledby="diproses-tab" tabindex="0">
        <div class="d-flex flex-column gap-3 mt-3">
            @forelse ($reports as $report)
                {!! $reportCard($report) !!}
            @empty
                <div class="d-flex flex-column justify-content-center align-items-center" style="height: 75vh" id="no-reports">
                    <div id="lottie-diproses"></div> {{-- Menggunakan ID unik --}}
                    <h5 class="mt-3">Tidak ada laporan yang diproses</h5>
                </div>
            @endforelse
        </div>
    </div>

    <div class="tab-pane fade {{ request('status') === 'completed' ? 'show active' : '' }}" id="selesai-tab-pane" role="tabpanel" aria-labelledby="selesai-tab" tabindex="0">
        <div class="d-flex flex-column gap-3 mt-3">
            @forelse ($reports as $report)
                {!! $reportCard($report) !!}
            @empty
                <div class="d-flex flex-column justify-content-center align-items-center" style="height: 75vh" id="no-reports">
                    <div id="lottie-selesai"></div> {{-- Menggunakan ID unik --}}
                    <h5 class="mt-3">Tidak ada laporan yang selesai</h5>
                </div>
            @endforelse
        </div>
    </div>

    <div class="tab-pane fade {{ request('status') === 'rejected' ? 'show active' : '' }}" id="ditolak-tab-pane" role="tabpanel" aria-labelledby="ditolak-tab" tabindex="0">
        <div class="d-flex flex-column gap-3 mt-3">
            @forelse ($reports as $report)
                {!! $reportCard($report) !!}
            @empty
                <div class="d-flex flex-column justify-content-center align-items-center" style="height: 75vh" id="no-reports">
                    <div id="lottie-ditolak"></div> {{-- Menggunakan ID unik --}}
                    <h5 class="mt-3">Tidak ada laporan yang ditolak</h5>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js"></script></script>
<script>
    // Inisialisasi animasi Lottie hanya untuk tab yang aktif
    document.addEventListener('DOMContentLoaded', function() {
        var activeTabId = document.querySelector('.nav-link.active').getAttribute('id');
        var lottieId = 'lottie'; // ID default untuk tab "Terkirim"
        
        if (activeTabId === 'diproses-tab') {
            lottieId = 'lottie-diproses';
        } else if (activeTabId === 'selesai-tab') {
            lottieId = 'lottie-selesai';
        } else if (activeTabId === 'ditolak-tab') {
            lottieId = 'lottie-ditolak';
        }

        var container = document.getElementById(lottieId);
        if (container) {
            bodymovin.loadAnimation({
                container: container,
                renderer: 'svg',
                loop: true,
                autoplay: true,
                path: '{{asset('assets/app/lottie/not-found.json')}}'
            });
        }
    });
</script>
@endsection