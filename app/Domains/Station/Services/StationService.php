<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Location\Models\Address\Address;
use App\Domains\Location\Models\Country\Country;
use App\Domains\Location\Models\PostalCode\PostalCode;
use App\Domains\Location\Models\Province\Province;
use App\Domains\Location\Models\Village\Village;
use App\Domains\Location\Services\CoordinateService;
use App\Domains\Reference\Services\ContactService;
use App\Domains\Station\Models\Program\Program;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationCountry;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\QueryBuilder\QueryBuilder;

class StationService
{
    /**
     * Service Injection
     *
     * @param  ContactService  $contactService
     * @param  CoordinateService  $coordinateService
     * @param  ObservationService  $observationService
     * @param  StationAliasService  $stationAliasService
     * @param  StationBibliographyService  $stationBibliographyService
     * @param  StationClimateZoneService  $stationClimateZoneService
     * @param  StationCountryService  $stationCountryService
     * @param  StationMediaService  $stationMediaService
     * @param  StationPlatformEventLogbookService  $stationPlatformEventLogbookService
     * @param  StationPopulationService  $stationPopulationService
     * @param  StationProgramService  $stationProgramService
     * @param  StationSiteDescriptionService  $stationSiteDescriptionService
     * @param  StationSupervisingOrganizationService  $stationSupervisingOrganizationService
     * @param  StationSurfaceCoverService  $stationSurfaceCoverService
     * @param  StationSurfaceRoughnessTypeService  $stationSurfaceRoughnessTypeService
     * @param  StationTimezoneService  $stationTimezoneService
     * @param  StationTopographyBathymetryService  $stationTopographyBathymetryService
     */
    public function __construct(
        public ContactService $contactService,
        public CoordinateService $coordinateService,
        public ObservationService $observationService,
        public StationAliasService $stationAliasService,
        public StationBibliographyService $stationBibliographyService,
        public StationClimateZoneService $stationClimateZoneService,
        public StationCountryService $stationCountryService,
        public StationMediaService $stationMediaService,
        public StationPlatformEventLogbookService $stationPlatformEventLogbookService,
        public StationPopulationService $stationPopulationService,
        public StationProgramService $stationProgramService,
        public StationSiteDescriptionService $stationSiteDescriptionService,
        public StationSupervisingOrganizationService $stationSupervisingOrganizationService,
        public StationSurfaceCoverService $stationSurfaceCoverService,
        public StationSurfaceRoughnessTypeService $stationSurfaceRoughnessTypeService,
        public StationTimezoneService $stationTimezoneService,
        public StationTopographyBathymetryService $stationTopographyBathymetryService,
    ) {
    }

    /**
     * Get Paginated Result for Station
     *
     * @return LengthAwarePaginator
     */
    public function queryBuilder(): LengthAwarePaginator
    {
        return QueryBuilder::for(Station::class)
            ->allowedFields([
                'id',
                'name',
                'identifier',
                'date_established',
                'date_closed',
                'wigos_id',
                'wmo_region_type_id',
                'station_local_type_id',
                'usage_type_id',
                'station_type_id',
                'station_url',
                'other_url',
                'created_at',
                'updated_at',
                'created_by',
                'updated_by',
                'address.postalCode.village.district.city.province.name',
                'address.postalCode.village.district.city.name',
                'address.postalCode.village.district.name',
                'address.postalCode.village.name',
                'address.postalCode.postal_code',
                'address.address',
            ])
            ->allowedFilters([
                'name',
                'address.address',
                'station_url',
                'other_url',
                'identifier',
                AllowedFilter::exact('id'),
                AllowedFilter::exact('usage_type_id'),
                AllowedFilter::exact('station_type_id'),
                AllowedFilter::exact('wigos_id'),
                AllowedFilter::exact('wmo_region_type_id'),
                AllowedFilter::exact('address.id'),
                AllowedFilter::exact('created_by'),
                AllowedFilter::exact('updated_by'),
                AllowedFilter::exact('id'),
                AllowedFilter::exact('province_id'),
                AllowedFilter::exact('organizations.id'),
                AllowedFilter::exact('users.id'),
                AllowedFilter::exact('users.parent.id'),
                // Todo - create scope before, after, between, exact for date
                // 'date_established',
                // 'date_closed',
                // 'created_at',
                // 'updated_at',
            ])
            ->allowedIncludes([
                'users',
                'users.contact',
                AllowedInclude::count('usersCount'),
            ])
            ->allowedSorts(['id', 'name', 'created_at'])
            ->with([
                'stationAliases',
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
            ])
            ->jsonPaginate();
    }

