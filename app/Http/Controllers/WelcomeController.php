<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UmkmProduct;
use App\Models\KegiatanEvent;
use App\Models\Announcement;
use App\Models\Pengurus;
use App\Models\User;
use App\Models\CashTransaction;
use App\Models\Setting;

class WelcomeController extends Controller
{
    public function index()
    {
        $announcements = Announcement::where('is_active', true)->latest()->take(3)->get();
        $events = KegiatanEvent::where('status', 'upcoming')->latest()->take(3)->get();
        $products = UmkmProduct::with('user')->where('status', 'approved')->latest()->take(6)->get();
        $pengurus = Pengurus::with('user')->where('is_active', true)->take(4)->get();

        $totalWarga = User::where('role', 'warga')->count();

        $totalPemasukan = CashTransaction::where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = CashTransaction::where('type', 'pengeluaran')->sum('amount');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $recentTransactions = CashTransaction::latest('transaction_date')->latest('id')->take(5)->get();

        $rtName = Setting::get('rt_name', 'RT 01 / RW 05');
        $housingName = Setting::get('housing_name', 'Perumahan Graha Asri');

        return view('welcome', compact(
            'announcements', 'events', 'products', 'pengurus',
            'totalWarga', 'saldoKas', 'rtName', 'housingName', 'recentTransactions'
        ));
    }
}
