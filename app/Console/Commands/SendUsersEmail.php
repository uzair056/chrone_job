<?php

namespace App\Console\Commands;
use App\Mail\UserMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

use Illuminate\Console\Command;

class SendUsersEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-users-email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //

         $users = User::all();

        foreach ($users as $user) {

            Mail::to($user->email)
                ->send(new UserMail());

        }

        $this->info('Emails Sent Successfully');

        return Command::SUCCESS;
    }
}
