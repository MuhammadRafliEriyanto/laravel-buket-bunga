<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // <- jangan lupa ini
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $users = User::where('role','user')->get();

        // Data chart pembelian per bulan
        $chartLabels = [];
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartLabels[] = Carbon::create()->month($i)->format('F');
            $chartData[] = Order::whereMonth('created_at', $i)->count();
        }

        return view('admin.dashboard', compact('users','chartLabels','chartData'));
    }
}
