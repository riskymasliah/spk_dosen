<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class HashLegacyPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:hash-legacy-passwords';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hash plain-text legacy passwords securely to bcrypt';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();
        $totalUsers = $users->count();
        $updatedCount = 0;

        if ($totalUsers === 0) {
            $this->info('No users found in the database.');
            return 0;
        }

        $this->info('Starting to hash legacy plain-text passwords...');

        // Inisialisasi ProgressBar
        $bar = $this->output->createProgressBar($totalUsers);
        $bar->start();

        foreach ($users as $user) {
            $password = $user->password;

            if ($password) {
                // Periksa apakah algoritma bukan bcrypt (Panjang tidak 60 atau tidak diawali $2y$)
                if (!(strlen($password) === 60 && Str::startsWith($password, '$2y$'))) {
                    $user->password = Hash::make($password);
                    $user->save();
                    $updatedCount++;
                }
            }

            // Update status bar
            $bar->advance();
        }

        $bar->finish();
        
        $this->newLine(2); // Menambah line break setelah format bar
        $this->info("Successfully hashed {$updatedCount} legacy passwords!");
        
        return 0;
    }
}
