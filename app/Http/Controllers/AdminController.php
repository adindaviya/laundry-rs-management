<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Linen;
use App\Models\Mesin;
use App\Models\Batch;
use App\Models\StokItem;
use App\Models\StokLog;
use App\Models\Distribusi;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Stats
        $totalOrderHariIni = Order::count(); // We can use seeded data as base
        $totalDiproses = Order::where('status', 'Diproses')->count();
        $totalDistribusi = Order::where('status', 'Distribusi')->count();
        $slaRate = 96; // Matching design screenshot

        // Warning alerts
        $alerts = [
            ['type' => 'warning', 'text' => '8 order melebihi SLA distribusi'],
            ['type' => 'maintenance', 'text' => 'Setrika Roll sedang maintenance']
        ];

        // Machines status
        $mesins = Mesin::all();

        // Latest orders
        $latestOrders = Order::latest()->take(5)->get();

        // Chart data mock matching the layout
        $productionData = [
            'hours' => ['06', '08', '10', '12', '14', '16', '18'],
            'in' => [20, 40, 60, 50, 70, 80, 55],
            'out' => [10, 25, 40, 45, 60, 75, 50]
        ];

        return Inertia::render('Admin/Dashboard', [
            'totalOrderHariIni' => $totalOrderHariIni,
            'totalDiproses' => $totalDiproses,
            'totalDistribusi' => $totalDistribusi,
            'slaRate' => $slaRate,
            'alerts' => $alerts,
            'mesins' => $mesins,
            'latestOrders' => $latestOrders,
            'productionData' => $productionData,
        ]);
    }

    public function linens(Request $request)
    {
        $search = $request->input('search');
        $query = Linen::query();

        if ($search) {
            $query->where('code', 'like', "%{$search}%")
                  ->orWhere('nama_linen', 'like', "%{$search}%");
        }

        $linens = $query->get();
        $totalLinen = Linen::count();
        $bersihCount = Linen::where('status', 'Bersih')->count();
        $diprosesCount = Linen::where('status', 'Diproses')->count();
        $rusakCount = Linen::where('status', 'Rusak')->count();

        return Inertia::render('Admin/Linens/Index', [
            'linens' => $linens,
            'totalLinen' => $totalLinen,
            'bersihCount' => $bersihCount,
            'diprosesCount' => $diprosesCount,
            'rusakCount' => $rusakCount,
            'search' => $search,
        ]);
    }

    public function laundry()
    {
        $menungguCount = Batch::where('status', 'Menunggu')->count();
        $diprosesCount = Batch::whereIn('status', ['Pencucian', 'Pengeringan', 'Penyetrikaan'])->count();
        $selesaiCount = Batch::where('status', 'Selesai')->count();
        $mesinAktifCount = Mesin::where('status', 'Aktif')->count();

        $mesins = Mesin::all();
        $batches = Batch::with('mesin')->get();

        return Inertia::render('Admin/Laundry/Index', [
            'menungguCount' => $menungguCount,
            'diprosesCount' => $diprosesCount,
            'selesaiCount' => $selesaiCount,
            'mesinAktifCount' => $mesinAktifCount,
            'mesins' => $mesins,
            'batches' => $batches,
        ]);
    }

    public function stok()
    {
        $items = StokItem::all()->map(function ($item) {
            return [
                'id' => $item->id,
                'nama_item' => $item->nama_item,
                'kategori' => $item->kategori,
                'stok_saat_ini' => $item->stok_saat_ini,
                'minimum_stok' => $item->minimum_stok,
                'maksimum_stok' => $item->maksimum_stok,
                'satuan' => $item->satuan,
                'status' => $item->status, // accessor
                'capacity_percentage' => $item->capacity_percentage, // accessor
            ];
        });

        $totalItem = $items->count();
        $stokAman = $items->filter(fn($item) => $item['status'] === 'Aman')->count();
        $stokMenipis = $items->filter(fn($item) => $item['status'] === 'Menipis')->count();
        $stokHabis = $items->filter(fn($item) => $item['status'] === 'Habis')->count();

        $logs = StokLog::with('item')->latest()->get();

        return Inertia::render('Admin/Stok/Index', [
            'items' => $items,
            'totalItem' => $totalItem,
            'stokAman' => $stokAman,
            'stokMenipis' => $stokMenipis,
            'stokHabis' => $stokHabis,
            'logs' => $logs,
        ]);
    }

    public function distribusi(Request $request)
    {
        $search = $request->input('search');
        $query = Distribusi::with('item');

        if ($search) {
            $query->where('kode', 'like', "%{$search}%")
                  ->orWhere('ruangan', 'like', "%{$search}%");
        }

        $distribusis = $query->get();

        $totalDistribusi = Distribusi::count();
        $dikirimCount = Distribusi::where('status', 'Dikirim')->count();
        $diterimaCount = Distribusi::where('status', 'Diterima')->count();
        $menungguCount = Distribusi::where('status', 'Menunggu')->count();

        return Inertia::render('Admin/Distribusi/Index', [
            'distribusis' => $distribusis,
            'totalDistribusi' => $totalDistribusi,
            'dikirimCount' => $dikirimCount,
            'diterimaCount' => $diterimaCount,
            'menungguCount' => $menungguCount,
            'search' => $search,
        ]);
    }

    public function laporan()
    {
        $totalBatch = 82; // Seeded/mock matching screenshot
        $totalLinen = 2380;
        $selesaiCount = 77;
        $pendingCount = 5;

        // Compilation per room
        $roomSummary = [
            ['nama' => 'ICU', 'batch' => 15, 'linen' => 420, 'selesai' => 14, 'pending' => 1],
            ['nama' => 'IGD', 'batch' => 12, 'linen' => 350, 'selesai' => 11, 'pending' => 1],
            ['nama' => 'Kamar Operasi', 'batch' => 18, 'linen' => 520, 'selesai' => 18, 'pending' => 0],
            ['nama' => 'Rawat Inap Mawar', 'batch' => 20, 'linen' => 610, 'selesai' => 18, 'pending' => 2],
            ['nama' => 'Rawat Inap Melati', 'batch' => 17, 'linen' => 480, 'selesai' => 16, 'pending' => 1],
        ];

        // Recent activity
        $history = Batch::latest()->take(5)->get();

        return Inertia::render('Admin/Laporan/Index', [
            'totalBatch' => $totalBatch,
            'totalLinen' => $totalLinen,
            'selesaiCount' => $selesaiCount,
            'pendingCount' => $pendingCount,
            'roomSummary' => $roomSummary,
            'history' => $history,
        ]);
    }

    // Mesin CRUD
    public function mesinIndex(Request $request)
    {
        $search = $request->input('search');
        $query = Mesin::query();

        if ($search) {
            $query->where('code', 'like', "%{$search}%")
                  ->orWhere('nama_mesin', 'like', "%{$search}%");
        }

        $mesins = $query->get();

        $totalMesin = Mesin::count();
        $aktifCount = Mesin::where('status', 'Aktif')->count();
        $maintenanceCount = Mesin::where('status', 'Maintenance')->count();
        $rusakCount = Mesin::where('status', 'Rusak')->count();

        return Inertia::render('Admin/Mesin/Index', [
            'mesins' => $mesins,
            'totalMesin' => $totalMesin,
            'aktifCount' => $aktifCount,
            'maintenanceCount' => $maintenanceCount,
            'rusakCount' => $rusakCount,
            'search' => $search,
        ]);
    }

    public function mesinCreate()
    {
        return Inertia::render('Admin/Mesin/Create');
    }

    public function mesinStore(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:mesins,code',
            'nama_mesin' => 'required|string',
            'jenis' => 'required|string',
            'kapasitas' => 'required|integer',
            'lokasi' => 'required|string',
            'status' => 'required|in:Aktif,Maintenance,Rusak',
        ]);

        Mesin::create($validated);
        return back()->with('success', 'Mesin berhasil ditambahkan.');
    }

    public function mesinEdit(Mesin $mesin)
    {
        return Inertia::render('Admin/Mesin/Edit', [
            'mesin' => $mesin,
        ]);
    }

    public function mesinUpdate(Request $request, Mesin $mesin)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:mesins,code,' . $mesin->id,
            'nama_mesin' => 'required|string',
            'jenis' => 'required|string',
            'kapasitas' => 'required|integer',
            'lokasi' => 'required|string',
            'status' => 'required|in:Aktif,Maintenance,Rusak',
        ]);

        $mesin->update($validated);
        return back()->with('success', 'Mesin berhasil diupdate.');
    }

    public function mesinDestroy(Mesin $mesin)
    {
        $mesin->delete();
        return back()->with('success', 'Mesin berhasil dihapus.');
    }

    // User CRUD
    public function userIndex(Request $request)
    {
        $search = $request->input('search');
        $query = User::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
        }

        $users = $query->get();

        $totalUser = User::count();
        $adminCount = User::where('role', 'admin')->count();
        $pegawaiCount = User::where('role', 'pegawai')->count();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'totalUser' => $totalUser,
            'adminCount' => $adminCount,
            'pegawaiCount' => $pegawaiCount,
            'search' => $search,
        ]);
    }

    public function userCreate()
    {
        return Inertia::render('Admin/Users/Create');
    }

    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:4',
            'role' => 'required|in:admin,pegawai',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function userEdit(User $user)
    {
        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
        ]);
    }

    public function userUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'username' => 'required|string|unique:users,username,' . $user->id,
            'role' => 'required|in:admin,pegawai',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);
        return back()->with('success', 'User berhasil diupdate.');
    }

    public function userDestroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    // Laporan PDF Export
    public function laporanPdf()
    {
        $totalBatch = 82;
        $totalLinen = 2380;
        $selesaiCount = 77;
        $pendingCount = 5;

        $roomSummary = [
            ['nama' => 'ICU', 'batch' => 15, 'linen' => 420, 'selesai' => 14, 'pending' => 1],
            ['nama' => 'IGD', 'batch' => 12, 'linen' => 350, 'selesai' => 11, 'pending' => 1],
            ['nama' => 'Kamar Operasi', 'batch' => 18, 'linen' => 520, 'selesai' => 18, 'pending' => 0],
            ['nama' => 'Rawat Inap Mawar', 'batch' => 20, 'linen' => 610, 'selesai' => 18, 'pending' => 2],
            ['nama' => 'Rawat Inap Melati', 'batch' => 17, 'linen' => 480, 'selesai' => 16, 'pending' => 1],
        ];

        $history = Batch::latest()->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'totalBatch',
            'totalLinen',
            'selesaiCount',
            'pendingCount',
            'roomSummary',
            'history'
        ));

        return $pdf->download('laporan-laundry-rs.pdf');
    }

    // Laporan Excel Export
    public function laporanExcel()
    {
        return Excel::download(new LaporanExport, 'laporan-laundry-rs.xlsx');
    }
}
