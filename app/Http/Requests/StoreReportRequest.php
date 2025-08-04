<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth; // Penting: tambahkan ini jika belum ada

class StoreReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Pastikan hanya user yang terautentikasi yang bisa membuat laporan.
        // Jika Anda memiliki role 'resident', Anda bisa periksa juga.
        // Umumnya, jika route sudah dilindungi middleware 'auth', return true di sini sudah cukup.
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // **PERBAIKAN 1: Hapus 'resident_id' dari sini.**
            // 'resident_id' tidak dikirim dari form HTML dan diisi langsung di controller.
            // Memvalidasinya di sini tidak perlu dan bisa menyebabkan masalah.

            'report_category_id' => 'required|exists:report_categories,id', // Pastikan kategori yang dipilih ada di database
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            // **PERBAIKAN 2: Validasi gambar yang lebih lengkap dan aman.**
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Wajib, harus gambar, format tertentu, maks 2MB

            // **PERBAIKAN 3: Ubah 'latitude'/'longitude' menjadi 'lat'/'lng' (sesuai HTML Anda).**
            // **PERBAIKAN 4: Gunakan 'numeric' dan tambahkan batasan geografis yang valid.**
            'lat' => 'required|numeric|between:-90,90',     // Latitude: wajib, angka, antara -90 dan 90
            'lng' => 'required|numeric|between:-180,180',   // Longitude: wajib, angka, antara -180 dan 180

            // **PERBAIKAN 5: Tambahkan batasan panjang untuk 'address'.**
            'address' => 'required|string|max:500' // Wajib, teks, maks 500 karakter
        ];

    }

}