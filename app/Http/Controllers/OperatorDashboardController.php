<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DetailOrder;
use Carbon\Carbon;

class OperatorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $operator = $user->operator;

        if (!$operator) {
            return redirect('/')->with('error', 'Profil operator tidak ditemukan.');
        }

        // Get all detail orders assigned to this operator
        $tasks = DetailOrder::with(['order', 'statusDelivery', 'rute.pelabuhanAsal', 'rute.pelabuhanTujuan'])
            ->where('kode_operator', $operator->kode_operator)
            ->get();

        $menungguPickup = 0;
        $dalamPengiriman = 0;
        $selesaiHariIni = 0;
        $jarakBulanIni = 0;
        
        $activeDeliveries = [];
        $now = Carbon::now();

        foreach ($tasks as $task) {
            $statusName = strtolower($task->statusDelivery->nama_status_delivery ?? '');

            // Menunggu Pickup count
            if (str_contains($statusName, 'menunggu') || str_contains($statusName, 'persiapan')) {
                $menungguPickup++;
                $activeDeliveries[] = $task;
            } 
            // Dalam Pengiriman count
            elseif (!str_contains($statusName, 'sudah sampai') && $statusName !== '') {
                $dalamPengiriman++;
                $activeDeliveries[] = $task;
            }

            // Selesai Hari Ini count
            if (str_contains($statusName, 'sudah sampai') && $task->updated_at->isToday()) {
                $selesaiHariIni++;
            }

            // Jarak Tempuh (Bulan Ini) count
            if (str_contains($statusName, 'sudah sampai') && $task->updated_at->month === $now->month && $task->updated_at->year === $now->year) {
                $jarakBulanIni += (float) $task->total_jarak;
            }
        }

        $semuaPelabuhan = \App\Models\Pelabuhan::all()->keyBy('kode_pelabuhan');

        return view('dashboard.operator', [
            'role' => 'operator',
            'pageTitle' => 'Dashboard',
            'operator' => $operator,
            'menungguPickup' => $menungguPickup,
            'dalamPengiriman' => $dalamPengiriman,
            'selesaiHariIni' => $selesaiHariIni,
            'jarakBulanIni' => $jarakBulanIni,
            'activeDeliveries' => collect($activeDeliveries)->sortByDesc('created_at')->take(5),
            'semuaPelabuhan' => $semuaPelabuhan,
        ]);
    }

    public function updateStatus(Request $request)
    {
        $user = Auth::user();
        $operator = $user->operator;

        if (!$operator) {
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'kode_detail_order' => 'required|exists:detail_orders,kode_detail_order',
            'lokasi_saat_ini' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $detailOrder = DetailOrder::with('rute')->where('kode_detail_order', $request->kode_detail_order)
            ->where('kode_operator', $operator->kode_operator)
            ->firstOrFail();

        $rute = $detailOrder->rute;
        $pelabuhan = \App\Models\Pelabuhan::where('kode_pelabuhan', $request->lokasi_saat_ini)->first();
        $namaPelabuhan = $pelabuhan ? $pelabuhan->nama_pelabuhan : $request->lokasi_saat_ini;

        $kode_status_delivery = 2; // Default to transit
        if ($request->lokasi_saat_ini == $rute->kode_pelabuhan_asal) {
            $kode_status_delivery = 1; // Mulai
        } elseif ($request->lokasi_saat_ini == $rute->kode_pelabuhan_tujuan) {
            $kode_status_delivery = 3; // Selesai
        }

        // Prefix catatan with location
        $finalCatatan = "[Lokasi: " . $namaPelabuhan . "]";
        if (!empty($request->catatan)) {
            $finalCatatan .= " - " . $request->catatan;
        }

        // Insert history
        \App\Models\TrackingHistory::create([
            'kode_detail_order' => $detailOrder->kode_detail_order,
            'kode_status_delivery' => $kode_status_delivery,
            'catatan' => $finalCatatan,
        ]);

        // Update latest status on detail_orders
        $detailOrder->update([
            'kode_status_delivery' => $kode_status_delivery,
        ]);

        return redirect()->back()->with('success', 'Status pengiriman di ' . $namaPelabuhan . ' berhasil diperbarui!');
    }
}
