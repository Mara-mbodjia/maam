<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ContenuSiteSeeder::class);

        // Premier compte administrateur, créé seulement si aucun compte n'existe.
        $email = config('maam.admin.email');
        $password = config('maam.admin.password');
        if ($email && $password && ! User::query()->exists()) {
            User::create(['name' => config('maam.admin.name'), 'email' => $email, 'password' => $password]);
            $this->command?->info("Compte administrateur créé : {$email}");
        }
    }
}
