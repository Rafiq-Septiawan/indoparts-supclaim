<?php

namespace App\Console\Commands;

use App\Models\WorkLog;
use App\Models\WorkLogSegment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AutoHoldWorkLogs extends Command
{
    protected $signature = 'work:auto-hold';

    protected $description = 'Tahan otomatis pekerjaan yang masih berjalan pada jam pulang';

    public function handle(): int
    {
        $jam = config('work.jam_pulang');
        $jumlah = 0;

        $ids = WorkLogSegment::whereNull('ended_at')->pluck('id');

        foreach ($ids as $id) {
            DB::transaction(function () use ($id, $jam, &$jumlah) {
   
                $segment = WorkLogSegment::whereKey($id)->lockForUpdate()->first();

                if (! $segment || $segment->ended_at !== null) {
                    return;
                }

                $batas = $segment->started_at->copy()->setTimeFromTimeString($jam);

                if ($batas->isFuture()) {
                    return;
                }

                $segment->update(['ended_at' => $batas->max($segment->started_at)]);

                WorkLog::whereKey($segment->work_log_id)
                    ->where('status', 'running')
                    ->update(['status' => 'on_hold']);

                $jumlah++;
            });
        }

        $this->info("Selesai: {$jumlah} segmen ditutup.");

        return self::SUCCESS;
    }
}