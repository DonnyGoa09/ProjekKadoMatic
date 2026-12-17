<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class MakeAdminCommand extends Command
{
    protected $signature = 'app:make-admin {email? : Email akun admin}';

    protected $description = 'Buat akun admin KadoMatic dengan kata sandi yang dimasukkan secara aman';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Jalankan perintah ini secara interaktif agar kata sandi tidak tersimpan di riwayat terminal.');

            return self::FAILURE;
        }

        $email = $this->argument('email') ?: $this->ask('Email admin');
        $name = $this->ask('Nama admin');
        $password = $this->secret('Kata sandi (minimal 12 karakter)');

        $validator = Validator::make(compact('name', 'email', 'password'), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', Password::min(12)->mixedCase()->numbers()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = Hash::make($password);
        $user->is_admin = true;
        $user->save();

        $this->info("Admin {$email} siap masuk melalui /admin.");

        return self::SUCCESS;
    }
}
