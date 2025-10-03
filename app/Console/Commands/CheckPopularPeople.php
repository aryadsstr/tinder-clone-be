<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\LikedPeopleMail;
use App\Models\Like;
use Illuminate\Support\Facades\Mail;

class CheckPopularPeople extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-popular-people';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check if Liked Has more than 50 or equals';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $countingData = Like::count();

        if ($countingData >= 50) {
            Mail::to('aryadisastra63@gmail.com')->send(new LikedPeopleMail());
            $this->info("Email Notification Has Been Sent");
        } else {
            $this->info("Not enough likes yet.");
        }

        return Command::SUCCESS;
    }
}
