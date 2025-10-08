<?php

namespace App\Console\Commands;

use App\Model\Seller;
use App\Model\SellerRole;
use Illuminate\Console\Command;

class CreateDefaultSellerRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seller:create-default-role {seller_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create default roles for a seller';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $sellerId = $this->argument('seller_id');
        
        $seller = Seller::find($sellerId);
        if (!$seller) {
            $this->error('Seller not found!');
            return 1;
        }

        // Create default roles
        $roles = [
            [
                'name' => 'Manager',
                'module_access' => [
                    'product_management',
                    'order_management',
                    'customer_management',
                    'employee_management',
                    'report_management',
                    'coupon_management',
                    'delivery_man_management'
                ]
            ],
            [
                'name' => 'Sales Staff',
                'module_access' => [
                    'product_management',
                    'order_management',
                    'customer_management'
                ]
            ],
            [
                'name' => 'Inventory Manager',
                'module_access' => [
                    'product_management',
                    'report_management'
                ]
            ]
        ];

        foreach ($roles as $roleData) {
            SellerRole::create([
                'name' => $roleData['name'],
                'module_access' => json_encode($roleData['module_access']),
                'seller_id' => $sellerId,
                'status' => 1
            ]);
        }

        $this->info('Default roles created successfully for seller: ' . $seller->f_name . ' ' . $seller->l_name);
        return 0;
    }
}
