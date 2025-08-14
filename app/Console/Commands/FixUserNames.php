<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixUserNames extends Command
{
    protected $signature = 'users:fix-names';
    protected $description = 'Fix corrupted user names in the database';

    public function handle(): int
    {
        $this->info('Checking for corrupted user names...');
        
        $users = User::all();
        $fixedCount = 0;
        
        foreach ($users as $user) {
            $originalName = $user->getRawOriginal('name');
            
            // Check if name is an array or object
            if (is_array($originalName) || is_object($originalName)) {
                $this->warn("Found corrupted name for user ID {$user->id}: " . json_encode($originalName));
                
                // Convert to string
                if (is_array($originalName)) {
                    $newName = implode(' ', $originalName);
                } else {
                    $newName = (string) $originalName;
                }
                
                // Update the database directly
                DB::table('users')->where('id', $user->id)->update(['name' => $newName]);
                $fixedCount++;
                
                $this->info("Fixed user ID {$user->id}: '{$newName}'");
            }
        }
        
        if ($fixedCount > 0) {
            $this->info("Fixed {$fixedCount} corrupted user names.");
        } else {
            $this->info('No corrupted user names found.');
        }
        
        return Command::SUCCESS;
    }
}
