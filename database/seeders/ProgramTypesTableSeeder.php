<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\UnitType\Models\ProgramType\ProgramType;
use App\Support\Facades\DataHelper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgramTypesTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding platform_events tables');
        DB::statement('SET CONSTRAINTS ALL DEFERRED;');
        DB::statement('ALTER TABLE program_types DISABLE TRIGGER ALL;');

        $programs = [
            0 => [
                'id' => 400,
                'text' => 'Centennial Observing Stations',
                'children' => [
                ],
                'countryName' => 'Indonesia',
                'countryId' => 91,
                'definition' => 'Long-term meteorological observations are unique sources of past information about atmospheric parameters, thus are references for climate variability and change assessments. To highlight this importance, WMO has a mechanism to recognize centennial observing stations. By so doing, the Organization promotes sustainable observational standards and best practices that facilitate the generation of high-quality time series data.',
            ],
            1 => [
                'id' => 17,
                'text' => 'Co-sponsored',
                'children' => [
                    0 => [
                        'id' => 2,
                        'text' => 'GCOS',
                        'children' => [
                            0 => [
                                'id' => 9,
                                'text' => 'GRUAN',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'GCOS Reference Upper-Air Network',
                            ],
                            1 => [
                                'id' => 10,
                                'text' => 'GSN',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'GCOS Surface Network',
                            ],
                            2 => [
                                'id' => 11,
                                'text' => 'GUAN',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'GCOS Upper-Air Network',
                            ],
                            3 => [
                                'id' => 32,
                                'text' => 'BSRN',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Baseline Surface Radiation Network',
                            ],
                        ],
                        'countryName' => 'Indonesia',
                        'countryId' => 91,
                        'definition' => 'Global Climate Observing System',
                    ],
                    1 => [
                        'id' => 62,
                        'text' => 'GOOS',
                        'children' => [
                            0 => [
                                'id' => 13,
                                'text' => 'Argo',
                                'children' => [
                                    0 => [
                                        'id' => 73,
                                        'text' => 'ARGO ARGENTINA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO ARGENTINA',
                                    ],
                                    1 => [
                                        'id' => 74,
                                        'text' => 'ARGO AUSTRALIA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO AUSTRALIA',
                                    ],
                                    2 => [
                                        'id' => 75,
                                        'text' => 'ARGO AUSTRALIA EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO AUSTRALIA EQ.',
                                    ],
                                    3 => [
                                        'id' => 76,
                                        'text' => 'ARGO AWI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO AWI',
                                    ],
                                    4 => [
                                        'id' => 77,
                                        'text' => 'ARGO BRAZIL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO BRAZIL',
                                    ],
                                    5 => [
                                        'id' => 78,
                                        'text' => 'ARGO BSH',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO BSH',
                                    ],
                                    6 => [
                                        'id' => 79,
                                        'text' => 'ARGO CANADA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO CANADA',
                                    ],
                                    7 => [
                                        'id' => 80,
                                        'text' => 'ARGO CHILE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO CHILE',
                                    ],
                                    8 => [
                                        'id' => 81,
                                        'text' => 'ARGO CHINA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO CHINA',
                                    ],
                                    9 => [
                                        'id' => 82,
                                        'text' => 'ARGO CHINA SOA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO CHINA SOA',
                                    ],
                                    10 => [
                                        'id' => 83,
                                        'text' => 'ARGO COSTA RICA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO COSTA RICA',
                                    ],
                                    11 => [
                                        'id' => 84,
                                        'text' => 'ARGO DENMARK',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO DENMARK',
                                    ],
                                    12 => [
                                        'id' => 85,
                                        'text' => 'ARGO ECUADOR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO ECUADOR',
                                    ],
                                    13 => [
                                        'id' => 86,
                                        'text' => 'ARGO EQ. AOML',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. AOML',
                                    ],
                                    14 => [
                                        'id' => 87,
                                        'text' => 'ARGO EQ. AWI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. AWI',
                                    ],
                                    15 => [
                                        'id' => 88,
                                        'text' => 'ARGO EQ. BSH',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. BSH',
                                    ],
                                    16 => [
                                        'id' => 89,
                                        'text' => 'ARGO EQ. CHINA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. CHINA',
                                    ],
                                    17 => [
                                        'id' => 90,
                                        'text' => 'ARGO EQ. ESP-OMZ',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. ESP-OMZ',
                                    ],
                                    18 => [
                                        'id' => 91,
                                        'text' => 'ARGO EQ. FERHRI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. FERHRI',
                                    ],
                                    19 => [
                                        'id' => 92,
                                        'text' => 'ARGO EQ. FSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. FSU',
                                    ],
                                    20 => [
                                        'id' => 93,
                                        'text' => 'ARGO EQ. HNFRI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. HNFRI',
                                    ],
                                    21 => [
                                        'id' => 94,
                                        'text' => 'ARGO EQ. IFM',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. IFM',
                                    ],
                                    22 => [
                                        'id' => 95,
                                        'text' => 'ARGO EQ. IFM2',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. IFM2',
                                    ],
                                    23 => [
                                        'id' => 96,
                                        'text' => 'ARGO EQ. IRELAND',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. IRELAND',
                                    ],
                                    24 => [
                                        'id' => 97,
                                        'text' => 'ARGO EQ. JAMSTEC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. JAMSTEC',
                                    ],
                                    25 => [
                                        'id' => 98,
                                        'text' => 'ARGO EQ. JMA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. JMA',
                                    ],
                                    26 => [
                                        'id' => 99,
                                        'text' => 'ARGO EQ. NAVOCEANO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. NAVOCEANO',
                                    ],
                                    27 => [
                                        'id' => 100,
                                        'text' => 'ARGO EQ. NDBC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. NDBC',
                                    ],
                                    28 => [
                                        'id' => 101,
                                        'text' => 'ARGO EQ. NIPR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. NIPR',
                                    ],
                                    29 => [
                                        'id' => 102,
                                        'text' => 'ARGO EQ. NRIFS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. NRIFS',
                                    ],
                                    30 => [
                                        'id' => 103,
                                        'text' => 'ARGO EQ. OIST',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. OIST',
                                    ],
                                    31 => [
                                        'id' => 104,
                                        'text' => 'ARGO EQ. ORI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. ORI',
                                    ],
                                    32 => [
                                        'id' => 105,
                                        'text' => 'ARGO EQ. PMEL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. PMEL',
                                    ],
                                    33 => [
                                        'id' => 106,
                                        'text' => 'ARGO EQ. POMME',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. POMME',
                                    ],
                                    34 => [
                                        'id' => 107,
                                        'text' => 'ARGO EQ. SAGE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. SAGE',
                                    ],
                                    35 => [
                                        'id' => 108,
                                        'text' => 'ARGO EQ. TNFRI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. TNFRI',
                                    ],
                                    36 => [
                                        'id' => 109,
                                        'text' => 'ARGO EQ. TSK',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. TSK',
                                    ],
                                    37 => [
                                        'id' => 110,
                                        'text' => 'ARGO EQ. TU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. TU',
                                    ],
                                    38 => [
                                        'id' => 111,
                                        'text' => 'ARGO EQ. UH',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. UH',
                                    ],
                                    39 => [
                                        'id' => 112,
                                        'text' => 'ARGO EQ. UHH',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. UHH',
                                    ],
                                    40 => [
                                        'id' => 113,
                                        'text' => 'ARGO EQ. UM-OSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. UM-OSU',
                                    ],
                                    41 => [
                                        'id' => 114,
                                        'text' => 'ARGO EQ. VOCALS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. VOCALS',
                                    ],
                                    42 => [
                                        'id' => 115,
                                        'text' => 'ARGO EQ. WHOI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO EQ. WHOI',
                                    ],
                                    43 => [
                                        'id' => 116,
                                        'text' => 'ARGO FINLAND',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO FINLAND',
                                    ],
                                    44 => [
                                        'id' => 117,
                                        'text' => 'ARGO GABON',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO GABON',
                                    ],
                                    45 => [
                                        'id' => 118,
                                        'text' => 'ARGO GERMANY',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO GERMANY',
                                    ],
                                    46 => [
                                        'id' => 119,
                                        'text' => 'ARGO GREECE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO GREECE',
                                    ],
                                    47 => [
                                        'id' => 120,
                                        'text' => 'ARGO IFM-GEOMAR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO IFM-GEOMAR',
                                    ],
                                    48 => [
                                        'id' => 121,
                                        'text' => 'ARGO INDIA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO INDIA',
                                    ],
                                    49 => [
                                        'id' => 122,
                                        'text' => 'ARGO IRELAND',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO IRELAND',
                                    ],
                                    50 => [
                                        'id' => 123,
                                        'text' => 'ARGO ITALY',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO ITALY',
                                    ],
                                    51 => [
                                        'id' => 124,
                                        'text' => 'ARGO JAMSTEC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO JAMSTEC',
                                    ],
                                    52 => [
                                        'id' => 125,
                                        'text' => 'ARGO JMA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO JMA',
                                    ],
                                    53 => [
                                        'id' => 126,
                                        'text' => 'ARGO KENYA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO KENYA',
                                    ],
                                    54 => [
                                        'id' => 127,
                                        'text' => 'ARGO KIOST',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO KIOST',
                                    ],
                                    55 => [
                                        'id' => 128,
                                        'text' => 'ARGO LEBANON',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO LEBANON',
                                    ],
                                    56 => [
                                        'id' => 129,
                                        'text' => 'ARGO MAURITIUS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO MAURITIUS',
                                    ],
                                    57 => [
                                        'id' => 130,
                                        'text' => 'ARGO MEX-CO-US',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO MEX-CO-US',
                                    ],
                                    58 => [
                                        'id' => 131,
                                        'text' => 'ARGO MEXICO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO MEXICO',
                                    ],
                                    59 => [
                                        'id' => 132,
                                        'text' => 'ARGO NETHERLANDS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO NETHERLANDS',
                                    ],
                                    60 => [
                                        'id' => 133,
                                        'text' => 'ARGO NEW ZEALAND',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO NEW ZEALAND',
                                    ],
                                    61 => [
                                        'id' => 134,
                                        'text' => 'ARGO NIMR/KMA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO NIMR/KMA',
                                    ],
                                    62 => [
                                        'id' => 135,
                                        'text' => 'ARGO NORWAY',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO NORWAY',
                                    ],
                                    63 => [
                                        'id' => 136,
                                        'text' => 'ARGO PMEL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO PMEL',
                                    ],
                                    64 => [
                                        'id' => 137,
                                        'text' => 'ARGO POLAND',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO POLAND',
                                    ],
                                    65 => [
                                        'id' => 138,
                                        'text' => 'ARGO RUSSIA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO RUSSIA',
                                    ],
                                    66 => [
                                        'id' => 139,
                                        'text' => 'ARGO SAUDI ARABIA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO SAUDI ARABIA',
                                    ],
                                    67 => [
                                        'id' => 140,
                                        'text' => 'ARGO SIO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO SIO',
                                    ],
                                    68 => [
                                        'id' => 141,
                                        'text' => 'ARGO SIO EQ (ASIRI)',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO SIO EQ (ASIRI)',
                                    ],
                                    69 => [
                                        'id' => 142,
                                        'text' => 'ARGO SIO EQ. (OKMC)',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO SIO EQ. (OKMC)',
                                    ],
                                    70 => [
                                        'id' => 143,
                                        'text' => 'ARGO SOUTH AFRICA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO SOUTH AFRICA',
                                    ],
                                    71 => [
                                        'id' => 144,
                                        'text' => 'ARGO SPAIN',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO SPAIN',
                                    ],
                                    72 => [
                                        'id' => 145,
                                        'text' => 'ARGO SRI LANKA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO SRI LANKA',
                                    ],
                                    73 => [
                                        'id' => 146,
                                        'text' => 'ARGO TWR ENGINEERING',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO TWR ENGINEERING',
                                    ],
                                    74 => [
                                        'id' => 147,
                                        'text' => 'ARGO UK',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UK',
                                    ],
                                    75 => [
                                        'id' => 148,
                                        'text' => 'ARGO UK BIO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UK BIO',
                                    ],
                                    76 => [
                                        'id' => 149,
                                        'text' => 'ARGO UK EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UK EQ.',
                                    ],
                                    77 => [
                                        'id' => 150,
                                        'text' => 'ARGO UW',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UW',
                                    ],
                                    78 => [
                                        'id' => 151,
                                        'text' => 'ARGO UW EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UW EQ.',
                                    ],
                                    79 => [
                                        'id' => 152,
                                        'text' => 'ARGO UW-APL EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UW-APL EQ.',
                                    ],
                                    80 => [
                                        'id' => 153,
                                        'text' => 'ARGO UW-MBARI EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UW-MBARI EQ.',
                                    ],
                                    81 => [
                                        'id' => 154,
                                        'text' => 'ARGO UW-SOCCOM EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UW-SOCCOM EQ.',
                                    ],
                                    82 => [
                                        'id' => 155,
                                        'text' => 'ARGO UW-SPURS  EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UW-SPURS  EQ.',
                                    ],
                                    83 => [
                                        'id' => 156,
                                        'text' => 'ARGO UW-UA EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO UW-UA EQ.',
                                    ],
                                    84 => [
                                        'id' => 157,
                                        'text' => 'ARGO WHOI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO WHOI',
                                    ],
                                    85 => [
                                        'id' => 158,
                                        'text' => 'ARGO WHOI EQ. IR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO WHOI EQ. IR',
                                    ],
                                    86 => [
                                        'id' => 159,
                                        'text' => 'ARGO WHOI-MRV EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO WHOI-MRV EQ.',
                                    ],
                                    87 => [
                                        'id' => 169,
                                        'text' => 'BULARGO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    88 => [
                                        'id' => 175,
                                        'text' => 'CORIOLIS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'CORIOLIS',
                                    ],
                                    89 => [
                                        'id' => 176,
                                        'text' => 'CORIOLIS-BIOARGO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    90 => [
                                        'id' => 177,
                                        'text' => 'CORIOLIS-CANOA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    91 => [
                                        'id' => 178,
                                        'text' => 'CORIOLIS-CONGAS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    92 => [
                                        'id' => 179,
                                        'text' => 'CORIOLIS-DRAKE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO South West Atlantic',
                                    ],
                                    93 => [
                                        'id' => 180,
                                        'text' => 'CORIOLIS-EGEE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    94 => [
                                        'id' => 181,
                                        'text' => 'CORIOLIS-EGYPT',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    95 => [
                                        'id' => 182,
                                        'text' => 'CORIOLIS-FLOPS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'CORIOLIS project for FLOtteurs du Pacifique Sud-es',
                                    ],
                                    96 => [
                                        'id' => 183,
                                        'text' => 'CORIOLIS-FLOSTRAL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    97 => [
                                        'id' => 184,
                                        'text' => 'CORIOLIS-FNOB-JCOMMOPS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'CORIOLIS project under JCOMMOPS initiative, within a larger cooperation between the Fundacio Navegacio Oceanica Barcelona (FNOB)',
                                    ],
                                    98 => [
                                        'id' => 185,
                                        'text' => 'CORIOLIS-FRONTALIS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    99 => [
                                        'id' => 186,
                                        'text' => 'CORIOLIS-GOOD HOPE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    100 => [
                                        'id' => 187,
                                        'text' => 'CORIOLIS-OVIDE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    101 => [
                                        'id' => 188,
                                        'text' => 'CORIOLIS-PIRATA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    102 => [
                                        'id' => 189,
                                        'text' => 'CORIOLIS-PREVIMER',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    103 => [
                                        'id' => 190,
                                        'text' => 'CORIOLIS-PROSAT',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    104 => [
                                        'id' => 191,
                                        'text' => 'CORIOLIS-REMOCEAN',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    105 => [
                                        'id' => 192,
                                        'text' => 'CORIOLIS-SPICE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    106 => [
                                        'id' => 193,
                                        'text' => 'CORIOLIS-TRACK',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    107 => [
                                        'id' => 196,
                                        'text' => 'DEKOSIM',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'DEKOSIM is an interdisciplinary research project funded by the Turkish Ministry of Development',
                                    ],
                                    108 => [
                                        'id' => 198,
                                        'text' => 'E-AIMS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Euro-Argo Improvements for the GMES Marine Service',
                                    ],
                                    109 => [
                                        'id' => 207,
                                        'text' => 'EUROARGO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'European contribution to Argo program',
                                    ],
                                    110 => [
                                        'id' => 213,
                                        'text' => 'GYROSCOPE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'GyroScope project is aimed to develop a European component of a global in situ observing system of ocean variability in the North Atlantic, as a contribution to the Argo project.',
                                    ],
                                    111 => [
                                        'id' => 228,
                                        'text' => 'ITP-DAMOCLES',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    112 => [
                                        'id' => 229,
                                        'text' => 'ITP-WHOI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    113 => [
                                        'id' => 234,
                                        'text' => 'MEDARGO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    114 => [
                                        'id' => 235,
                                        'text' => 'MERIDIAN GOODHOPE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    115 => [
                                        'id' => 236,
                                        'text' => 'MERSEA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    116 => [
                                        'id' => 240,
                                        'text' => 'NAOS-FRANCE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Novel Argo Ocean Observing System (NOAS) France project',
                                    ],
                                    117 => [
                                        'id' => 318,
                                        'text' => 'ARGO BRAZIL NAVY',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ARGO BRAZIL NAVY',
                                    ],
                                    118 => [
                                        'id' => 320,
                                        'text' => 'CORIOLIS-REMOCEAN EQ.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    119 => [
                                        'id' => 440,
                                        'text' => 'Argo CANADA eq.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Canadian Argo equivalent program',
                                    ],
                                    120 => [
                                        'id' => 441,
                                        'text' => 'Argo eq. HU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Hokkaido University contribution to Argo',
                                    ],
                                    121 => [
                                        'id' => 442,
                                        'text' => 'Argo GERMANY 2025',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'German Argo 2025',
                                    ],
                                    122 => [
                                        'id' => 443,
                                        'text' => 'Argo GO-BGC, SIO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'SCRIPPS institute Argo BGC program',
                                    ],
                                    123 => [
                                        'id' => 444,
                                        'text' => 'Argo GO-BGC, UW',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Argo BGC program of UW',
                                    ],
                                    124 => [
                                        'id' => 445,
                                        'text' => 'Argo GO-BGC, WHOI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Woods Hole Oceanographic Institution Argo BGC program',
                                    ],
                                    125 => [
                                        'id' => 446,
                                        'text' => 'Argo GOM-BOEM eq.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Gulf of Mexico US Argo research program',
                                    ],
                                    126 => [
                                        'id' => 447,
                                        'text' => 'Argo INDONESIA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Indonesian Argo program',
                                    ],
                                    127 => [
                                        'id' => 448,
                                        'text' => 'Argo SIO eq. (SBE61NOPP)',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'NOPP Deep Argo pilot',
                                    ],
                                    128 => [
                                        'id' => 449,
                                        'text' => 'BioArgo UMaine',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'BGC Argo contribution from University of Maine',
                                    ],
                                    129 => [
                                        'id' => 450,
                                        'text' => 'EuroSea Argo',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Argo part of the EuroSea project',
                                    ],
                                    130 => [
                                        'id' => 451,
                                        'text' => 'NAOS-Canada',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Canadian contribution to NAOS program',
                                    ],
                                    131 => [
                                        'id' => 452,
                                        'text' => 'SOCLIM',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Southern Ocean Climate: Field studies with innovative tools',
                                    ],
                                    132 => [
                                        'id' => 433,
                                        'text' => 'MOCCA-EU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Monitoring the Oceans and Climate Change with Argo – EU',
                                    ],
                                    133 => [
                                        'id' => 576,
                                        'text' => 'AOML Hurricane ALAMO Floats',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Hurricane float programme',
                                    ],
                                    134 => [
                                        'id' => 415,
                                        'text' => 'Argo FPAII-GMMC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Argo FPAII-GMMC,Argo FPAII-GMMC,Fondation Prince Albert II de Monaco - Groupe Mission Mercator Coriolis Argo programme',
                                    ],
                                    135 => [
                                        'id' => 416,
                                        'text' => 'Argo Morocco',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Morocco Argo programme',
                                    ],
                                    136 => [
                                        'id' => 417,
                                        'text' => 'Argo NIMS/KMA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'National Institute of Meteorological Science/Korean Meteorological Administration Argo programme',
                                    ],
                                    137 => [
                                        'id' => 418,
                                        'text' => 'Argo PERU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Argo project - Peru',
                                    ],
                                    138 => [
                                        'id' => 419,
                                        'text' => 'Argo UW-MBARI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'University of Washington – Monterey Bay Aquarium Research Institute Argo programme',
                                    ],
                                    139 => [
                                        'id' => 420,
                                        'text' => 'Argo UW-SOCCOM',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'University of Washington - Southern Ocean Carbon and Climate Observations and Modelling Argo programme',
                                    ],
                                    140 => [
                                        'id' => 421,
                                        'text' => 'Argo UW-TPOS eq.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'University of Washington – Tropical Pacific Observing System Argo equivalent programme',
                                    ],
                                    141 => [
                                        'id' => 422,
                                        'text' => 'Argo WHOI-SODA eq.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Woods Hole Oceanographic Institution - Stratified Ocean Dynamics of the Arctic Argo equivalent programme',
                                    ],
                                    142 => [
                                        'id' => 423,
                                        'text' => 'Argo WHOI-Loop Current eq.',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Woods Hole Oceanographic Institution - Loop Current, Gulf of Mexico Argo equivalent programme',
                                    ],
                                    143 => [
                                        'id' => 424,
                                        'text' => 'AtlantOS_H2020',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Atlantic Ocean Observing System Horizon 2020 Argo project',
                                    ],
                                    144 => [
                                        'id' => 425,
                                        'text' => 'Euro-Argo RISE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Euro-Argo Research Infrastructure Sustainability and Enhancement project',
                                    ],
                                    145 => [
                                        'id' => 427,
                                        'text' => 'MOCCA-GER',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Monitoring the Oceans and Climate Change with Argo – Germany',
                                    ],
                                    146 => [
                                        'id' => 428,
                                        'text' => 'MOCCA-IT',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Monitoring the Oceans and Climate Change with Argo – Italy',
                                    ],
                                    147 => [
                                        'id' => 429,
                                        'text' => 'MOCCA-NETH',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Monitoring the Oceans and Climate Change with Argo – Netherlands',
                                    ],
                                    148 => [
                                        'id' => 430,
                                        'text' => 'MOCCA-POL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Monitoring the Oceans and Climate Change with Argo – Poland',
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'IOC/WMO Argo program of drifting sub-surface floats',
                            ],
                            1 => [
                                'id' => 329,
                                'text' => 'OceanSITES',
                                'children' => [
                                    0 => [
                                        'id' => 331,
                                        'text' => 'OS-AWI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'AWI OceanSITES program',
                                    ],
                                    1 => [
                                        'id' => 332,
                                        'text' => 'OS-BAS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    2 => [
                                        'id' => 333,
                                        'text' => 'OS-BCCR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    3 => [
                                        'id' => 334,
                                        'text' => 'OS-BIOS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    4 => [
                                        'id' => 335,
                                        'text' => 'OS-CENTRE D\'OCEANOLOGIE DE MARSEILLE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    5 => [
                                        'id' => 336,
                                        'text' => 'OS-CNR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    6 => [
                                        'id' => 337,
                                        'text' => 'OS-CNRS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    7 => [
                                        'id' => 338,
                                        'text' => 'OS-CSIRO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    8 => [
                                        'id' => 339,
                                        'text' => 'OS-DFO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    9 => [
                                        'id' => 340,
                                        'text' => 'OS-DML',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    10 => [
                                        'id' => 341,
                                        'text' => 'OS-EU-THOR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    11 => [
                                        'id' => 342,
                                        'text' => 'OS-GEOMAR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    12 => [
                                        'id' => 343,
                                        'text' => 'OS-HAMBURG UNIVERSITY',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    13 => [
                                        'id' => 344,
                                        'text' => 'OS-HAV',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    14 => [
                                        'id' => 345,
                                        'text' => 'OS-HELLENIC CENTRE FOR MARINE RESEARCH',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    15 => [
                                        'id' => 346,
                                        'text' => 'OS-ICCM - ACIISI - GOBIERNO DE CANARIAS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    16 => [
                                        'id' => 347,
                                        'text' => 'OS-IFREMER',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    17 => [
                                        'id' => 348,
                                        'text' => 'OS-IMARPE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    18 => [
                                        'id' => 349,
                                        'text' => 'OS-INSTITUTE OF MARINE RESEARCH',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    19 => [
                                        'id' => 350,
                                        'text' => 'OS-IO-NTU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    20 => [
                                        'id' => 351,
                                        'text' => 'OS-IO-WARNEMUENDE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    21 => [
                                        'id' => 352,
                                        'text' => 'OS-IRD',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    22 => [
                                        'id' => 353,
                                        'text' => 'OS-JAMSTEC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    23 => [
                                        'id' => 354,
                                        'text' => 'OS-KIOST',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    24 => [
                                        'id' => 355,
                                        'text' => 'OS-LDEO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    25 => [
                                        'id' => 356,
                                        'text' => 'OS-MARUM',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    26 => [
                                        'id' => 357,
                                        'text' => 'OS-MBARI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    27 => [
                                        'id' => 358,
                                        'text' => 'OS-NIO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    28 => [
                                        'id' => 359,
                                        'text' => 'OS-NIOT',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    29 => [
                                        'id' => 360,
                                        'text' => 'OS-NIWA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    30 => [
                                        'id' => 361,
                                        'text' => 'OS-NOAA/AOML',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    31 => [
                                        'id' => 362,
                                        'text' => 'OS-NOAA/PMEL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    32 => [
                                        'id' => 363,
                                        'text' => 'OS-NOC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    33 => [
                                        'id' => 364,
                                        'text' => 'OS-OGS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    34 => [
                                        'id' => 365,
                                        'text' => 'OS-ROYAL NETHERLANDS INSTITUTE FOR SEA RESEARCH (NIOZ)',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    35 => [
                                        'id' => 366,
                                        'text' => 'OS-SIO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    36 => [
                                        'id' => 367,
                                        'text' => 'OS-SNU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    37 => [
                                        'id' => 368,
                                        'text' => 'OS-SOA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    38 => [
                                        'id' => 369,
                                        'text' => 'OS-UN_HAWAII_MANOA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    39 => [
                                        'id' => 370,
                                        'text' => 'OS-UN_MIAMI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    40 => [
                                        'id' => 371,
                                        'text' => 'OS-USP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    41 => [
                                        'id' => 372,
                                        'text' => 'OS-UW',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    42 => [
                                        'id' => 373,
                                        'text' => 'OS-WHOI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    43 => [
                                        'id' => 374,
                                        'text' => 'OS-WHOI/SIO/OSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    44 => [
                                        'id' => 540,
                                        'text' => 'OS-FSC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Program monitoring the Atlantic Inflow of the Shetland Branch. Faroe-Shetland Channel',
                                    ],
                                    45 => [
                                        'id' => 541,
                                        'text' => 'OS-KNMI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moorings operated by ROYAL NETHERLANDS METEOROLOGICAL INSTITUTE (KNMI), the Netherlands',
                                    ],
                                    46 => [
                                        'id' => 542,
                                        'text' => 'OS-MSS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Shetland-branch monitoring in the Faroe-Shetland Channel, contributing to the Greenland-Scotland Ridge Transport Mooring Array within AtlantOS and the THOR, NACLIM and Blue-Action projects.',
                                    ],
                                    47 => [
                                        'id' => 559,
                                        'text' => 'OS-ICELAND',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'OceanSITES operated by Iceland',
                                    ],
                                    48 => [
                                        'id' => 560,
                                        'text' => 'OS-IEO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'OceanSITES operated by IEO, Spain',
                                    ],
                                    49 => [
                                        'id' => 561,
                                        'text' => 'OS-JMA/JAMSTEC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moorings Operated by JMA-JAMSTEC',
                                    ],
                                    50 => [
                                        'id' => 562,
                                        'text' => 'OS-KORS Pilot',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Pilot coastal moorings by KOIST, ROK',
                                    ],
                                    51 => [
                                        'id' => 563,
                                        'text' => 'OS-MBL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moorings operated by Marine Biological Lab, USA',
                                    ],
                                    52 => [
                                        'id' => 564,
                                        'text' => 'OS-MNR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'OceanSITES operated by Ministry of Natural Resources, China',
                                    ],
                                    53 => [
                                        'id' => 565,
                                        'text' => 'OS-NOAA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moorings operated generically by NOAA',
                                    ],
                                    54 => [
                                        'id' => 566,
                                        'text' => 'OS-NOAA/NDBC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moorings operated by NDBC',
                                    ],
                                    55 => [
                                        'id' => 567,
                                        'text' => 'OS-OCEANOR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moorings operated by OCEANOR, Greece',
                                    ],
                                    56 => [
                                        'id' => 568,
                                        'text' => 'OS-SAM',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Southwest Atlantic MOC',
                                    ],
                                    57 => [
                                        'id' => 569,
                                        'text' => 'OS-SAMS_DML',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moorings operated by SAMS, UK',
                                    ],
                                    58 => [
                                        'id' => 570,
                                        'text' => 'OS-UTokyo',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Cabled sites operated by Tokyo University',
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                            ],
                            2 => [
                                'id' => 68,
                                'text' => 'DBCP',
                                'children' => [
                                    0 => [
                                        'id' => 330,
                                        'text' => 'AOML-MF DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    1 => [
                                        'id' => 70,
                                        'text' => 'AOML',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    2 => [
                                        'id' => 71,
                                        'text' => 'AOML-E-SURFMAR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    3 => [
                                        'id' => 72,
                                        'text' => 'APL-UW',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    4 => [
                                        'id' => 161,
                                        'text' => 'AWI-DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Alfred Wagner Institute Drifter Buoy program',
                                    ],
                                    5 => [
                                        'id' => 162,
                                        'text' => 'BOM DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Bureau of Meteorology (BOM) Drifting Buoy program',
                                    ],
                                    6 => [
                                        'id' => 163,
                                        'text' => 'BOM-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Bureau of Meteorology (BOM) Tsunameter Buoy',
                                    ],
                                    7 => [
                                        'id' => 164,
                                        'text' => 'BP INC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    8 => [
                                        'id' => 165,
                                        'text' => 'BRAZIL PNBOIA-INPE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Programa Nacional de Boias (PNBOIA) is the brazilian contribution to the Global Ocean Observation System (GOOS). Instituto Nacional de Pesquisas Espacias (INPE)',
                                    ],
                                    9 => [
                                        'id' => 166,
                                        'text' => 'BSH-DWD-FIXED',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    10 => [
                                        'id' => 167,
                                        'text' => 'BSH-DWD-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    11 => [
                                        'id' => 168,
                                        'text' => 'BSH-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    12 => [
                                        'id' => 170,
                                        'text' => 'CANDHIS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'CANDHIS Wave buoys (CETMEF/Meteo France - (Centre d´Archivage National de Données de Houle In-Situ))',
                                    ],
                                    13 => [
                                        'id' => 171,
                                        'text' => 'CARICOOS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'CarICOOS is the observing arm of the Caribbean Regional Association for Integrated Coastal Ocean Observing (CaRA)',
                                    ],
                                    14 => [
                                        'id' => 172,
                                        'text' => 'CARIOCA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'CARIOCA SOUTHERN OCEAN',
                                    ],
                                    15 => [
                                        'id' => 173,
                                        'text' => 'CDIP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Coastal Data Information Program (CDIP)',
                                    ],
                                    16 => [
                                        'id' => 174,
                                        'text' => 'COLOMBIA-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Colombia Tsunameter buoy',
                                    ],
                                    17 => [
                                        'id' => 194,
                                        'text' => 'CORMP-NC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Coastal Ocean Research and Monitoring Program -NC',
                                    ],
                                    18 => [
                                        'id' => 195,
                                        'text' => 'DBCP others',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    19 => [
                                        'id' => 197,
                                        'text' => 'DFO DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Department of Fisheries and Oceans Drifter Buoys',
                                    ],
                                    20 => [
                                        'id' => 200,
                                        'text' => 'E-SURFMAR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'EUMETNET Composite Observing System (EUCOS)Surface Marine Programme',
                                    ],
                                    21 => [
                                        'id' => 201,
                                        'text' => 'E-SURFMAR-IRISH IMI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'EUMETNET Composite Observing System (EUCOS)Surface Marine Programme and IRISH MARINE INSTITUTE (EUROPEAN CONTRIBUTION)',
                                    ],
                                    22 => [
                                        'id' => 202,
                                        'text' => 'E-SURFMAR-NOAA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    23 => [
                                        'id' => 203,
                                        'text' => 'E-SURFMAR-UK MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'UKMO moored buoy programme',
                                    ],
                                    24 => [
                                        'id' => 204,
                                        'text' => 'E-SURFMAR-UK/FR MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    25 => [
                                        'id' => 205,
                                        'text' => 'EC DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Canada Drifting Buoys',
                                    ],
                                    26 => [
                                        'id' => 206,
                                        'text' => 'EC MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Canadian Moored Buoy Programme (MSC)',
                                    ],
                                    27 => [
                                        'id' => 208,
                                        'text' => 'EUROSITES PLANIER',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    28 => [
                                        'id' => 209,
                                        'text' => 'FERHRI-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Far Eastern Regional Hydrometeorological Research Institute Tsunameter Buoys',
                                    ],
                                    29 => [
                                        'id' => 210,
                                        'text' => 'GERMANY MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'KIEL GEK BUOY ',
                                    ],
                                    30 => [
                                        'id' => 211,
                                        'text' => 'GLOSCAL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'GLOSCAL is a  French Project sponsored by ESA , which aims to calibrate and validate sea surface salinity (SSS) measurements carried out by satellite (e.g. SMOS and Aquarius).',
                                    ],
                                    31 => [
                                        'id' => 212,
                                        'text' => 'GREECE MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moored buoys in the Greek Poseiden Network',
                                    ],
                                    32 => [
                                        'id' => 214,
                                        'text' => 'IABP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'International Arctic Buoy Programme (IABP)',
                                    ],
                                    33 => [
                                        'id' => 215,
                                        'text' => 'IABP CANADA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ICE FLOE DRIFT ',
                                    ],
                                    34 => [
                                        'id' => 216,
                                        'text' => 'IABP NIC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    35 => [
                                        'id' => 217,
                                        'text' => 'IABP US',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Coordination/data management of the Intl Arctic Buoy program',
                                    ],
                                    36 => [
                                        'id' => 218,
                                        'text' => 'IABP-EC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    37 => [
                                        'id' => 219,
                                        'text' => 'IABP-UW',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Intl Arctic Buoy Program (IABP) University of Washington (UW)',
                                    ],
                                    38 => [
                                        'id' => 220,
                                        'text' => 'IBPIO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'International Buoy Programme for the Indian Ocean (IBPIO)',
                                    ],
                                    39 => [
                                        'id' => 221,
                                        'text' => 'INCOIS-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Indian National Centre for Ocean Information Services Tsunameter buoys',
                                    ],
                                    40 => [
                                        'id' => 222,
                                        'text' => 'INDIA NIO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Collection of METOCEAN data in India Ocean',
                                    ],
                                    41 => [
                                        'id' => 223,
                                        'text' => 'INDIA NIO-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'NIO Tsunameter buoys',
                                    ],
                                    42 => [
                                        'id' => 224,
                                        'text' => 'INDIA-NIOT',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Indian Ocean Observing Program',
                                    ],
                                    43 => [
                                        'id' => 225,
                                        'text' => 'INOCAR-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Instituto Oceanografico de la Armada Tsunameter buoys',
                                    ],
                                    44 => [
                                        'id' => 226,
                                        'text' => 'ITALY DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Italian Drifting Buoys (EXPARGOS)',
                                    ],
                                    45 => [
                                        'id' => 227,
                                        'text' => 'ITALY-OGS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    46 => [
                                        'id' => 230,
                                        'text' => 'JMA DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'JMA Drifting Buoy',
                                    ],
                                    47 => [
                                        'id' => 231,
                                        'text' => 'JMA-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'JMA Tsunameter buoys',
                                    ],
                                    48 => [
                                        'id' => 232,
                                        'text' => 'KMA MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Korea Meteorological Department Moored Buoy programme',
                                    ],
                                    49 => [
                                        'id' => 233,
                                        'text' => 'LOCEAN',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Laboratory of Oceanography and Climate: Experiments and Digital Approaches ',
                                    ],
                                    50 => [
                                        'id' => 237,
                                        'text' => 'METEO FRANCE DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'MF Drifters Atlantic and Indian Ocean',
                                    ],
                                    51 => [
                                        'id' => 238,
                                        'text' => 'METEO FRANCE MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'MF Drifters Atlantic and Indian Ocean',
                                    ],
                                    52 => [
                                        'id' => 239,
                                        'text' => 'METEO FRANCE WB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Meteo-France waverider (operational)',
                                    ],
                                    53 => [
                                        'id' => 241,
                                        'text' => 'NCCOOS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    54 => [
                                        'id' => 242,
                                        'text' => 'NDBC-BP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    55 => [
                                        'id' => 243,
                                        'text' => 'NDBC-COE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    56 => [
                                        'id' => 244,
                                        'text' => 'NDBC-CSI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    57 => [
                                        'id' => 245,
                                        'text' => 'NDBC-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    58 => [
                                        'id' => 246,
                                        'text' => 'NDBC-MBARI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    59 => [
                                        'id' => 247,
                                        'text' => 'NDBC-NASA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    60 => [
                                        'id' => 248,
                                        'text' => 'NDBC-NOAA-NWS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    61 => [
                                        'id' => 249,
                                        'text' => 'NDBC-TABS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    62 => [
                                        'id' => 250,
                                        'text' => 'NDBC-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'NDBC Tsunameter buoys',
                                    ],
                                    63 => [
                                        'id' => 251,
                                        'text' => 'NDBC-USCG',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    64 => [
                                        'id' => 252,
                                        'text' => 'NDWC-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'National Disaster Warning Center Tsunameter buoys',
                                    ],
                                    65 => [
                                        'id' => 253,
                                        'text' => 'NEW ZEALAND DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    66 => [
                                        'id' => 254,
                                        'text' => 'NOAA-CBIBS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The National Oceanic and Atmospheric Administration´s (NOAA) Chesapeake Bay Interpretive Buoy System (CBIBS) is a network of observing platforms (buoys) that collect meteorological, oceanographic, and water-quality data and relay that information using wireless technology to a variety of users.',
                                    ],
                                    67 => [
                                        'id' => 255,
                                        'text' => 'NORWAY-IMR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Institute of Marine Research Drifting Buoy Program',
                                    ],
                                    68 => [
                                        'id' => 256,
                                        'text' => 'NWS-NDBC-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'NWS NDBC Moored buoy',
                                    ],
                                    69 => [
                                        'id' => 257,
                                        'text' => 'NWS-NDBC-WB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'NWS NDBC Wave buoy',
                                    ],
                                    70 => [
                                        'id' => 258,
                                        'text' => 'PACIOOS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Pacific Islands Ocean Observing System Stations',
                                    ],
                                    71 => [
                                        'id' => 259,
                                        'text' => 'PETROBRAS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    72 => [
                                        'id' => 260,
                                        'text' => 'SCRIPPS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    73 => [
                                        'id' => 261,
                                        'text' => 'SHELL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'SHELL Beaufort sea ice movement',
                                    ],
                                    74 => [
                                        'id' => 262,
                                        'text' => 'SHOA-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Chilean Navy Hydrographic And Oceanographic Service Tsunameter buoys',
                                    ],
                                    75 => [
                                        'id' => 263,
                                        'text' => 'SIO-DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Scripps Institution of Oceanography Drifter Buoy ',
                                    ],
                                    76 => [
                                        'id' => 264,
                                        'text' => 'SPAIN-PDE MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Puertos del EStado Spain Moored buoy',
                                    ],
                                    77 => [
                                        'id' => 265,
                                        'text' => 'STRATUS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Woodshole IO OceanSITES ',
                                    ],
                                    78 => [
                                        'id' => 266,
                                        'text' => 'TAO ATLAS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'TAO Array of ATLAS buoys in the Equatorial Ocean',
                                    ],
                                    79 => [
                                        'id' => 267,
                                        'text' => 'TAO PIRATA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Prediction and Research Moored Array in the Atlantic',
                                    ],
                                    80 => [
                                        'id' => 268,
                                        'text' => 'TAO PIRATA US',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    81 => [
                                        'id' => 269,
                                        'text' => 'TAO RAMA US-INDIA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Research Moored Array for African-Asian-Australian Monsoon Analysis and Prediction',
                                    ],
                                    82 => [
                                        'id' => 270,
                                        'text' => 'TAO TRITON',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Triton buoy network',
                                    ],
                                    83 => [
                                        'id' => 271,
                                        'text' => 'UCSD-SCRIPPS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'SIO/CICESE Sea of Cortez Drifters',
                                    ],
                                    84 => [
                                        'id' => 272,
                                        'text' => 'UK-JERSEY MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    85 => [
                                        'id' => 273,
                                        'text' => 'UK-MO DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'UK MetOffice Iridium Drifters ',
                                    ],
                                    86 => [
                                        'id' => 274,
                                        'text' => 'UK-MO FIXED',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'UK Metoffice Fixed station',
                                    ],
                                    87 => [
                                        'id' => 275,
                                        'text' => 'UK-MO MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'United Kingdom Met Office Moored Buoys',
                                    ],
                                    88 => [
                                        'id' => 276,
                                        'text' => 'US-CG DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'USCG Drift Buoys',
                                    ],
                                    89 => [
                                        'id' => 321,
                                        'text' => 'EC-IABP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'International Arctic Buoy Program',
                                    ],
                                    90 => [
                                        'id' => 322,
                                        'text' => 'HK-OBS-DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Hong Kong Observatory Drifter Buoy',
                                    ],
                                    91 => [
                                        'id' => 323,
                                        'text' => 'MARLIN-DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    92 => [
                                        'id' => 324,
                                        'text' => 'NIC-IABP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    93 => [
                                        'id' => 325,
                                        'text' => 'PMEL MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'PMEL Moored Buoys',
                                    ],
                                    94 => [
                                        'id' => 327,
                                        'text' => 'UK-MO LV',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'UK Metoffice Light Vessel',
                                    ],
                                    95 => [
                                        'id' => 551,
                                        'text' => 'AARI',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Buoys managed by Arctic and Antarctic Research Institute, Russian Federation',
                                    ],
                                    96 => [
                                        'id' => 552,
                                        'text' => 'BOM MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Bureau of Meteorology (BOM) Moored Buoy',
                                    ],
                                    97 => [
                                        'id' => 553,
                                        'text' => 'IL-DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Drifting buoy by Israel',
                                    ],
                                    98 => [
                                        'id' => 554,
                                        'text' => 'JAMSTEC-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Japan Agency for Marine-Earth Science and Technology Moored Buoy',
                                    ],
                                    99 => [
                                        'id' => 555,
                                        'text' => 'SBU-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Owned and maintained by Stony Brook University Buoy',
                                    ],
                                    100 => [
                                        'id' => 453,
                                        'text' => 'COMPS-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Owned and maintained by COMPS (University of South Florida) Offshore Buoy',
                                    ],
                                    101 => [
                                        'id' => 454,
                                        'text' => 'CSI-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Owned and maintained by UNC Coastal Studies Institute, Data provided by Scripps Institution of Oceanography',
                                    ],
                                    102 => [
                                        'id' => 455,
                                        'text' => 'DFO USVs',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Unmanned/Autonomous Surface Vehicles by DFO, Canada',
                                    ],
                                    103 => [
                                        'id' => 456,
                                        'text' => 'IL-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moored buoys by Israel',
                                    ],
                                    104 => [
                                        'id' => 457,
                                        'text' => 'NERACOOS-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Owned and maintained by Woods Hole Group/NERACOOS, Data provided by Scripps Institution of Oceanography',
                                    ],
                                    105 => [
                                        'id' => 458,
                                        'text' => 'NZ-TSU',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'GNS Science is a New Zealand Crown Research Institute',
                                    ],
                                    106 => [
                                        'id' => 459,
                                        'text' => 'OOI-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Station owned and maintained by Ocean Observatories Initiative, Buoy',
                                    ],
                                    107 => [
                                        'id' => 460,
                                        'text' => 'Peru-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Moored Buoys deployed by SENAMHI-Peru',
                                    ],
                                    108 => [
                                        'id' => 461,
                                        'text' => 'SAS-DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Voluntary buoys deployed by Sailing for Science',
                                    ],
                                    109 => [
                                        'id' => 462,
                                        'text' => 'TAMU-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Developed and maintained by Texas A&M University, Funding provided by the Texas General Land Office\'s Oil Spill Prevention & Response Program',
                                    ],
                                    110 => [
                                        'id' => 463,
                                        'text' => 'UNH-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Owned and maintained by the University of New Hampshire, Moored Buoy',
                                    ],
                                    111 => [
                                        'id' => 464,
                                        'text' => 'USACE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Owned and maintained by U.S. Army Corps of Engineers, data provided by Scripps Institution of Oceanography, WaveRider Buoy',
                                    ],
                                    112 => [
                                        'id' => 431,
                                        'text' => 'Navoceano DBCP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Naval Oceanographic Office DBCP programme',
                                    ],
                                    113 => [
                                        'id' => 432,
                                        'text' => 'SAWS DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'South African Weather Service Drifting Buoys programme',
                                    ],
                                    114 => [
                                        'id' => 403,
                                        'text' => 'GDP-ESURFMAR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Global Drifter Program drifters with E-SURFMAR barometer upgrades',
                                    ],
                                    115 => [
                                        'id' => 404,
                                        'text' => 'GDP-MF',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Global Drifter Program drifters with Meteo-France barometer upgrades',
                                    ],
                                    116 => [
                                        'id' => 405,
                                        'text' => 'COPERNICUS-HRSST-FRM',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    117 => [
                                        'id' => 406,
                                        'text' => 'IPAB-US',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'International Programme for Antarctic Buoys - US',
                                    ],
                                    118 => [
                                        'id' => 407,
                                        'text' => 'SAILDRONE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    119 => [
                                        'id' => 408,
                                        'text' => 'JAMSTEC-DB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Japan Agency for Marine-Earth Science and Technology Drifting Buoy',
                                    ],
                                    120 => [
                                        'id' => 409,
                                        'text' => 'PORTUGAL-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Portugal - Instituto Hidrografico (IH)',
                                    ],
                                    121 => [
                                        'id' => 410,
                                        'text' => 'SPAIN-IEO-MB',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'state' => [
                                    'disabled' => true,
                                ],
                            ],
                            3 => [
                                'id' => 69,
                                'text' => 'SOT',
                                'children' => [
                                    0 => [
                                        'id' => 14,
                                        'text' => 'ASAP',
                                        'children' => [
                                            0 => [
                                                'id' => 160,
                                                'text' => 'ASAP-AWI',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            1 => [
                                                'id' => 199,
                                                'text' => 'E-ASAP',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'European - Automated Shipboard Aerological Program',
                                            ],
                                            2 => [
                                                'id' => 572,
                                                'text' => 'ASAP-US',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'US ASAP program led by NOAA',
                                            ],
                                            3 => [
                                                'id' => 543,
                                                'text' => 'ASAP-JP',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Japanese ASAP program',
                                            ],
                                            4 => [
                                                'id' => 544,
                                                'text' => 'ASAP-MPI',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'ASAP on MPI operated RVs like German RV Sonne',
                                            ],
                                            5 => [
                                                'id' => 545,
                                                'text' => 'SOOP-FVP-BDC',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'SOOP-FVP-Beering Data Collective. Collaborative data collection as a service, using S/T probes on fishing equipment',
                                            ],
                                            6 => [
                                                'id' => 546,
                                                'text' => 'SOOP-FVP-Catching Data',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Collection of T/S data from fishing equipment, developed by the Fishing Vessel Industry in Netherland',
                                            ],
                                            7 => [
                                                'id' => 547,
                                                'text' => 'SOOP-FVP-RECOPESCA',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'A new example of participative approach to collect in-situ environmental and fisheries data using fisheries vessels of opportunity',
                                            ],
                                            8 => [
                                                'id' => 548,
                                                'text' => 'SOOP-FVP-Vistools',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'ILVO fishing Vessel Observation Activities',
                                            ],
                                            9 => [
                                                'id' => 549,
                                                'text' => 'SOOP-IFREMER-TSG',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'T/S underway data collection program from Ifremer operated TSG and similar instruments',
                                            ],
                                            10 => [
                                                'id' => 550,
                                                'text' => 'SOOP-IRD-XBT',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'XBT program from IRD institute',
                                            ],
                                            11 => [
                                                'id' => 571,
                                                'text' => 'ASAP-KR',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Korean ASAP program',
                                            ],
                                            12 => [
                                                'id' => 573,
                                                'text' => 'SOOP-IRD-TSG',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'T/S underway data collection program from IRD operated TSG and similar instruments',
                                            ],
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'GOS Automated Shipboard Upper-Air Sounding Program',
                                    ],
                                    1 => [
                                        'id' => 304,
                                        'text' => 'GO-SHIP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Global Ocean Ship-Based Hydrographic Investigations Programme',
                                    ],
                                    2 => [
                                        'id' => 19,
                                        'text' => 'VOS',
                                        'children' => [
                                            0 => [
                                                'id' => 277,
                                                'text' => 'VOS-3P',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            1 => [
                                                'id' => 278,
                                                'text' => 'VOS-AU',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            2 => [
                                                'id' => 279,
                                                'text' => 'VOS-CA',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            3 => [
                                                'id' => 280,
                                                'text' => 'VOS-CL',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            4 => [
                                                'id' => 281,
                                                'text' => 'VOS-DE',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            5 => [
                                                'id' => 282,
                                                'text' => 'VOS-ES',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            6 => [
                                                'id' => 283,
                                                'text' => 'VOS-EU',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            7 => [
                                                'id' => 284,
                                                'text' => 'VOS-FR',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            8 => [
                                                'id' => 285,
                                                'text' => 'VOS-GB',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            9 => [
                                                'id' => 286,
                                                'text' => 'VOS-GR',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            10 => [
                                                'id' => 287,
                                                'text' => 'VOS-HK',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            11 => [
                                                'id' => 288,
                                                'text' => 'VOS-IE',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            12 => [
                                                'id' => 289,
                                                'text' => 'VOS-IL',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            13 => [
                                                'id' => 290,
                                                'text' => 'VOS-IN',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            14 => [
                                                'id' => 291,
                                                'text' => 'VOS-IS',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            15 => [
                                                'id' => 292,
                                                'text' => 'VOS-JP',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            16 => [
                                                'id' => 293,
                                                'text' => 'VOS-KR',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            17 => [
                                                'id' => 294,
                                                'text' => 'VOS-MY',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            18 => [
                                                'id' => 295,
                                                'text' => 'VOS-NL',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            19 => [
                                                'id' => 296,
                                                'text' => 'VOS-NO',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            20 => [
                                                'id' => 297,
                                                'text' => 'VOS-NZ',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            21 => [
                                                'id' => 298,
                                                'text' => 'VOS-RU',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            22 => [
                                                'id' => 299,
                                                'text' => 'VOS-SE',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            23 => [
                                                'id' => 300,
                                                'text' => 'VOS-SHIP-MASK',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Program created for platforms transmitting under ""SHIP"" GTS identifier',
                                            ],
                                            24 => [
                                                'id' => 301,
                                                'text' => 'VOS-US',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            25 => [
                                                'id' => 302,
                                                'text' => 'VOS-ZA',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                            26 => [
                                                'id' => 574,
                                                'text' => 'VOS-DK',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Danish VOS program',
                                            ],
                                            27 => [
                                                'id' => 575,
                                                'text' => 'VOS-TH',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Thai VOS program',
                                            ],
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'GOS Voluntary Observing Ship Program',
                                    ],
                                    3 => [
                                        'id' => 305,
                                        'text' => 'SOOP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Ship Of Opportunity Programme',
                                    ],
                                    4 => [
                                        'id' => 319,
                                        'text' => 'ASAP-ZA',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    5 => [
                                        'id' => 326,
                                        'text' => 'SOOP-BOM',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    6 => [
                                        'id' => 328,
                                        'text' => 'VOS-PL',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                            ],
                            4 => [
                                'id' => 439,
                                'text' => 'Ocean gliders',
                                'children' => [
                                    0 => [
                                        'id' => 522,
                                        'text' => 'Scientific NATO glider experiment',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Sustained gliders scientific experiments from NATO',
                                    ],
                                    1 => [
                                        'id' => 523,
                                        'text' => 'Scripps Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Scripps Glider Program is part of the Southern California Coastal Ocean Observing System (SCCOOS) is one of eleven regions that contributes to the national U.S. Integrated Ocean Observing System (IOOS).',
                                    ],
                                    2 => [
                                        'id' => 524,
                                        'text' => 'SKIO Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'SKIO Glider Program is part of SECOORA\'s observatories to observe, understand, and increase awareness of our coastal ocean; promoting knowledge, economic and environmental health through strong regional partnerships.',
                                    ],
                                    3 => [
                                        'id' => 525,
                                        'text' => 'SOSCEx glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Southern Ocean Seasonal Cycle Experiment glider program.',
                                    ],
                                    4 => [
                                        'id' => 526,
                                        'text' => 'Stony Brook Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'SoMas Glider Program is part of the CARICOOS program',
                                    ],
                                    5 => [
                                        'id' => 527,
                                        'text' => 'Tallin University Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Estonian Glider program operated by Tallin University of Technology.',
                                    ],
                                    6 => [
                                        'id' => 528,
                                        'text' => 'Texas University Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Texas University Glider Program is part of GCOOS Regional Alliance. Gulf of Mexico regional component of the U.S. Integrated Ocean Observing System (IOOS).',
                                    ],
                                    7 => [
                                        'id' => 529,
                                        'text' => 'U.S. Antarctic Marine Living Resources Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'U.S. Antarctic Marine Living Resources glider program',
                                    ],
                                    8 => [
                                        'id' => 530,
                                        'text' => 'Univ las Palmas glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program of SITMA-ULPGC',
                                    ],
                                    9 => [
                                        'id' => 531,
                                        'text' => 'University of East Anglia Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by UEA. UEA operated all over the world in area of interest for their science.',
                                    ],
                                    10 => [
                                        'id' => 532,
                                        'text' => 'University of Massachussetts Dartmouth Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Program created for the deployment operated by the University of Massachusetts Dartmouth not registered under any other observation program.',
                                    ],
                                    11 => [
                                        'id' => 533,
                                        'text' => 'University of South Florida Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'USF Glider Program is part of SECOORA monitoring program',
                                    ],
                                    12 => [
                                        'id' => 534,
                                        'text' => 'US NAVY glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by NAVOCANO (Oceanographic component of the US navy).',
                                    ],
                                    13 => [
                                        'id' => 535,
                                        'text' => 'USM Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'USM Glider Program is part of the Gulf of Mexico Coastal Ocean Observing System (GCOOS) is the Gulf of Mexico regional component of the U.S. Integrated Ocean Observing System (IOOS).',
                                    ],
                                    14 => [
                                        'id' => 536,
                                        'text' => 'Virginia Institute of Marine Science Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider deployment operated by VIMS with observation program.',
                                    ],
                                    15 => [
                                        'id' => 537,
                                        'text' => 'VOTO: Ocean Knowledge glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Ocean Knowledge at Voice of the Ocean glider program',
                                    ],
                                    16 => [
                                        'id' => 538,
                                        'text' => 'Whale Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Whale Glider program in the Chukchi Sea.',
                                    ],
                                    17 => [
                                        'id' => 539,
                                        'text' => 'Woods Hole Spray glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Woods Hole Spray glider surveys of the Gulf Stream and other regions.',
                                    ],
                                    18 => [
                                        'id' => 556,
                                        'text' => 'Adriatic Sea Observatory',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Repeated section in the Adriatic water transformation region',
                                    ],
                                    19 => [
                                        'id' => 557,
                                        'text' => 'NorGliders - OVENS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'OVENS glider program operated by UiB',
                                    ],
                                    20 => [
                                        'id' => 558,
                                        'text' => 'US EPA Great Lakes National Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'US EPA Great Lakes National Glider Program.',
                                    ],
                                    21 => [
                                        'id' => 465,
                                        'text' => 'Alseamar scientific glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Open Glider program of the French Manufacturer Alseamar',
                                    ],
                                    22 => [
                                        'id' => 466,
                                        'text' => 'Alter_Eco glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'An Alternative Framework to Assess Marine Ecosystem Functioning in Shelf Seas',
                                    ],
                                    23 => [
                                        'id' => 467,
                                        'text' => 'AOML Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'AOML Glider program is part of the CARICOOS Network',
                                    ],
                                    24 => [
                                        'id' => 468,
                                        'text' => 'AOOS Gliders',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'AOOS glider is the glider program of the Alaska Ocean Observing System part of IOOS program.',
                                    ],
                                    25 => [
                                        'id' => 469,
                                        'text' => 'Balearic Islands Observatory',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'SOCIB operational program is, covering the Eivissa channel (6 transects) and Mallorca channel (1 transect) from APR to MAY 2019, sampling physical and biogeochemical parameters (CTD, fluorescence and turbidity, and oxygen).',
                                    ],
                                    26 => [
                                        'id' => 470,
                                        'text' => 'CEOAS glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'College of Earth, Ocean, and Atmospheric Sciences glider program contribute to the CeNCOOS is the Central and Northern California Ocean Observing System.',
                                    ],
                                    27 => [
                                        'id' => 471,
                                        'text' => 'Challenger',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Silbo Challenger mission is a partnership between industry and academia.',
                                    ],
                                    28 => [
                                        'id' => 472,
                                        'text' => 'CNR Ismar Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by CNR ISMAR including repeated section between Sardinia and Balearic Island',
                                    ],
                                    29 => [
                                        'id' => 473,
                                        'text' => 'Coastal Observing System for Northern and Arctic Seas',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'German multi-platform Observatory of the Northern and Arctic Sea',
                                    ],
                                    30 => [
                                        'id' => 474,
                                        'text' => 'Cyprus Coastal Ocean Forecasting and Observing System',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Sub-regional forecasting and observing system in the Eastern Mediterranean Levantine Basin, which covers the coastal and open sea areas of Cyprus, Cilician and Lattakian basins and the Eastern Levantine Base',
                                    ],
                                    31 => [
                                        'id' => 475,
                                        'text' => 'Department of Fisheries and Oceans Canada Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Department of Fisheries and Oceans Canada Glider Program',
                                    ],
                                    32 => [
                                        'id' => 476,
                                        'text' => 'DFO/University of Victoria Glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by University of Victoria in collaboration with DFO',
                                    ],
                                    33 => [
                                        'id' => 477,
                                        'text' => 'DTINSU international',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Sustained programme of non-repeated National and International deployment of the French Gliders Facility',
                                    ],
                                    34 => [
                                        'id' => 478,
                                        'text' => 'Extended Ellett Array',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Ellett Array uses moorings, gliders and ship-based hydrography to observe the warm-water pathways of the AMOC, located in the Rockall Trough and the Hatton-Rockall Basin.',
                                    ],
                                    35 => [
                                        'id' => 479,
                                        'text' => 'FMI Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by the Finish Institute of Meteorology. FMI operate gliders in the Baltic Sea.',
                                    ],
                                    36 => [
                                        'id' => 480,
                                        'text' => 'GEOMAR Glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by GEOMAR. Regular cooperation with Cape Verde Oceanographic institute.',
                                    ],
                                    37 => [
                                        'id' => 481,
                                        'text' => 'Glider In The Agulhas',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by CSIR in South Africa along the Agulhas current',
                                    ],
                                    38 => [
                                        'id' => 482,
                                        'text' => 'Global Ocean Monitoring and Observing Program - Glider',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'GOMO provide and support high quality global ocean observations and research to improve our scientific understanding and inform society about the ocean\'s role in environmental change. GOMO glider is the glider component of GOMO.',
                                    ],
                                    39 => [
                                        'id' => 483,
                                        'text' => 'GOMIX',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'GOMIX glider program lead by University of Texas',
                                    ],
                                    40 => [
                                        'id' => 484,
                                        'text' => 'Great Lakes Observing System Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Great Lakes Observing System Glider Program',
                                    ],
                                    41 => [
                                        'id' => 485,
                                        'text' => 'HCMR glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'HCMR maintain the Cretan Line.',
                                    ],
                                    42 => [
                                        'id' => 486,
                                        'text' => 'HZG glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by Helmholtz-Zentrum Geesthacht',
                                    ],
                                    43 => [
                                        'id' => 487,
                                        'text' => 'INTAROS french glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider deployment run by CNRS in the Fram Strait during INTAROS project',
                                    ],
                                    44 => [
                                        'id' => 488,
                                        'text' => 'Integrated Marine Observing System - Glider',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Ocean Gliders facility operates a fleet of autonomous underwater ocean gliders that undertake measurements from shelf and boundary currents in Australian waters.',
                                    ],
                                    45 => [
                                        'id' => 489,
                                        'text' => 'Irish sustained glider deployment',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Irish deployment on sustained endurance line',
                                    ],
                                    46 => [
                                        'id' => 490,
                                        'text' => 'Israeli National Monitoring',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => '3 SeaExplorer gliders purchased and operated under consortium agreement between the four institutes.',
                                    ],
                                    47 => [
                                        'id' => 491,
                                        'text' => 'KIOST glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by KIOST. Storm tracking applications.',
                                    ],
                                    48 => [
                                        'id' => 492,
                                        'text' => 'Korea Underwater Glider Observing Network',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Korea Underwater Glider Observing Network',
                                    ],
                                    49 => [
                                        'id' => 493,
                                        'text' => 'Large Lakes Observatory Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Large Lakes Observatory Glider Program',
                                    ],
                                    50 => [
                                        'id' => 494,
                                        'text' => 'Macaronesian Marine and Maritime Observation Network',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Repeated Gliders deployments across the Macaronesian region',
                                    ],
                                    51 => [
                                        'id' => 495,
                                        'text' => 'Marine Autonomous and Robotic Systems',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'UK sustained program for Autonomous Underwater Vehicles',
                                    ],
                                    52 => [
                                        'id' => 496,
                                        'text' => 'Marine Institute Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by the Marine Institute (Ireland)',
                                    ],
                                    53 => [
                                        'id' => 497,
                                        'text' => 'MBARI glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'MBARI and Naval Postgraduate School glider program',
                                    ],
                                    54 => [
                                        'id' => 498,
                                        'text' => 'Mediterranean Ocean Observing System for the Environment',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Mediterranean Ocean Observing System for the Environment',
                                    ],
                                    55 => [
                                        'id' => 499,
                                        'text' => 'Memorial University of Newfoundland Glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider operation leaded by MUN',
                                    ],
                                    56 => [
                                        'id' => 500,
                                        'text' => 'Mid Atlantic Glider Initiative and Collaboration',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Mid Atlantic Glider Initiative and Collaboration',
                                    ],
                                    57 => [
                                        'id' => 501,
                                        'text' => 'NIWA Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by NIWA is New Zealand.',
                                    ],
                                    58 => [
                                        'id' => 502,
                                        'text' => 'NOAA Glider Hurricane Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'NOAA Glider Hurricane Program aims at improving hurricane forecasting by assimilating observations from gliders situated in the passage of a a hurricane in the coastal seas of US.',
                                    ],
                                    59 => [
                                        'id' => 503,
                                        'text' => 'NOC Liverpool Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'NOC Liverpool Glider Program covers the glider deployments lead by NOC_L that are not part of a sustained program.',
                                    ],
                                    60 => [
                                        'id' => 504,
                                        'text' => 'NorGlider - NorEMSO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Norwegian Glider program around EMSO sites',
                                    ],
                                    61 => [
                                        'id' => 505,
                                        'text' => 'NorGliders - Nansen Legacy',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Nansen Legacy glider program Operated by NorGliders',
                                    ],
                                    62 => [
                                        'id' => 506,
                                        'text' => 'NorGliders - other',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Norwegian national facility for ocean gliders (NorGliders) is running glider missions along repeated section in outstanding sites of interest are the Svinøy Section, the Lofoten Basin of the Norwegian Sea, the Mohn ridge, as well as the Iceland and Greenland Seas.',
                                    ],
                                    63 => [
                                        'id' => 507,
                                        'text' => 'NorGliders - ProVoLo',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ProVoLo glider program operated by UiB',
                                    ],
                                    64 => [
                                        'id' => 508,
                                        'text' => 'NorGliders - SIOS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'SIOS glider program operated by UiB',
                                    ],
                                    65 => [
                                        'id' => 509,
                                        'text' => 'NSF Long Term Ecological Research',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Long Term Ecological Research (LTER) program in Antarctica.',
                                    ],
                                    66 => [
                                        'id' => 510,
                                        'text' => 'NSF Northern Gulf of Alaska Long Term Ecological Research',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'NSF Northern Gulf of Alaska Long Term Ecological Research',
                                    ],
                                    67 => [
                                        'id' => 511,
                                        'text' => 'ODYSSEA H2020 Glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'ODYSSEA developed, operate and demonstrate an interoperable and cost-effective platform that fully integrates networks of observing and forecasting systems across the Mediterranean basin, addressing both the open sea and the coastal zone. ODYSSEA program started in 2018 and finished in 2021.',
                                    ],
                                    68 => [
                                        'id' => 512,
                                        'text' => 'OGS glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Istituto Nazionale di Oceanografia e di Geofisica Sperimentale glider program',
                                    ],
                                    69 => [
                                        'id' => 513,
                                        'text' => 'OOI - Coastal and Global Scale Nodes',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Ocean Observatories Initiative is funded by the National Science Foundation and is managed and coordinated by the OOI Program Management Office (PMO) at the Woods Hole Oceanographic Institution (WHOI) in Woods Hole, MA.',
                                    ],
                                    70 => [
                                        'id' => 514,
                                        'text' => 'OOI - Coastal Endurance Array',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The OOI is funded by the National Science Foundation and is managed and coordinated by the OOI Program Management Office (PMO) at the Woods Hole Oceanographic Institution (WHOI) in Woods Hole, MA.',
                                    ],
                                    71 => [
                                        'id' => 515,
                                        'text' => 'Overturning in the Subpolar North Atlantic Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Overturning in the Subpolar North Atlantic Program (OSNAP) is an international program designed to provide a continuous record of the full-water column, trans-basin fluxes of heat, mass and freshwater in the subpolar North Atlantic.',
                                    ],
                                    72 => [
                                        'id' => 516,
                                        'text' => 'Polar Glider',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Polar Gliders in a glider program within the University of Gothenburg. It is led by Sebastiaan Swart and focuses on understanding the importance and variability of the upper ocean.',
                                    ],
                                    73 => [
                                        'id' => 517,
                                        'text' => 'Projeto Azul',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Project Azul is a cooperation between SHELL Brazil, the Laboratory of Computational Methods in Engineering (LAMCE) COPPE / UFRJ\'s and PROOCEANO, a Brazilian oceanographic technology company.',
                                    ],
                                    74 => [
                                        'id' => 518,
                                        'text' => 'Real-Time Aquatic Ecosystem Observation Network Glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Canadian contribution of the great lake observation using gliders',
                                    ],
                                    75 => [
                                        'id' => 519,
                                        'text' => 'RUCOOL - Collaborative Reasearch',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'This project integrated a deep rated version of the Ion Sensitive Field Effect Transistor (ISFET)-based pH sensor, the Deep ISFET pH, into a Slocum Webb G2 glider.',
                                    ],
                                    76 => [
                                        'id' => 520,
                                        'text' => 'Rutgers Center for Ocean Observing Leadership Glider Program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Rutgers University Center for Ocean Observing Leadership (RUCOOL) Glider program.',
                                    ],
                                    77 => [
                                        'id' => 521,
                                        'text' => 'SCALE glider program',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Glider program operated by CSIR in the Antarctic/Southern Atlantic.',
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Ocean gliders',
                            ],
                        ],
                        'countryName' => 'Indonesia',
                        'countryId' => 91,
                        'definition' => 'Global Ocean Observing System',
                    ],
                    2 => [
                        'id' => 63,
                        'text' => 'GTOS',
                        'children' => [
                        ],
                        'countryName' => 'Indonesia',
                        'countryId' => 91,
                        'definition' => 'Global Terrestrial Observing System',
                    ],
                ],
                'countryName' => 'Indonesia',
                'countryId' => 91,
                'definition' => 'WMO contributions to co-sponsored observing systems',
                'state' => [
                    'disabled' => true,
                ],
            ],
            2 => [
                'id' => 303,
                'text' => 'Non-affiliated',
                'children' => [
                ],
                'countryName' => 'Indonesia',
                'countryId' => 91,
                'definition' => 'Observing elements that are not affiliated with WIGOS or any of the co-sponsored programs',
            ],
            3 => [
                'id' => 15,
                'text' => 'WIGOS',
                'children' => [
                    0 => [
                        'id' => 1,
                        'text' => 'GAW',
                        'children' => [
                            0 => [
                                'id' => 5,
                                'text' => 'GAW Contributing networks',
                                'children' => [
                                    0 => [
                                        'id' => 8,
                                        'text' => 'GAW-PFR',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'GAW Precision Filter Radiometer Network',
                                    ],
                                    1 => [
                                        'id' => 22,
                                        'text' => 'NADP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'National Atmospheric Deposition Program',
                                    ],
                                    2 => [
                                        'id' => 25,
                                        'text' => 'EANET',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'EANET Acid Deposition Monitoring Network in East Asia',
                                    ],
                                    3 => [
                                        'id' => 27,
                                        'text' => 'IAGOS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'In-service Aircraft for a Global Observing System',
                                    ],
                                    4 => [
                                        'id' => 28,
                                        'text' => 'IMPROVE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'IMPROVE Optical Aerosol',
                                    ],
                                    5 => [
                                        'id' => 31,
                                        'text' => 'TCCON',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Total Carbon Column Observing Network',
                                    ],
                                    6 => [
                                        'id' => 34,
                                        'text' => 'CASTNET',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Clean Air Status and Trends Network',
                                    ],
                                    7 => [
                                        'id' => 35,
                                        'text' => 'EARLINET',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'European Aerosol Research Lidar Network',
                                    ],
                                    8 => [
                                        'id' => 37,
                                        'text' => 'ADNet',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'AD-Net Asian Dust and Lidar Observation Network',
                                    ],
                                    9 => [
                                        'id' => 38,
                                        'text' => 'LALINET',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'LALINET Latin America Lidar Network',
                                    ],
                                    10 => [
                                        'id' => 41,
                                        'text' => 'MPLNET',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Micro-Pulse Lidar Network ',
                                    ],
                                    11 => [
                                        'id' => 316,
                                        'text' => 'INDAAF',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'International Network to study Deposition and Atmospheric composition in Africa',
                                    ],
                                    12 => [
                                        'id' => 413,
                                        'text' => 'ICOS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Integrated Carbon Observation System.
          ICOS is a distributed research infrastructure under European law, which means the key functions, including their funding, are shared and distributed among the member countries.',
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Networks contributing to GAW that have signed an agreement with GAW',
                            ],
                            1 => [
                                'id' => 36,
                                'text' => 'GALION',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'GAW Aerosol Lidar Observation Network',
                            ],
                            2 => [
                                'id' => 306,
                                'text' => 'GAW Global',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Global GAW station',
                            ],
                            3 => [
                                'id' => 307,
                                'text' => 'GAW Regional',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Regional GAW station',
                            ],
                            4 => [
                                'id' => 308,
                                'text' => 'GAW Local',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Local GAW station',
                            ],
                            5 => [
                                'id' => 315,
                                'text' => 'GAW Other elements',
                                'children' => [
                                    0 => [
                                        'id' => 21,
                                        'text' => 'EMEP',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'European Monitoring and Evaluation Programme ',
                                    ],
                                    1 => [
                                        'id' => 23,
                                        'text' => 'AGAGE',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'AGAGE/SOGE/NIES',
                                    ],
                                    2 => [
                                        'id' => 24,
                                        'text' => 'CAPMoN',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Canadian Air and Precipitation Monitoring Network',
                                    ],
                                    3 => [
                                        'id' => 26,
                                        'text' => 'NOAA-GML',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'NOAA Global Monitoring Laboratory',
                                    ],
                                    4 => [
                                        'id' => 30,
                                        'text' => 'SHADOZ',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Southern Hemisphere ADditional Ozonesondes',
                                    ],
                                    5 => [
                                        'id' => 33,
                                        'text' => 'NDACC',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Network for the Detection of Atmospheric Composition Change',
                                    ],
                                    6 => [
                                        'id' => 39,
                                        'text' => 'CIS-LiNet',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Atmosphere aerosol and ozone monitoring in CIS regions through lidar stations network',
                                    ],
                                    7 => [
                                        'id' => 42,
                                        'text' => 'CLN',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The NOAA Cooperative Remote Sensing Science and Technology (CREST) Lidar network',
                                    ],
                                    8 => [
                                        'id' => 43,
                                        'text' => 'AEROCAN',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'AEROCAN, federated to AERONET',
                                    ],
                                    9 => [
                                        'id' => 44,
                                        'text' => 'AERONET',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'AErosol RObotic NETwork',
                                    ],
                                    10 => [
                                        'id' => 45,
                                        'text' => 'PHOTONS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'PHOTONS, federated to AERONET',
                                    ],
                                    11 => [
                                        'id' => 46,
                                        'text' => 'PolarAOD',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Polar Aerosol Optical Depth Measurement Network Project',
                                    ],
                                    12 => [
                                        'id' => 47,
                                        'text' => 'German AOD network',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'German Aerosol Optical Depth Network',
                                    ],
                                    13 => [
                                        'id' => 48,
                                        'text' => 'SibRad',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'SibRad',
                                    ],
                                    14 => [
                                        'id' => 49,
                                        'text' => 'SKYNET',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Aerosol-cloud-radiation interaction in the atmosphere project',
                                    ],
                                    15 => [
                                        'id' => 317,
                                        'text' => 'Non-affiliated',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Observing elements that are not affiliated with GAW or any of the co-sponsored programs',
                                    ],
                                    16 => [
                                        'id' => 414,
                                        'text' => 'ACTRIS',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'The Aerosol, Clouds and Trace Gases Research Infrastructure',
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Other international/national networks that provide atmospheric composition observations but are not (yet) affiliated with GAW',
                            ],
                        ],
                        'countryName' => 'Indonesia',
                        'countryId' => 91,
                        'definition' => 'Global Atmosphere Watch',
                        'state' => [
                            'disabled' => true,
                        ],
                    ],
                    1 => [
                        'id' => 3,
                        'text' => 'GCW',
                        'children' => [
                            0 => [
                                'id' => 66,
                                'text' => 'GCW CryoNet station',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'A GCW station measuring at least one variable of one cryosphere component, and meeting a set of defined requirements',
                            ],
                            1 => [
                                'id' => 401,
                                'text' => 'GCW Contributing station',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'A GCW station which provides useful measurements of the cryosphere but does not meet all requirements for a CryoNet Station',
                            ],
                            2 => [
                                'id' => 402,
                                'text' => 'GCW affiliated station',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'A station of an GCW affiliated network measuring at least one cryospheric variable, contributing to GCW in addition to CryoNet and GCW contributing stations',
                            ],
                        ],
                        'countryName' => 'Indonesia',
                        'countryId' => 91,
                        'definition' => 'Global Cryosphere Watch',
                    ],
                    2 => [
                        'id' => 4,
                        'text' => 'GOS',
                        'children' => [
                            0 => [
                                'id' => 309,
                                'text' => 'GOS Surface networks',
                                'children' => [
                                    0 => [
                                        'id' => 578,
                                        'text' => 'ANTON',
                                        'children' => [
                                            0 => [
                                                'id' => 50,
                                                'text' => 'ANTON - deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Antarctic Observing Network surface synoptic station (SYNOP/CLIMAT)',
                                            ],
                                            1 => [
                                                'id' => 51,
                                                'text' => 'ANTON(T) - to be deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Antarctic Observing Network upper-air station (TEMP)',
                                            ],
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    1 => [
                                        'id' => 579,
                                        'text' => 'RBCN',
                                        'children' => [
                                            0 => [
                                                'id' => 52,
                                                'text' => 'CLIMAT(C) - to be deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Station for which monthly climatological means of surface elements are transmitted',
                                            ],
                                            1 => [
                                                'id' => 53,
                                                'text' => 'CLIMAT(T) - to be deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Station for which monthly climatological means of upper-air elements are transmitted',
                                            ],
                                            2 => [
                                                'id' => 54,
                                                'text' => 'CLIMAT(CT) - to be deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Station for which monthly climatological means of both surface and upper- air elements are transmitted',
                                            ],
                                            3 => [
                                                'id' => 56,
                                                'text' => 'RBCN - deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Regional Basic Climatological Networks',
                                            ],
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    2 => [
                                        'id' => 580,
                                        'text' => 'RBSN',
                                        'children' => [
                                            0 => [
                                                'id' => 16,
                                                'text' => 'RBSN - deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'GOS Regional Basic Synoptic Networks',
                                            ],
                                            1 => [
                                                'id' => 57,
                                                'text' => 'RBSN(S) - deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Regional Basic Synoptic Network surface station (SYNOP)',
                                            ],
                                            2 => [
                                                'id' => 58,
                                                'text' => 'RBSN(T) - deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Regional Basic Synoptic Network upper-air station (TEMP)',
                                            ],
                                            3 => [
                                                'id' => 59,
                                                'text' => 'RBSN(P) - deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Regional Basic Synoptic Network upper-air station (PILOT)',
                                            ],
                                            4 => [
                                                'id' => 60,
                                                'text' => 'RBSN(ST) - deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Regional Basic Synoptic Network surface and upper-air station (SYNOP/TEMP)',
                                            ],
                                            5 => [
                                                'id' => 61,
                                                'text' => 'RBSN(SP) - deprecated',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                            ],
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    3 => [
                                        'id' => 438,
                                        'text' => 'GBON',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Global Basic Observing Network',
                                    ],
                                    4 => [
                                        'id' => 577,
                                        'text' => 'GOS General',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    5 => [
                                        'id' => 436,
                                        'text' => 'RBON',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Surface-based observing networks of the Global Observing System (GOS)',
                            ],
                            1 => [
                                'id' => 310,
                                'text' => 'GOS Contributing networks',
                                'children' => [
                                    0 => [
                                        'id' => 55,
                                        'text' => 'CTBTO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Comprehensive Nuclear-Test Ban Treaty Organization International Monitoring System Network monitoring station',
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Networks contributing to the Global Observing System (GOS)',
                            ],
                            2 => [
                                'id' => 311,
                                'text' => 'GOS Other elements',
                                'children' => [
                                    0 => [
                                        'id' => 20,
                                        'text' => 'WRO',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'GOS Weather Radar',
                                    ],
                                    1 => [
                                        'id' => 312,
                                        'text' => 'Wind Profilers',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Wind profilers for upper-air wind observations',
                                    ],
                                    2 => [
                                        'id' => 313,
                                        'text' => 'Lightning detection system',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Surface-based lightning detection system',
                                    ],
                                    3 => [
                                        'id' => 314,
                                        'text' => 'GNSS radio-occultation system',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                    ],
                                    4 => [
                                        'id' => 64,
                                        'text' => 'Ceilometers',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Elastic lidar (ceilometer) networks',
                                    ],
                                    5 => [
                                        'id' => 396,
                                        'text' => 'ABOS',
                                        'children' => [
                                            0 => [
                                                'id' => 12,
                                                'text' => 'AMDAR',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Aircraft Meteorological DAta Relay',
                                            ],
                                            1 => [
                                                'id' => 390,
                                                'text' => 'AIREP',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Aircraft Report (Manual). These are transmitted by the aircraft when a weather event encountered e.g. severe turbulence or icing.',
                                            ],
                                            2 => [
                                                'id' => 391,
                                                'text' => 'ADS-C',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Automatic Data Surveillance (ICAO). These are transmitted at selected points of the flightpath.',
                                            ],
                                            3 => [
                                                'id' => 392,
                                                'text' => 'ADD',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Aircraft Derived Data (Mode-S/ADS-B)',
                                            ],
                                            4 => [
                                                'id' => 393,
                                                'text' => 'TAMDAR',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Tropospheric Aircraft Meteorological Data Relay (Commercial/Panasonic). Not currently open to GTS, contract with Panasonic and airline and/or NMHS',
                                            ],
                                            5 => [
                                                'id' => 394,
                                                'text' => 'AFIRS',
                                                'children' => [
                                                ],
                                                'countryName' => 'Indonesia',
                                                'countryId' => 91,
                                                'definition' => 'Automated Flight Information & Reporting System (Commercial/FLYHT). Not currently open to GTS, contract with Panasonic and airline and/or NMHS',
                                            ],
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Aircraft-Based Observing Systems',
                                    ],
                                    6 => [
                                        'id' => 412,
                                        'text' => 'Space Weather (experimental entry)',
                                        'children' => [
                                        ],
                                        'countryName' => 'Indonesia',
                                        'countryId' => 91,
                                        'definition' => 'Stations contributing observations to the WMO Space Weather Program',
                                    ],
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'Other elements of the Global Observing System (GOS)',
                            ],
                        ],
                        'countryName' => 'Indonesia',
                        'countryId' => 91,
                        'definition' => 'Global Observing System',
                    ],
                    3 => [
                        'id' => 65,
                        'text' => 'WHOS',
                        'children' => [
                            0 => [
                                'id' => 67,
                                'text' => 'WHYCOS',
                                'children' => [
                                ],
                                'countryName' => 'Indonesia',
                                'countryId' => 91,
                                'definition' => 'World Hydrological Cycle Observing System',
                            ],
                        ],
                        'countryName' => 'Indonesia',
                        'countryId' => 91,
                    ],
                ],
                'countryName' => 'Indonesia',
                'countryId' => 91,
                'definition' => 'WMO Integrated Observing System components',
                'state' => [
                    'disabled' => true,
                ],
            ],
        ];

        $programCollection = collect(DataHelper::importCSV(storage_path('seeds/program_types.csv')));
        $this->createProgramType($programCollection);

        DB::statement('ALTER TABLE program_types ENABLE TRIGGER ALL;');
        DB::statement('SET CONSTRAINTS ALL IMMEDIATE;');
    }

    private function createProgramType($params, $parentId = null): void
    {
        foreach ($params as $param) {
            ProgramType::create([
                'id' => $param['id'],
                'text' => $param['text'] ?? null,
                'parent_id' => empty($param['parent_id']) ? null : $param['parent_id'],
                'country_id' => 100,
                'definition' => $param['definition'] ?? null,
                'state' => $param['state'] ?? '',
                'notation' => $param['notation'] ?? null,
            ]);
        }
    }
}
