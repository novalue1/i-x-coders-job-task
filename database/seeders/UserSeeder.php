<?php
declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Enums\UserRoleEnum;
use App\Enums\UserStatusEnum;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->active()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
        ]);

        // $this->createRegularUsers();
    }

    private function createRegularUsers(): void
    {
        $chunkSize = 10;
        $totalUsers = 50;
        
        for ($i = 0; $i < $totalUsers; $i += $chunkSize) {
            $usersToCreate = min($chunkSize, $totalUsers - $i);
            
            User::factory()
                ->count($usersToCreate)
                ->user()
                ->active()
                ->create();
            
            if ($i % 30 === 0 && $i < $totalUsers - 5) {
                User::factory()
                    ->count(3)
                    ->user()
                    ->inactive()
                    ->create();
            }
            
            if ($i % 40 === 0 && $i < $totalUsers - 5) {
                User::factory()
                    ->count(2)
                    ->user()
                    ->active()
                    ->unverified()
                    ->create();
            }
        }
    }
}
