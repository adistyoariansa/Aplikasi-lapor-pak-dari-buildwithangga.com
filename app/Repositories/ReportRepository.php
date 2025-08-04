<?php

namespace App\Repositories;

use App\Interfaces\ReportRepositoryInterface;
use App\Models\Report;
use App\Models\ReportCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class ReportRepository implements ReportRepositoryInterface
{
    // Method yang sudah benar
    public function getAllReports()
    {
        return Report::all();
    }

    public function getLatestReports()
    {
        return Report::latest()->get()->take(5);
    }

    public function getReportsByResidentId(int $residentId, string $status)
{
    return Report::where('resident_id', $residentId)
    ->whereHas('reportStatuses', function(Builder $query) use ($status) {
        $query->where('status', $status)
        ->whereIn('id', function ($subQuery){
            $subQuery->selectRaw('MAX(id)')
            ->from('report_statuses')
            ->groupBy('report_id');
        });
    })->get();
}

    public function getReportByCode(string $code)
    {
        return Report::where('code', $code)->first();
    }

    public function getReportById(int $id)
    {
        return Report::find($id); // Lebih efisien dari where()->first()
    }

    public function getReportsByCategory(string $category)
    {
        $category = ReportCategory::where('name', $category)->first();
        return $category ? Report::where('report_category_id', $category->id)->get() : collect();
    }

    public function createReport(array $data)
    {
        $report = Report::create($data);

        $report->reportStatuses()->create([
            'status'=>'delivered',
            'description'=>'laporan Berhasil Diterima'
        ]);

        return $report;
    }

    public function updateReport(array $data, int $id)
    {
        $report = $this->getReportById($id);
        return $report ? $report->update($data) : false;
    }

    public function deleteReport(int $id)
    {
        $report = $this->getReportById($id);
        return $report ? $report->delete() : false;
    }

    // Perbaikan method dengan relasi
    public function getReportByIdWithRelations($id, array $relations = [])
    {
        return Report::with($relations)->find($id);
    }


}