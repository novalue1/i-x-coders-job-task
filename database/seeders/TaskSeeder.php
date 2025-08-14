<?php
declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Task;
use App\Enums\TaskStatusEnum;
use App\Enums\TaskPriorityEnum;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->error('No users found. Please run UserSeeder first.');
            return;
        }

        $this->command->info("Found {$users->count()} users to assign tasks to.");
        $this->command->info('Creating 500 tasks with realistic distribution...');
        
        $this->createTasksInChunks($users);
        
        $this->command->info('Task seeding completed successfully!');
        
        // Display task statistics
        $this->displayTaskStatistics();
    }

    private function createTasksInChunks($users): void
    {
        $totalTasks = 500;
        $chunkSize = 50;
        $tasksCreated = 0;

        for ($i = 0; $i < $totalTasks; $i += $chunkSize) {
            $currentChunkSize = min($chunkSize, $totalTasks - $i);
            
            $this->createTaskChunk($users, $currentChunkSize);
            $tasksCreated += $currentChunkSize;
            
            $percentage = round(($tasksCreated / $totalTasks) * 100, 1);
            $this->command->info("Progress: {$tasksCreated}/{$totalTasks} tasks ({$percentage}%)");
        }
    }

    private function createTaskChunk($users, int $count): void
    {
        for ($i = 0; $i < $count; $i++) {
            $user = $users->random();
            
            Task::factory()
                ->forUser($user)
                ->state([
                    'title' => $this->generateRealisticTitle(),
                    'description' => $this->generateRealisticDescription(),
                    'status' => $this->getRandomStatus(),
                    'priority' => $this->getRandomPriority(),
                    'created_at' => $this->getRandomCreatedAt(),
                ])
                ->create();
        }
    }

    private function getRandomStatus(): string
    {
        $rand = rand(1, 100);
        
        if ($rand <= 40) {
            return TaskStatusEnum::PENDING->value;
        } elseif ($rand <= 70) {
            return TaskStatusEnum::IN_PROGRESS->value;
        } else {
            return TaskStatusEnum::COMPLETED->value;
        }
    }

    private function getRandomPriority(): string
    {
        $rand = rand(1, 100);
        
        if ($rand <= 20) {
            return TaskPriorityEnum::HIGH->value;
        } elseif ($rand <= 70) {
            return TaskPriorityEnum::MEDIUM->value;
        } else {
            return TaskPriorityEnum::LOW->value;
        }
    }

    private function generateRealisticTitle(): string
    {
        $titles = [
            'Review project documentation',
            'Update user interface components',
            'Fix authentication bug',
            'Implement new feature',
            'Write unit tests',
            'Optimize database queries',
            'Deploy to staging environment',
            'Code review for pull request',
            'Update dependencies',
            'Create API documentation',
            'Design new dashboard layout',
            'Fix responsive design issues',
            'Implement caching strategy',
            'Write integration tests',
            'Update deployment scripts',
            'Review security audit findings',
            'Optimize image loading',
            'Implement error logging',
            'Create user onboarding flow',
            'Fix cross-browser compatibility',
            'Update content management system',
            'Implement search functionality',
            'Create backup strategy',
            'Optimize mobile performance',
            'Update third-party integrations',
            'Implement real-time notifications',
            'Create admin dashboard',
            'Fix data validation issues',
            'Update user permissions',
            'Implement file upload feature',
        ];
        
        return $titles[array_rand($titles)];
    }

    private function generateRealisticDescription(): string
    {
        $descriptions = [
            'This task involves reviewing and updating the project documentation to ensure accuracy and completeness.',
            'Need to update the user interface components to improve user experience and maintain consistency.',
            'Critical bug fix required for authentication system that is affecting user login functionality.',
            'Implementation of a new feature that will enhance the overall functionality of the application.',
            'Writing comprehensive unit tests to ensure code quality and prevent regression issues.',
            'Database query optimization to improve application performance and reduce response times.',
            'Deployment to staging environment for testing and validation before production release.',
            'Code review process to ensure code quality, security, and adherence to coding standards.',
            'Updating project dependencies to latest stable versions for security and performance improvements.',
            'Creating comprehensive API documentation to help developers understand and use the API effectively.',
            'Designing a new dashboard layout to improve user experience and provide better data visualization.',
            'Fixing responsive design issues to ensure the application works properly across all device sizes.',
            'Implementing a caching strategy to improve application performance and reduce server load.',
            'Writing integration tests to ensure different components work together correctly.',
            'Updating deployment scripts to streamline the deployment process and reduce manual errors.',
            'Reviewing security audit findings and implementing necessary security improvements.',
            'Optimizing image loading to improve page load times and user experience.',
            'Implementing comprehensive error logging to help with debugging and monitoring.',
            'Creating a user onboarding flow to help new users understand and use the application effectively.',
            'Fixing cross-browser compatibility issues to ensure consistent experience across different browsers.',
            'Updating the content management system to provide better content management capabilities.',
            'Implementing search functionality to help users find information quickly and efficiently.',
            'Creating a backup strategy to ensure data safety and disaster recovery capabilities.',
            'Optimizing mobile performance to provide better experience for mobile users.',
            'Updating third-party integrations to ensure compatibility and security.',
            'Implementing real-time notifications to keep users informed about important updates.',
            'Creating an admin dashboard to provide administrators with better control and monitoring capabilities.',
            'Fixing data validation issues to ensure data integrity and prevent invalid data entry.',
            'Updating user permissions to ensure proper access control and security.',
            'Implementing file upload feature to allow users to upload and manage files effectively.',
        ];
        
        return $descriptions[array_rand($descriptions)];
    }

    private function getRandomCreatedAt(): string
    {
        $daysAgo = rand(1, 180);
        $hoursAgo = rand(0, 23);
        $minutesAgo = rand(0, 59);
        
        return now()->subDays($daysAgo)->subHours($hoursAgo)->subMinutes($minutesAgo)->toDateTimeString();
    }

    private function displayTaskStatistics(): void
    {
        $totalTasks = Task::count();
        $pendingTasks = Task::where('status', TaskStatusEnum::PENDING->value)->count();
        $inProgressTasks = Task::where('status', TaskStatusEnum::IN_PROGRESS->value)->count();
        $completedTasks = Task::where('status', TaskStatusEnum::COMPLETED->value)->count();
        
        $highPriorityTasks = Task::where('priority', TaskPriorityEnum::HIGH->value)->count();
        $mediumPriorityTasks = Task::where('priority', TaskPriorityEnum::MEDIUM->value)->count();
        $lowPriorityTasks = Task::where('priority', TaskPriorityEnum::LOW->value)->count();
        
        $this->command->info('=== Task Statistics ===');
        $this->command->info("Total Tasks: {$totalTasks}");
        $this->command->info("Pending: {$pendingTasks}");
        $this->command->info("In Progress: {$inProgressTasks}");
        $this->command->info("Completed: {$completedTasks}");
        $this->command->info("High Priority: {$highPriorityTasks}");
        $this->command->info("Medium Priority: {$mediumPriorityTasks}");
        $this->command->info("Low Priority: {$lowPriorityTasks}");
        $this->command->info('=====================');
    }
}


