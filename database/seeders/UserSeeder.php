<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@duoplus.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'preferred_language' => 'es',
            'communication_preferences' => [
                'primary_method' => 'visual',
                'secondary_methods' => ['auditory'],
                'font_size' => 'medium',
                'high_contrast' => false,
            ],
            'accessibility_settings' => [
                'screen_reader' => false,
                'voice_commands' => false,
                'haptic_feedback' => false,
                'audio_descriptions' => true,
            ],
        ]);

        // Create test users
        User::create([
            'name' => 'María García',
            'email' => 'maria@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'preferred_language' => 'es',
            'communication_preferences' => [
                'primary_method' => 'visual',
                'secondary_methods' => ['auditory'],
                'font_size' => 'large',
                'high_contrast' => true,
            ],
            'accessibility_settings' => [
                'screen_reader' => true,
                'voice_commands' => false,
                'haptic_feedback' => false,
                'audio_descriptions' => true,
            ],
        ]);

        User::create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'preferred_language' => 'en',
            'communication_preferences' => [
                'primary_method' => 'auditory',
                'secondary_methods' => ['visual'],
                'font_size' => 'medium',
                'high_contrast' => false,
            ],
            'accessibility_settings' => [
                'screen_reader' => false,
                'voice_commands' => true,
                'haptic_feedback' => true,
                'audio_descriptions' => true,
            ],
        ]);

        User::create([
            'name' => 'Sophie Martin',
            'email' => 'sophie@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'preferred_language' => 'fr',
            'communication_preferences' => [
                'primary_method' => 'tactile',
                'secondary_methods' => ['visual', 'auditory'],
                'font_size' => 'large',
                'high_contrast' => true,
            ],
            'accessibility_settings' => [
                'screen_reader' => true,
                'voice_commands' => true,
                'haptic_feedback' => true,
                'audio_descriptions' => true,
            ],
        ]);

        //Admin activo

        User::create([
            'name' => 'Admin Activo',
            'email' => 'admin.activo@ejemplo.com',
            'password' => Hash::make('password'),
            'is_active' =>true,
        ]);

        //Admin inactivo

        User::create([
            'name' => 'Admin Inactivo',
            'email' => 'admin.inactivo@ejemplo.com',
            'password' => Hash::make('password'),
            'is_active' =>false,
        ]);

        //Usuario activo

        User::create([
            'name' => 'Usuario Activo',
            'email' => 'usuario.activo@ejemplo.com',
            'password' => Hash::make('password'),
            'is_active' =>true,
        ]);

        //Usuario inactivo

        User::create([
            'name' => 'Usuario Inactivo',
            'email' => 'usuario.inactivo@ejemplo.com',
            'password' => Hash::make('password'),
            'is_active' =>false,
        ]);
    }
}
