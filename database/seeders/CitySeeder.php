<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            'AB' => [
                'Calgary', 'Edmonton', 'Red Deer', 'Lethbridge',
                'Medicine Hat', 'Grande Prairie', 'Airdrie', 'St. Albert',
                'Spruce Grove', 'Fort McMurray',
            ],
            'BC' => [
                'Vancouver', 'Victoria', 'Surrey', 'Burnaby',
                'Richmond', 'Kelowna', 'Abbotsford', 'Kamloops',
                'Nanaimo', 'Prince George',
            ],
            'MB' => [
                'Winnipeg', 'Brandon', 'Steinbach', 'Thompson',
                'Portage la Prairie', 'Selkirk',
            ],
            'NB' => [
                'Moncton', 'Saint John', 'Fredericton', 'Dieppe',
                'Miramichi', 'Edmundston',
            ],
            'NL' => [
                "St. John's", 'Mount Pearl', 'Corner Brook',
                'Conception Bay South', 'Paradise', 'Gander',
            ],
            'NS' => [
                'Halifax', 'Sydney', 'Dartmouth', 'Truro',
                'New Glasgow', 'Kentville',
            ],
            'ON' => [
                'Toronto', 'Ottawa', 'Mississauga', 'Brampton',
                'Hamilton', 'London', 'Markham', 'Vaughan',
                'Windsor', 'Kitchener', 'Waterloo', 'Burlington',
                'Oshawa', 'Richmond Hill', 'Kingston', 'Barrie',
                'Guelph', 'Cambridge', 'Whitby', 'Oakville',
            ],
            'PE' => [
                'Charlottetown', 'Summerside', 'Stratford',
                'Cornwall', 'Montague',
            ],
            'QC' => [
                'Montreal', 'Quebec City', 'Laval', 'Gatineau',
                'Longueuil', 'Sherbrooke', 'Saguenay',
                'Levis', 'Trois-Rivieres',
            ],
            'SK' => [
                'Saskatoon', 'Regina', 'Prince Albert',
                'Moose Jaw', 'Swift Current', 'Yorkton',
            ],
            'NT' => [
                'Yellowknife', 'Hay River', 'Inuvik',
                'Fort Smith', 'Behchoko',
            ],
            'NU' => [
                'Iqaluit', 'Rankin Inlet', 'Arviat',
                'Baker Lake', 'Cambridge Bay',
            ],
            'YT' => [
                'Whitehorse', 'Dawson City', 'Watson Lake',
                'Haines Junction', 'Faro',
            ],
        ];

        foreach ($cities as $provinceCode => $provinceCities) {
            $province = Province::where('code', $provinceCode)->first();

            if (! $province) {
                continue;
            }

            foreach ($provinceCities as $cityName) {
                City::updateOrCreate(
                    [
                        'province_id' => $province->id,
                        'name' => $cityName,
                    ],
                    [
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
