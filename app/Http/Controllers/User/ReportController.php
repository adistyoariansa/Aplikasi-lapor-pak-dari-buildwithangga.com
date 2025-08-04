<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Interfaces\ReportCategoryRepositoryInterface;
use App\Interfaces\ReportRepositoryInterface;
use App\Http\Requests\StoreReportRequest;
use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    private ReportRepositoryInterface $reportRepository;
    private ReportCategoryRepositoryInterface $reportCategoryRepository;

    public function __construct(
        ReportRepositoryInterface $reportRepository,
        ReportCategoryRepositoryInterface $reportCategoryRepository
    ) {
        $this->reportRepository = $reportRepository;
        $this->reportCategoryRepository = $reportCategoryRepository;
    }

    public function index(Request $request)
    {
        $reports = $request->category 
            ? $this->reportRepository->getReportsByCategory($request->category)
            : $this->reportRepository->getAllReports();

        return view('pages.app.report.index', compact('reports'));
    }

    public function myReport(Request $request)
    {
        // Kirim resident_id dan status sebagai parameter ke repository
     $reports = $this->reportRepository->getReportsByResidentId(Auth::user()->resident->id, $request->status);
     return view('pages.app.report.my-report', compact('reports'));
         // Tambahkan dd() di sini untuk mengecek nilai resident ID
    //dd(Auth::user()->resident->id);

    //$reports = $this->reportRepository->getReportsByResidentId($request->status);
    //return view('pages.app.report.my-report', compact('reports'));
    }

    public function show($code)
    {
        $report = $this->reportRepository->getReportByCode($code);
        return view('pages.app.report.show', compact('report'));
    }

    public function take()
    {
        return view('pages.app.report.take');
    }

    public function preview()
    {
        return view('pages.app.report.preview');
    }

    public function create()
    {
        $categories = $this->reportCategoryRepository->getAllReportCategories();
        return view('pages.app.report.create', compact('categories'));
    }

    public function store(StoreReportRequest $request)
    {
        try {
            // Validasi apakah user sudah login dan memiliki data resident
            if (!Auth::check() || !Auth::user()->resident) {
                Log::error('Percobaan pengiriman laporan oleh user tidak terotorisasi', [
                    'user_id' => Auth::id()
                ]);
                throw new \Exception("Anda harus login dan memiliki profil resident lengkap.");
            }

            $data = $request->validated();
            $data['resident_id'] = Auth::user()->resident->id;

            // Generate kode laporan unik
            do {
                $data['code'] = 'BWALAPOR' . mt_rand(100000, 999999);
            } while ($this->reportRepository->getReportByCode($data['code']));

            // Handle upload gambar
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('assets/report/image', 'public');
            } else {
                throw new \Exception("File gambar bukti laporan wajib diunggah.");
            }

            // Buat laporan
            $report = $this->reportRepository->createReport($data);
            
            if (!$report) {
                throw new \Exception("Gagal menyimpan laporan ke database.");
            }

            Log::debug('Laporan berhasil dibuat', [
                'report_id' => $report->id,
                'user_id' => Auth::id()
            ]);

            // Simpan data laporan di session
            $request->session()->flash('persistent_report', [
                'id' => $report->id,
                'code' => $report->code,
                'created_at' => $report->created_at,
                'title' => $report->title
            ]);

            return redirect()->route('report.success');

        } catch (\Exception $e) {
            Log::error("Gagal membuat laporan: " . $e->getMessage(), [
                'user_id' => Auth::id() ?? 'Guest',
                'request_data' => $request->except('image'),
                'error' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function success()
    {
        if (!session()->has('persistent_report')) {
            return redirect()->route('report.create')
                   ->with('error', 'Tidak ada data laporan yang ditemukan');
        }

        $reportData = (object) session('persistent_report');

        return view('pages.app.report.success', [
            'report' => $reportData
        ]);
    }
}