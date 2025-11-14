<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;

class DeleteInactiveUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:delete-inactive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete users with status 0, role 1, and created_at older than 7 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::where('status', 0)
        ->where('role', 0)
        ->where('created_at', '<=', Carbon::now()->subDays(7))
        ->whereNull('verified_at') // Correct way to check for NULL
        ->delete();
    

        $this->info("Deleted $users inactive users.");
    }
}
