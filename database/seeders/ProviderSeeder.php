<?php

namespace Database\Seeders;

use App\Models\Provider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provider = new Provider();
        $provider->provider_name = "Gopay";
        $provider->code_provider = "gopay";
        $provider->provider_type = "e-wallet";
        $provider->is_active = 1;
        $provider->save();
    }
}
