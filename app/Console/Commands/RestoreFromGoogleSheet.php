<?php

namespace App\Console\Commands;

use App\Models\Lead;
use App\Models\Project;
use App\Models\User;
use App\Services\GoogleSheetSyncService;
use Illuminate\Console\Command;

class RestoreFromGoogleSheet extends Command
{
    protected $signature = 'rg:restore-sheets {--force : Restore even if data exists}';

    protected $description = 'Restore Remote Ghar AI database from Google Sheet backup if empty';

    public function handle(): int
    {
        if (!$this->option('force') && (Project::count() > 0 || User::count() > 2 || Lead::count() > 0)) {
            $this->info('Database already populated; skipping auto-restore.');
            return self::SUCCESS;
        }

        $result = GoogleSheetSyncService::restoreFromGoogleSheet(15);
        $this->info($result['message']);
        return self::SUCCESS;
    }
}
