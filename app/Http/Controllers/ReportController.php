<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Menampilkan laporan milik Pelapor
    public function index()
    {
        $reports = Report::where(
            'user_id',
            auth()->id()
        )->latest()->get();

        return view('reports.index', compact('reports'));
    }

    // Menampilkan formulir laporan
    public function create()
    {
        return view('reports.create');
    }

    // Menyimpan laporan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|in:akun_diretas,phishing,kebocoran_data,akses_tanpa_izin,lainnya',
            'description' => 'required|string|min:10',
        ]);

        Report::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
        ]);

        return redirect()
            ->route('reports.index')
            ->with('success', 'Laporan berhasil dikirim.');
    }

    // Menampilkan semua laporan untuk Petugas
    public function staffIndex()
    {
        $reports = Report::with('user')
            ->latest()
            ->get();

        return view('reports.petugas', compact('reports'));
    }

    // Mengubah status dan memberikan catatan penanganan
    public function updateStatus(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => 'required|in:diproses,selesai,ditolak',
            'resolution' => 'nullable|string|max:2000',
        ]);

        $report->update([
            'status' => $validated['status'],
            'resolution' => $validated['resolution'] ?? null,
            'handled_by' => auth()->id(),
        ]);

        return redirect()
            ->route('petugas.reports')
            ->with('success', 'Status laporan berhasil diperbarui.');
    }
}