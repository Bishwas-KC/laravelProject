<?php

namespace App\Console\Commands\Services\Service;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:user-service-impl')]
#[Description('Command description')]
class UserServiceImpl extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
    }
}
