<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TechnicalUserApiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['uid' => 'technical-user-api'],
            [
                'fname' => 'User Api',
                'lname' => 'TECHNICAL',
                'username' => 'technical-user-api',
                'password' => Hash::make('technical-user-api'),
                'name' => 'Technical User Api',
                'ref' => 'technical-user-api',
                'remember_token' => 'technical-user-api',
                'company_id' => 1,
                'email' => 'mfabrice@paelo.ca'
            ]
        );
    }
}
