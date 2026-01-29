<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Timeline;
use Illuminate\Http\Request;

class TimelineController extends Controller
{
    public function create()
    {
        return view('admin.timeline.create'); // Create a view for setting the timeline
    }

    public function store(Request $request)
    {
        $request->validate([
            'period' => 'required|digits:4',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            // Upload Proposal
            'upload_start_date' => 'required|date',
            'upload_end_date' => 'required|date|after_or_equal:upload_start_date',
            // Review Proposal
            'review_start_date' => 'required|date',
            'review_end_date' => 'required|date|after_or_equal:review_start_date',
            // Admin Decision
            'admin_decision_start_date' => 'required|date',
            'admin_decision_end_date' => 'required|date|after_or_equal:admin_decision_start_date',
            // Revision Proposal
            'revision_start_date' => 'required|date',
            'revision_end_date' => 'required|date|after_or_equal:revision_start_date',
            // Progress report
            'progress_submission_start_date' => 'required|date',
            'progress_submission_end_date' => 'required|date|after_or_equal:progress_submission_start_date',
            'progress_review_start_date' => 'required|date',
            'progress_review_end_date' => 'required|date|after_or_equal:progress_review_start_date',
            'final_submission_start_date' => 'required|date',
            'final_submission_end_date' => 'required|date|after_or_equal:final_submission_start_date',
            'final_review_start_date' => 'required|date',
            'final_review_end_date' => 'required|date|after_or_equal:final_review_start_date',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ], [
            'upload_end_date.after_or_equal' => 'Tanggal akhir Upload harus sama atau setelah tanggal mulai Upload.',
            'review_end_date.after_or_equal' => 'Tanggal akhir Review harus sama atau setelah tanggal mulai Review.',
            'admin_decision_end_date.after_or_equal' => 'Tanggal akhir Keputusan Admin harus sama atau setelah tanggal mulai Keputusan Admin.',
            'revision_end_date.after_or_equal' => 'Tanggal akhir Revisi harus sama atau setelah tanggal mulai Revisi.',
            'progress_submission_end_date.after_or_equal' => 'Tanggal akhir Pengajuan Laporan Kemajuan harus sama atau setelah tanggal mulai Pengajuan.',
            'progress_review_end_date.after_or_equal' => 'Tanggal akhir Peninjauan Laporan Kemajuan harus sama atau setelah tanggal mulai Peninjauan.',
            'final_submission_end_date.after_or_equal' => 'Tanggal akhir Pengajuan Laporan Akhir harus sama atau setelah tanggal mulai Pengajuan.',
            'final_review_end_date.after_or_equal' => 'Tanggal akhir Peninjauan Laporan Akhir harus sama atau setelah tanggal mulai Peninjauan.',
        ]);

        $data = $request->all();
        $dateFields = [
            'upload_start_date', 'upload_end_date',
            'review_start_date', 'review_end_date',
            'admin_decision_start_date', 'admin_decision_end_date',
            'revision_start_date', 'revision_end_date',
            'progress_submission_start_date', 'progress_submission_end_date',
            'progress_review_start_date', 'progress_review_end_date',
            'final_submission_start_date', 'final_submission_end_date',
            'final_review_start_date', 'final_review_end_date'
        ];

        foreach ($dateFields as $field) {
            if (isset($data[$field])) {
                if (str_contains($field, 'end_date')) {
                     $data[$field] = $data[$field] . ' 23:59:59';
                } else {
                     $data[$field] = $data[$field] . ' 00:00:00';
                }
            }
        }

        Timeline::create($data);

        return redirect()->route('admin.timeline.index')->with('success', 'Timeline berhasil dibuat.');
    }

    public function index()
    {
        $timelines = Timeline::orderBy('period', 'desc')
            ->orderBy('order', 'asc')
            ->orderBy('upload_start_date', 'asc')
            ->get();
        
        return view('admin.timeline.index', compact('timelines'));
    }
    public function edit($id)
    {
        $timeline = Timeline::findOrFail($id);
        return view('admin.timeline.edit', compact('timeline'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'period' => 'required|digits:4',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            // Upload Proposal
            'upload_start_date' => 'required|date',
            'upload_end_date' => 'required|date|after_or_equal:upload_start_date',
            // Review Proposal
            'review_start_date' => 'required|date',
            'review_end_date' => 'required|date|after_or_equal:review_start_date',
            // Admin Decision
            'admin_decision_start_date' => 'required|date',
            'admin_decision_end_date' => 'required|date|after_or_equal:admin_decision_start_date',
            // Revision Proposal
            'revision_start_date' => 'required|date',
            'revision_end_date' => 'required|date|after_or_equal:revision_start_date',
            // Progress report
            'progress_submission_start_date' => 'required|date',
            'progress_submission_end_date' => 'required|date|after_or_equal:progress_submission_start_date',
            'progress_review_start_date' => 'required|date',
            'progress_review_end_date' => 'required|date|after_or_equal:progress_review_start_date',
            'final_submission_start_date' => 'required|date',
            'final_submission_end_date' => 'required|date|after_or_equal:final_submission_start_date',
            'final_review_start_date' => 'required|date',
            'final_review_end_date' => 'required|date|after_or_equal:final_review_start_date',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ], [
            'upload_end_date.after_or_equal' => 'Tanggal akhir Upload harus sama atau setelah tanggal mulai Upload.',
            'review_end_date.after_or_equal' => 'Tanggal akhir Review harus sama atau setelah tanggal mulai Review.',
            'admin_decision_end_date.after_or_equal' => 'Tanggal akhir Keputusan Admin harus sama atau setelah tanggal mulai Keputusan Admin.',
            'revision_end_date.after_or_equal' => 'Tanggal akhir Revisi harus sama atau setelah tanggal mulai Revisi.',
            'progress_submission_end_date.after_or_equal' => 'Tanggal akhir Pengajuan Laporan Kemajuan harus sama atau setelah tanggal mulai Pengajuan.',
            'progress_review_end_date.after_or_equal' => 'Tanggal akhir Peninjauan Laporan Kemajuan harus sama atau setelah tanggal mulai Peninjauan.',
            'final_submission_end_date.after_or_equal' => 'Tanggal akhir Pengajuan Laporan Akhir harus sama atau setelah tanggal mulai Pengajuan.',
            'final_review_end_date.after_or_equal' => 'Tanggal akhir Peninjauan Laporan Akhir harus sama atau setelah tanggal mulai Peninjauan.',
        ]);

        $data = $request->all();
        $dateFields = [
            'upload_start_date', 'upload_end_date',
            'review_start_date', 'review_end_date',
            'admin_decision_start_date', 'admin_decision_end_date',
            'revision_start_date', 'revision_end_date',
            'progress_submission_start_date', 'progress_submission_end_date',
            'progress_review_start_date', 'progress_review_end_date',
            'final_submission_start_date', 'final_submission_end_date',
            'final_review_start_date', 'final_review_end_date'
        ];

        foreach ($dateFields as $field) {
            if (isset($data[$field])) {
                if (str_contains($field, 'end_date')) {
                     $data[$field] = $data[$field] . ' 23:59:59';
                } else {
                     $data[$field] = $data[$field] . ' 00:00:00';
                }
            }
        }

        $timeline = Timeline::findOrFail($id);
        $timeline->update($data);

        return redirect()->route('admin.timeline.index')->with('success', 'Timeline berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $timeline = Timeline::findOrFail($id);
        $timeline->delete();

        return redirect()->route('admin.timeline.index')->with('success', 'Timeline deleted successfully.');
    }
}