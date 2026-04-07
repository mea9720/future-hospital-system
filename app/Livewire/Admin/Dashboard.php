<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Appointment;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

class Dashboard extends Component
{
    #[Layout('layouts.app')]
    public function render()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        // 1. إحصائيات عامة
        $totalDoctors = User::where('role', 'doctor')->count();
        $totalNurses = User::where('role', 'nurse')->count();
        $totalPatientsOverall = \App\Models\Patient::count();
        $totalCompletedOverall = Appointment::where('status', 'completed')->count();
        
        // 2. نمو المرضى (مقارنة الشهر الحالي بالسابق)
        $patientsThisMonth = \App\Models\Patient::where('created_at', '>=', $thisMonth)->count();
        $patientsLastMonth = \App\Models\Patient::whereBetween('created_at', [$lastMonth, $thisMonth])->count();
        $growth = $patientsLastMonth > 0 ? (($patientsThisMonth - $patientsLastMonth) / $patientsLastMonth) * 100 : 0;

        // 3. أداء كل عيادة (طبيب) اليوم
        $clinicsPerformance = User::where('role', 'doctor')
            ->withCount(['appointmentsAsDoctor as total_today' => function($q) use ($today) {
                $q->whereDate('appointment_time', $today);
            }])
            ->withCount(['appointmentsAsDoctor as completed_today' => function($q) use ($today) {
                $q->whereDate('appointment_time', $today)->where('status', 'completed');
            }])
            ->withCount(['appointmentsAsDoctor as waiting_today' => function($q) use ($today) {
                $q->whereDate('appointment_time', $today)->where('status', 'waiting');
            }])
            ->get();

        // 4. تحليل ذروة النشاط (ساعات اليوم الحالي)
        $hourlyStats = Appointment::whereDate('appointment_time', $today)
            ->whereIn('status', ['waiting', 'in_progress', 'completed'])
            ->selectRaw('HOUR(appointment_time) as hour, count(*) as count')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // 5. تحليل ذروة الأيام في هذا الشهر
        $monthlyPeakDays = Appointment::whereMonth('appointment_time', Carbon::now()->month)
            ->whereYear('appointment_time', Carbon::now()->year)
            ->whereIn('status', ['waiting', 'in_progress', 'completed'])
            ->selectRaw('DAY(appointment_time) as day, count(*) as count')
            ->groupBy('day')
            ->orderByDesc('count')
            ->take(7) // أكثر 7 أيام ازدحاماً
            ->get();

        // 6. تحليل شهور السنة الحالية
        $yearlyPeakMonths = Appointment::whereYear('appointment_time', Carbon::now()->year)
            ->whereIn('status', ['waiting', 'in_progress', 'completed'])
            ->selectRaw('MONTH(appointment_time) as month, count(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('livewire.admin.dashboard', [
            'totalDoctors' => $totalDoctors,
            'totalNurses' => $totalNurses,
            'totalPatientsOverall' => $totalPatientsOverall,
            'totalCompletedOverall' => $totalCompletedOverall,
            'patientsThisMonth' => $patientsThisMonth,
            'growth' => round($growth, 1),
            'clinicsPerformance' => $clinicsPerformance,
            'hourlyStats' => $hourlyStats,
            'monthlyPeakDays' => $monthlyPeakDays,
            'yearlyPeakMonths' => $yearlyPeakMonths,
            'totalPatientsToday' => Appointment::whereDate('appointment_time', $today)
                                    ->whereIn('status', ['waiting', 'in_progress', 'completed'])
                                    ->count(),
        ]);
    }

    /**
     * تحميل تقرير يومي (CSV)
     */
    public function downloadDailyReport()
    {
        $today = Carbon::today()->toDateString();
        $appointments = Appointment::with(['doctor', 'patient'])
            ->whereDate('appointment_time', $today)
            ->get();

        $csvHeader = ['ID', 'Doctor', 'Patient Name', 'Phone', 'Time', 'Status', 'Notes'];
        $csvData = [];
        $csvData[] = "\xEF\xBB\xBF" . implode(',', $csvHeader); // Adding BOM for Excel Arabic support

        foreach ($appointments as $app) {
            $csvData[] = implode(',', [
                $app->id,
                $app->doctor->name ?? 'N/A',
                $app->patient_name ?? 'N/A',
                $app->patient_phone ?? 'N/A',
                $app->appointment_time,
                $app->status,
                str_replace([",", "\n", "\r"], " ", $app->medical_notes ?? '')
            ]);
        }

        $content = implode("\n", $csvData);
        $fileName = "Daily_Report_" . $today . ".csv";

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $fileName);
    }

    /**
     * تحميل تقرير شهري (CSV) لبيانات المشفى
     */
    public function downloadMonthlyReport()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $appointments = Appointment::with(['doctor', 'patient'])
            ->whereMonth('appointment_time', $currentMonth)
            ->whereYear('appointment_time', $currentYear)
            ->whereIn('status', ['waiting', 'in_progress', 'completed'])
            ->get();

        $csvHeader = ['#ID', 'Doctor', 'Patient Name', 'Phone', 'Date/Time', 'Status', 'Diagnosis/Notes'];
        $csvData = [];
        $csvData[] = "\xEF\xBB\xBF" . implode(',', $csvHeader); 

        foreach ($appointments as $app) {
            $date = Carbon::parse($app->appointment_time)->format('Y-m-d H:i');
            $csvData[] = implode(',', [
                $app->id,
                '"' . ($app->doctor->name ?? 'N/A') . '"',
                '"' . ($app->patient_name ?? 'N/A') . '"',
                $app->patient_phone ?? 'N/A',
                $date,
                $app->status,
                '"' . str_replace(['"', "\n", "\r"], ' ', $app->medical_notes ?? '') . '"'
            ]);
        }

        $content = implode("\n", $csvData);
        $fileName = "Monthly_Report_" . Carbon::now()->format('Y-m') . ".csv";

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $fileName);
    }
}
