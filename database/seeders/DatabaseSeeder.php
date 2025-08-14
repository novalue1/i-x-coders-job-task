<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Starting database seeding...');
        
        $this->call([
            UserSeeder::class,
        ]);
        
        $this->call([
            TaskSeeder::class,
        ]);
        
        $this->command->info('Database seeding completed successfully!');
        
        $this->displaySeedingSummary();
    }
    
    private function displaySeedingSummary(): void
    {
        $userCount = User::count();
        $taskCount = \App\Models\Task::count();
        $adminCount = User::where('role', 'admin')->count();
        $activeUserCount = User::where('status', 'active')->count();
        
        $this->command->info('=== Seeding Summary ===');
        $this->command->info("Total Users: {$userCount}");
        $this->command->info("Admin Users: {$adminCount}");
        $this->command->info("Active Users: {$activeUserCount}");
        $this->command->info("Total Tasks: {$taskCount}");
        $this->command->info('=====================');
    }
}