    /**
     * Create new Station
     *
     * @param  mixed  $validated
     * @return Station
     */
    public function createNew(mixed $validated): Station
    {
        $station = Station::create([
            'name' => $validated['name'],
            'identifier' => $validated['identifier'],
            'date_established' => $validated['date_established'] ?? null,
            'date_closed' => $validated['date_closed'] ?? null,
            'wigos_id' => $validated['wigos_id'] ?? null,
            'wmo_region_type_id' => $validated['wmo_region_type_id'] ?? null,
            'station_local_type_id' => $validated['station_local_type_id'] ?? null,
            'usage_type_id' => $validated['usage_type_id'] ?? null,
            'station_type_id' => $validated['station_type_id'] ?? null,
            'station_url' => $validated['station_url'] ?? null,
            'other_url' => $validated['other_url'] ?? null,
        ]);

        $station->save();

        // StationAlias
        if (
            array_key_exists('station_aliases', $validated) &&
            count($validated['station_aliases']) > 0
        ) {
            $this->stationAliasService->bulkCreate($validated['station_aliases'], $station);
        }

        /** @var Country $country */
        $country = Country::where('name', 'ilike', 'Indonesia')->first();

        // Country territory
        StationCountry::create([
            'country_id' => $country->id,
            'station_id' => $station->id,
            'from' => now(),
        ]);

        // StationUsage
        if (
            array_key_exists('station_usage', $validated) &&
            count($validated['station_usage']) > 0
        ) {
            $station->stationUsages()->sync($validated['station_usage']);
        }

        // StationCoordinator
        if (array_key_exists('station_coordinator', $validated)) {
            $station->stationCoordinators()->sync($validated['station_coordinator']);
        }

        // Coordinates
        if (
            array_key_exists('coordinates', $validated) &&
            count($validated['coordinates']) > 0
        ) {
            $this->coordinateService->sync($validated['coordinates'], $station);
        }

        // StationTimezone
        if (
            array_key_exists('timezones', $validated) &&
            count($validated['timezones']) > 0
        ) {
            $this->stationTimezoneService->bulkCreate($validated['timezones'], $station);
        }

        // StationSupervisingOrganization
        if (
            array_key_exists('supervising_organizations', $validated) &&
            count($validated['supervising_organizations']) > 0
        ) {
            $this->stationSupervisingOrganizationService->bulkCreate($validated['supervising_organizations'], $station);
        }

        // StationSiteDescription
        if (
            array_key_exists('site_descriptions', $validated) &&
            count($validated['site_descriptions']) > 0
        ) {
            $this->stationSiteDescriptionService->bulkCreate($validated['site_descriptions'], $station);
        }

        // StationClimateZone
        if (
            array_key_exists('climate_zones', $validated) &&
            count($validated['climate_zones']) > 0
        ) {
            $this->stationClimateZoneService->bulkCreate($validated['climate_zones'], $station);
        }

        // StationSurfaceCover
        if (
            array_key_exists('predominant_surface_covers', $validated) &&
            count($validated['predominant_surface_covers']) > 0
        ) {
            $this->stationSurfaceCoverService->bulkCreate($validated['predominant_surface_covers'], $station);
        }

        // StationSurfaceRoughnessType
        if (
            array_key_exists('surface_roughnesses', $validated) &&
            count($validated['surface_roughnesses']) > 0
        ) {
            $this->stationSurfaceRoughnessTypeService->bulkCreate($validated['surface_roughnesses'], $station);
        }

        // StationTopographyBathymetry
        if (
            array_key_exists('topography_bathymetries', $validated) &&
            count($validated['topography_bathymetries']) > 0
        ) {
            $this->stationTopographyBathymetryService->bulkCreate($validated['topography_bathymetries'], $station);
        }

        // StationPopulation
        if (
            array_key_exists('populations', $validated) &&
            count($validated['populations']) > 0
        ) {
            $this->stationPopulationService->bulkCreate($validated['populations'], $station);
        }

        // StationPlatformEventLogbook
        if (
            array_key_exists('platform_event_logbooks', $validated) &&
            count($validated['platform_event_logbooks']) > 0
        ) {
            $this->stationPlatformEventLogbookService->bulkCreate($validated['platform_event_logbooks'], $station);
        }

        // Photo Gallery
        if (
            array_key_exists('photo_gallery', $validated) &&
            count($validated['photo_gallery']) > 0
        ) {
            foreach ($validated['photo_gallery'] as $photo) {
                if ($photo['photo'] !== null) {
                    $this->stationMediaService->createNewPhoto($photo, $station, 'photo_gallery');
                }
            }
        }

        // Address
        if (
            array_key_exists('address', $validated) ||
            array_key_exists('postal_code_id', $validated) ||
            array_key_exists('village_id', $validated) ||
            array_key_exists('district_id', $validated) ||
            array_key_exists('city_id', $validated) ||
            array_key_exists('province_id', $validated)
        ) {
            /** @var Address $address */
            $address = new Address();

            if (array_key_exists('address', $validated)) {
                $address->address = $validated['address'];
            }

            if (
                array_key_exists('village_id', $validated) &&
                $validated['village_id'] !== null
            ) {
                /** @var Village $village */
                $village = Village::find($validated['village_id']);

                /** @var PostalCode $postalCode */
                $postalCode = $village->postalCode;

                /** @var Province $province */
                $province = $village->province;

                $address->postal_code_id = $postalCode->id;
                $address->village_id = $village->id;
                $station->province_id = $province->id;
                $station->address()->save($address);
                $station->save();
            }

            if (array_key_exists('province_id', $validated)) {
                if (
                    ((
                        array_key_exists('village_id', $validated) &&
                        $validated['village_id'] === null
                    ) || (empty($validated['village_id']))) &&
                    $validated['province_id'] !== null
                ) {
                    $station->province_id = $validated['province_id'];
                    $station->save();
                }
            }

            if (array_key_exists('city_id', $validated)) {
                if (
                    ((
                        array_key_exists('village_id', $validated) &&
                        $validated['village_id'] === null
                    ) || (empty($validated['village_id']))) &&
                    $validated['city_id'] !== null
                ) {
                    $address->city_id = $validated['city_id'];
                    $station->address()->save($address);
                }
            }

            if (array_key_exists('district_id', $validated)) {
                if (
                    ((
                        array_key_exists('village_id', $validated) &&
                        $validated['village_id'] === null
                    ) || (empty($validated['village_id']))) &&
                    $validated['district_id'] !== null
                ) {
                    $address->district_id = $validated['district_id'];
                    $station->address()->save($address);
                }
            }
        }

        // Program
        if (
            array_key_exists('program_network_affiliations', $validated) &&
            count($validated['program_network_affiliations']) > 0
        ) {
            foreach ($validated['program_network_affiliations'] as $data) {
                /** @var Program $program */
                $program = $this->stationProgramService->create($data);
                $station->programs()->attach($program->id);
            }
        }

        // Observation
        if (
            array_key_exists('observations', $validated) &&
            count($validated['observations']) > 0
        ) {
            foreach ($validated['observations'] as $observation) {
                $this->observationService->create($observation, $station);
            }
        }

        // Contact
        if (
            array_key_exists('contacts', $validated) &&
            count($validated['contacts']) > 0
        ) {
            $this->contactService->sync($validated['contacts'], $station);
        }

        // Bibliography
        if (
            array_key_exists('bibliographic_references', $validated) &&
            $validated['bibliographic_references']['bibtex'] !== null
        ) {
            $this->stationBibliographyService->createNew($validated['bibliographic_references'], $station);
        }

        // Document
        if (
            array_key_exists('documents', $validated) &&
            count($validated['documents']) > 0
        ) {
            foreach ($validated['documents'] as $document) {
                if ($document['document'] !== null) {
                    $this->stationMediaService->createNewDocument($document, $station);
                }
            }
        }

        return $station;
    }

