<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        // Get existing employer account
        $employer = User::where('role', 'employer')->first();

        if (!$employer) {
            $this->command->warn('Please create an employer account first.');
            return;
        }

        $companies = [
          
            [
                'company_name' => 'Maple Healthcare',
                'email' => 'info@maplehealthcare.com',
                'contact_number' => '4165550102',
                'website' => 'https://example.com',
                'address' => 'Ottawa, Ontario',
                'city' => 'Ottawa',
                'province' => 'Ontario',
                'postal_code' => 'K1A 0A9',
            ],
            [
                'company_name' => 'Northern Construction',
                'email' => 'info@northernconstruction.com',
                'contact_number' => '4035550103',
                'website' => 'https://example.com',
                'address' => 'Calgary, Alberta',
                'city' => 'Calgary',
                'province' => 'Alberta',
                'postal_code' => 'T2P 1J9',
            ],
            [
                'company_name' => 'Maple Financial Group',
                'email' => 'info@maplefinance.com',
                'contact_number' => '2045550104',
                'website' => 'https://example.com',
                'address' => 'Winnipeg, Manitoba',
                'city' => 'Winnipeg',
                'province' => 'Manitoba',
                'postal_code' => 'R3B 1J7',
            ],
            [
                'company_name' => 'Pacific Digital Solutions',
                'email' => 'info@pacificdigital.com',
                'contact_number' => '6045550105',
                'website' => 'https://example.com',
                'address' => 'Vancouver, British Columbia',
                'city' => 'Vancouver',
                'province' => 'British Columbia',
                'postal_code' => 'V6B 1A1',
            ],
            [
                'company_name' => 'Atlantic Logistics',
                'email' => 'info@atlanticlogistics.com',
                'contact_number' => '9025550106',
                'website' => 'https://example.com',
                'address' => 'Halifax, Nova Scotia',
                'city' => 'Halifax',
                'province' => 'Nova Scotia',
                'postal_code' => 'B3J 1S9',
            ],
            [
                'company_name' => 'Prairie Manufacturing',
                'email' => 'info@prairiemfg.com',
                'contact_number' => '3065550107',
                'website' => 'https://example.com',
                'address' => 'Saskatoon, Saskatchewan',
                'city' => 'Saskatoon',
                'province' => 'Saskatchewan',
                'postal_code' => 'S7K 0J5',
            ],
            [
                'company_name' => 'Quebec Professional Services',
                'email' => 'info@quebecservices.com',
                'contact_number' => '5145550108',
                'website' => 'https://example.com',
                'address' => 'Montreal, Quebec',
                'city' => 'Montreal',
                'province' => 'Quebec',
                'postal_code' => 'H2Y 1C6',
            ],
            [
                'company_name' => 'Ontario Retail Group',
                'email' => 'info@ontarioretail.com',
                'contact_number' => '9055550109',
                'website' => 'https://example.com',
                'address' => 'Mississauga, Ontario',
                'city' => 'Mississauga',
                'province' => 'Ontario',
                'postal_code' => 'L5B 1M2',
            ],
            [
                'company_name' => 'Canadian Education Network',
                'email' => 'info@caneducation.com',
                'contact_number' => '7805550110',
                'website' => 'https://example.com',
                'address' => 'Edmonton, Alberta',
                'city' => 'Edmonton',
                'province' => 'Alberta',
                'postal_code' => 'T5J 0N3',
            ],
        ];

        foreach ($companies as $data) {
            Company::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'user_id' => $employer->id,
                ])
            );
        }

        $this->command->info('10 demo companies created successfully.');
    }
}