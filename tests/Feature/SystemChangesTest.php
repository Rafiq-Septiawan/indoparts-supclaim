<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\ErrorReport;
use App\Models\Placement;
use App\Models\ReportPhoto;
use App\Models\Supplier;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SystemChangesTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'employee_id' => 'ADMIN01',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    private function makeUserInDivision(Division $division, string $position = 'user', string $empId = '10001'): User
    {
        $user = User::factory()->create([
            'employee_id' => $empId,
            'role' => 'user',
            'is_active' => true,
        ]);

        Placement::create([
            'user_id' => $user->id,
            'division_id' => $division->id,
            'position' => $position,
            'start_date' => today()->subDays(5),
        ]);

        return $user;
    }

    public function test_kelompok_feature_is_completely_removed(): void
    {
        $this->assertFalse(Schema::hasTable('groups'));
        $this->assertFalse(Schema::hasColumn('placements', 'group_id'));
        $this->assertFalse(Schema::hasColumn('error_reports', 'group_id'));
        $this->assertFalse(Schema::hasColumn('work_logs', 'group_id'));

        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get('/admin/groups')->assertNotFound();

        $dashboard = $this->actingAs($admin)->get('/dashboard');
        $dashboard->assertOk();
        $dashboard->assertDontSee('Kelompok');
    }

    public function test_role_term_is_replaced_with_jabatan_in_ui(): void
    {
        $admin = $this->makeAdmin();
        $div = Division::create(['name' => 'Produksi 1', 'is_active' => true]);
        $this->makeUserInDivision($div, 'kapok', '20001');

        $response = $this->actingAs($admin)->get('/admin/users');
        $response->assertOk();
        $response->assertSee('Jabatan');
        $response->assertSee('Ketua Divisi/Kapok');
        $response->assertDontSee('>Role<', false);
    }

    public function test_new_division_produksi_2_appears_in_user_and_placement_forms(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post('/admin/divisions', [
            'name' => 'Produksi 2',
        ])->assertRedirect('/admin/divisions');

        $createUser = $this->actingAs($admin)->get('/admin/users/create');
        $createUser->assertOk();
        $createUser->assertSee('Produksi 2');

        $produksi2 = Division::where('name', 'Produksi 2')->firstOrFail();

        $this->actingAs($admin)->post('/admin/users', [
            'employee_id' => '30001',
            'name' => 'Budi Produksi 2',
            'password' => 'secret123',
            'division_id' => $produksi2->id,
            'position' => 'user',
        ])->assertRedirect('/admin/users');

        $user = User::where('employee_id', '30001')->firstOrFail();
        $this->assertEquals($produksi2->id, $user->activePlacement->division_id);

        $placementPage = $this->actingAs($admin)->get("/admin/users/{$user->id}/placements");
        $placementPage->assertOk();
        $placementPage->assertSee('Produksi 2');
    }

    public function test_division_form_and_table_no_longer_have_container_number_option(): void
    {
        $this->assertFalse(Schema::hasColumn('divisions', 'has_container_number'));

        $admin = $this->makeAdmin();
        $div = Division::create(['name' => 'Produksi 1', 'is_active' => true]);

        $this->actingAs($admin)->get('/admin/divisions/create')
            ->assertOk()
            ->assertDontSee('Form laporan divisi ini memakai nomor kontainer');

        $this->actingAs($admin)->get("/admin/divisions/{$div->id}/edit")
            ->assertOk()
            ->assertDontSee('Form laporan divisi ini memakai nomor kontainer');

        $this->actingAs($admin)->get('/admin/divisions')
            ->assertOk()
            ->assertDontSee('Nomor Kontainer');
    }

    public function test_admin_and_kapok_all_work_logs_show_done_picking_and_set_with_production_filters(): void
    {
        $admin = $this->makeAdmin();
        $div1 = Division::create(['name' => 'Produksi 1', 'can_do_picking' => true, 'is_active' => true]);
        $div2 = Division::create(['name' => 'Produksi 2', 'can_do_picking' => true, 'is_active' => true]);
        Division::create(['name' => 'Receiving', 'can_do_picking' => false, 'is_active' => true]);

        $kapok1 = $this->makeUserInDivision($div1, 'kapok', '40000');
        $u1 = $this->makeUserInDivision($div1, 'user', '40001');
        $u2 = $this->makeUserInDivision($div2, 'user', '40002');

        // Picking yang masih berjalan tidak tampil di admin/kapok
        WorkLog::create([
            'user_id' => $u1->id,
            'division_id' => $div1->id,
            'type' => 'picking',
            'spk_code' => 'SPK-PICK-RUN',
            'item_name' => 'Item Picking Running',
            'quantity' => 10,
            'status' => 'running',
            'started_at' => '2026-11-10 09:00:00',
        ]);

        // Picking yang sudah selesai tampil di admin/kapok
        WorkLog::create([
            'user_id' => $u1->id,
            'division_id' => $div1->id,
            'type' => 'picking',
            'spk_code' => 'SPK-PICK-DONE',
            'item_name' => 'Item Picking Div 1 Nov',
            'quantity' => 20,
            'status' => 'done',
            'started_at' => '2026-11-15 09:00:00',
            'finished_at' => '2026-11-15 10:00:00',
        ]);

        // Set yang sudah selesai tampil di admin/kapok
        WorkLog::create([
            'user_id' => $u2->id,
            'division_id' => $div2->id,
            'type' => 'set',
            'spk_code' => 'SPK-SET-DEC',
            'item_name' => 'Item Set Div 2 Dec',
            'quantity' => 30,
            'status' => 'done',
            'started_at' => '2026-12-01 09:00:00',
            'finished_at' => '2026-12-01 11:00:00',
        ]);

        // Tanpa filter: 2 pekerjaan selesai (Picking + Set), Picking running tidak tampil, filter divisi hanya Produksi 1 & 2
        $all = $this->actingAs($admin)->get('/work-logs');
        $all->assertOk();
        $all->assertSee('2 pekerjaan');
        $all->assertSee('Item Picking Div 1 Nov');
        $all->assertSee('Item Set Div 2 Dec');
        $all->assertDontSee('Item Picking Running');
        $all->assertSee('Produksi 1');
        $all->assertSee('Produksi 2');
        $all->assertDontSee('Receiving');

        // Kapok juga melihat pekerjaan selesai & filter divisi Produksi 1 / 2
        $kapokView = $this->actingAs($kapok1)->get('/work-logs');
        $kapokView->assertOk();
        $kapokView->assertSee('2 pekerjaan');
        $kapokView->assertSee('Item Picking Div 1 Nov');
        $kapokView->assertSee('Item Set Div 2 Dec');
        $kapokView->assertDontSee('Item Picking Running');

        // Filter divisi Produksi 2
        $byDiv = $this->actingAs($admin)->get('/work-logs?division_id=' . $div2->id);
        $byDiv->assertOk();
        $byDiv->assertSee('1 pekerjaan');
        $byDiv->assertSee('Item Set Div 2 Dec');
        $byDiv->assertDontSee('Item Picking Div 1 Nov');

        // Filter bulan November 2026
        $byMonth = $this->actingAs($kapok1)->get('/work-logs?bulan=11&tahun=2026');
        $byMonth->assertOk();
        $byMonth->assertSee('1 pekerjaan');
        $byMonth->assertSee('Item Picking Div 1 Nov');
        $byMonth->assertDontSee('Item Set Div 2 Dec');

        // Kombinasi divisi Produksi 2 + bulan November 2026 -> 0 hasil
        $combinedEmpty = $this->actingAs($admin)->get('/work-logs?division_id=' . $div2->id . '&bulan=11&tahun=2026');
        $combinedEmpty->assertOk();
        $combinedEmpty->assertSee('0 pekerjaan');
    }

    public function test_receiving_division_cannot_access_picking_or_set_but_can_report_errors(): void
    {
        $receiving = Division::create(['name' => 'Receiving', 'can_do_picking' => false, 'is_active' => true]);
        $user = $this->makeUserInDivision($receiving, 'user', '50001');
        $supplier = Supplier::create(['name' => 'PT Tes Supplier', 'type' => 'impor', 'is_active' => true]);

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/error-reports');

        $reportsPage = $this->actingAs($user)->get('/error-reports');
        $reportsPage->assertOk();
        $reportsPage->assertDontSee('Pekerjaan Picking & Set');
        $reportsPage->assertDontSee('Pekerjaan');
        $reportsPage->assertSee('Daftar Laporan');

        // Blokir semua rute pekerjaan di sisi server
        $this->actingAs($user)->get('/work-logs')->assertForbidden();
        $this->actingAs($user)->get('/work-logs/picking/create')->assertForbidden();
        $this->actingAs($user)->post('/work-logs/picking', [
            'spk_code' => 'SPK-1',
            'item_name' => 'Item',
            'quantity' => 5,
        ])->assertForbidden();
        $this->actingAs($user)->get('/work-logs/set/create')->assertForbidden();
        $this->actingAs($user)->post('/work-logs/set', ['spk_code' => 'SPK-1'])->assertForbidden();

        // Alur laporan kesalahan tetap berfungsi penuh
        $this->actingAs($user)->get('/error-reports/create')->assertOk();
        $this->actingAs($user)->post('/error-reports', [
            'supplier_id' => $supplier->id,
            'report_date' => today()->toDateString(),
            'container_number' => 'CONT-99',
            'item_name' => 'Kampas Rem Depan',
            'quantity' => 3,
            'unit' => 'koli',
            'notes' => 'Barang rusak',
        ])->assertRedirect('/error-reports/create');

        $this->assertDatabaseHas('error_reports', [
            'user_id' => $user->id,
            'division_id' => $receiving->id,
            'container_number' => 'CONT-99',
            'item_name' => 'Kampas Rem Depan',
        ]);
    }

    public function test_kapok_acts_as_ketua_divisi_scoped_to_division(): void
    {
        $div1 = Division::create(['name' => 'Produksi 1', 'is_active' => true]);
        $div2 = Division::create(['name' => 'Produksi 2', 'is_active' => true]);
        $supplier = Supplier::create(['name' => 'PT Supplier A', 'type' => 'lokal', 'is_active' => true]);

        $kapok1 = $this->makeUserInDivision($div1, 'kapok', '60001');
        $staff1 = $this->makeUserInDivision($div1, 'user', '60002');
        $staff2 = $this->makeUserInDivision($div2, 'user', '60003');

        $reportDiv1 = ErrorReport::create([
            'user_id' => $staff1->id,
            'division_id' => $div1->id,
            'supplier_id' => $supplier->id,
            'report_date' => today()->toDateString(),
            'quantity' => 2,
            'unit' => 'pcs',
            'notes' => 'Laporan Divisi 1',
        ]);

        $reportDiv2 = ErrorReport::create([
            'user_id' => $staff2->id,
            'division_id' => $div2->id,
            'supplier_id' => $supplier->id,
            'report_date' => today()->toDateString(),
            'quantity' => 4,
            'unit' => 'pcs',
            'notes' => 'Laporan Divisi 2',
        ]);

        $index = $this->actingAs($kapok1)->get('/error-reports');
        $index->assertOk();
        $index->assertSee('Laporan Divisi');
        $index->assertSee('Laporan Divisi 1');
        $index->assertDontSee('Laporan Divisi 2');

        $this->actingAs($kapok1)->get("/error-reports/{$reportDiv1->id}/edit")->assertOk();
        $this->actingAs($kapok1)->get("/error-reports/{$reportDiv2->id}/edit")->assertForbidden();
    }

    public function test_error_report_photos_display_safely_with_authorization_and_placeholders(): void
    {
        Storage::fake('public');

        $admin = $this->makeAdmin();
        $div1 = Division::create(['name' => 'Produksi 1', 'is_active' => true]);
        $div2 = Division::create(['name' => 'Produksi 2', 'is_active' => true]);
        $supplier = Supplier::create(['name' => 'PT Foto Supplier', 'type' => 'lokal', 'is_active' => true]);

        $reporter = $this->makeUserInDivision($div1, 'user', '70001');
        $kapok1 = $this->makeUserInDivision($div1, 'kapok', '70002');
        $outsider = $this->makeUserInDivision($div2, 'kapok', '70003');

        $reportWithPhoto = ErrorReport::create([
            'user_id' => $reporter->id,
            'division_id' => $div1->id,
            'supplier_id' => $supplier->id,
            'report_date' => today()->toDateString(),
            'quantity' => 1,
            'unit' => 'koli',
        ]);

        $storedPath = UploadedFile::fake()->image('bukti.jpg', 400, 400)->store('report-photos', 'public');
        $validPhoto = ReportPhoto::create([
            'error_report_id' => $reportWithPhoto->id,
            'path' => $storedPath,
        ]);

        $missingPhoto = ReportPhoto::create([
            'error_report_id' => $reportWithPhoto->id,
            'path' => 'report-photos/hilang.jpg',
        ]);

        ErrorReport::create([
            'user_id' => $reporter->id,
            'division_id' => $div1->id,
            'supplier_id' => $supplier->id,
            'report_date' => today()->toDateString(),
            'quantity' => 2,
            'unit' => 'pcs',
        ]);

        $adminPage = $this->actingAs($admin)->get('/error-reports');
        $adminPage->assertOk();
        $adminPage->assertSee(route('error-reports.photos.show', ['photo' => $validPhoto, 'thumb' => 1]), false);
        $adminPage->assertSee('File tidak ditemukan');
        $adminPage->assertSee('Tidak ada foto lampiran');

        // Akses file foto berwenang vs tidak berwenang
        $this->actingAs($admin)->get(route('error-reports.photos.show', $validPhoto))->assertOk();
        $this->actingAs($admin)->get(route('error-reports.photos.show', ['photo' => $validPhoto, 'thumb' => 1]))->assertOk();
        $this->actingAs($reporter)->get(route('error-reports.photos.show', $validPhoto))->assertOk();
        $this->actingAs($kapok1)->get(route('error-reports.photos.show', $validPhoto))->assertOk();
        $this->actingAs($outsider)->get(route('error-reports.photos.show', $validPhoto))->assertForbidden();

        // File tidak ada di disk mengembalikan 404 tanpa server error
        $this->actingAs($admin)->get(route('error-reports.photos.show', $missingPhoto))->assertNotFound();
    }

    public function test_dashboard_header_navbar_admin_placement_and_supplier_type_edit(): void
    {
        $admin = $this->makeAdmin();
        $div = Division::create(['name' => 'Produksi 1', 'is_active' => true]);
        $receiving = Division::create(['name' => 'Receiving', 'is_active' => true]);
        $kapok = $this->makeUserInDivision($div, 'kapok', '80001');
        $staff = $this->makeUserInDivision($div, 'user', '80002');
        $recStaff = $this->makeUserInDivision($receiving, 'user', '80003');

        // Dashboard hanya untuk admin & kapok; tanpa teks "Dashboard ...", label PT Indoparts, icon profil, atau status akun
        $adminDash = $this->actingAs($admin)->get('/dashboard');
        $adminDash->assertOk();
        $adminDash->assertDontSee('Dashboard Admin');
        $adminDash->assertDontSee('PT Indoparts');
        $adminDash->assertDontSee('Status Akun');
        $adminDash->assertDontSee('>Portal Karyawan<', false);
        $adminDash->assertDontSee('rounded-full bg-brand-sky', false);

        $kapokDash = $this->actingAs($kapok)->get('/dashboard');
        $kapokDash->assertOk();
        $kapokDash->assertDontSee('Dashboard Ketua Divisi/Kapok');
        $kapokDash->assertDontSee('PT Indoparts');
        $kapokDash->assertDontSee('Status Akun');
        $kapokDash->assertSee('>Portal Karyawan<', false);
        $kapokDash->assertDontSee('rounded-full bg-brand-sky', false);

        // User biasa (selain admin & kapok) dialihkan dari /dashboard dan sapaan tampil di sidebar tanpa menu Dashboard
        $this->actingAs($staff)->get('/dashboard')->assertRedirect('/work-logs');
        $this->actingAs($recStaff)->get('/dashboard')->assertRedirect('/error-reports');

        $staffPage = $this->actingAs($staff)->get('/work-logs');
        $staffPage->assertOk();
        $staffPage->assertSee('Selamat Datang');
        $staffPage->assertSee($staff->name);
        $staffPage->assertDontSee('href="' . route('dashboard') . '"', false);

        // Kelola User: kolom penempatan admin = "Tidak ada penempatan"
        $usersPage = $this->actingAs($admin)->get('/admin/users');
        $usersPage->assertOk();
        $usersPage->assertSee('Tidak ada penempatan');

        // Edit Supplier: tipe bisa diubah dari impor ke lokal
        $supplier = Supplier::create(['name' => 'PT Uji Supplier', 'type' => 'impor', 'is_active' => true]);
        $editPage = $this->actingAs($admin)->get("/admin/suppliers/{$supplier->id}/edit");
        $editPage->assertOk();
        $editPage->assertSee('name="type"', false);
        $editPage->assertDontSee('tipe tidak bisa diubah');

        $this->actingAs($admin)->put("/admin/suppliers/{$supplier->id}", [
            'type' => 'lokal',
            'name' => 'PT Uji Supplier',
        ])->assertRedirect('/admin/suppliers');

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'type' => 'lokal',
            'name' => 'PT Uji Supplier',
        ]);
    }

    public function test_mobile_navbar_sidebar_and_responsive_admin_lists_with_three_dot_menu(): void
    {
        $admin = $this->makeAdmin();
        $div = Division::create(['name' => 'Divisi Tes Mobile', 'is_active' => true]);
        $staff = $this->makeUserInDivision($div, 'user', '90001');
        $supplier = Supplier::create(['name' => 'PT Mobile Jaya', 'type' => 'impor', 'is_active' => true]);

        // Navbar atas menyembunyikan nama/ID di ponsel; sidebar tanpa pin profil bulat
        $adminPage = $this->actingAs($admin)->get('/dashboard');
        $adminPage->assertOk();
        $adminPage->assertSee('<div class="hidden lg:flex items-center gap-3">', false);
        $adminPage->assertSee($admin->name);
        $adminPage->assertSee('Administrator');
        $adminPage->assertSee('Keluar');
        $adminPage->assertDontSee('rounded-full bg-brand-sky', false);

        $staffPage = $this->actingAs($staff)->get('/work-logs');
        $staffPage->assertOk();
        $staffPage->assertSee('<div class="hidden lg:flex items-center gap-3">', false);
        $staffPage->assertSee($staff->name);
        $staffPage->assertSee($staff->employee_id);
        $staffPage->assertSee($div->name);
        $staffPage->assertSee('Keluar');
        $staffPage->assertDontSee('rounded-full bg-brand-sky', false);

        // Halaman kelola user, divisi, supplier punya tampilan ponsel (md:hidden) dengan tombol titik 3
        $usersPage = $this->actingAs($admin)->get('/admin/users');
        $usersPage->assertOk();
        $usersPage->assertSee('md:hidden', false);
        $usersPage->assertSee('hidden md:block', false);
        $usersPage->assertSee('aria-label="Aksi untuk ' . $staff->name . '"', false);

        $divisionsPage = $this->actingAs($admin)->get('/admin/divisions');
        $divisionsPage->assertOk();
        $divisionsPage->assertSee('md:hidden', false);
        $divisionsPage->assertSee('hidden md:block', false);
        $divisionsPage->assertSee('aria-label="Aksi untuk ' . $div->name . '"', false);

        $suppliersPage = $this->actingAs($admin)->get('/admin/suppliers');
        $suppliersPage->assertOk();
        $suppliersPage->assertSee('md:hidden', false);
        $suppliersPage->assertSee('hidden md:block', false);
        $suppliersPage->assertSee('aria-label="Aksi untuk ' . $supplier->name . '"', false);
    }

    public function test_picking_work_filter_and_set_dropdown_info_and_shared_work_logs_search(): void
    {
        $div1 = Division::create(['name' => 'Produksi 1', 'can_do_picking' => true, 'is_active' => true]);
        $div2 = Division::create(['name' => 'Produksi 2', 'can_do_picking' => false, 'is_active' => true]);

        $picker = $this->makeUserInDivision($div1, 'user', '91001');
        $setter = $this->makeUserInDivision($div2, 'user', '91002');

        // Form mulai picking punya filter pekerjaan (Produksi 1 / Produksi 2)
        $pickingForm = $this->actingAs($picker)->get('/work-logs/picking/create');
        $pickingForm->assertOk();
        $pickingForm->assertSee('name="work_filter"', false);
        $pickingForm->assertSee('Produksi 1');
        $pickingForm->assertSee('Produksi 2');

        $this->actingAs($picker)->post('/work-logs/picking', [
            'spk_code' => 'SPK-2026-0099',
            'item_name' => 'Kampas Rem Depan',
            'quantity' => 45,
            'work_filter' => 'Produksi 2',
        ])->assertRedirect('/work-logs');

        $picking = WorkLog::where('spk_code', 'SPK-2026-0099')->firstOrFail();
        $this->assertSame('Produksi 2', $picking->work_filter);

        // User lain bisa melihat SPK yang di-start orang lain di Pekerjaan Saya
        $setterList = $this->actingAs($setter)->get('/work-logs');
        $setterList->assertOk();
        $setterList->assertSee('SPK-2026-0099');
        $setterList->assertSee('Kampas Rem Depan');

        // Selesaikan picking agar muncul di dropdown Mulai Set
        $this->actingAs($picker)->patch("/work-logs/{$picking->id}/confirm")->assertRedirect();

        $setForm = $this->actingAs($setter)->get('/work-logs/set/create');
        $setForm->assertOk();
        $setForm->assertSee('SPK-2026-0099 — Kampas Rem Depan (Qty: 45 · Produksi 2)');
        $setForm->assertSee('Filter Pekerjaan');

        $this->actingAs($setter)->post('/work-logs/set', [
            'spk_code' => 'SPK-2026-0099',
        ])->assertRedirect('/work-logs');

        $this->assertDatabaseHas('work_logs', [
            'spk_code' => 'SPK-2026-0099',
            'type' => 'set',
            'work_filter' => 'Produksi 2',
        ]);

        // Buat SPK kedua lebih baru dan uji search keyword (belakang kode SPK) & urutan terbaru
        WorkLog::create([
            'user_id' => $picker->id,
            'division_id' => $div1->id,
            'type' => 'picking',
            'spk_code' => 'SPK-2026-0150',
            'item_name' => 'Filter Oli Baru',
            'quantity' => 12,
            'work_filter' => 'Produksi 1',
            'status' => 'running',
            'started_at' => now()->addMinute(),
        ]);

        $searchRes = $this->actingAs($setter)->get('/work-logs?q=0150');
        $searchRes->assertOk();
        $searchRes->assertSee('SPK-2026-0150');
        $searchRes->assertDontSee('SPK-2026-0099');

        $orderedRes = $this->actingAs($setter)->get('/work-logs');
        $orderedRes->assertOk();
        $orderedRes->assertSeeInOrder(['SPK-2026-0150', 'SPK-2026-0099']);
    }

    public function test_error_report_custom_supplier_and_reporter_id(): void
    {
        $admin = $this->makeAdmin();
        $div = Division::create(['name' => 'Receiving', 'is_active' => true]);
        $reporter = $this->makeUserInDivision($div, 'user', '92001');

        $createPage = $this->actingAs($reporter)->get('/error-reports/create');
        $createPage->assertOk();
        $createPage->assertSee('ID Pelapor');
        $createPage->assertSee('92001');
        $createPage->assertSee('name="custom_supplier_name"', false);
        $createPage->assertSee('name="item_name"', false);

        // Simpan laporan dengan nama supplier ketik manual
        $this->actingAs($reporter)->post('/error-reports', [
            'supplier_type' => 'lokal',
            'custom_supplier_name' => 'PT Ketik Manual Sejahtera',
            'report_date' => today()->toDateString(),
            'item_name' => 'Filter Oli X1',
            'quantity' => 7,
            'unit' => 'pcs',
            'notes' => 'Kemasan penyok',
        ])->assertRedirect('/error-reports/create');

        $report = ErrorReport::where('custom_supplier_name', 'PT Ketik Manual Sejahtera')->firstOrFail();
        $this->assertNull($report->supplier_id);
        $this->assertSame('lokal', $report->custom_supplier_type);
        $this->assertSame('Filter Oli X1', $report->item_name);

        // Admin melihat nama supplier manual + ID pelapor di daftar laporan dan form edit
        $adminReports = $this->actingAs($admin)->get('/error-reports');
        $adminReports->assertOk();
        $adminReports->assertSee('PT Ketik Manual Sejahtera');
        $adminReports->assertSee('Filter Oli X1');
        $adminReports->assertSee($reporter->name . ' (92001)');

        $editPage = $this->actingAs($admin)->get("/error-reports/{$report->id}/edit");
        $editPage->assertOk();
        $editPage->assertSee('92001');
        $editPage->assertSee('PT Ketik Manual Sejahtera');
        $editPage->assertSee('Filter Oli X1');
    }

    public function test_home_page_hides_top_bar_phone_and_email(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('+62 21 5565 0101');
        $response->assertDontSee('custcare@indoparts.indomobil.co.id');
        $response->assertDontSee('Wisma Indoparts, Tangerang');
    }

    public function test_supervisor_position_has_same_privileges_as_kapok(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'employee_id' => 'ADM99']);
        $div = Division::create(['name' => 'Produksi 1', 'can_do_picking' => true, 'is_active' => true]);
        $supplier = Supplier::create(['name' => 'PT Sup Test', 'type' => 'lokal', 'is_active' => true]);

        $kapok = $this->makeUserInDivision($div, 'kapok', '93001');
        $staff = $this->makeUserInDivision($div, 'user', '93002');

        // Admin bisa membuat user baru dengan jabatan supervisor meskipun divisi sudah punya kapok
        $this->actingAs($admin)->post('/admin/users', [
            'employee_id' => '93003',
            'name' => 'Budi Supervisor',
            'password' => 'secret123',
            'division_id' => $div->id,
            'position' => 'supervisor',
        ])->assertRedirect('/admin/users');

        $supervisor = User::where('employee_id', '93003')->firstOrFail();
        $this->assertTrue($supervisor->isKapok());
        $this->assertTrue($supervisor->hasDashboard());
        $this->assertSame('dashboard', $supervisor->homeRouteName());

        // Supervisor bisa mengakses dashboard, daftar user menampilkan badge Supervisor
        $this->actingAs($supervisor)->get('/dashboard')->assertOk()->assertSee('Supervisor');
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('Supervisor');

        // Supervisor punya akses laporan divisi, edit laporan divisi, dan export rekap
        $report = ErrorReport::create([
            'user_id' => $staff->id,
            'division_id' => $div->id,
            'supplier_id' => $supplier->id,
            'report_date' => today()->toDateString(),
            'item_name' => 'Bearing Roda',
            'quantity' => 5,
            'unit' => 'pcs',
        ]);

        $this->actingAs($supervisor)->get('/error-reports')
            ->assertOk()
            ->assertSee('Laporan Divisi')
            ->assertSee('Bearing Roda');

        $this->actingAs($supervisor)->get("/error-reports/{$report->id}/edit")->assertOk();

        $this->actingAs($supervisor)->get('/error-reports/export?dari=' . today()->toDateString() . '&sampai=' . today()->toDateString())
            ->assertOk();

        // Supervisor juga bisa mengakses halaman pekerjaan divisi dengan filter
        $this->actingAs($supervisor)->get('/work-logs')
            ->assertOk()
            ->assertSee('Pekerjaan Divisi')
            ->assertSee('name="division_id"', false);

        // Kapok tetap bekerja normal
        $this->assertTrue($kapok->isKapok());
    }

    public function test_dummy_user_seeder_and_central_control_accounts(): void
    {
        $div1 = Division::create(['name' => 'PRODUKSI 1', 'can_do_picking' => false, 'is_active' => true]);
        $div2 = Division::create(['name' => 'PRODUKSI 2', 'can_do_picking' => false, 'is_active' => true]);
        $divRec = Division::create(['name' => 'RECEIVING', 'can_do_picking' => false, 'is_active' => true]);

        $this->seed(\Database\Seeders\DummyUserSeeder::class);

        $dummyUsers = User::where('employee_id', 'like', 'DMY%')->with('activePlacement')->get();
        $this->assertCount(10, $dummyUsers);
        foreach ($dummyUsers as $du) {
            $this->assertSame('user', $du->role);
            $this->assertSame('user', $du->activePlacement?->position);
        }

        $produksi = User::where('employee_id', 'PRODUKSI')->firstOrFail();
        $receiving = User::where('employee_id', 'RECEIVING')->firstOrFail();

        $this->assertTrue($produksi->isControlAccount());
        $this->assertSame('control.index', $produksi->homeRouteName());
        $this->assertTrue($receiving->isControlAccount());
        $this->assertSame('control.index', $receiving->homeRouteName());

        // User biasa tidak boleh akses /kontrol-user
        $regularUser = $dummyUsers->first();
        $this->actingAs($regularUser)->get('/kontrol-user')->assertForbidden();

        // PRODUKSI hanya melihat user Produksi 1 & 2, tidak melihat user Receiving
        $prodPage = $this->actingAs($produksi)->get('/kontrol-user');
        $prodPage->assertOk();
        $prodPage->assertSee('DMY101');
        $prodPage->assertSee('DMY201');
        $prodPage->assertDontSee('DMY301');

        // RECEIVING hanya melihat user Receiving, tidak melihat user Produksi
        $recPage = $this->actingAs($receiving)->get('/kontrol-user');
        $recPage->assertOk();
        $recPage->assertSee('DMY301');
        $recPage->assertDontSee('DMY101');

        // PRODUKSI: Mulai Semua -> Hold Semua -> Resume Semua -> Konfirmasi Semua
        $this->actingAs($produksi)->post('/kontrol-user/start-all', [
            'type' => 'picking',
            'spk_code' => 'SPK-CTRL-01',
            'item_name' => 'Kampas Rem',
            'quantity' => 10,
            'work_filter' => 'Produksi 1',
        ])->assertRedirect();

        $prodUserIds = User::where('employee_id', 'like', 'DMY1%')
            ->orWhere('employee_id', 'like', 'DMY2%')
            ->pluck('id')
            ->all();

        $this->assertSame(7, WorkLog::whereIn('user_id', $prodUserIds)->where('status', 'running')->count());

        // RECEIVING tidak boleh hold pekerjaan user Produksi
        $sampleProdLog = WorkLog::whereIn('user_id', $prodUserIds)->firstOrFail();
        $this->actingAs($receiving)->patch("/kontrol-user/work-logs/{$sampleProdLog->id}/hold")->assertForbidden();

        $this->actingAs($produksi)->post('/kontrol-user/hold-all')->assertRedirect();
        $this->assertSame(7, WorkLog::whereIn('user_id', $prodUserIds)->where('status', 'on_hold')->count());

        $this->actingAs($produksi)->post('/kontrol-user/resume-all')->assertRedirect();
        $this->assertSame(7, WorkLog::whereIn('user_id', $prodUserIds)->where('status', 'running')->count());

        $this->actingAs($produksi)->post('/kontrol-user/confirm-all')->assertRedirect();
        $this->assertSame(7, WorkLog::whereIn('user_id', $prodUserIds)->where('status', 'done')->count());

        // PRODUKSI: Mulai Semua lagi lalu Delete Semua
        $this->actingAs($produksi)->post('/kontrol-user/start-all', [
            'type' => 'set',
            'spk_code' => 'SPK-CTRL-02',
            'item_name' => 'Filter Oli',
            'quantity' => 5,
            'work_filter' => 'Produksi 2',
        ])->assertRedirect();

        $this->assertSame(7, WorkLog::whereIn('user_id', $prodUserIds)->whereIn('status', ['running', 'on_hold'])->count());

        $this->actingAs($produksi)->delete('/kontrol-user/delete-all')->assertRedirect();
        $this->assertSame(0, WorkLog::whereIn('user_id', $prodUserIds)->whereIn('status', ['running', 'on_hold'])->count());
    }
}
