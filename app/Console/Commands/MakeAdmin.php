<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class MakeAdmin extends Command
{
    protected $signature = 'cilzie:make-admin';

    protected $description = 'Buat akun admin pertama CILZIE secara interaktif';

    public function handle(): int
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'is_admin')) {
            $this->error('Tabel users atau kolom is_admin belum tersedia. Jalankan migration yang disetujui terlebih dahulu.');

            return self::FAILURE;
        }

        if (User::query()->where('is_admin', true)->exists()) {
            $this->error('Akun admin sudah tersedia. Command ini hanya membuat admin pertama.');

            return self::FAILURE;
        }

        $name = $this->askUntilValid('Nama admin', 'name', [
            'required',
            'string',
            'max:255',
        ]);

        $email = strtolower($this->askUntilValid('Email admin', 'email', [
            'required',
            'string',
            'email:rfc',
            'max:255',
            'unique:users,email',
        ]));

        do {
            $password = (string) $this->secret('Password (minimal 12 karakter)');
            $passwordConfirmation = (string) $this->secret('Ulangi password');

            $validator = Validator::make(
                [
                    'password' => $password,
                    'password_confirmation' => $passwordConfirmation,
                ],
                [
                    'password' => ['required', 'string', 'min:12', 'max:255', 'confirmed'],
                ],
            );

            if ($validator->fails()) {
                $this->error($validator->errors()->first('password'));
            }
        } while ($validator->fails());

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->is_admin = true;
        $user->save();

        $this->info("Akun admin berhasil dibuat untuk {$user->email}.");

        return self::SUCCESS;
    }

    /**
     * Prompt again until a value passes validation.
     *
     * @param  array<int, string>  $rules
     */
    private function askUntilValid(string $question, string $field, array $rules): string
    {
        do {
            $value = trim((string) $this->ask($question));
            $validator = Validator::make([$field => $value], [$field => $rules]);

            if ($validator->fails()) {
                $this->error($validator->errors()->first($field));
            }
        } while ($validator->fails());

        return $value;
    }
}
