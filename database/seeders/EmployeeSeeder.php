<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $employees = new Employee();
        $employees->name = "Jabar";
        $employees->email = "jabar@test.com";
        $employees->password = Hash::make("password");
        $employees->phone = "0823123";
        $employees->position = "Staff";
        $employees->role_id = 1; // Staff
        $employees->account_payout_id = 1;
        $employees->save();
        $employees2 = new Employee();
        $employees2->name = "Super Admin";
        $employees2->email = "admin@test.com";
        $employees2->password = Hash::make("password");
        $employees2->phone = "0811111111";
        $employees2->position = "Administrator";
        $employees2->role_id = 3; // Admin
        $employees2->account_payout_id = 1;
        $employees2->save();
        
        $employees3 = new Employee();
        $employees3->name = "Jane (Finance)";
        $employees3->email = "finance@test.com";
        $employees3->password = Hash::make("password");
        $employees3->phone = "0822222222";
        $employees3->position = "Finance Staff";
        $employees3->role_id = 2; // Finance
        $employees3->account_payout_id = 1;
        $employees3->save();
        
        $employees4 = new Employee();
        $employees4->name = "Jabar (Staff)";
        $employees4->email = "staff@test.com";
        $employees4->password = Hash::make("password");
        $employees4->phone = "0833333333";
        $employees4->position = "Staff IT";
        $employees4->role_id = 1; // Staff
        $employees4->account_payout_id = 1;
        $employees4->save();
    }
}
