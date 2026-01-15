<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Data statistik
        $stats = [
            'total_users' => 4500,
            'female_users' => 2000,
            'male_users' => 2500,
            'average_time' => 154.25
        ];

        // Data Daily Report
        $dailyReport = [
            'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            'female' => [2000, 1200, 1400, 1800, 2100, 800, 1000],
            'male' => [1500, 1100, 1300, 1700, 1000, 2300, 1200]
        ];

        // Data Weekly Report
        $weeklyReport = [
            'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            'female' => [1800, 2100, 1600, 2300],
            'male' => [2000, 1900, 2200, 2100]
        ];

        // Data Monthly Report
        $monthlyReport = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'],
            'female' => [2000, 1800, 2100, 2200, 1900, 2300, 2000, 1800, 2100, 1900],
            'male' => [1900, 2000, 1800, 2100, 2200, 1800, 2000, 2200, 1900, 2100]
        ];

        // Data Average Sleep Time
        $sleepTimeReport = [
            'labels' => ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06'],
            'female' => [6, 6.5, 7, 6.8, 7.2, 7.5, 7.3, 7.8, 8, 7.5, 8.2, 7.8],
            'male' => [5, 5.5, 6, 6.2, 5.8, 6.5, 7, 6.8, 7.2, 7.5, 7.8, 8]
        ];

        return view('dashboard', compact(
            'stats',
            'dailyReport',
            'weeklyReport',
            'monthlyReport',
            'sleepTimeReport'
        ));
    }

    // API untuk mendapatkan data chart secara dinamis
    public function getDailyReport()
    {
        // Query dari database (contoh)
        $data = [
            'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            'female' => [2000, 1200, 1400, 1800, 2100, 800, 1000],
            'male' => [1500, 1100, 1300, 1700, 1000, 2300, 1200]
        ];

        return response()->json($data);
    }

    public function getWeeklyReport()
    {
        $data = [
            'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            'female' => [1800, 2100, 1600, 2300],
            'male' => [2000, 1900, 2200, 2100]
        ];

        return response()->json($data);
    }

    public function getMonthlyReport()
    {
        $data = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'],
            'female' => [2000, 1800, 2100, 2200, 1900, 2300, 2000, 1800, 2100, 1900],
            'male' => [1900, 2000, 1800, 2100, 2200, 1800, 2000, 2200, 1900, 2100]
        ];

        return response()->json($data);
    }

    public function getSleepTimeReport()
    {
        $data = [
            'labels' => ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06'],
            'female' => [6, 6.5, 7, 6.8, 7.2, 7.5, 7.3, 7.8, 8, 7.5, 8.2, 7.8],
            'male' => [5, 5.5, 6, 6.2, 5.8, 6.5, 7, 6.8, 7.2, 7.5, 7.8, 8]
        ];

        return response()->json($data);
    }

    public function getStats()
    {
        // Query dari database untuk mendapatkan statistik real-time
        $stats = [
            'total_users' => User::count(),
            'female_users' => User::where('gender', 'female')->count(),
            'male_users' => User::where('gender', 'male')->count(),
            'average_time' => DB::table('sleep_records')
                ->avg('duration') ?? 154.25
        ];

        return response()->json($stats);
    }
}