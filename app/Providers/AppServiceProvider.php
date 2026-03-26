<?php

namespace App\Providers;

use App\Repositories\Repo\EnrollmentRepo;
use App\Repositories\Repo\GradeRepo;
use App\Repositories\Repo\UserRepo;
use App\Repositories\RepoImpl\EnrollmentRepoImpl;
use App\Repositories\RepoImpl\GradeRepoImpl;
use App\Repositories\RepoImpl\UserRepoImpl;
use App\Services\Service\EnrollmentService;
use App\Services\Service\GradeService;
use App\Services\Service\UserService;
use App\Services\ServiceImpl\GradeServiceImpl;
use App\Services\ServiceImpl\EnrollmentServiceImpl;
use App\Services\ServiceImpl\UserServiceImpl;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    public function register(): void
    {
        
        $this->app->bind(
            UserService::class,
            UserServiceImpl::class,
            
        );
        $this->app->bind(
            GradeService::class,
            GradeServiceImpl::class
        );
        $this->app->bind(
            EnrollmentService::class,
            EnrollmentServiceImpl::class
        );
        $this->app->bind(
            GradeRepo::class,
            GradeRepoImpl::class
        );

        $this->app->bind(
            UserRepo::class,
            UserRepoImpl::class
        );

        $this->app->bind(
            EnrollmentRepo::class,
            EnrollmentRepoImpl::class
        );

    }
    /**
     * Bootstrap any application services.
     */

    public function boot(): void {}
}

