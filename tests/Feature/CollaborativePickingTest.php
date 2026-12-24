<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Placement;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollaborativePickingTest extends TestCase
{
    use RefreshDatabase;

    private function makeProductionUser(Division $division, string $name, string $empId): User
    {
        $user = User::factory()->create([
            'name' => $name,
            'employee_id' => $empId,
            'role' => 'user',
            'is_active' => true,
        ]);

        Placement::create([
            'user_id' => $user->id,
            'division_id' => $division->id,
            'position' => 'user',
            'start_date' => today()->subDay(),
        ]);

        return $user;
    }

    public function test_single_user_picking_and_collaborative_set_with_join_and_leave(): void
    {
        $prod1 = Division::create(['name' => 'Produksi 1', 'can_do_picking' => true, 'is_active' => true]);
        $prod2 = Division::create(['name' => 'Produksi 2', 'can_do_picking' => true, 'is_active' => true]);

        $ryan = $this->makeProductionUser($prod2, 'Ryan', '123');
        $clung = $this->makeProductionUser($prod1, 'Clung', '456');
        $akunBaru = $this->makeProductionUser($prod2, 'Akun Baru', '789');

        // Ryan mulai picking ABC123456 (pekerjaan Produksi 1, dikerjakan oleh Produksi 2)
        $this->actingAs($ryan)->post('/work-logs/picking', [
            'spk_code' => 'ABC123456',
            'item_name' => 'Kampas Kopling',
            'quantity' => 3600,
            'work_filter' => 'Produksi 1',
        ])->assertRedirect('/work-logs');

        // Satu user bisa mengerjakan banyak kode SPK picking
        $this->actingAs($ryan)->post('/work-logs/picking', [
            'spk_code' => 'DEF456789',
            'item_name' => 'Kampas Ganda',
            'quantity' => 200,
            'work_filter' => 'Produksi 2',
        ])->assertRedirect('/work-logs');

        // Satu kode SPK picking hanya bisa dikerjakan oleh satu user
        $this->actingAs($clung)->post('/work-logs/picking', [
            'spk_code' => 'ABC123456',
            'item_name' => 'Duplikat',
            'quantity' => 100,
            'work_filter' => 'Produksi 1',
        ])->assertSessionHasErrors('spk_code');

        $ryanPicking = WorkLog::where('spk_code', 'ABC123456')->where('type', 'picking')->firstOrFail();

        // User lain bisa melihat picking yang dikerjakan Ryan, namun tidak ada tombol New maupun Konfirmasi
        $clungView = $this->actingAs($clung)->get('/work-logs');
        $clungView->assertOk();
        $clungView->assertSee('ABC123456');
        $clungView->assertSee('Pekerjaan:');
        $clungView->assertSee('Dikerjakan oleh:');
        $clungView->assertDontSee(route('work-logs.join', $ryanPicking), false);
        $clungView->assertDontSee('Konfirmasi');

        // Join langsung ke picking ditolak
        $this->actingAs($clung)->post(route('work-logs.join', $ryanPicking))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame(1, WorkLog::where('spk_code', 'ABC123456')->where('type', 'picking')->count());

        // Ryan konfirmasi picking ABC123456 selesai
        $this->actingAs($ryan)->patch(route('work-logs.confirm', $ryanPicking))->assertRedirect();
        $this->assertSame('done', $ryanPicking->fresh()->status);

        // Ryan mulai Set untuk ABC123456
        $this->actingAs($ryan)->post('/work-logs/set', [
            'spk_code' => 'ABC123456',
        ])->assertRedirect('/work-logs');

        $ryanSet = WorkLog::where('spk_code', 'ABC123456')->where('type', 'set')->firstOrFail();

        // Clung & Akun Baru melihat tombol New pada Set ABC123456
        $clungBeforeJoin = $this->actingAs($clung)->get('/work-logs?q=123456');
        $clungBeforeJoin->assertOk();
        $clungBeforeJoin->assertSee(route('work-logs.join', $ryanSet), false);
        $clungBeforeJoin->assertSee('New');

        // Clung & Akun Baru klik New untuk join Set (anggota tidak terbatas)
        $this->actingAs($clung)->post(route('work-logs.join', $ryanSet))->assertRedirect();
        $this->actingAs($akunBaru)->post(route('work-logs.join', $ryanSet))->assertRedirect();

        $clungSetLog = WorkLog::where('joined_from_id', $ryanSet->id)
            ->where('user_id', $clung->id)
            ->firstOrFail();
        $akunBaruSetLog = WorkLog::where('joined_from_id', $ryanSet->id)
            ->where('user_id', $akunBaru->id)
            ->firstOrFail();

        // Akun Baru salah masuk ke set -> klik Delete untuk keluar dari set
        $akunBaruAfterJoin = $this->actingAs($akunBaru)->get('/work-logs');
        $akunBaruAfterJoin->assertSee(route('work-logs.leave', $akunBaruSetLog), false);
        $akunBaruAfterJoin->assertSee('Delete');

        $this->actingAs($akunBaru)->delete(route('work-logs.leave', $akunBaruSetLog))->assertRedirect();
        $this->assertDatabaseMissing('work_logs', ['id' => $akunBaruSetLog->id]);

        // Clung bisa hold dan lanjutkan secara mandiri tanpa menahan Ryan
        $this->actingAs($clung)->patch(route('work-logs.hold', $clungSetLog))->assertRedirect();
        $this->assertSame('on_hold', $clungSetLog->fresh()->status);
        $this->assertSame('running', $ryanSet->fresh()->status);

        $this->actingAs($clung)->patch(route('work-logs.resume', $clungSetLog))->assertRedirect();
        $this->assertSame('running', $clungSetLog->fresh()->status);

        // Sebelum dikonfirmasi, Set belum masuk ke Pekerjaan Saya
        $this->actingAs($clung)->get('/work-logs/mine')
            ->assertOk()
            ->assertDontSee('ABC123456');

        // Clung klik Konfirmasi -> seluruh peserta di Set ABC123456 selesai
        $this->actingAs($clung)->patch(route('work-logs.confirm', $clungSetLog))->assertRedirect();

        $this->assertSame('done', $clungSetLog->fresh()->status);
        $this->assertSame('done', $ryanSet->fresh()->status);
        $this->assertNotNull($clungSetLog->fresh()->finished_at);
        $this->assertNotNull($ryanSet->fresh()->finished_at);
        $this->assertSame(0, $ryanSet->segments()->whereNull('ended_at')->count());
        $this->assertSame(0, $clungSetLog->segments()->whereNull('ended_at')->count());

        // Hasil kerja Clung & Ryan masuk ke Pekerjaan Saya masing-masing, Akun Baru tidak
        $this->actingAs($clung)->get('/work-logs/mine')
            ->assertOk()
            ->assertSee('ABC123456')
            ->assertSee('Kampas Kopling');

        $this->actingAs($ryan)->get('/work-logs/mine')
            ->assertOk()
            ->assertSee('ABC123456')
            ->assertSee('Kampas Kopling');

        $this->actingAs($akunBaru)->get('/work-logs/mine')
            ->assertOk()
            ->assertDontSee('ABC123456');
    }

    public function test_root_user_leaving_set_promotes_joiner_or_deletes_empty_set(): void
    {
        $prod1 = Division::create(['name' => 'Produksi 1', 'can_do_picking' => true, 'is_active' => true]);
        $ryan = $this->makeProductionUser($prod1, 'Ryan', '123');
        $clung = $this->makeProductionUser($prod1, 'Clung', '456');

        WorkLog::create([
            'user_id' => $ryan->id,
            'division_id' => $prod1->id,
            'type' => 'picking',
            'spk_code' => 'SPK-ROOT-TEST',
            'item_name' => 'Bearing',
            'quantity' => 50,
            'work_filter' => 'Produksi 1',
            'status' => 'done',
            'started_at' => now()->subHour(),
            'finished_at' => now(),
        ]);

        // Ryan mulai Set dan Clung ikut join
        $this->actingAs($ryan)->post('/work-logs/set', ['spk_code' => 'SPK-ROOT-TEST'])->assertRedirect('/work-logs');
        $rootSet = WorkLog::where('spk_code', 'SPK-ROOT-TEST')->where('type', 'set')->firstOrFail();

        $this->actingAs($clung)->post(route('work-logs.join', $rootSet))->assertRedirect();
        $clungSet = WorkLog::where('joined_from_id', $rootSet->id)->firstOrFail();

        // Ryan keluar -> Clung dipromosikan menjadi root
        $this->actingAs($ryan)->delete(route('work-logs.leave', $rootSet))->assertRedirect();
        $this->assertDatabaseMissing('work_logs', ['id' => $rootSet->id]);
        $this->assertNull($clungSet->fresh()->joined_from_id);

        // Clung juga keluar -> Set terhapus, SPK kembali tersedia untuk Mulai Set
        $this->actingAs($clung)->delete(route('work-logs.leave', $clungSet))->assertRedirect();
        $this->assertDatabaseMissing('work_logs', ['id' => $clungSet->id]);

        $this->actingAs($ryan)->get('/work-logs/set/create')
            ->assertOk()
            ->assertSee('SPK-ROOT-TEST');
    }
}
