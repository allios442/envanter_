<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin {username?} {--name=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an administrator account for database backups';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $username = $this->argument('username') ?: $this->ask('Administrator username');
        $name = $this->option('name') ?: $this->ask('Administrator name');
        $password = $this->secret('Password (minimum 6 characters)');

        $validator = Validator::make([
            'username' => $username,
            'name' => $name,
            'password' => $password,
        ], [
            'username' => ['required', 'string', 'max:255', 'unique:admins,username'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        Admin::create([
            'name' => $name,
            'username' => $username,
            'password' => $password,
        ]);

        $this->info('Administrator account created.');

        return self::SUCCESS;
    }
}
