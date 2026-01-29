<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\Penelitian;
use App\Models\Pengabdian;
use App\Models\ProgramStudi;

class AdminController extends Controller
{
    /*
     * Display the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        // 1. High-level KPIs (Consistent Filters: No Drafts, No Revisions)
        $totalUsers = User::count();
        $totalPenelitian = Penelitian::where('is_draft', false)->where('is_revised', false)->count();
        $totalPengabdian = Pengabdian::where('is_draft', false)->where('is_revised', false)->count();
        $totalProdi = class_exists(ProgramStudi::class) ? ProgramStudi::count() : 0;

        // NEW: Total Funding (Sum of 'biaya_disetujui')
        $fundingPenelitian = Penelitian::where('is_draft', false)->where('is_revised', false)->sum('biaya_disetujui');
        $fundingPengabdian = Pengabdian::where('is_draft', false)->where('is_revised', false)->sum('biaya_disetujui');
        $totalFunding = $fundingPenelitian + $fundingPengabdian;

        // 2. Monthly Series (Clean Data)
        $year = now()->year;
        $months = collect(range(1, 12))->map(fn($m) => Carbon::create($year, $m, 1)->format('M'));

        $penelitianMonthly = collect(range(1, 12))->map(function ($m) use ($year) {
            return Penelitian::whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->where('is_draft', false)
                ->where('is_revised', false)
                ->count();
        });

        $pengabdianMonthly = collect(range(1, 12))->map(function ($m) use ($year) {
            return Pengabdian::whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->where('is_draft', false)
                ->where('is_revised', false)
                ->count();
        });

        // 3. Status Breakdown (Unified)
        // Normalize 'status' column which is user-facing status (e.g. Disetujui, Revisi).
        $penelitianStatusRaw = Penelitian::where('is_draft', false)
            ->where('is_revised', false)
            ->selectRaw('COALESCE(status, "Unknown") as status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')->toArray();

        $pengabdianStatusRaw = Pengabdian::where('is_draft', false)
            ->where('is_revised', false)
            ->selectRaw('COALESCE(status, "Unknown") as status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')->toArray();

        // Merge Status
        $combinedStatus = [];
        $allKeys = array_unique(array_merge(array_keys($penelitianStatusRaw), array_keys($pengabdianStatusRaw)));
        foreach ($allKeys as $key) {
            $formattedKey = ucfirst(strtolower($key)); // Normalize key (e.g. "Disetujui")
            if (!isset($combinedStatus[$formattedKey])) {
                $combinedStatus[$formattedKey] = 0;
            }
            $p1 = $penelitianStatusRaw[$key] ?? 0;
            $p2 = $pengabdianStatusRaw[$key] ?? 0;
            $combinedStatus[$formattedKey] += ($p1 + $p2);
        }
        arsort($combinedStatus); 


        // 4. Skema Breakdown (Unified)
        // Penelitian
        $penelitianSkemaRaw = Penelitian::where('is_draft', false)
            ->where('is_revised', false)
            ->whereNotNull('skema')
            ->where('skema', '!=', '')
            ->select('skema', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('skema')
            ->pluck('total', 'skema')->toArray();

        // Pengabdian
        $pengabdianSkemaRaw = Pengabdian::where('is_draft', false)
            ->where('is_revised', false)
            ->whereNotNull('skema')
            ->where('skema', '!=', '')
            ->select('skema', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('skema')
            ->pluck('total', 'skema')->toArray();

        // Merge Skema
        $combinedSkema = [];
        $allSkemaKeys = array_unique(array_merge(array_keys($penelitianSkemaRaw), array_keys($pengabdianSkemaRaw)));
        
        foreach ($allSkemaKeys as $rawSkema) {
            $countPenelitian = $penelitianSkemaRaw[$rawSkema] ?? 0;
            $countPengabdian = $pengabdianSkemaRaw[$rawSkema] ?? 0;
            $combinedSkema[$rawSkema] = $countPenelitian + $countPengabdian;
        }
        arsort($combinedSkema);

        // Process Top 3 + Lainnya
        $topSkemas = array_slice($combinedSkema, 0, 3, true);
        $othersCount = array_sum(array_slice($combinedSkema, 3));

        $skemaLabels = [];
        $skemaData = [];
        $skemaRaw = [];

        foreach ($topSkemas as $raw => $count) {
            $label = $raw;
            // Try decryption
            try {
                $label = \Illuminate\Support\Facades\Crypt::decryptString($raw);
            } catch (\Exception $e) {
                // If it looks like base64
                if (strlen($raw) > 30 && substr($raw, -1) == '=') {
                     // Keep raw or show friendly error? Previous code used friendly Text.
                     // But we just fixed the Accessor, so maybe we don't need this try-catch block here IF we used Models.
                     // BUT: This query uses selectRaw/groupBy, so it returns raw strings, not Models. Accessor won't trigger automatically on direct DB fetch unless we hydrate.
                     // So we keep decryption logic here.
                     $label = 'Skema Terenkripsi (' . substr($raw, 0, 8) . '...)';
                }
            }
            $skemaLabels[] = $label;
            $skemaData[] = $count;
            $skemaRaw[] = $raw;
        }

        if ($othersCount > 0) {
            $skemaLabels[] = 'Lainnya';
            $skemaData[] = $othersCount;
            $skemaRaw[] = 'Lainnya'; 
        }

        // NEW: Pending Reviewer Assignments
        $pendingPenelitian = Penelitian::where('is_draft', false)
            ->where('is_revised', false)
            ->whereIn('status', ['submitted', 'buka_review', 'Pending', 'Diproses'])
            ->doesntHave('assignedReviewers')
            ->count();

        $pendingPengabdian = Pengabdian::where('is_draft', false)
            ->where('is_revised', false)
            ->whereIn('status', ['submitted', 'buka_review', 'Pending', 'Diproses'])
            ->doesntHave('assignedReviewers')
            ->count();

        $pendingAssignments = $pendingPenelitian + $pendingPengabdian;

        // 5. Recent Submissions (Unified List)
        $limit = 5;
        $latestPenelitian = Penelitian::where('is_draft', false)
            ->where('is_revised', false)
            ->select('id', 'judul', 'status', 'created_at', \Illuminate\Support\Facades\DB::raw("'Penelitian' as type"))
            ->latest('created_at')->take($limit)->get();

        $latestPengabdian = Pengabdian::where('is_draft', false)
            ->where('is_revised', false)
            ->select('id', 'judul', 'status', 'created_at', \Illuminate\Support\Facades\DB::raw("'Pengabdian' as type"))
            ->latest('created_at')->take($limit)->get();

        $latestSubmissions = $latestPenelitian->concat($latestPengabdian)
            ->sortByDesc('created_at')
            ->take($limit);

        return view('admin.dashboard', [
            'kpis' => [
                'totalProdi' => $totalProdi,
                'totalUsers' => $totalUsers,
                'totalPenelitian' => $totalPenelitian,
                'totalPengabdian' => $totalPengabdian,
                'totalFunding' => $totalFunding,
                'fundingPenelitian' => $fundingPenelitian, 
                'fundingPengabdian' => $fundingPengabdian, 
                'pendingAssignments' => $pendingAssignments, 
            ],
            'months' => $months,
            'series' => [
                'penelitian' => $penelitianMonthly,
                'pengabdian' => $pengabdianMonthly,
            ],
            'skema' => [
                'labels' => $skemaLabels,
                'data' => $skemaData,
                'raw' => $skemaRaw,
            ],
            'status' => [
                'labels' => array_keys($combinedStatus),
                'data' => array_values($combinedStatus),
            ],
            'latestSubmissions' => $latestSubmissions,
        ]);
    }
}
