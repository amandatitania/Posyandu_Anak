<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat role & permission dasar.
     */
    public function run(): void
    {
        // Buat roles jika belum ada
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $wargaRole = Role::firstOrCreate(['name' => 'warga']);

        // (Opsional) Buat beberapa permission dasar
        $permissions = [
            'view dashboard',
            'manage anak',
            'manage imunisasi',
            'manage penimbangan',
            'view laporan',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Assign semua permission ke admin
        $adminRole->syncPermissions(Permission::all());

        // Assign sebagian permission ke warga
        $wargaRole->syncPermissions(['view dashboard', 'view laporan']);

        // (Opsional) Auto-assign role ke user pertama
        $firstUser = User::first();
        if ($firstUser && !$firstUser->hasAnyRole(['admin', 'warga'])) {
            $firstUser->assignRole('admin');
        }

        $this->command->info('✅ RoleSeeder berhasil dijalankan: admin & warga sudah dibuat.');
    }
}