    /**
     * Update Station
     *
     * @param  mixed  $validated
     * @return Station
     */
    public function update(Station $station, mixed $validated): Station
    {
        $station->name = array_key_exists('name', $validated) ? $validated['name'] : $station->name;
        $station->identifier = array_key_exists('identifier', $validated) ? $validated['identifier'] : $station->identifier;
        $station->date_established = array_key_exists('date_established', $validated) ? $validated['date_established'] : $station->date_established;
        $station->date_closed = array_key_exists('date_closed', $validated) ? $validated['date_closed'] : $station->date_closed;
        $station->wmo_region_type_id = array_key_exists('wmo_region_type_id', $validated) ? $validated['wmo_region_type_id'] : $station->wmo_region_type_id;
        $station->station_local_type_id = array_key_exists('station_local_type_id', $validated) ? $validated['station_local_type_id'] : $station->station_local_type_id;
        $station->usage_type_id = array_key_exists('usage_type_id', $validated) ? $validated['usage_type_id'] : $station->usage_type_id;
        $station->station_type_id = array_key_exists('station_type_id', $validated) ? $validated['station_type_id'] : $station->station_type_id;
        $station->station_url = array_key_exists('station_url', $validated) ? $validated['station_url'] : $station->station_url;
        $station->other_url = array_key_exists('other_url', $validated) ? $validated['other_url'] : $station->other_url;

        if ($station->isDirty()) {
            $station->save();
        }

        // StationAlias
        if (
            array_key_exists('station_aliases', $validated) &&
            count($validated['station_aliases']) > 0
        ) {
            $this->stationAliasService->sync($validated['station_aliases'], $station);
        }

        // Country territory
        if (
            array_key_exists('country_territories', $validated) &&
            count($validated['country_territories']) > 0
        ) {
            $this->stationCountryService->sync($validated['country_territories'], $station);
        }

        // StationUsage
        if (
            array_key_exists('station_usage', $validated) &&
            count($validated['station_usage']) > 0
        ) {
            $station->stationUsages()->sync($validated['station_usage']);
        }

        // StationCoordinator
        if (array_key_exists('station_coordinator', $validated)) {
            $station->stationCoordinators()->sync($validated['station_coordinator']);
        }

        // Coordinates
        if (
            array_key_exists('coordinates', $validated) &&
            count($validated['coordinates']) > 0
        ) {
            $this->coordinateService->sync($validated['coordinates'], $station);
        }

        // StationTimezone
        if (
            array_key_exists('timezones', $validated) &&
            count($validated['timezones']) > 0
        ) {
            $this->stationTimezoneService->sync($validated['timezones'], $station);
        }

        // StationSupervisingOrganization
        if (
            array_key_exists('supervising_organizations', $validated) &&
            count($validated['supervising_organizations']) > 0
        ) {
            $this->stationSupervisingOrganizationService->sync($validated['supervising_organizations'], $station);
        }

        // StationSiteDescription
        if (
            array_key_exists('site_descriptions', $validated) &&
            count($validated['site_descriptions']) > 0
        ) {
            $this->stationSiteDescriptionService->sync($validated['site_descriptions'], $station);
        }

        // StationClimateZone
        if (
            array_key_exists('climate_zones', $validated) &&
            count($validated['climate_zones']) > 0
        ) {
            $this->stationClimateZoneService->sync($validated['climate_zones'], $station);
        }

        // StationSurfaceCover
        if (
            array_key_exists('predominant_surface_covers', $validated) &&
            count($validated['predominant_surface_covers']) > 0
        ) {
            $this->stationSurfaceCoverService->sync($validated['predominant_surface_covers'], $station);
        }

        // StationSurfaceRoughnessType
        if (
            array_key_exists('surface_roughnesses', $validated) &&
            count($validated['surface_roughnesses']) > 0
        ) {
            $this->stationSurfaceRoughnessTypeService->sync($validated['surface_roughnesses'], $station);
        }

        // StationTopographyBathymetry
        if (
            array_key_exists('topography_bathymetries', $validated) &&
            count($validated['topography_bathymetries']) > 0
        ) {
            $this->stationTopographyBathymetryService->sync($validated['topography_bathymetries'], $station);
        }

        // StationPopulation
        if (
            array_key_exists('populations', $validated) &&
            count($validated['populations']) > 0
        ) {
            $this->stationPopulationService->sync($validated['populations'], $station);
        }

        // StationPlatformEventLogbook
        if (
            array_key_exists('platform_event_logbooks', $validated) &&
            count($validated['platform_event_logbooks']) > 0
        ) {
            $this->stationPlatformEventLogbookService->sync($validated['platform_event_logbooks'], $station);
        }

        // Photo Gallery
        if (array_key_exists('photo_gallery', $validated)) {
            $this->stationMediaService->syncPhoto($validated['photo_gallery'], $station, 'photo_gallery');
        }

        // Address
        if (
            array_key_exists('address', $validated) ||
            array_key_exists('postal_code_id', $validated) ||
            array_key_exists('village_id', $validated)
        ) {
            /** @var Address $address */
            $address = empty($station->address) ? new Address() : $station->address;

            if (array_key_exists('address', $validated)) {
                $address->address = $validated['address'];
            }

            if (
                array_key_exists('village_id', $validated) &&
                $validated['village_id'] !== null
            ) {
                /** @var Village $village */
                $village = Village::find($validated['village_id']);

                /** @var PostalCode $postalCode */
                $postalCode = $village->postalCode;

                /** @var Province $province */
                $province = $village->province;

                $address->postal_code_id = $postalCode->id;
                $address->village_id = $village->id;
                $station->province_id = $province->id;
                $station->address()->save($address);
                $station->save();
            }

            if (array_key_exists('province_id', $validated)) {
                if (
                    ((
                        array_key_exists('village_id', $validated) &&
                        $validated['village_id'] === null
                    ) || (empty($validated['village_id']))) &&
                    $validated['province_id'] !== null
                ) {
                    $station->province_id = $validated['province_id'];
                    $station->save();
                }
            }

            if (array_key_exists('city_id', $validated)) {
                if (
                    ((
                        array_key_exists('village_id', $validated) &&
                        $validated['village_id'] === null
                    ) || (empty($validated['village_id']))) &&
                    $validated['city_id'] !== null
                ) {
                    $address->city_id = $validated['city_id'];
                    $station->address()->save($address);
                }
            }

            if (array_key_exists('district_id', $validated)) {
                if (
                    ((
                        array_key_exists('village_id', $validated) &&
                        $validated['village_id'] === null
                    ) || (empty($validated['village_id']))) &&
                    $validated['district_id'] !== null
                ) {
                    $address->district_id = $validated['district_id'];
                    $station->address()->save($address);
                }
            }
        }

        // Program
        if (
            array_key_exists('program_network_affiliations', $validated) &&
            count($validated['program_network_affiliations']) > 0
        ) {
            $this->stationProgramService->sync($validated['program_network_affiliations'], $station);
        }

        // Observation
        if (
            array_key_exists('observations', $validated) &&
            count($validated['observations']) > 0
        ) {
            $this->observationService->sync($validated['observations'], $station);
        }

        // Contact
        if (
            array_key_exists('contacts', $validated) &&
            count($validated['contacts']) > 0
        ) {
            $this->contactService->sync($validated['contacts'], $station);
        }

        // Bibliography
        if (
            array_key_exists('bibliographic_reference', $validated) &&
            $validated['bibliographic_reference']
        ) {
            $this->stationBibliographyService->update($validated['bibliographic_reference']);
        }

        // Document
        if (array_key_exists('documents', $validated)) {
            $this->stationMediaService->syncDocument($validated['documents'], $station);
        }

        return $station;
    }

    public function loadForResponse(Station $station): Station
    {
        return $station->load([
            'stationAliases',
            'stationUsages',
            'stationCoordinators',
            'stationType',
            'stationLocalType',
            'usageType',
            'wmoRegionType',
            'address',
            'address.village.district.city',
            'province',
            'media',
            'bibliographies',
            'users',
            'users.contact',
            'observations',
            'stationPlatformEventLogbooks',
            'stationTopographyBathymetries',
            'stationSurfaceRoughnessTypes',
            'stationSurfaceCovers',
            'stationSiteDescriptions',
            'stationSupervisingOrganizations',
            'stationTimezones',
            'coordinates',
            'stationCountries',
            'stationLocalType',
            'stationClimateZones',
            'stationPopulations',
            'programs',
            'observations',
        ]);
    }
}
