<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Demo kullanıcı oluştur
        $user = User::create([
            'name' => 'Demo Kullanıcı',
            'email' => 'demo@teklifmatik.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('Demo kullanıcı oluşturuldu!');
        $this->command->info('Email: demo@teklifmatik.com');
        $this->command->info('Şifre: password');
        $this->command->newLine();
        $this->command->warn('⚠️  Üretim ortamında bu seeder\'ı KULLANMAYIN!');
    }
}
