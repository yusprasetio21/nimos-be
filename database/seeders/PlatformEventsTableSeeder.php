<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\UnitType\Models\PlatformEvent\PlatformEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class PlatformEventsTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding platform_events tables');
        Model::unguard();

        $params = [
            ['id' => 1, 'text' => '(inapplicable)', 'children' => []],
            ['id' => 60, 'text' => '(unknown)', 'children' => []],
            [
                'id' => 2,
                'text' => 'Incident',
                'children' => [
                    [
                        'id' => 4,
                        'text' => 'Environmental',
                        'children' => [
                            ['id' => 39, 'text' => 'Avalanche', 'children' => []],
                            [
                                'id' => 40,
                                'text' => 'Biological fouling',
                                'children' => [],
                            ],
                            [
                                'id' => 41,
                                'text' => 'Biomass burning (unplanned)',
                                'children' => [],
                            ],
                            ['id' => 42, 'text' => 'Corrosion', 'children' => []],
                            ['id' => 43, 'text' => 'Earthquake', 'children' => []],
                            ['id' => 44, 'text' => 'Erosion', 'children' => []],
                            ['id' => 45, 'text' => 'Guano fouling', 'children' => []],
                            [
                                'id' => 46,
                                'text' => 'Insect/animal infestation',
                                'children' => [],
                            ],
                            [
                                'id' => 47,
                                'text' => 'Land slide/mudslide',
                                'children' => [],
                            ],
                            ['id' => 48, 'text' => 'Pollution', 'children' => []],
                            ['id' => 49, 'text' => 'Storm surge', 'children' => []],
                            ['id' => 50, 'text' => 'Tsunami', 'children' => []],
                            [
                                'id' => 51,
                                'text' => 'Volcanic eruption/ Ash',
                                'children' => [],
                            ],
                        ],
                    ],
                    ['id' => 5, 'text' => 'Fire', 'children' => []],
                    [
                        'id' => 6,
                        'text' => 'Severe weather',
                        'children' => [
                            ['id' => 28, 'text' => 'Cyclone/tornado', 'children' => []],
                            ['id' => 29, 'text' => 'Dust/sand storm', 'children' => []],
                            ['id' => 30, 'text' => 'Extreme cold', 'children' => []],
                            ['id' => 31, 'text' => 'Extreme heat', 'children' => []],
                            ['id' => 32, 'text' => 'Hail', 'children' => []],
                            [
                                'id' => 33,
                                'text' => 'Heavy precipitation/flooding',
                                'children' => [],
                            ],
                            [
                                'id' => 34,
                                'text' => 'High wind/ blowing debris',
                                'children' => [],
                            ],
                            [
                                'id' => 35,
                                'text' => 'Snow/blizzard/icing',
                                'children' => [],
                            ],
                            [
                                'id' => 36,
                                'text' => 'Thunderstorm/ lightning strike',
                                'children' => [],
                            ],
                        ],
                    ],
                    [
                        'id' => 7,
                        'text' => 'Space weather',
                        'children' => [
                            ['id' => 37, 'text' => 'Magnetic storm', 'children' => []],
                            ['id' => 38, 'text' => 'Solar flares', 'children' => []],
                        ],
                    ],
                    [
                        'id' => 8,
                        'text' => 'Technical',
                        'children' => [
                            [
                                'id' => 52,
                                'text' => 'Cyber security penetration/ virus/ worm',
                                'children' => [],
                            ],
                            [
                                'id' => 53,
                                'text' => 'Data communications outage',
                                'children' => [],
                            ],
                            [
                                'id' => 54,
                                'text' => 'Equipment malfunction',
                                'children' => [],
                            ],
                            [
                                'id' => 55,
                                'text' => 'Ground clutter/ signal blockage/ degradation',
                                'children' => [],
                            ],
                            [
                                'id' => 56,
                                'text' => 'Hardware failure',
                                'children' => [],
                            ],
                            ['id' => 57, 'text' => 'Power outage', 'children' => []],
                            [
                                'id' => 58,
                                'text' => 'Radio frequency interference',
                                'children' => [],
                            ],
                            [
                                'id' => 59,
                                'text' => 'Software failure',
                                'children' => [],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'id' => 3,
                'text' => 'Intervention',
                'children' => [
                    ['id' => 9, 'text' => 'Agricultural activity', 'children' => []],
                    [
                        'id' => 10,
                        'text' => 'Biomass burning (planned)',
                        'children' => [],
                    ],
                    ['id' => 11, 'text' => 'Construction', 'children' => []],
                    [
                        'id' => 12,
                        'text' => 'Equipment cleaning/ painting',
                        'children' => [],
                    ],
                    ['id' => 13, 'text' => 'Equipment maintenance', 'children' => []],
                    [
                        'id' => 14,
                        'text' => 'Equipment repair/ replacement',
                        'children' => [],
                    ],
                    [
                        'id' => 15,
                        'text' => 'Equipment verification/ calibration',
                        'children' => [],
                    ],
                    ['id' => 17, 'text' => 'Infrastructure works', 'children' => []],
                    ['id' => 18, 'text' => 'Inspection/ auditing ', 'children' => []],
                    ['id' => 19, 'text' => 'Land use change', 'children' => []],
                    ['id' => 16, 'text' => 'Personnel absent', 'children' => []],
                    ['id' => 20, 'text' => 'Planned service outage', 'children' => []],
                    [
                        'id' => 21,
                        'text' => 'Preventative maintenance',
                        'children' => [],
                    ],
                    ['id' => 22, 'text' => 'Road work', 'children' => []],
                    ['id' => 23, 'text' => 'Theft of equipment', 'children' => []],
                    ['id' => 24, 'text' => 'Unrest/strike', 'children' => []],
                    ['id' => 25, 'text' => 'Urban development', 'children' => []],
                    ['id' => 26, 'text' => 'Vandalism', 'children' => []],
                    [
                        'id' => 27,
                        'text' => 'Vegetation trimming/ cutting',
                        'children' => [],
                    ],
                ],
            ],
        ];
        $platformEvents = collect($params);
        $this->createPlatformEvent($platformEvents);
    }

    private function createPlatformEvent($params, $parentId = null): void
    {
        foreach ($params as $param) {
            $parent = PlatformEvent::create([
                'id' => $param['id'],
                'text' => $param['text'],
                'parent_id' => $parentId,
            ]);

            if ($param['children'] !== []) {
                $this->createPlatformEvent($param['children'], $parent->id);
            }
        }
    }
}
