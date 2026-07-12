<?php

namespace App\Http\Controllers;

use App\Models\Linen;
use App\Models\Batch;
use App\Models\StokItem;
use App\Models\StokLog;
use App\Models\Distribusi;
use App\Models\Mesin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PegawaiController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Stats (mock/live consistent with screenshots)
        $linenMasukCount = 125;
        $diprosesCount = 45;
        $selesaiCount = 70;
        $distribusiCount = 30;
        $targetProgress = 82; // 82% progress target

        // Tugas Saya Hari Ini
        $myTasks = [
            ['jenis_linen' => 'Bed Sheet', 'qty' => 40, 'proses' => 'Pencucian'],
            ['jenis_linen' => 'Baju Operasi', 'qty' => 25, 'proses' => 'Pengeringan'],
            ['jenis_linen' => 'Sarung Bantal', 'qty' => 60, 'proses' => 'Pelipatan'],
        ];

        // Aktivitas Terbaru
        $recentActivities = [
            ['text' => 'Menerima linen ICU', 'time' => '08:15', 'status' => 'Selesai'],
            ['text' => 'Pencucian Bed Sheet', 'time' => '09:20', 'status' => 'Proses'],
            ['text' => 'Distribusi Linen OK', 'time' => '10:45', 'status' => 'Selesai'],
        ];

        return Inertia::render('Pegawai/Dashboard', [
            'linenMasukCount' => $linenMasukCount,
            'diprosesCount' => $diprosesCount,
            'selesaiCount' => $selesaiCount,
            'distribusiCount' => $distribusiCount,
            'targetProgress' => $targetProgress,
            'myTasks' => $myTasks,
            'recentActivities' => $recentActivities,
        ]);
    }

    // Penerimaan Linen (Linen CRUD)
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

        return Inertia::render('Pegawai/Linens/Index', [
            'linens' => $linens,
            'totalLinen' => $totalLinen,
            'bersihCount' => $bersihCount,
            'diprosesCount' => $diprosesCount,
            'rusakCount' => $rusakCount,
            'search' => $search,
        ]);
    }

    public function linensCreate()
    {
        return Inertia::render('Pegawai/Linens/Create');
    }

    public function linensStore(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:linens,code',
            'nama_linen' => 'required|string',
            'kategori' => 'required|string',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:Bersih,Kotor,Diproses,Rusak',
        ]);

        Linen::create($validated);
        return redirect()->route('pegawai.linens')->with('success', 'Linen berhasil ditambahkan.');
    }

    public function linensEdit(Linen $linen)
    {
        return Inertia::render('Pegawai/Linens/Edit', ['linen' => $linen]);
    }

    public function linensUpdate(Request $request, Linen $linen)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:linens,code,' . $linen->id,
            'nama_linen' => 'required|string',
            'kategori' => 'required|string',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:Bersih,Kotor,Diproses,Rusak',
        ]);

        $linen->update($validated);
        return redirect()->route('pegawai.linens')->with('success', 'Linen berhasil diupdate.');
    }

    public function linensUpdateStatus(Request $request, Linen $linen)
    {
        $validated = $request->validate([
            'status' => 'required|in:Bersih,Kotor,Diproses,Rusak',
        ]);

        $linen->update(['status' => $validated['status']]);
        return back()->with('success', 'Status linen berhasil diperbarui.');
    }

    public function linensDestroy(Linen $linen)
    {
        $linen->delete();
        return back()->with('success', 'Linen berhasil dihapus.');
    }

    // Proses Laundry (Laundry Process Center)
    public function laundry()
    {
        $menungguCount = Batch::where('status', 'Menunggu')->count();
        $diprosesCount = Batch::whereIn('status', ['Pencucian', 'Pengeringan', 'Penyetrikaan'])->count();
        $selesaiCount = Batch::where('status', 'Selesai')->count();
        $mesinAktifCount = Mesin::where('status', 'Aktif')->count();

        $mesins = Mesin::where('status', 'Aktif')->get();
        $batches = Batch::with('mesin')->get();

        return Inertia::render('Pegawai/Laundry/Index', [
            'menungguCount' => $menungguCount,
            'diprosesCount' => $diprosesCount,
            'selesaiCount' => $selesaiCount,
            'mesinAktifCount' => $mesinAktifCount,
            'mesins' => $mesins,
            'batches' => $batches,
        ]);
    }

    public function laundryStartBatch(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'mesin_id' => 'required|exists:mesins,id',
        ]);

        $batch->update([
            'status' => 'Pencucian',
            'progress' => 25,
            'started_at' => now(),
            'mesin_id' => $validated['mesin_id'],
        ]);

        return back()->with('success', 'Proses laundry batch ' . $batch->kode_batch . ' dimulai.');
    }

    public function laundryNextState(Batch $batch)
    {
        $statusSequence = ['Menunggu', 'Pencucian', 'Pengeringan', 'Penyetrikaan', 'Selesai'];
        $currentIndex = array_search($batch->status, $statusSequence);

        if ($currentIndex !== false && $currentIndex < count($statusSequence) - 1) {
            $nextStatus = $statusSequence[$currentIndex + 1];
            $progressSequence = [0, 25, 50, 75, 100];
            $nextProgress = $progressSequence[$currentIndex + 1];

            $updateData = [
                'status' => $nextStatus,
                'progress' => $nextProgress,
            ];

            if ($nextStatus === 'Selesai') {
                $updateData['finished_at'] = now();
                if ($batch->started_at) {
                    $updateData['duration_minutes'] = now()->diffInMinutes($batch->started_at);
                } else {
                    $updateData['duration_minutes'] = rand(30, 90);
                }
                $updateData['mesin_id'] = null; // Free machine
            }

            $batch->update($updateData);

            return back()->with('success', 'Status batch ' . $batch->kode_batch . ' diperbarui ke ' . $nextStatus . '.');
        }

        return back()->with('error', 'Status batch tidak dapat diperbarui.');
    }

    // Kelola Stok
    public function stok()
    {
        $items = StokItem::all();

        $totalItem = $items->count();
        $stokAman = $items->filter(fn($item) => $item->status === 'Aman')->count();
        $stokMenipis = $items->filter(fn($item) => $item->status === 'Menipis')->count();
        $stokHabis = $items->filter(fn($item) => $item->status === 'Habis')->count();

        return Inertia::render('Pegawai/Stok/Index', [
            'items' => $items,
            'totalItem' => $totalItem,
            'stokAman' => $stokAman,
            'stokMenipis' => $stokMenipis,
            'stokHabis' => $stokHabis,
        ]);
    }

    public function stokCreate()
    {
        return Inertia::render('Pegawai/Stok/Create');
    }

    public function stokEdit(StokItem $item)
    {
        return Inertia::render('Pegawai/Stok/Edit', ['item' => $item]);
    }

    public function stokUpdate(Request $request, StokItem $item)
    {
        $validated = $request->validate([
            'nama_item' => 'required|string',
            'kategori' => 'required|string',
            'stok_saat_ini' => 'required|integer|min:0',
            'minimum_stok' => 'required|integer|min:0',
            'maksimum_stok' => 'required|integer|min:0',
            'satuan' => 'required|string',
        ]);

        $item->update($validated);

        return redirect()->route('pegawai.stok')->with('success', 'Item stok berhasil diperbarui.');
    }

    public function stokStore(Request $request)
    {
        $validated = $request->validate([
            'nama_item' => 'required|string',
            'kategori' => 'required|string',
            'stok_saat_ini' => 'required|integer|min:0',
            'minimum_stok' => 'required|integer|min:0',
            'maksimum_stok' => 'required|integer|min:0',
            'satuan' => 'required|string',
        ]);

        $item = StokItem::create($validated);

        // Log initial entry
        StokLog::create([
            'stok_item_id' => $item->id,
            'user_id' => Auth::id(),
            'petugas_nama' => Auth::user()->name,
            'aktivitas' => 'Pemasukan',
            'jumlah' => $validated['stok_saat_ini'],
        ]);

        return redirect()->route('pegawai.stok')->with('success', 'Stok item berhasil ditambahkan.');
    }

    public function stokIncrement(StokItem $item)
    {
        if ($item->stok_saat_ini >= $item->maksimum_stok) {
            return back()->with('error', 'Stok sudah mencapai batas maksimum kapasitas.');
        }

        $item->increment('stok_saat_ini');

        // Log movement
        StokLog::create([
            'stok_item_id' => $item->id,
            'user_id' => Auth::id(),
            'petugas_nama' => Auth::user()->name,
            'aktivitas' => 'Pemasukan',
            'jumlah' => 1,
        ]);

        return back()->with('success', 'Stok ' . $item->nama_item . ' berhasil ditambahkan.');
    }

    public function stokDecrement(StokItem $item)
    {
        if ($item->stok_saat_ini <= 0) {
            return back()->with('error', 'Stok sudah habis, tidak dapat dikurangi.');
        }

        $item->decrement('stok_saat_ini');

        // Log movement
        StokLog::create([
            'stok_item_id' => $item->id,
            'user_id' => Auth::id(),
            'petugas_nama' => Auth::user()->name,
            'aktivitas' => 'Pengambilan',
            'jumlah' => 1,
        ]);

        return back()->with('success', 'Stok ' . $item->nama_item . ' berhasil dikurangi.');
    }

    // Distribusi Linen
    public function distribusi(Request $request)
    {
        $search = $request->input('search');
        $query = Distribusi::with('item');

        if ($search) {
            $query->where('kode', 'like', "%{$search}%")
                  ->orWhere('ruangan', 'like', "%{$search}%");
        }

        $distribusis = $query->get()->map(function ($dist) {
            return array_merge($dist->toArray(), [
                'tanggal' => $dist->tanggal ? $dist->tanggal->format('Y-m-d') : null,
            ]);
        });

        $totalDistribusi = Distribusi::count();
        $dikirimCount = Distribusi::where('status', 'Dikirim')->count();
        $diterimaCount = Distribusi::where('status', 'Diterima')->count();
        $menungguCount = Distribusi::where('status', 'Menunggu')->count();

        return Inertia::render('Pegawai/Distribusi/Index', [
            'distribusis' => $distribusis,
            'totalDistribusi' => $totalDistribusi,
            'dikirimCount' => $dikirimCount,
            'diterimaCount' => $diterimaCount,
            'menungguCount' => $menungguCount,
            'search' => $search,
        ]);
    }

    public function distribusiCreate()
    {
        $stokItems = StokItem::where('kategori', 'Linen')->get();
        return Inertia::render('Pegawai/Distribusi/Create', ['stokItems' => $stokItems]);
    }

    public function distribusiStore(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|unique:distribusis,kode',
            'ruangan' => 'required|string',
            'stok_item_id' => 'required|exists:stok_items,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'status' => 'required|in:Menunggu,Dikirim,Diterima',
        ]);

        // Adjust shipping status base on status
        $statusPengiriman = 'Menunggu Pengiriman';
        if ($validated['status'] === 'Dikirim') {
            $statusPengiriman = 'Dalam Perjalanan';
        } elseif ($validated['status'] === 'Diterima') {
            $statusPengiriman = 'Sudah Diterima';
        }

        $validated['status_pengiriman'] = $statusPengiriman;

        // If status is Diterima or Dikirim, we should reduce stock
        $item = StokItem::find($validated['stok_item_id']);
        if ($item->stok_saat_ini < $validated['jumlah']) {
            return back()->with('error', 'Stok item tidak mencukupi untuk distribusi.');
        }

        $item->decrement('stok_saat_ini', $validated['jumlah']);

        // Log stock movement
        StokLog::create([
            'stok_item_id' => $item->id,
            'user_id' => Auth::id(),
            'petugas_nama' => Auth::user()->name,
            'aktivitas' => 'Pengambilan',
            'jumlah' => $validated['jumlah'],
        ]);

        Distribusi::create($validated);

        return redirect()->route('pegawai.distribusi')->with('success', 'Distribusi baru berhasil didaftarkan.');
    }

    public function distribusiEdit(Distribusi $distribusi)
    {
        $distribusiData = array_merge($distribusi->toArray(), [
            'tanggal' => $distribusi->tanggal ? $distribusi->tanggal->format('Y-m-d') : null,
        ]);
        return Inertia::render('Pegawai/Distribusi/Edit', ['distribusi' => $distribusiData]);
    }

    public function distribusiUpdate(Request $request, Distribusi $distribusi)
    {
        $validated = $request->validate([
            'kode' => 'required|string|unique:distribusis,kode,' . $distribusi->id,
            'ruangan' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'status' => 'required|in:Menunggu,Dikirim,Diterima',
        ]);

        // Adjust shipping status base on status
        $statusPengiriman = 'Menunggu Pengiriman';
        if ($validated['status'] === 'Dikirim') {
            $statusPengiriman = 'Dalam Perjalanan';
        } elseif ($validated['status'] === 'Diterima') {
            $statusPengiriman = 'Sudah Diterima';
        }

        $validated['status_pengiriman'] = $statusPengiriman;

        // Handle stock adjustment if the quantity changes
        $item = $distribusi->item;
        $difference = $validated['jumlah'] - $distribusi->jumlah;

        if ($difference > 0) {
            if ($item->stok_saat_ini < $difference) {
                return back()->with('error', 'Stok item tidak mencukupi untuk penyesuaian jumlah.');
            }
            $item->decrement('stok_saat_ini', $difference);
            StokLog::create([
                'stok_item_id' => $item->id,
                'user_id' => Auth::id(),
                'petugas_nama' => Auth::user()->name,
                'aktivitas' => 'Pengambilan',
                'jumlah' => $difference,
            ]);
        } elseif ($difference < 0) {
            $item->increment('stok_saat_ini', abs($difference));
            StokLog::create([
                'stok_item_id' => $item->id,
                'user_id' => Auth::id(),
                'petugas_nama' => Auth::user()->name,
                'aktivitas' => 'Pemasukan',
                'jumlah' => abs($difference),
            ]);
        }

        $distribusi->update($validated);

        return redirect()->route('pegawai.distribusi')->with('success', 'Data distribusi berhasil diperbarui.');
    }

    public function distribusiDestroy(Distribusi $distribusi)
    {
        // Return stock back on delete
        $item = $distribusi->item;
        $item->increment('stok_saat_ini', $distribusi->jumlah);

        StokLog::create([
            'stok_item_id' => $item->id,
            'user_id' => Auth::id(),
            'petugas_nama' => Auth::user()->name,
            'aktivitas' => 'Pemasukan',
            'jumlah' => $distribusi->jumlah,
        ]);

        $distribusi->delete();
        return back()->with('success', 'Distribusi berhasil dihapus dan stok dikembalikan.');
    }
}
