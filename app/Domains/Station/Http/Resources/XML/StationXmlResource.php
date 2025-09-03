<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources\XML;

use App\Domains\Auth\Models\User\User;
use App\Domains\Location\Models\Address\Address;
use App\Domains\Location\Models\City\City;
use App\Domains\Location\Models\Coordinate\Coordinate;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Data\WigosData;
use App\Domains\Station\Models\DataGeneration\DataGeneration;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\Observation\Observation;
use App\Domains\Station\Models\Program\Program;
use App\Domains\Station\Models\ProgramStatus\ProgramStatus;
use App\Domains\Station\Models\Reporting\Reporting;
use App\Domains\Station\Models\Station\StationClimateZone;
use App\Domains\Station\Models\StationSiteDescription\StationSiteDescription;
use App\Domains\Station\Models\Wigos\Wigos;
use App\Domains\UnitType\Models\DeclaredStatus\DeclaredStatus;
use App\Domains\UnitType\Models\StationType\StationType;
use App\Support\Facades\DataHelper;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @mixin \App\Domains\Station\Models\Station\Station
 */
class StationXmlResource extends JsonResource
{
    /**
     * The "data" wrapper that should be applied.
     *
     * @var string|null
     */
    public static $wrap = '';

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request|\App\Domains\Station\Models\Station\Station  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing([
            'stationAliases',
            'stationSiteDescriptions',
            'stationType',
            'stationLocalType',
            'usageType',
            'wmoRegionType',
            'wigos.usageType',
            'stationUsages',
            'stationCoordinators',
            'stationSurfaceCovers',
            'address.postalCode',
            'address.village.postalCode',
            'address.village.district',
            'address.village.district.city',
            'province',
            'observations',
            'createdBy',
            'updatedBy',
        ]);

        /** @var Wigos $wigos */
        $wigos = $this->wigos;

        /** @var ?WigosData $wigosData */
        // @phpstan-ignore-next-line
        $wigosData = $wigos?->getData();

        /** @var ?Organization $organization */
        $organization = $this->organizations->first();

        /** @var Collection $assignedUsers */
        $assignedUsers = $this->users;

        $responsibleParties = $this->getResponsibleParties($assignedUsers);

        /** @var ?StationType $stationType */
        $stationType = empty($this->stationType) ? null : $this->stationType;

