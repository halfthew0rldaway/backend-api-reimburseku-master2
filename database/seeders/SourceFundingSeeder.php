<?php

namespace Database\Seeders;

use App\Models\SourceFunding;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SourceFundingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sourcefunding = new SourceFunding();
        $sourcefunding->source_bank_name = "BCA";
        $sourcefunding->source_account_number = "221323092";
        $sourcefunding->allocation_purpose = "Reimbursement";
        $sourcefunding->save();
    }
}
