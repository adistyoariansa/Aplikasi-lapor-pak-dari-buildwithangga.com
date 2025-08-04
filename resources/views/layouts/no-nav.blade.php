<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('assets/app/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/app/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        .custom-swal-popup {
            border-top: 5px solid #28a745 !important;
            margin-top: 20px;
            width: 400px;
        }
        .custom-swal-title {
            color: #28a745 !important;
            font-size: 1.2rem !important;
            font-weight: 600 !important;
        }
        .custom-swal-icon {
            color: #28a745 !important;
            border-color: #28a745 !important;
        }
    </style>
</head>

<body>
    <div class="max-w-screen-sm mx-auto bg-white min-vh-100 p-3">
        @yield('content')
    </div>

    <!-- Load semua library utama terlebih dahulu -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Section untuk custom scripts dari child views -->
    @yield('scripts')

    <!-- Load script custom setelah yield -->
    <script src="{{ asset('assets/app/js/take.js') }}"></script>
    <script src="{{ asset('assets/app/js/report.js') }}"></script>

    <!-- Script untuk handle semua flash message dan redirect -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle redirect dari controller
            @if(session('status') === 'success_report')
                window.location.href = "{{ route('report.success') }}";
                return; // Hentikan eksekusi lainnya
            @endif

            // Handle success message
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '{{ session('success') }}',
                    position: 'top',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    background: 'white',
                    backdrop: false,
                    customClass: {
                        popup: 'custom-swal-popup',
                        title: 'custom-swal-title',
                        icon: 'custom-swal-icon'
                    }
                });
            @endif

            // Handle error message
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: '{{ session('error') }}',
                    position: 'top',
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif
        });
    </script>
</body>
</html>