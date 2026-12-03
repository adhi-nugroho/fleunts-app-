<?php

namespace Database\Seeders;

use App\Enums\RoleAllow;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TestingAccountSeeder extends Seeder
{
    private const PASSWORD = 'password';

    public function run(): void
    {
        foreach (RoleAllow::cases() as $role) {
            $level = $role->level();

            if ($level === null) {
                $this->command?->warn("Skip {$role->value}: level belum dipetakan di RoleAllow.");

                continue;
            }

            $username = 'test.'.$role->value;
            $name = 'Test '.Str::headline($role->value);
            $email = $username.'@example.test';

            $account = User::firstOrNew(['username' => $username]);

            $account->forceFill([
                'name' => $name,
                'password' => null,
                'password_v2' => hash('sha256', self::PASSWORD),
                'level' => $level,
                'status' => 0,
                'failed_login_attempt' => 0,
            ])->save();

            match ($role) {
                RoleAllow::Student => Student::updateOrCreate(
                    ['username' => $username],
                    [
                        'nis' => 'TEST-STU-001',
                        'nama' => $name,
                        'gender' => 'L',
                        'tmp_lahir' => 'Test',
                        'alamat' => 'Test',
                        'email' => $email,
                        'status_murid' => 'active',
                    ],
                ),
                RoleAllow::Teacher => Teacher::updateOrCreate(
                    ['username' => $username],
                    [
                        'nm_guru' => $name,
                        'email' => $email,
                        'j_guru' => 1,
                        'gender' => 'L',
                        'join_date' => now()->toDateString(),
                        'rek' => '0000000000',
                        'bank' => 'BCA',
                        'kategori' => 'pengajar',
                        'status_guru' => 'active',
                    ],
                ),
                default => null,
            };

            $this->command?->info("Akun test dibuat: {$username} / ".self::PASSWORD);
        }
    }
}
