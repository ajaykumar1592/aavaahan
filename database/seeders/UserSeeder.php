<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
  public function run()
  {
    // Define roles if not exists
    $roles = [
      ['name' => 'Administrator', 'slug' => 'admin'],
      ['name' => 'Vehicle Owner', 'slug' => 'owner'],
      ['name' => 'Renter', 'slug' => 'renter'],
    ];

    foreach ($roles as $role) {
      DB::table('roles')->updateOrInsert(['slug' => $role['slug']], $role);
    }

    // Admin
    $admin = User::firstOrCreate(
      ['email' => 'admin@aavaahan.com'],
      [
        'name' => 'Admin User',
        'password' => Hash::make('password'),
        'email_verified_at' => now(),
      ]
    );
    $adminRole = DB::table('roles')->where('slug', 'admin')->first();
    if ($adminRole) {
      $admin->roles()->syncWithoutDetaching([$adminRole->id]);
      $admin->update(['role_id' => $adminRole->id, 'role' => 'admin']);
    }

    // Owner
    $owner = User::firstOrCreate(
      ['email' => 'owner@aavaahan.com'],
      [
        'name' => 'Owner User',
        'password' => Hash::make('password'),
        'email_verified_at' => now(),
      ]
    );
    $ownerRole = DB::table('roles')->where('slug', 'owner')->first();
    if ($ownerRole) {
      $owner->roles()->syncWithoutDetaching([$ownerRole->id]);
      $owner->update(['role_id' => $ownerRole->id, 'role' => 'owner']);
    }

    // Renter
    $renter = User::firstOrCreate(
      ['email' => 'renter@aavaahan.com'],
      [
        'name' => 'Renter User',
        'password' => Hash::make('password'),
        'email_verified_at' => now(),
      ]
    );
    $renterRole = DB::table('roles')->where('slug', 'renter')->first();
    if ($renterRole) {
      $renter->roles()->syncWithoutDetaching([$renterRole->id]);
      $renter->update(['role_id' => $renterRole->id, 'role' => 'renter']);
    }
  }
}
