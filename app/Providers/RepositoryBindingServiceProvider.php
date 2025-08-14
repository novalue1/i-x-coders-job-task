<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Task\ITaskRepository;
use App\Repositories\Task\EloquentTaskRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\EloquentUserRepository;

class RepositoryBindingServiceProvider extends ServiceProvider
{
    public array $bindings = [
        ITaskRepository::class => EloquentTaskRepository::class,
        IUserRepository::class => EloquentUserRepository::class,
    ];

    public function register(): void
    {
        foreach ($this->bindings as $abstract => $concrete) {
            $this->app->bind($abstract, $concrete);
        }
    }
    
    public function boot(): void
    {
    }
}