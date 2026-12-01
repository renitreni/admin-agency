<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds Phates Management Resources, Inc. for sys.yaramay.online.
 * Run: php artisan db:seed --class=PhatesAgencySeeder
 * License: DMW-089-LB-05082023-R (valid May 12, 2023 to May 11, 2027)
 * Address: Ground Floor, 1134 Antipolo Street, Brgy. Poblacion, Makati City
 */
class PhatesAgencySeeder extends Seeder
{
    private const PASSWORD = 'password123';

    public function run(): void
    {
        DB::transaction(function () {
            $agency = Agency::firstOrCreate(
                ['email' => 'admin@phates.com'],
                ['name' => 'Phates Management Resources, Inc.']
            );

            $user = User::updateOrCreate(
                ['email' => 'mier.aguinaldo@phates.com'],
                [
                    'name' => 'Mier Celestra Aguinaldo',
                    'password' => Hash::make(self::PASSWORD),
                    'user_type' => User::TYPE_AGENCY,
                    'email_verified_at' => now(),
                ]
            );

            $exists = DB::table('agency_user')
                ->where('agency_id', $agency->id)
                ->where('user_id', $user->id)
                ->exists();

            if (! $exists) {
                DB::table('agency_user')->insert([
                    'agency_id' => $agency->id,
                    'user_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $this->command->info("Agency: {$agency->name} (UUID: {$agency->uuid})");
            $this->command->info("Login: {$user->email} / " . self::PASSWORD);
        });
    }
}
