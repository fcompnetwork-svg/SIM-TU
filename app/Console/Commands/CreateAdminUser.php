<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    protected $signature = 'situ:create-admin';

    protected $description = 'Buat akun resmi Administrator TU atau Kepala Sekolah untuk deployment produksi';

    public function handle(): int
    {
        $this->info('=== Pembuatan Akun Resmi SIM-TU SMP Negeri 1 Sampang ===');

        $name = $this->ask('Nama Lengkap (beserta gelar jika ada)');
        $email = $this->ask('Alamat Email');
        $role = $this->choice('Pilih Peran', ['admin_tu', 'kepala_sekolah'], 0);
        $password = $this->secret('Kata Sandi (min. 8 karakter, huruf besar, huruf kecil, angka)');
        $passwordConfirmation = $this->secret('Konfirmasi Kata Sandi');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin_tu,kepala_sekolah'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error('- ' . $error);
            }

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'jabatan' => $role === 'kepala_sekolah' ? 'Kepala Sekolah' : 'Kepala Tata Usaha',
            'role' => $role,
            'is_active' => true,
            'password' => Hash::make($password),
        ]);

        $this->info("Akun {$user->role_label} ({$user->email}) berhasil dibuat.");

        return self::SUCCESS;
    }
}

