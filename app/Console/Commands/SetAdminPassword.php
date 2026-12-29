<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class SetAdminPassword extends Command
{
    protected $signature = 'alphawave:admin {email : Admin account email} {--rename= : New login email}';

    protected $description = 'Create a super admin, or set a new password (and optionally a new email) for one';

    public function handle(): int
    {
        $password = $this->secret('New password (10+ characters, letters and numbers)');

        $data = ['password' => $password, 'email' => $this->option('rename') ?: $this->argument('email')];
        $validator = Validator::make($data, [
            'password' => ['required', Password::min(10)->letters()->numbers()],
            'email' => ['required', 'email'],
        ]);

        if ($validator->fails()) {
            collect($validator->errors()->all())->each(fn (string $message) => $this->error($message));

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $this->argument('email')]);
        $user->fill($data + ['name' => $user->name ?? 'مدير النظام'])->save();
        $user->assignRole('super_admin');

        $this->info("Saved: {$user->email}");

        return self::SUCCESS;
    }
}
