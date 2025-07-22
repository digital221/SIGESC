<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DatabaseExportCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:export
                            {--structure-only : Export only the database structure}
                            {--data-only : Export only the database data}
                            {--output= : The output SQL file path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export database structure and/or data to SQL file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $output = $this->option('output') ?: storage_path('app/database_export_' . date('Y-m-d_His') . '.sql');
        $structureOnly = $this->option('structure-only');
        $dataOnly = $this->option('data-only');
        
        // Ensure the directory exists
        $directory = dirname($output);
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }
        
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPassword = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');
        $dbPort = config('database.connections.mysql.port');
        
        $this->info("Exporting database to {$output}");
        
        $command = "mysqldump";
        
        if ($structureOnly) {
            $command .= " --no-data";
            $this->info("Exporting structure only");
        }
        
        if ($dataOnly) {
            $command .= " --no-create-info";
            $this->info("Exporting data only");
        }
        
        $command .= " --host={$dbHost} --port={$dbPort} --user={$dbUser}" . ($dbPassword ? " --password={$dbPassword}" : "");
        $command .= " {$dbName} > {$output}";
        
        $this->info("Running: " . preg_replace("/--password=.*/", "--password=******", $command));
        
        $result = 0;
        system($command, $result);
        
        if ($result === 0) {
            $this->info("Database successfully exported to {$output}");
            return 0;
        } else {
            $this->error("Failed to export database. Check your credentials and try again.");
            return 1;
        }
    }
}
