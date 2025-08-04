@extends('layouts.no-nav')

@section('title', 'Laporan Berhasil Dikirim')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center vh-75">
    @if(session('report_id'))
        <div class="alert alert-success mb-3 animate__animated animate__fadeIn">
            Laporan #{{ session('report_id') }} berhasil dikirim!
            <div class="text-muted small mt-1">
               
            </div>
        </div>
    @endif
    
    <div id="lottie" style="width: 200px; height: 200px;"></div>
    
    <h6 class="fw-bold text-center mb-2 mt-3">Yeay! Laporan kamu berhasil dibuat</h6>
    
    <a href="{{ route('report.myreport', ['status'=>'delivered']) }}" class="btn btn-primary py-2 px-4 mt-3">
        Lihat Laporan
    </a>
</div>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js"></script>
    <script>
        var animation = bodymovin.loadAnimation({
            container: document.getElementById('lottie'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: '{{asset('assets/app/lottie/success.json')}}'
        })
    </script>
@endsection