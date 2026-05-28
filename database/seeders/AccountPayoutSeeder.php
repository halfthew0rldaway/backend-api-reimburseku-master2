<?php

namespace Database\Seeders;

use App\Models\AccountPayout;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountPayoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accountPayout =new AccountPayout();
        $accountPayout->account_number="08328738722";
        $accountPayout->account_holder_name="Muhammad Jabbar Syahrial Reza";
        $accountPayout->provider_id=1;
        $accountPayout->save();
    }
}
