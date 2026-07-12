<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Linen;
use App\Models\Mesin;
use App\Models\StokItem;
use App\Models\StokLog;
use App\Models\Batch;
use App\Models\Distribusi;
use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        User::create([
            'name' => 'Andi Saputra',
            'username' => 'pegawai01',
            'password' => Hash::make('pegawai01'),
            'role' => 'pegawai',
            'status' => 'aktif',
        ]);

        User::create([
            'name' => 'Siti Aminah',
            'username' => 'pegawai02',
            'password' => Hash::make('pegawai02'),
            'role' => 'pegawai',
            'status' => 'nonaktif',
        ]);

        // 2. Seed Linens
        Linen::create([
            'code' => 'LN-001',
            'nama_linen' => 'Sprei ICU',
            'kategori' => 'Sprei',
            'stok' => 120,
            'status' => 'Bersih',
        ]);

        Linen::create([
            'code' => 'LN-002',
            'nama_linen' => 'Selimut VIP',
            'kategori' => 'Selimut',
            'stok' => 45,
            'status' => 'Kotor',
        ]);

        Linen::create([
            'code' => 'LN-003',
            'nama_linen' => 'Baju Pasien',
            'kategori' => 'Pakaian',
            'stok' => 80,
            'status' => 'Diproses',
        ]);

        Linen::create([
            'code' => 'LN-004',
            'nama_linen' => 'Handuk RS',
            'kategori' => 'Handuk',
            'stok' => 10,
            'status' => 'Rusak',
        ]);

        // 3. Seed Mesins
        $m1 = Mesin::create([
            'code' => 'MSN-001',
            'nama_mesin' => 'Washer 01',
            'jenis' => 'Mesin Cuci',
            'kapasitas' => 50,
            'lokasi' => 'Area Pencucian',
            'status' => 'Aktif',
        ]);

        $m2 = Mesin::create([
            'code' => 'MSN-002',
            'nama_mesin' => 'Washer 02',
            'jenis' => 'Mesin Cuci',
            'kapasitas' => 75,
            'lokasi' => 'Area Pencucian',
            'status' => 'Aktif',
        ]);

        $m3 = Mesin::create([
            'code' => 'MSN-003',
            'nama_mesin' => 'Dryer 01',
            'jenis' => 'Mesin Pengering',
            'kapasitas' => 50,
            'lokasi' => 'Area Pengering',
            'status' => 'Maintenance',
        ]);

        $m4 = Mesin::create([
            'code' => 'MSN-004',
            'nama_mesin' => 'Ironer 01',
            'jenis' => 'Mesin Setrika',
            'kapasitas' => 100,
            'lokasi' => 'Area Finishing',
            'status' => 'Rusak',
        ]);

        // 4. Seed Stok Items (Persediaan)
        $s1 = StokItem::create([
            'nama_item' => 'Sprei Pasien',
            'kategori' => 'Linen',
            'stok_saat_ini' => 120,
            'minimum_stok' => 50,
            'maksimum_stok' => 120,
            'satuan' => 'Pcs',
        ]);

        $s2 = StokItem::create([
            'nama_item' => 'Sarung Bantal',
            'kategori' => 'Linen',
            'stok_saat_ini' => 85,
            'minimum_stok' => 40,
            'maksimum_stok' => 85,
            'satuan' => 'Pcs',
        ]);

        $s3 = StokItem::create([
            'nama_item' => 'Handuk Pasien',
            'kategori' => 'Linen',
            'stok_saat_ini' => 30,
            'minimum_stok' => 40,
            'maksimum_stok' => 80,
            'satuan' => 'Pcs',
        ]);

        $s4 = StokItem::create([
            'nama_item' => 'Seragam Perawat',
            'kategori' => 'Linen',
            'stok_saat_ini' => 65,
            'minimum_stok' => 30,
            'maksimum_stok' => 65,
            'satuan' => 'Pcs',
        ]);

        $s5 = StokItem::create([
            'nama_item' => 'Deterjen Laundry',
            'kategori' => 'Bahan Laundry',
            'stok_saat_ini' => 75,
            'minimum_stok' => 25,
            'maksimum_stok' => 75,
            'satuan' => 'Kg',
        ]);

        $s6 = StokItem::create([
            'nama_item' => 'Softener',
            'kategori' => 'Bahan Laundry',
            'stok_saat_ini' => 20,
            'minimum_stok' => 20,
            'maksimum_stok' => 40,
            'satuan' => 'Liter',
        ]);

        $s7 = StokItem::create([
            'nama_item' => 'Desinfektan',
            'kategori' => 'Bahan Laundry',
            'stok_saat_ini' => 10,
            'minimum_stok' => 15,
            'maksimum_stok' => 30,
            'satuan' => 'Liter',
        ]);

        $s8 = StokItem::create([
            'nama_item' => 'Plastik Packing',
            'kategori' => 'Perlengkapan',
            'stok_saat_ini' => 0,
            'minimum_stok' => 50,
            'maksimum_stok' => 100,
            'satuan' => 'Pcs',
        ]);

        // 5. Seed Stok Logs
        StokLog::create([
            'stok_item_id' => $s1->id,
            'petugas_nama' => 'Petugas Gudang',
            'aktivitas' => 'Pemasukan',
            'jumlah' => 50,
            'created_at' => '2025-07-10 08:15:00',
        ]);

        StokLog::create([
            'stok_item_id' => $s3->id,
            'petugas_nama' => 'Laundry',
            'aktivitas' => 'Pengambilan',
            'jumlah' => 20,
            'created_at' => '2025-07-10 10:30:00',
        ]);

        StokLog::create([
            'stok_item_id' => $s5->id,
            'petugas_nama' => 'Kepala Laundry',
            'aktivitas' => 'Pemasukan',
            'jumlah' => 25,
            'created_at' => '2025-07-11 09:00:00',
        ]);

        StokLog::create([
            'stok_item_id' => $s2->id,
            'petugas_nama' => 'Ruang Rawat Inap',
            'aktivitas' => 'Pengambilan',
            'jumlah' => 15,
            'created_at' => '2025-07-11 13:45:00',
        ]);

        // 6. Seed Batches
        Batch::create([
            'kode_batch' => 'BT-2026-001',
            'asal_ruangan' => 'Ruang ICU',
            'jumlah_linen' => 35,
            'status' => 'Pencucian',
            'progress' => 25,
            'started_at' => now()->subMinutes(1625),
            'duration_minutes' => 1625,
            'mesin_id' => $m1->id,
        ]);

        Batch::create([
            'kode_batch' => 'BT-2026-002',
            'asal_ruangan' => 'Rawat Inap Mawar',
            'jumlah_linen' => 42,
            'status' => 'Pengeringan',
            'progress' => 50,
            'started_at' => now()->subMinutes(1655),
            'duration_minutes' => 1655,
            'mesin_id' => $m2->id,
        ]);

        Batch::create([
            'kode_batch' => 'BT-2026-003',
            'asal_ruangan' => 'Kamar Operasi',
            'jumlah_linen' => 28,
            'status' => 'Penyetrikaan',
            'progress' => 75,
            'started_at' => now()->subMinutes(1685),
            'duration_minutes' => 1685,
            'mesin_id' => null,
        ]);

        Batch::create([
            'kode_batch' => 'BT-2026-004',
            'asal_ruangan' => 'IGD',
            'jumlah_linen' => 30,
            'status' => 'Selesai',
            'progress' => 100,
            'started_at' => now()->subMinutes(1745),
            'finished_at' => now()->subMinutes(35),
            'duration_minutes' => 1745,
            'mesin_id' => null,
        ]);

        Batch::create([
            'kode_batch' => 'BT-2026-005',
            'asal_ruangan' => 'Rawat Inap Melati',
            'jumlah_linen' => 24,
            'status' => 'Menunggu',
            'progress' => 0,
            'started_at' => null,
            'duration_minutes' => null,
            'mesin_id' => null,
        ]);

        // 7. Seed Distribusis
        Distribusi::create([
            'kode' => 'DST-001',
            'ruangan' => 'ICU',
            'stok_item_id' => $s1->id,
            'jumlah' => 50,
            'tanggal' => '2026-07-03',
            'status' => 'Dikirim',
            'status_pengiriman' => 'Dalam Perjalanan',
        ]);

        Distribusi::create([
            'kode' => 'DST-002',
            'ruangan' => 'IGD',
            'stok_item_id' => $s3->id,
            'jumlah' => 30,
            'tanggal' => '2026-07-03',
            'status' => 'Diterima',
            'status_pengiriman' => 'Sudah Diterima',
        ]);

        Distribusi::create([
            'kode' => 'DST-003',
            'ruangan' => 'Rawat Inap',
            'stok_item_id' => $s2->id,
            'jumlah' => 40,
            'tanggal' => '2026-07-03',
            'status' => 'Menunggu',
            'status_pengiriman' => 'Menunggu Pengiriman',
        ]);

        // 8. Seed Orders (Admin dashboard latest order laundry)
        Order::create([
            'kode_order' => 'ORD-001',
            'ruangan' => 'ICU',
            'linen_type' => 'Sprei',
            'berat' => 15,
            'priority' => 'High',
            'status' => 'Diproses',
            'sla_limit_hours' => 1,
        ]);

        Order::create([
            'kode_order' => 'ORD-002',
            'ruangan' => 'IGD',
            'linen_type' => 'Selimut',
            'berat' => 10,
            'priority' => 'Medium',
            'status' => 'Distribusi',
            'sla_limit_hours' => 2,
        ]);

        Order::create([
            'kode_order' => 'ORD-003',
            'ruangan' => 'Rawat Inap',
            'linen_type' => 'Baju Pasien',
            'berat' => 8,
            'priority' => 'Normal',
            'status' => 'Selesai',
            'sla_limit_hours' => 2,
        ]);
    }
}
