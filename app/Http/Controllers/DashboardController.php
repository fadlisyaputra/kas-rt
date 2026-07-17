<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\CashTransaction;
use App\Models\IuranPayment;
use App\Models\IuranType;
use App\Models\Announcement;
use Carbon\Carbon;

use App\Models\RondaSchedule;
use App\Models\SuratRequest;
use App\Models\UmkmProduct;
use App\Models\AspirasiComplaint;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // High level financial metrics
        $totalPemasukan = CashTransaction::where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = CashTransaction::where('type', 'pengeluaran')->sum('amount');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $pemasukanBulanIni = CashTransaction::where('type', 'pemasukan')
            ->whereMonth('transaction_date', Carbon::now()->month)
            ->whereYear('transaction_date', Carbon::now()->year)
            ->sum('amount');

        $pengeluaranBulanIni = CashTransaction::where('type', 'pengeluaran')
            ->whereMonth('transaction_date', Carbon::now()->month)
            ->whereYear('transaction_date', Carbon::now()->year)
            ->sum('amount');

        $pendingPaymentsCount = IuranPayment::where('status', 'pending')->count();
        $recentAnnouncements = Announcement::where('is_active', true)->latest()->take(4)->get();
        $recentTransactions = CashTransaction::with('creator')->latest()->take(6)->get();

        $totalKas = $saldoKas;

        // Role specific logic
        if ($user->isSuperadmin()) {
            $totalUsers = User::count();
            $userCountsByRole = [
                'superadmin' => User::where('role', 'superadmin')->count(),
                'bendahara' => User::where('role', 'bendahara')->count(),
                'rt' => User::where('role', 'rt')->count(),
                'warga' => User::where('role', 'warga')->count(),
            ];
            $iuranTypes = IuranType::with('category')->get();

            return view('dashboard.superadmin', compact(
                'user', 'totalKas', 'totalPemasukan', 'totalPengeluaran',
                'pemasukanBulanIni', 'pengeluaranBulanIni', 'totalUsers', 'userCountsByRole',
                'iuranTypes', 'pendingPaymentsCount', 'recentAnnouncements', 'recentTransactions'
            ));
        }

        if ($user->isBendahara()) {
            $pendingPayments = IuranPayment::with(['user', 'iuranType.category'])->where('status', 'pending')->latest()->get();
            $activeIuranTypes = IuranType::with('category')->where('is_active', true)->get();

            return view('dashboard.bendahara', compact(
                'user', 'totalKas', 'totalPemasukan', 'totalPengeluaran',
                'pemasukanBulanIni', 'pengeluaranBulanIni', 'pendingPayments', 'activeIuranTypes',
                'recentTransactions', 'recentAnnouncements'
            ));
        }

        if ($user->isRt()) {
            $wargaList = User::where('role', 'warga')->get();
            $totalWarga = $wargaList->count();
            
            // Payment status for current month
            $currentMonth = Carbon::now()->month;
            $currentYear = Carbon::now()->year;
            $paidUserIds = IuranPayment::where('period_month', $currentMonth)
                ->where('period_year', $currentYear)
                ->where('status', 'approved')
                ->pluck('user_id')
                ->toArray();

            $wargaStatusList = $wargaList->map(function ($w) use ($paidUserIds) {
                $w->has_paid = in_array($w->id, $paidUserIds);
                return $w;
            });

            return view('dashboard.rt', compact(
                'user', 'totalKas', 'totalPemasukan', 'totalPengeluaran',
                'pemasukanBulanIni', 'pengeluaranBulanIni', 'totalWarga', 'wargaStatusList',
                'recentTransactions', 'recentAnnouncements', 'pendingPaymentsCount'
            ));
        }

        // Warga Dashboard
        $myPayments = IuranPayment::with('iuranType.category')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $activeIuranTypes = IuranType::with('category')->where('is_active', true)->get();

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $hasPaidThisMonth = IuranPayment::where('user_id', $user->id)
            ->where('period_month', $currentMonth)
            ->where('period_year', $currentYear)
            ->where('status', 'approved')
            ->exists();

        // Extra user features data
        $myRonda = RondaSchedule::with('attendances')
            ->whereHas('members', fn($q) => $q->where('user_id', $user->id))
            ->orderBy('schedule_date', 'asc')
            ->get();

        $mySurat = SuratRequest::where('user_id', $user->id)
            ->latest()
            ->get();

        $myProducts = UmkmProduct::where('user_id', $user->id)
            ->latest()
            ->get();

        $myAspirasi = AspirasiComplaint::where('user_id', $user->id)
            ->latest()
            ->get();

        $myActivities = \App\Models\ActivityLog::where('user_id', $user->id)
            ->latest()
            ->take(15)
            ->get();

        $myTagihans = \App\Models\Tagihan::with('iuranType')
            ->where('user_id', $user->id)
            ->where('status', '!=', 'paid')
            ->orderBy('period_year', 'desc')
            ->orderBy('period_month', 'desc')
            ->get();

        return view('dashboard.warga', compact(
            'user', 'totalKas', 'pemasukanBulanIni', 'pengeluaranBulanIni',
            'myPayments', 'activeIuranTypes', 'hasPaidThisMonth', 'recentAnnouncements',
            'recentTransactions', 'myRonda', 'mySurat', 'myProducts', 'myAspirasi', 'myActivities', 'myTagihans'
        ));
    }
}