        $array = [
            '__custom:gml\\:boundedBy:1' => [
                '_attributes' => [
                    'xsi:nil' => 'true',
                ],
            ],
            '__custom:wmdr\\:headerInformation:1' => [
                '__custom:wmdr\\:Header:1' => [
                    '__custom:wmdr\\:fileDateTime:1' => now()->toIso8601ZuluString(),
                    '__custom:wmdr\\:recordOwner:1' => [
                        '__custom:gmd\\:CI_ResponsibleParty:1' => [
                            '_attributes' => [
                                'id' => 'wmo_meteoswiss',
                            ],
                            '__custom:gmd\\:organisationName:1' => [
                                '__custom:gco\\:CharacterString:1' => 'World Meteorological Organization WMO and Federal Office for Meteorology and Climatology MeteoSwiss',
                            ],
                            '__custom:gmd\\:contactInfo:1' => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                ],
                                '__custom:gmd\\:CI_Contact:1' => [
                                    '__custom:gmd\\:address:1' => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                        ],
                                        '__custom:gmd\\:CI_Address:1' => [
                                            '__custom:gmd\\:electronicMailAddress:1' => [
                                                [
                                                    '__custom:gco\\:CharacterString:1' => 'oscar@wmo.int',
                                                ],
                                                [
                                                    '__custom:gco\\:CharacterString:2' => 'https://oscar.wmo.int/surface/#/feedback',
                                                ],
                                            ],
                                        ],
                                    ],
                                    '__custom:gmd\\:onlineResource:1' => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                        ],
                                        '__custom:gmd\\:CI_OnlineResource:1' => [
                                            '__custom:gmd\\:linkage:1' => [
                                                '__custom:gmd\\:URL:1' => 'https://oscar.wmo.int/surface',
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            '__custom:gmd\\:role:1' => [
                                '__custom:gmd\\:CI_RoleCode:1' => [
                                    '_attributes' => [
                                        'codeList' => 'http://www.isotc211.org/2005/resources/Codelist/gmxCodelists.xml#CI_RoleCode',
                                        'codeListValue' => 'custodian',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            '__custom:wmdr\\:facility:1' => [
                '__custom:wmdr\\:ObservingFacility:1' => [
                    '__custom:gml\\:identifier:1' => [
                        '_attributes' => [
                            // @phpstan-ignore-next-line
                            'codeSpace' => $this->wigos?->getData()->toString(),
                        ],
                        // @phpstan-ignore-next-line
                        '_value' => $this->wigos?->getData()->toString(),
                    ],
                    '__custom:gml\\:name:2' => Str::upper(empty($this->stationAliases->first()) ? '' : $this->stationAliases->first()->name),
                    '__custom:gml\\:name:1' => Str::upper(empty($this->name) ? '' : $this->name),
                    '__custom:gml\\:boundedBy:2' => [
                        '_attributes' => [
                            'xsi:nil' => 'true',
                        ],
                    ],
                    '__custom:wmdr\\:responsibleParty:1' => [
                        [
                            '__custom:wmdr\\:ResponsibleParty:1' => [
                                '__custom:wmdr\\:responsibleParty:1' => [
                                    '__custom:gmd\\:CI_ResponsibleParty:1' => [
                                        '__custom:gmd\\:organisationName:1' => [
                                            '__custom:gco\\:CharacterString:1' => $organization?->long_name,
                                        ],
                                        '__custom:gmd\\:role:1' => [
                                            '__custom:gmd\\:CI_RoleCode:1' => [
                                                '_attributes' => [
                                                    'codeList' => 'https://standards.iso.org/iso/19115/resources/Codelists/gml/CI_RoleCode.xml/owner',
                                                    'codeListValue' => 'owner',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                                '__custom:wmdr\\:validPeriod:1' => [
                                    '_attributes' => [
                                        'xlink:type' => 'simple',
                                    ],
                                    '__custom:gml\\:TimePeriod:1' => [
                                        '__custom:gml\\:beginPosition:1' => ! empty($this->stationSupervisingOrganizations->first()?->from) ?
                                            date_format($this->stationSupervisingOrganizations->first()->from, 'Y-m-d\TH:i:s\Z') :
                                            '',
                                        '__custom:gml\\:endPosition:1' => ! empty($this->stationSupervisingOrganizations->first()?->to) ?
                                            date_format($this->stationSupervisingOrganizations->first()->to, 'Y-m-d\TH:i:s\Z') :
                                            '',
                                    ],
                                ],
                            ],
                        ],
                        $responsibleParties,
                    ],
                    '__custom:wmdr\\:geospatialLocation:1' => $this->getGeospatialLocations($this->coordinates),
                    '__custom:wmdr\\:description:1' => $this->getSiteDescriptions($this->stationSiteDescriptions),
                    '__custom:wmdr\\:facilityType:1' => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                            'xlink:href' => "http://codes.wmo.int/wmdr/FacilityType/{$stationType?->notation}",
                        ],
                    ],
                    '__custom:wmdr\\:dateEstablished:1' => ! empty($this->date_established) ? date_format($this->date_established, 'Y-m-d\Z') : '',
                    '__custom:wmdr\\:wmoRegion:1' => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                            'xlink:href' => 'http://codes.wmo.int/wmdr/WMORegion/southWestPacific',
                        ],
                    ],
                    '__custom:wmdr\\:territory:1' => [
                        '__custom:wmdr\\:Territory:1' => [
                            '__custom:wmdr\\:territoryName:1' => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                    'xlink:href' => 'http://codes.wmo.int/wmdr/TerritoryName/IDN',
                                ],
                            ],
                            '__custom:wmdr\\:validPeriod:1' => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                ],
                                '__custom:gml\\:TimePeriod:1' => [
                                    '__custom:gml\\:beginPosition:1' => now()->toIso8601ZuluString(),
                                    '__custom:gml\\:endPosition:1' => '',
                                ],
                            ],
                        ],
                    ],
                    '__custom:wmdr\\:programAffiliation:1' => $this->getProgramAffiliations($this->programs),
                    '__custom:wmdr\\:climateZone:1' => $this->getClimateZones($this->stationClimateZones),
                    '__custom:wmdr\\:observation:1' => $this->getObservations($this->observations),
                ],
            ],
        ];

        return $array;
    }

    private function getResponsibleParties(Collection $collection): array
    {
        return $collection->map(function ($item, $key) {
            /** @var User $user */
            $user = $item->loadMissing('address', 'organization', 'phone');

            /** @var ?Address $address */
            $address = empty($user->address) ? null : $user->address->loadMissing('city');

            /** @var ?City $city */
            $city = $address?->city;

            /** @var string $cityName */
            $cityName = is_null($city) ? '' : $city->name;

            return [
                "__custom:wmdr\\:ResponsibleParty:{$key}" => [
                    "__custom:wmdr\\:responsibleParty:{$key}" => [
                        "__custom:gmd\\:CI_ResponsibleParty:{$key}" => [
                            "__custom:gmd\\:individualName:{$key}" => [
                                "__custom:gco\\:CharacterString:{$key}" => $user->name,
                            ],
                            "__custom:gmd\\:organisationName:{$key}" => [
                                "__custom:gco\\:CharacterString:{$key}" => $user->organization->long_name,
                            ],
                            "__custom:gmd\\:contactInfo:{$key}" => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                ],
                                "__custom:gmd\\:CI_Contact:{$key}" => [
                                    "__custom:gmd\\:phone:{$key}" => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                        ],
                                        "__custom:gmd\\:CI_Telephone:{$key}" => [
                                            "__custom:gmd\\:voice:{$key}" => [
                                                "__custom:gco\\:CharacterString:{$key}" => $user->phone?->number,
                                            ],
                                        ],
                                    ],
                                    "__custom:gmd\\:address:{$key}" => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                        ],
                                        "__custom:gmd\\:CI_Address:{$key}" => [
                                            "__custom:gmd\\:city:{$key}" => [
                                                "__custom:gco\\:CharacterString:{$key}" => '',
                                            ],
                                            "__custom:gmd\\:country:{$key}" => [
                                                "__custom:gco\\:CharacterString:{$key}" => 'IDN',
                                            ],
                                            "__custom:gmd\\:electronicMailAddress:{$key}" => [
                                                "__custom:gco\\:CharacterString:{$key}" => $user->email,
                                            ],
                                        ],
                                    ],
                                    "__custom:gmd\\:contactInstructions:{$key}" => [
                                        "__custom:gco\\:CharacterString:{$key}" => 'southWestPacific',
                                    ],
                                ],
                            ],
                            "__custom:gmd\\:role:{$key}" => [
                                "__custom:gmd\\:CI_RoleCode:{$key}" => [
                                    '_attributes' => [
                                        'codeList' => 'https://standards.iso.org/iso/19115/resources/Codelists/gml/CI_RoleCode.xml/pointOfContact',
                                        'codeListValue' => 'pointOfContact',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ];
        })->all();
    }

    private function getGeospatialLocations(Collection $collection): array
    {
        return $collection->map(function ($item, $key) {
            /** @var Coordinate $coordinate */
            $coordinate = $item;

            return [
                "__custom:wmdr\\:GeospatialLocation:{$key}" => [
                    "__custom:wmdr\\:geoLocation:{$key}" => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                        ],
                        "__custom:gml\\:Point:{$key}" => [
                            "__custom:gml\\:pos:{$key}" => "{$coordinate->geo_location->getLat()} {$coordinate->geo_location->getLng()}".' '.number_format(empty($coordinate->elevation) ? 0.00 : $coordinate->elevation, 1),
                        ],
                    ],
                    "__custom:wmdr\\:geopositioningMethod:{$key}" => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                            'xlink:href' => "http://codes.wmo.int/wmdr/GeopositioningMethod/{$coordinate->geopositioningMethod?->notation}",
                        ],
                    ],
                    "__custom:wmdr\\:validPeriod:{$key}" => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                        ],
                        "__custom:gml\\:TimePeriod:{$key}" => [
                            "__custom:gml\\:beginPosition:{$key}" => ! empty($coordinate->from) ? date_format($coordinate->from, 'Y-m-d\TH:i:s\Z') : '',
                            "__custom:gml\\:endPosition:{$key}" => ! empty($coordinate->to) ? date_format($coordinate->to, 'Y-m-d\TH:i:s\Z') : '',
                        ],
                    ],
                ],
            ];
        })->all();
    }

    private function getSiteDescriptions(Collection $collection): array
    {
        return $collection->map(function ($item, $key) {
            /** @var StationSiteDescription $siteDescription */
            $siteDescription = $item;

            return [
                "__custom:wmdr\\:Description:{$key}" => [
                    "__custom:wmdr\\:description:{$key}" => $siteDescription->value,
                    "__custom:wmdr\\:validPeriod:{$key}" => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                        ],
                        "__custom:gml\\:TimePeriod:{$key}" => [
                            "__custom:gml\\:beginPosition:{$key}" => ! empty($siteDescription->from) ? date_format($siteDescription->from, 'Y-m-d\TH:i:s\Z') : '',
                            "__custom:gml\\:endPosition:{$key}" => ! empty($siteDescription->to) ? date_format($siteDescription->to, 'Y-m-d\TH:i:s\Z') : '',
                        ],
                    ],
                ],
            ];
        })->all();
    }

    private function getProgramAffiliations(Collection $collection): array
    {
        return $collection->map(function ($item, $key) {
            /** @var Program $program */
            $program = $item->loadMissing('programStatuses', 'programType');

            /** @var ?Collection $programStatuses */
            $programStatuses = $program->programStatuses;

            $reportingStatuses = empty($programStatuses) ? '' : $programStatuses->map(function ($item, $key) {
                /** @var ProgramStatus $programStatus */
                $programStatus = $item->loadMissing('declaredStatus');

                /** @var DeclaredStatus $declaredStatus */
                $declaredStatus = $programStatus->declaredStatus;

                return [
                    "__custom:wmdr\\:ReportingStatus:{$key}" => [
                        "__custom:wmdr\\:reportingStatus:{$key}" => [
                            '_attributes' => [
                                'xlink:type' => 'simple',
                                'xlink:href' => "http://codes.wmo.int/wmdr/ReportingStatus/{$declaredStatus->notation}",
                            ],
                        ],
                        "__custom:wmdr\\:validPeriod:{$key}" => [
                            '_attributes' => [
                                'xlink:type' => 'simple',
                            ],
                            "__custom:gml\\:TimePeriod:{$key}" => [
                                "__custom:gml\\:beginPosition:{$key}" => ! empty($programStatus->from) ? date_format($programStatus->from, 'Y-m-d\TH:i:s\Z') : '',
                                "__custom:gml\\:endPosition:{$key}" => ! empty($programStatus->to) ? date_format($programStatus->to, 'Y-m-d\TH:i:s\Z') : '',
                            ],
                        ],
                    ],
                ];
            })->all();

            return [
                "__custom:wmdr\\:ProgramAffiliation:{$key}" => [
                    "__custom:wmdr\\:programAffiliation:{$key}" => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                            'xlink:href' => "http://codes.wmo.int/wmdr/ProgramAffiliation/{$program->programType?->notation}",
                        ],
                    ],
                    "__custom:wmdr\\:reportingStatus:{$key}" => $reportingStatuses,
                ],
            ];
        })->all();
    }

    private function getClimateZones(Collection $collection): array
    {
        return $collection->map(function ($item, $key) {
            /** @var StationClimateZone $stationClimateZone */
            $stationClimateZone = $item;

            return [
                "__custom:wmdr\\:ClimateZone:{$key}" => [
                    "__custom:wmdr\\:climateZone:{$key}" => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                            'xlink:href' => "http://codes.wmo.int/wmdr/ClimateZone/{$stationClimateZone->climateZone?->notation}",
                        ],
                    ],
                    "__custom:wmdr\\:validPeriod:{$key}" => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                        ],
                        "__custom:gml\\:TimePeriod:{$key}" => [
                            "__custom:gml\\:beginPosition:{$key}" => ! empty($stationClimateZone->from) ? date_format($stationClimateZone->from, 'Y-m-d\TH:i:s\Z') : '',
                            "__custom:gml\\:endPosition:{$key}" => ! empty($stationClimateZone->to) ? date_format($stationClimateZone->to, 'Y-m-d\TH:i:s\Z') : '',
                        ],
                    ],
                ],
            ];
        })->all();
    }

    private function getObservations(Collection $collection): array
    {
        return $collection->map(function ($item, $key) {
            /** @var Observation $observation */
            $observation = $item;

            /** @var Collection $observationPrograms */
            $observationPrograms = $observation->load('programs')->programs;

            /** @var ?Collection $programs */
            $programs = empty($observationPrograms->all()) ? '' : $observationPrograms->map(function ($item, $key) {
                /** @var Program $program */
                $program = $item;
                $program->loadMissing([
                    'programType',
                ]);

                return [
                    '_attributes' => [
                        'xlink:type' => 'simple',
                        'xlink:href' => "http://codes.wmo.int/wmdr/ProgramAffiliation/{$program->programType?->notation}",
                    ],
                ];
            })->all();

            /** @var Collection $observationDeployments */
            $observationDeployments = $observation->loadMissing([
                'deployments',
                'stations',
                'observedVariable',
            ])->deployments;

            $deployments = empty($observationDeployments->all()) ? '' : $observationDeployments->map(function ($item, $key) {
                /** @var Deployment $deployment */
                $deployment = $item;

                /** @var Instrument $instrument */
                $instrument = $deployment->instrument;

                /** @var Collection $deploymentDataGenerations */
                $deploymentDataGenerations = $deployment->dataGenerations;

                /** @var string|array $dataGenerations */
                $dataGenerations = empty($deploymentDataGenerations->all()) ? '' : $deploymentDataGenerations->map(function ($item, $key) {
                    /** @var DataGeneration $dataGeneration */
                    $dataGeneration = $item;

                    /** @var ?Reporting $reporting */
                    $reporting = $dataGeneration->reporting;

                    /** @var string|array $schedule */
                    $schedule = empty($reporting) ? '' : [
                        "__custom:wmdr\\:startMonth:{$key}" => intval(Carbon::parse($reporting->schedule?->periodOfReporting?->month?->from?->value)->format('m')),
                        "__custom:wmdr\\:endMonth:{$key}" => intval(Carbon::parse($reporting->schedule?->periodOfReporting?->month?->to?->value)->format('m')),
                        "__custom:wmdr\\:startWeekday:{$key}" => intval(Carbon::parse($reporting->schedule?->periodOfReporting?->day?->from?->value)->dayOfWeekIso),
                        "__custom:wmdr\\:endWeekday:{$key}" => intval(Carbon::parse($reporting->schedule?->periodOfReporting?->day?->to?->value)->dayOfWeekIso),
                        "__custom:wmdr\\:startHour:{$key}" => intval($reporting->schedule?->periodOfReporting?->time?->from?->value),
                        "__custom:wmdr\\:endHour:{$key}" => intval($reporting->schedule?->periodOfReporting?->time?->to?->value),
                        "__custom:wmdr\\:startMinute:{$key}" => 0,
                        "__custom:wmdr\\:endMinute:{$key}" => $reporting->schedule?->reportingInterval,
                        "__custom:wmdr\\:diurnalBaseTime:{$key}" => Carbon::parse($reporting->schedule?->diurnalBaseTime)->format('H:i:s\Z'),
                    ];

                    $arr = [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                        ],
                        "__custom:wmdr\\:DataGeneration:{$key}" => [
                            "__custom:gml\\:boundedBy:{$key}" => [
                                '_attributes' => [
                                    'xsi:nil' => 'true',
                                ],
                            ],
                            "__custom:wmdr\\:validPeriod:{$key}" => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                ],
                                "__custom:gml\\:TimePeriod:{$key}" => [
                                    "__custom:gml\\:beginPosition:{$key}" => ! empty($dataGeneration->from) ? date_format($dataGeneration->from, 'Y-m-d\TH:i:s\Z') : '',
                                    "__custom:gml\\:endPosition:{$key}" => ! empty($dataGeneration->to) ? date_format($dataGeneration->to, 'Y-m-d\TH:i:s\Z') : '',
                                ],
                            ],
                            "__custom:wmdr\\:schedule:{$key}" => [
                                "__custom:wmdr\\:Schedule:{$key}" => $schedule,
                            ],
                            "__custom:wmdr\\:sampling:{$key}" => [
                                "__custom:wmdr\\:Sampling:{$key}" => '',
                            ],
                            "__custom:wmdr\\:reporting:{$key}" => [
                                "__custom:wmdr\\:Reporting:{$key}" => [
                                    "__custom:wmdr\\:internationalExchange:{$key}" => json_encode($reporting?->schedule?->isUsedForInternationalReporting),
                                    "__custom:wmdr\\:uom:{$key}" => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                            'xlink:href' => "http://codes.wmo.int/wmdr/unit/{$reporting?->measurementUnit?->notation}",
                                        ],
                                    ],
                                    "__custom:wmdr\\:temporalReportingInterval:{$key}" => DataHelper::secondsToInterval($reporting?->spatial_reporting_interval * 60),
                                    "__custom:wmdr\\:timeStampMeaning:{$key}" => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                            'xlink:href' => "http://codes.wmo.int/wmdr/TimestampMeaning/{$reporting?->timestampMeaning?->notation}",
                                        ],
                                    ],
                                    "__custom:wmdr\\:dataPolicy:{$key}" => [
                                        "__custom:wmdr\\:DataPolicy:{$key}" => [
                                            "__custom:wmdr\\:dataPolicy:{$key}" => [
                                                '_attributes' => [
                                                    'xlink:type' => 'simple',
                                                    'xlink:href' => "http://codes.wmo/int/wmdr/DataPolicy/{$reporting?->dataPolicy?->notation}",
                                                ],
                                            ],
                                            "__custom:wmdr\\:attribution:{$key}" => [
                                                "__custom:wmdr\\:Attribution:{$key}" => [
                                                    "__custom:wmdr\\:originator:{$key}" => [
                                                        "__custom:gmd\\:CI_ResponsibleParty:{$key}" => [
                                                            "__custom:gmd\\:role:{$key}" => '',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                    "__custom:wmdr\\:referenceTimeSource:{$key}" => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                        ],
                                    ],
                                    "__custom:wmdr\\:levelOfData:{$key}" => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                        ],
                                    ],
                                    "__custom:wmdr\\:dataFormat:{$key}" => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ];

                    if (! empty($reporting->timeliness)) {
                        // @phpstan-ignore-next-line
                        $arr["__custom:wmdr\\:DataGeneration:{$key}"]["__custom:wmdr\\:reporting:{$key}"]["__custom:wmdr\\:Reporting:{$key}"]["__custom:wmdr\\:timeliness:{$key}"] = DataHelper::secondsToInterval((int) $reporting->timeliness * 60);
                    }

                    return $arr;
                })->all();

                return [
                    '_attributes' => [
                        'xlink:type' => 'simple',
                    ],
                    "__custom:wmdr\\:Process:{$key}" => [
                        "__custom:gml\\:boundedBy:{$key}" => [
                            '_attributes' => [
                                'xsi:nil' => 'true',
                            ],
                        ],
                        "__custom:wmdr\\:deployment:{$key}" => [
                            '_attributes' => [
                                'xlink:type' => 'simple',
                            ],
                            "__custom:wmdr\\:Deployment:{$key}" => [
                                "__custom:gml\\:boundedBy:{$key}" => [
                                    '_attributes' => [
                                        'xsi:nil' => 'true',
                                    ],
                                ],
                                "__custom:wmdr\\:deployedEquipment:{$key}" => [
                                    '_attributes' => [
                                        'xlink:type' => 'simple',
                                    ],
                                    "__custom:wmdr\\:Equipment:{$key}" => [
                                        "__custom:gml\\:identifier:{$key}" => [
                                            '_attributes' => [
                                                'codeSpace' => "http://codes.wmo.int/wmdr/ObservedVariableAtmosphere/{$deployment->observation?->observed_variable_id}",
                                            ],
                                        ],
                                        "__custom:gml\\:boundedBy:{$key}" => [
                                            '_attributes' => [
                                                'xsi:nil' => 'true',
                                            ],
                                        ],
                                        "__custom:wmdr\\:responsibleParty:{$key}" => [
                                            "__custom:wmdr\\:ResponsibleParty:{$key}" => [
                                                "__custom:wmdr\\:responsibleParty:{$key}" => [
                                                    "__custom:gmd\\:CI_ResponsibleParty:{$key}" => [
                                                        "__custom:gmd\\:role:{$key}" => '',
                                                    ],
                                                ],
                                            ],
                                        ],
                                        "__custom:wmdr\\:geospatialLocation:{$key}" => [
                                            "__custom:wmdr\\:GeospatialLocation:{$key}" => [
                                                "__custom:wmdr\\:geoLocation:{$key}" => [
                                                    "__custom:gml\\:Point:{$key}" => [
                                                        "__custom:gml\\:pos:{$key}" => "{$instrument->coordinate?->geo_location->getLat()} {$instrument->coordinate?->geo_location->getLng()}",
                                                    ],
                                                ],
                                                "__custom:wmdr\\:validPeriod:{$key}" => [
                                                    '_attributes' => [
                                                        'xlink:type' => 'simple',
                                                    ],
                                                    "__custom:gml\\:TimePeriod:{$key}" => [
                                                        "__custom:gml\\:beginPosition:{$key}" => ! empty($instrument->coordinate->from) ? date_format($instrument->coordinate->from, 'Y-m-d\TH:i:s\Z') : '',
                                                        "__custom:gml\\:endPosition:{$key}" => ! empty($instrument->coordinate->to) ? date_format($instrument->coordinate->to, 'Y-m-d\TH:i:s\Z') : '',
                                                    ],
                                                ],
                                            ],
                                        ],
                                        "__custom:wmdr\\:manufacturer:{$key}" => $instrument->manufacturer?->name,
                                        "__custom:wmdr\\:model:{$key}" => $instrument->instrumentModel?->name,
                                        "__custom:wmdr\\:observingMethod:{$key}" => [
                                            '_attributes' => [
                                                'xlink:type' => 'simple',
                                                'xlink:href' => "http://codes.wmo.int/wmdr/ObservingMethodAtmosphere/{$instrument->observing_method_id}",
                                            ],
                                        ],
                                        "__custom:wmdr\\:equipmentLog:{$key}" => [
                                            '_attributes' => [
                                                'xlink:type' => 'simple',
                                            ],
                                            "__custom:wmdr\\:EquipmentLog:{$key}" => [
                                                "__custom:gml\\:boundedBy:{$key}" => [
                                                    '_attributes' => [
                                                        'xsi:nil' => 'true',
                                                    ],
                                                ],
                                                "__custom:wmdr\\:equipment:{$key}" => [
                                                    '_attributes' => [
                                                        'xlink:type' => 'simple',
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                                "__custom:wmdr\\:dataGeneration:{$key}" => $dataGenerations,
                                "__custom:wmdr\\:validPeriod:{$key}" => [
                                    '_attributes' => [
                                        'xlink:type' => 'simple',
                                    ],
                                    "__custom:gml\\:TimePeriod:{$key}" => [
                                        "__custom:gml\\:beginPosition:{$key}" => ! empty($deployment->from) ? date_format($deployment->from, 'Y-m-d\TH:i:s\Z') : '',
                                        "__custom:gml\\:endPosition:{$key}" => ! empty($deployment->to) ? date_format($deployment->to, 'Y-m-d\TH:i:s\Z') : '',
                                    ],
                                ],
                                "__custom:wmdr\\:heightAboveLocalReferenceSurface:{$key}" => [
                                    '_attributes' => [
                                        'uom' => 'm',
                                    ],
                                    'value' => '2.0',
                                ],
                                "__custom:wmdr\\:localReferenceSurface:{$key}" => [
                                    '_attributes' => [
                                        'xlink:type' => 'simple',
                                        'xlink:href' => "http://codes.wmo.int/wmdr/ReferenceSurfaceType/{$deployment->referenceSurfaceType?->notation}/",
                                    ],
                                ],
                                "__custom:wmdr\\:applicationArea:{$key}" => [
                                    '_attributes' => [
                                        'xlink:type' => 'simple',
                                    ],
                                ],
                                "__custom:wmdr\\:sourceOfObservation:{$key}" => [
                                    '_attributes' => [
                                        'xlink:type' => 'simple',
                                        'xlink:href' => "http://codes.wmo.int/wmdr/SourceOfObservation/{$deployment->sourceOfObservation?->notation}/",
                                    ],
                                ],
                                "__custom:wmdr\\:exposure:{$key}" => [
                                    '_attributes' => [
                                        'xlink:type' => 'simple',
                                    ],
                                ],
                                "__custom:wmdr\\:representativeness:{$key}" => [
                                    '_attributes' => [
                                        'xlink:type' => 'simple',
                                        'xlink:href' => "http://codes.wmo.int/wmdr/Representativeness/{$deployment->representativeness?->notation}/",
                                    ],
                                ],
                            ],
                        ],
                    ],
                ];
            })->all();

            return [
                '_attributes' => [
                    'xlink:type' => 'simple',
                ],
                "__custom:wmdr\\:ObservingCapability:{$key}" => [
                    "__custom:gml\\:boundedBy:{$key}" => [
                        '_attributes' => [
                            'xsi:nil' => 'true',
                        ],
                    ],
                    "__custom:wmdr\\:facility:{$key}" => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                            // @phpstan-ignore-next-line
                            'xlink:href' => "http://codes.wmo.int/wmdr/{$observation->stations->first()?->wigos->getData()->toString()}",
                        ],
                    ],
                    "__custom:wmdr\\:programAffiliation:{$key}" => $programs,
                    "__custom:wmdr\\:observation:{$key}" => [
                        '_attributes' => [
                            'xlink:type' => 'simple',
                        ],
                        "__custom:om\\:OM_Observation:{$key}" => [
                            "__custom:gml\\:boundedBy:{$key}" => [
                                '_attributes' => [
                                    'xsi:nil' => 'true',
                                ],
                            ],
                            "__custom:om\\:type:{$key}" => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                    'xlink:href' => 'http://codes.wmo.int/wmdr/Geometry/point',
                                ],
                            ],
                            "__custom:om\\:metadata:{$key}" => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                ],
                                "__custom:gmd\\:MD_Metadata:{$key}" => [
                                    "__custom:gmd\\:contact:{$key}" => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                        ],
                                        "__custom:gmd\\:CI_ResponsibleParty:{$key}" => [
                                            "__custom:gmd\\:role:{$key}" => '',
                                        ],
                                    ],
                                    "__custom:gmd\\:dateStamp:{$key}" => [
                                        "__custom:gco\\:Date:{$key}" => [
                                            '_attributes' => [
                                                'xsi:nil' => 'true',
                                            ],
                                        ],
                                    ],
                                    "__custom:gmd\\:identificationInfo:{$key}" => [
                                        '_attributes' => [
                                            'xlink:type' => 'simple',
                                        ],
                                    ],
                                ],
                            ],
                            "__custom:om\\:phenomenonTime:{$key}" => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                ],
                            ],
                            "__custom:om\\:resultTime:{$key}" => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                ],
                            ],
                            "__custom:om\\:procedure:{$key}" => $deployments,
                            "__custom:om\\:observedProperty:{$key}" => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                    'xlink:href' => "http://codes.wmo.int/wmdr/ObservedVariableAtmosphere/{$observation->observedVariable?->id}",
                                ],
                            ],
                            "__custom:om\\:featureOfInterest:{$key}" => [
                                '_attributes' => [
                                    'xsi:nil' => 'true',
                                ],
                            ],
                            "__custom:om\\:result:{$key}" => [
                                '_attributes' => [
                                    'xlink:type' => 'simple',
                                ],
                                "__custom:wmdr\\:ResultSet:{$key}" => [
                                    "__custom:wmdr\\:distributionInfo:{$key}" => [
                                        "__custom:gmd\\:MD_Distribution:{$key}" => [
                                            "__custom:gmd\\:distributor:{$key}" => [
                                                '_attributes' => [
                                                    'xlink:type' => 'simple',
                                                ],
                                                "__custom:gmd\\:MD_Distributor:{$key}" => [
                                                    "__custom:gmd\\:distributorContact:{$key}" => [
                                                        '_attributes' => [
                                                            'xlink:type' => 'simple',
                                                        ],
                                                        "__custom:gmd\\:CI_ResponsibleParty:{$key}" => [
                                                            "__custom:gmd\\:role:{$key}" => '',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ];
        })->all();
    }
}
