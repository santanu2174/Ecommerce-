<?php

namespace Database\Seeders;

use App\Models\Admin;
use Hash;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('123456');
       
        $admin = new Admin;
        $admin->name = 'santanu dutta';
        $admin->role = 'admin';
        $admin->mobile = '980000000';
        $admin->email = 'san@test.com';
        $admin->password = $password;
        $admin->status = 1;
        $admin->save(); 



        $admin = new Admin;
        $admin->name = 'santanu dutta';
        $admin->role = 'subadmin';
        $admin->mobile = '980000000';
        $admin->email = 'santadatta@test.com';
        $admin->password = $password;
        $admin->status = 1;
        $admin->save();


        $admin = new Admin;
        $admin->name = 'sandy dutta';
        $admin->role = 'subadmin';
        $admin->mobile = '970000000';
        $admin->email = 'santanudutta@test.com';
        $admin->password = $password;
        $admin->status = 1;
        $admin->save();

        $admin = new Admin;
        $admin->name = 'ratu laha';
        $admin->role = 'subadmin';
        $admin->mobile = '990000000';
        $admin->email = 'ratu2174@gmail.com';
        $admin->password = $password;
        $admin->status = 1;
        $admin->save();



    }

    
}
