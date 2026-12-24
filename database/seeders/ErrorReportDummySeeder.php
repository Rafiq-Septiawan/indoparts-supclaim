<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\ErrorReport;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ErrorReportDummySeeder extends Seeder
{
    /**
     * Membuat 50 data dummy laporan kesalahan barang tanpa foto.
     */
    public function run(): void
    {
        $user = User::where('role', 'user')->first() ?? User::first();
        if (!$user) {
            $this->command?->error('Tidak ada user di database.');
            return;
        }

        $placement = $user->activePlacement()->first();
        $divisionId = $placement?->division_id ?? Division::first()?->id;

        if (!$divisionId) {
            $this->command?->error('Tidak ada divisi di database.');
            return;
        }

        $suppliers = [
            ['name' => 'KINGDOW', 'type' => 'lokal'],
            ['name' => 'Sentif', 'type' => 'impor'],
            ['name' => 'PT Mitra Jaya', 'type' => 'lokal'],
            ['name' => 'CV Karya Mandiri', 'type' => 'lokal'],
            ['name' => 'Guangzhou Auto', 'type' => 'impor'],
            ['name' => 'PT Sinar Abadi', 'type' => 'lokal'],
            ['name' => 'Taiwan Moto Parts', 'type' => 'impor'],
            ['name' => 'Shanghai Autoparts', 'type' => 'impor'],
            ['name' => 'PT Nusantara Komponen', 'type' => 'lokal'],
            ['name' => 'Yadea Parts', 'type' => 'impor'],
        ];

        $containers = [
            'MSKU1234567',
            'TCLU9876543',
            'OOLU4567890',
            'CMAU2345678',
            'HLXU7654321',
            null,
        ];

        $itemNames = [
            'Kampas Rem Depan',
            'Kampas Rem Belakang',
            'Filter Oli Mesin',
            'Filter Udara',
            'Busi Iridium',
            'V-Belt Matic',
            'Roller Matic 10gr',
            'Bearing Roda 6201',
            'Seal Shock Depan',
            'Rantai Keteng',
            'Gear Set 428H',
            'Kabel Gas',
            'Kabel Kopling',
            'Kanvas Kopling Set',
            'Piston Kit STD',
            'Ring Piston 0.50',
            'Bohlam Lampu LED H4',
            'Aki Kering 12V 5Ah',
            'Piringan Cakram Depan',
            'Koil Pengapian',
        ];

        // Kombinasi beragam: unit 'koli' (sesuai koli & koli lebih beberapa pcs) dan unit 'pcs' (jumlah di bawah 1 koli)
        $templates = [
            // Unit: koli (dengan variasi lebih pcs di keterangan)
            ['quantity' => 1, 'unit' => 'koli', 'notes' => '1 koli lebih 5 pcs'],
            ['quantity' => 2, 'unit' => 'koli', 'notes' => '2 koli lebih 3 pcs'],
            ['quantity' => 1, 'unit' => 'koli', 'notes' => '1 koli lebih 8 pcs'],
            ['quantity' => 3, 'unit' => 'koli', 'notes' => '3 koli lebih 2 pcs'],
            ['quantity' => 4, 'unit' => 'koli', 'notes' => '4 koli lebih 6 pcs (campur tipe lain)'],
            ['quantity' => 1, 'unit' => 'koli', 'notes' => '1 koli lebih 7 pcs'],
            ['quantity' => 2, 'unit' => 'koli', 'notes' => '2 koli lebih 4 pcs'],
            ['quantity' => 5, 'unit' => 'koli', 'notes' => '5 koli lebih 10 pcs'],

            // Unit: koli (jumlah utuh sesuai koli)
            ['quantity' => 1, 'unit' => 'koli', 'notes' => '1 koli barang salah kirim tipe'],
            ['quantity' => 2, 'unit' => 'koli', 'notes' => '2 koli kemasan penyok dan basah'],
            ['quantity' => 3, 'unit' => 'koli', 'notes' => '3 koli label dus tidak sesuai isi'],
            ['quantity' => 4, 'unit' => 'koli', 'notes' => '4 koli barang tertukar dengan PO lain'],
            ['quantity' => 5, 'unit' => 'koli', 'notes' => '5 koli barang tidak sesuai spesifikasi'],
            ['quantity' => 6, 'unit' => 'koli', 'notes' => '6 koli dus rusak saat pembongkaran'],
            ['quantity' => 8, 'unit' => 'koli', 'notes' => '8 koli salah warna/varian'],
            ['quantity' => 10, 'unit' => 'koli', 'notes' => '10 koli barang double kirim'],
            ['quantity' => 2, 'unit' => 'koli', 'notes' => '2 koli part berkarat'],
            ['quantity' => 3, 'unit' => 'koli', 'notes' => '3 koli kode part tidak terbaca'],

            // Unit: pcs (jumlah di bawah 1 koli)
            ['quantity' => 10, 'unit' => 'pcs', 'notes' => 'Isi 1 koli 12 pcs, ditemukan hanya 10 pcs'],
            ['quantity' => 5, 'unit' => 'pcs', 'notes' => '5 pcs cacat produksi (dari 1 koli isi 20 pcs)'],
            ['quantity' => 8, 'unit' => 'pcs', 'notes' => 'Isi 1 koli 10 pcs, fisik hanya 8 pcs'],
            ['quantity' => 15, 'unit' => 'pcs', 'notes' => '15 pcs kemasan sobek (dari 1 koli isi 24 pcs)'],
            ['quantity' => 3, 'unit' => 'pcs', 'notes' => '3 pcs salah ukuran (dari 1 koli isi 12 pcs)'],
            ['quantity' => 6, 'unit' => 'pcs', 'notes' => '6 pcs tanpa barcode (dari 1 koli isi 12 pcs)'],
            ['quantity' => 11, 'unit' => 'pcs', 'notes' => 'Isi 1 koli 12 pcs, ditemukan hanya 11 pcs'],
            ['quantity' => 4, 'unit' => 'pcs', 'notes' => '4 pcs berkarat (dari 1 koli isi 10 pcs)'],
            ['quantity' => 7, 'unit' => 'pcs', 'notes' => '7 pcs part tidak sesuai PO (dari 1 koli isi 20 pcs)'],
            ['quantity' => 9, 'unit' => 'pcs', 'notes' => 'Isi 1 koli 15 pcs, hanya diterima 9 pcs'],
            ['quantity' => 18, 'unit' => 'pcs', 'notes' => 'Isi 1 koli 24 pcs, ditemukan hanya 18 pcs'],
            ['quantity' => 2, 'unit' => 'pcs', 'notes' => '2 pcs pecah/retak (dari 1 koli isi 10 pcs)'],
        ];

        // Sebar tanggal di bulan Desember 2026 (01 s/d 24 Desember 2026)
        $startDate = Carbon::create(2026, 12, 1);

        for ($i = 0; $i < 50; $i++) {
            // Pilih supplier dengan bobot agar ada Top Supplier yang jelas di Excel Ringkasan
            $supplierIndex = match (true) {
                $i % 5 === 0 => 0, // KINGDOW
                $i % 6 === 0 => 1, // Sentif
                $i % 7 === 0 => 2, // PT Mitra Jaya
                default => $i % count($suppliers),
            };
            $supplier = $suppliers[$supplierIndex];

            $template = $templates[$i % count($templates)];
            $reportDate = $startDate->copy()->addDays($i % 24)->toDateString();

            $containerNumber = $supplier['type'] === 'impor'
                ? $containers[$i % count($containers)]
                : null;

            ErrorReport::create([
                'user_id' => $user->id,
                'division_id' => $divisionId,
                'supplier_id' => null,
                'custom_supplier_name' => $supplier['name'],
                'custom_supplier_type' => $supplier['type'],
                'report_date' => $reportDate,
                'container_number' => $containerNumber,
                'item_name' => $itemNames[array_rand($itemNames)],
                'quantity' => $template['quantity'],
                'unit' => $template['unit'],
                'notes' => $template['notes'],
            ]);
        }

        $this->command?->info('Berhasil membuat 50 data dummy laporan kesalahan barang (tanpa foto).');
    }
}
