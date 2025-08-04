@extends('layouts.no-nav')
@section('title', 'preview foto')

@section('content')
<h3 class="mb-3">Laporkan segera masalahmu di sini!</h3>

        <p class="text-description">Isi form dibawah ini dengan baik dan benar sehingga kami dapat memvalidasi dan
            menangani
            laporan anda
            secepatnya</p>

        <form action="{{route('report.store')}}" method="POST" class="mt-4" enctype="multipart/form-data" >
            @csrf
         <input type="hidden" id="lat" name="lat" value="{{ old('lat') }}">
         <input type="hidden" id="lng" name="lng" value="{{ old('lng') }}">

            <div class="mb-3">
                <label for="title" class="form-label">Judul Laporan</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                 value ="{{old ('title')}}">

                @error('title')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror

            </div>

            <div class="mb-3">
                <label for="report_category_id" class="form-label">Kategori Laporan</label>

                <select class="form-select  @error('report_category_id') is-invalid @enderror" id="report_category_id" name="report_category_id">
                    @foreach ($categories as $category)
                    <option value="{{$category->id}}"  @if(old('report_category_id') == $category->id) selected @endif>
                        {{$category->name}}
                    </option>
                    @endforeach
                </select>
            </select>

                @error('report_category_id')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror


            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Bukti Laporan</label>
                <button type="button" id="upload-btn" class="btn btn-secondary mb-2">Pilih Gambar</button>
                <input type="file" class="form-control
                 @error('image') is-invalid @enderror" id="image" name="image" style="display: none">
                <img alt="image" id="image-preview" class="img-fluid rounded-2 mb-3 border" style="display: none;">

                @error('image')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror

            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Ceritakan Laporan Kamu</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5"></textarea>

                @error('description')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="map" class="form-label">Lokasi Laporan</label>
                <div id="map"></div>
            </div>

    
            <div class="mb-3">
                <label for="address" class="form-label">Alamat Lengkap</label>
                <textarea type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address"  rows="3">{{ old('address') }}</textarea>

                @error('address')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror

            </div>

            <button class="btn btn-primary w-100 mt-2" type="submit" color="primary">
                laporkan
            </button>
        </form>
@endsection

@section('scripts')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ================ IMAGE UPLOAD ================
    const imageInput = document.getElementById('image');
    const uploadBtn = document.getElementById('upload-btn');
    const imagePreview = document.getElementById('image-preview');
    
    // Load image from localStorage if exists
    const savedImage = localStorage.getItem('image');
    if (savedImage) {
        setFileInputFromBase64(savedImage);
    }
    
    // Handle upload button click
    uploadBtn?.addEventListener('click', function() {
        imageInput?.click();
    });
    
    // Handle file selection
    imageInput?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        // Validate file type
        if (!file.type.match('image.*')) {
            alert('Only image files are allowed (JPEG, PNG)');
            return;
        }
        
        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            alert('Maximum file size is 2MB');
            return;
        }
        
        // Display preview
        const reader = new FileReader();
        reader.onload = function(e) {
            imagePreview.src = e.target.result;
            imagePreview.style.display = 'block';
            localStorage.setItem('image', e.target.result);
        };
        reader.readAsDataURL(file);
    });
    
    // Convert base64 to File object
    function setFileInputFromBase64(base64) {
        if (!base64) return;
        
        try {
            const blob = base64ToBlob(base64, 'image/jpeg');
            const file = new File([blob], 'uploaded_image.jpg', {type: 'image/jpeg'});
            
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            if (imageInput) {
                imageInput.files = dataTransfer.files;
            }
            
            imagePreview.src = base64;
            imagePreview.style.display = 'block';
        } catch (error) {
            console.error('Error processing image:', error);
        }
    }
    
    function base64ToBlob(base64, mime) {
        const byteString = atob(base64.split(',')[1]);
        const ab = new ArrayBuffer(byteString.length);
        const ia = new Uint8Array(ab);
        
        for (let i = 0; i < byteString.length; i++) {
            ia[i] = byteString.charCodeAt(i);
        }
        
        return new Blob([ab], {type: mime});
    }
    
    // ================ MAP FUNCTIONALITY ================
    // Initialize map only if element exists
    const mapElement = document.getElementById('map');
    if (mapElement) {
        const map = L.map('map').setView([-6.2088, 106.8456], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        
        let marker;
        map.on('click', function(e) {
            if (marker) {
                map.removeLayer(marker);
            }
            
            marker = L.marker(e.latlng).addTo(map);
            
            // Update form coordinates
            const latInput = document.getElementById('lat');
            const lngInput = document.getElementById('lng');
            if (latInput && lngInput) {
                latInput.value = e.latlng.lat.toFixed(6);
                lngInput.value = e.latlng.lng.toFixed(6);
            }
            
            // Reverse geocoding
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${e.latlng.lat}&lon=${e.latlng.lng}`)
                .then(response => response.json())
                .then(data => {
                    const addressInput = document.getElementById('address');
                    if (addressInput) {
                        addressInput.value = data.display_name || '';
                    }
                })
                .catch(error => {
                    console.error('Geocoding error:', error);
                });
        });
        
        // Load old coordinates if available
        @if(old('lat') && old('lng'))
            const oldCoords = [{{ old('lat') }}, {{ old('lng') }}];
            marker = L.marker(oldCoords).addTo(map);
            map.setView(oldCoords, 15);
        @endif
    }
});
</script>

@endsection