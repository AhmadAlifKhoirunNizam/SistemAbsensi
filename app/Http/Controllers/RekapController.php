<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class RekapController extends Controller
{
    public function index()
    {
        $classes = Kelas::all();
        return view('rekap.index', compact('classes'));
    }

    public function generateReport($classId, $startDate, $endDate)
{
    $class = Kelas::with(['getWaliKelas', 'getSiswa.getAbsensi' => function($query) use ($startDate, $endDate) {
        $query->whereBetween('tanggal', [$startDate, $endDate]);
    }])->where('id_kelas', $classId)->firstOrFail();

    $dates = [];
    $current = Carbon::parse($startDate);
    $end = Carbon::parse($endDate);

    while ($current <= $end) {
        $dates[] = $current->format('Y-m-d');
        $current->addDay();
    }

    $reportData = [];
    $totalHadirKelas = 0;
    $totalSakitKelas = 0;
    $totalIzinKelas = 0;
    $totalAlfaKelas = 0;

    foreach ($class->getSiswa as $student) {
        $studentAbsensi = $student->getAbsensi->keyBy('tanggal');

        $dailyStatus = [];
        foreach ($dates as $date) {
            $status = $studentAbsensi->get($date) ? $studentAbsensi[$date]->status[0] : '.';
            $dailyStatus[] = $status;
        }

        $totalHadir = $student->getAbsensi->where('status', 'Hadir')->count();
        $totalSakit = $student->getAbsensi->where('status', 'Sakit')->count();
        $totalIzin = $student->getAbsensi->where('status', 'Izin')->count();
        $totalAlfa = $student->getAbsensi->where('status', 'Alfa')->count();

        $totalDays = count($dates);
        $attendancePercentage = $totalDays > 0 ? (($totalHadir / $totalDays) * 100) : 0;

        // Tambahkan ke total kelas
        $totalHadirKelas += $totalHadir;
        $totalSakitKelas += $totalSakit;
        $totalIzinKelas += $totalIzin;
        $totalAlfaKelas += $totalAlfa;

        $reportData[] = [
            'student_name' => $student->nama,
            'daily_status' => $dailyStatus,
            'total_hadir' => $totalHadir,
            'total_sakit' => $totalSakit,
            'total_izin' => $totalIzin,
            'total_alfa' => $totalAlfa,
            'percentage' => round($attendancePercentage, 2),
        ];
    }

    $className = $class->nama_kelas;
    $period = Carbon::parse($startDate)->format('d M Y') . ' - ' . Carbon::parse($endDate)->format('d M Y');
    $monthName = Carbon::parse($startDate)->format('F');
    $year = Carbon::parse($startDate)->format('Y');

    // Hitung persentase kelas
    $totalDaysKelas = count($dates) * count($class->getSiswa); // Total hari x jumlah siswa
    $attendancePercentageKelas = $totalDaysKelas > 0 ? (($totalHadirKelas / $totalDaysKelas) * 100) : 0;

    return [
        'className' => $class->nama_kelas,
        'waliKelas' => $class->getWaliKelas->nama ?? 'Guru Belum Ditentukan', 
        'nipWaliKelas' => $class->getWaliKelas->nip ?? '-',
        'period' => $period,
        'monthName' => $monthName,
        'year' => $year,
        'dates' => $dates,
        'reportData' => $reportData,
        'totalDays' => count($dates),
        'totalHadirKelas' => $totalHadirKelas,
        'totalSakitKelas' => $totalSakitKelas,
        'totalIzinKelas' => $totalIzinKelas,
        'totalAlfaKelas' => $totalAlfaKelas,
        'attendancePercentageKelas' => round($attendancePercentageKelas, 2),
    ];
}

    public function downloadPdf($classId, $startDate, $endDate)
    {
        $data = $this->generateReport($classId, $startDate, $endDate);

        $pdf = Pdf::loadView('rekap.pdf', $data);
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('rekap_kehadiran_'.$data['className'].'_'.$startDate.'_to_'.$endDate.'.pdf');
    }

    public function showReport()
    {
        $classId = request('class_id');
        $startDate = request('start_date');
        $endDate = request('end_date');

        if (!$classId || !$startDate || !$endDate) {
            return redirect()->back()->withErrors(['msg' => 'Silakan pilih kelas dan rentang tanggal.']);
        }

        $data = $this->generateReport($classId, $startDate, $endDate);

        return view('rekap.result', $data);
    }

    public function downloadRekapByClass($classId)
    {
        $startDate = now()->startOfMonth()->format('Y-m-d');
        $endDate = now()->endOfMonth()->format('Y-m-d');

        return $this->downloadPdf($classId, $startDate, $endDate);
    }
}