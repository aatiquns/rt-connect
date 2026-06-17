<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RbacSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Buat Permissions
        $permissions = [
            'akses_administrasi',
            'akses_keuangan',
            'akses_komunitas',
            'akses_sistem'
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // 2. Buat Roles dan Assign Permissions secara default
        $roleKetua = Role::findOrCreate('ketua');
        $roleKetua->syncPermissions($permissions); // Ketua punya semua akses

        $roleSekretaris = Role::findOrCreate('sekretaris');
        $roleSekretaris->syncPermissions(['akses_administrasi', 'akses_komunitas']);

        $roleBendahara = Role::findOrCreate('bendahara');
        $roleBendahara->syncPermissions(['akses_keuangan', 'akses_komunitas']);

        $roleWakil = Role::findOrCreate('wakil');
        $roleWakil->syncPermissions($permissions);

        $roleWarga = Role::findOrCreate('warga');
        // Warga mungkin tidak punya akses ke menu admin panel sama sekali, atau hanya 'akses_komunitas' jika nanti ada menu khusus warga

        $roleAdmin = Role::findOrCreate('admin');
        $roleAdmin->syncPermissions($permissions);

        // 3. Migrasi Data User Lama
        $users = User::all();
        foreach ($users as $user) {
            // Kita cek atribut 'role' lama jika masih ada (sebelum kolom di-drop)
            $oldRole = $user->getAttributes()['role'] ?? null;
            if ($oldRole) {
                // Assign role Spatie
                $user->assignRole($oldRole);
            }
        }
    }
}
