<?php

use Illuminate\Database\Seeder;
use App\Model\Seller;
use App\Model\SellerRole;
use App\Model\SellerEmployee;
use Illuminate\Support\Facades\Hash;

class TestEmployeeSeeder extends Seeder
{
    public function run()
    {
        $seller = Seller::first();
        
        if ($seller) {
            // Create a role if it doesn't exist
            $role = SellerRole::where('seller_id', $seller->id)->first();
            if (!$role) {
                $role = SellerRole::create([
                    'name' => 'Manager',
                    'module_access' => ['products', 'orders'],
                    'status' => 1,
                    'seller_id' => $seller->id
                ]);
            }
            
            // Create test employee
            $employee = SellerEmployee::create([
                'name' => 'Test Employee',
                'email' => 'employee@test.com',
                'password' => Hash::make('123456'),
                'phone' => '1234567890',
                'seller_role_id' => $role->id,
                'seller_id' => $seller->id,
                'status' => 1
            ]);
            
            echo "Test employee created:\n";
            echo "Email: employee@test.com\n";
            echo "Password: 123456\n";
        } else {
            echo "No seller found in database\n";
        }
    }
}
