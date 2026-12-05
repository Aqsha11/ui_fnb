<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateSuperAdmin extends Command
{
    protected $signature = 'pabalu:super-admin {email : Email super admin} {--name= : Nama tampilan} {--password= : Kata sandi (minimal 12 karakter)}';

    protected $description = 'Buat akun super admin pabalu.id, atau jadikan akun yang sudah ada sebagai super admin';

    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->argument('email')));
        $user = User::firstWhere('email', $email);
        $password = $this->option('password');

        // Akun baru wajib punya kata sandi; akun lama boleh mempertahankan kata sandinya.
        if ($user === null && blank($password)) {
            $password = Str::password(16, symbols: false);
        }

        $validator = Validator::make(['email' => $email, 'password' => $password], [
            'email' => ['required', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:12'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user ??= new User(['email' => $email]);
        $user->forceFill(array_filter([
            'name' => $this->option('name') ?: ($user->name ?: 'Super Admin'),
            'password' => $password,
        ]) + [
            'is_super_admin' => true,
            'deactivated_at' => null,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $this->info("Super admin siap: {$email}");

        if ($password && ! $this->option('password')) {
            $this->line("Kata sandi: {$password}");
            $this->warn('Simpan kata sandi ini, lalu ganti lewat "Lupa kata sandi?" bila perlu.');
        }

        return self::SUCCESS;
    }
}
