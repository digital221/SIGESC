<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class ServePort8000 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'serve:8000';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start the Laravel development server on port 8000, killing any existing process using that port';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // For macOS/Linux
        $this->info('Checking for processes using port 8000...');
        
        // Check if port 8000 is in use
        $checkPortProcess = Process::fromShellCommandline('lsof -i :8000');
        $checkPortProcess->run();
        
        if ($checkPortProcess->isSuccessful() && !empty($checkPortProcess->getOutput())) {
            $this->info('Port 8000 is currently in use. Attempting to free it...');
            
            // Kill the process using port 8000
            $killProcess = Process::fromShellCommandline('kill -9 $(lsof -t -i:8000)');
            $killProcess->run();
            
            if ($killProcess->isSuccessful()) {
                $this->info('Successfully freed port 8000');
            } else {
                $this->error('Failed to free port 8000. You may need to manually kill the process.');
                return 1;
            }
        } else {
            $this->info('Port 8000 is available.');
        }
        
        // Start Laravel server on port 8000
        $this->info('Starting Laravel development server on port 8000...');
        $this->call('serve', ['--port' => 8000]);
        
        return 0;
    }
}
