<?php

namespace Database\Seeders;

use Database\Seeders\Auth\RoleSeeeder;
use Database\Seeders\Auth\UserSeeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    $this->call([
      UserSeeeder::class,
      RoleSeeeder::class
    ]);
  }
}
