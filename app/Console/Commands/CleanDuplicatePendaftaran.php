<?php

namespace App\Console\Commands;

use App\Models\Lapak;
use App\Models\Pendaftaran;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanDuplicatePendaftaran extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pendaftaran:clean-duplicates {--dry-run : Show what would be deleted without actually deleting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean duplicate pendaftaran entries for the same member in the same event';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->info('Running in DRY RUN mode - no data will be deleted');
        }

        // Find duplicate pendaftaran entries
        $duplicates = DB::table('pendaftaran_perlombaan')
            ->select('id_member', 'id_perlombaan', DB::raw('COUNT(*) as count'), DB::raw('STRING_AGG(id_pendaftaran_perlombaan::text, \',\') as ids'))
            ->groupBy('id_member', 'id_perlombaan')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('No duplicate pendaftaran entries found.');
            return 0;
        }

        $this->info('Found ' . $duplicates->count() . ' sets of duplicate entries:');

        $totalDeleted = 0;

        foreach ($duplicates as $duplicate) {
            $ids = explode(',', $duplicate->ids);
            $keepId = array_shift($ids); // Keep the first (oldest) registration
            $deleteIds = $ids; // Delete the rest

            $this->line('');
            $this->line("Member: {$duplicate->id_member}, Event: {$duplicate->id_perlombaan}");
            $this->line("  - Keeping registration ID: {$keepId}");
            $this->line("  - Will delete registration IDs: " . implode(', ', $deleteIds));

            if (!$dryRun) {
                DB::beginTransaction();
                try {
                    // Delete lapak entries for duplicate pendaftaran
                    $lapakDeleted = Lapak::whereIn('id_pendaftaran_perlombaan', $deleteIds)->delete();

                    // Delete duplicate pendaftaran entries
                    $pendaftaranDeleted = Pendaftaran::whereIn('id_pendaftaran_perlombaan', $deleteIds)->delete();

                    $this->line("  - Deleted {$lapakDeleted} lapak entries");
                    $this->line("  - Deleted {$pendaftaranDeleted} pendaftaran entries");

                    $totalDeleted += $pendaftaranDeleted;

                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->error("  - Error deleting duplicates for member {$duplicate->id_member}: " . $e->getMessage());
                }
            } else {
                // Count what would be deleted
                $lapakCount = Lapak::whereIn('id_pendaftaran_perlombaan', $deleteIds)->count();
                $this->line("  - Would delete {$lapakCount} lapak entries");
                $this->line("  - Would delete " . count($deleteIds) . " pendaftaran entries");
                $totalDeleted += count($deleteIds);
            }
        }

        $this->line('');
        if ($dryRun) {
            $this->info("DRY RUN: Would delete {$totalDeleted} duplicate pendaftaran entries.");
            $this->info("Run without --dry-run to actually delete the duplicates.");
        } else {
            $this->info("Successfully deleted {$totalDeleted} duplicate pendaftaran entries.");
        }

        return 0;
    }
}
