<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Resources;

use App\Domains\Location\Http\Resources\CoordinateResource;
use App\Domains\Location\Models\Address\Address;
use App\Domains\Station\Data\WigosData;
use App\Domains\Station\Models\Wigos\Wigos;
use App\Domains\UnitType\Http\Resources\StationLocalTypeResource;
use App\Domains\UnitType\Http\Resources\StationTypeResource;
use App\Domains\UnitType\Http\Resources\UsageTypeResource;
use App\Domains\UnitType\Http\Resources\WmoRegionTypeResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
 * @mixin \App\Domains\Station\Models\Station\Station
 */
class StationShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->loadMissing([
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
            'createdBy',
            'updatedBy',
        ]);

        /** @var Wigos $wigos */
        $wigos = $this->wigos;

        /** @var ?WigosData $wigosData */
        // @phpstan-ignore-next-line
        $wigosData = $wigos?->getData();

        /** @var ?Address $address */
        $address = empty($this->address) ? null : $this->address->loadMissing(
            'village',
            'district',
            'city',
        );

        return [
            'id' => $this->id,
            'name' => $this->name,
            'station_aliases' => StationAliasResource::collection($this->whenLoaded('stationAliases')),
            'date_established' => empty($this->date_established) ? null : date_format($this->date_established, 'Y-m-d'),
            'date_closed' => $this->date_closed,
            'wigos_id' => $wigosData?->toString(),
            'station_url' => $this->station_url,
            'other_url' => $this->other_url,
            'station_local_type_id' => $this->station_local_type_id,
            'station_local_type' => new StationLocalTypeResource($this->whenLoaded('stationLocalType')),
            'usage_type_id' => $this->usage_type_id,
            'usage_type' => new UsageTypeResource($this->whenLoaded('usageType')),
            'wmo_region_type_id' => $this->wmo_region_type_id,
            'wmo_region_type' => new WmoRegionTypeResource($this->whenLoaded('wmoRegionType')),
            'station_type_id' => $this->station_type_id,
            'station_type' => new StationTypeResource($this->whenLoaded('stationType')),
            'identifier' => $this->identifier,
            'station_usage' => $this->whenLoaded('stationUsages'),
            'station_coordinator' => $this->whenLoaded('stationCoordinators', $this->stationCoordinators->first(), []),
            'country_territories' => StationCountryResource::collection($this->whenLoaded('stationCountries')),
            'coordinates' => CoordinateResource::collection($this->whenLoaded('coordinates')),
            'timezones' => StationTimezoneResource::collection($this->whenLoaded('stationTimezones')),
            'supervising_organizations' => StationSupervisingOrganizationResource::collection($this->whenLoaded('stationSupervisingOrganizations')),
            'site_descriptions' => StationSiteDescriptionResource::collection($this->whenLoaded('stationSiteDescriptions')),
            'climate_zones' => StationClimateZoneResource::collection($this->whenLoaded('stationClimateZones')),
            'predominant_surface_covers' => StationSurfaceCoverResource::collection($this->whenLoaded(
                'stationSurfaceCovers',
                $this->stationSurfaceCovers->load('surfaceCoverType', 'surfaceCoverClassification'),
                []
            )),
            'surface_roughnesses' => StationSurfaceRoughnessTypeResource::collection($this->whenLoaded('stationSurfaceRoughnessTypes')),
            'topography_bathymetries' => StationTopographyBathymetryResource::collection($this->whenLoaded('stationTopographyBathymetries')),
            'populations' => StationPopulationResource::collection($this->whenLoaded('stationPopulations')),
            'platform_event_logbooks' => StationPlatformEventLogbookResource::collection($this->whenLoaded('stationPlatformEventLogbooks')),
            'photo_gallery' => $this->whenLoaded(
                'media',
                StationPhotoGalleryResource::collection($this->getMedia('photo_gallery')),
                []
            ),
            'address' => $this->whenLoaded('address', $address?->address, null),
            'province' => $this->whenLoaded('province', $this->province, null),
            'city' => $this->whenLoaded('address', empty($this->village) ? $address?->city : $address?->village?->district?->city, null),
            'district' => $this->whenLoaded('address', empty($this->village) ? $address?->district : $address?->village?->district, null),
            'village' => $this->whenLoaded('address', $address?->village, null),
            'postal_code' => $this->whenLoaded('address', $address?->village?->postalCode?->postal_code, null),
            'program_network_affiliations' => ProgramResource::collection($this->whenLoaded('programs')),
            'observation' => ObservationResource::collection($this->whenLoaded('observations')),
            'documents' => $this->whenLoaded(
                'media',
                $this->getMedia('station_document')->toArray(),
                []
            ),
            'contacts' => StationContactResource::collection($this->whenLoaded('users')),
            'bibliographic_references' => $this->whenLoaded('bibliographies'),
            'progress' => $this->progress,
            'max_level_of_exposure' => $this->max_level_of_exposure,
            'total_instrument' => $this->total_instrument,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_at' => Carbon::parse($this->created_at)->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($this->updated_at)->format('Y-m-d H:i:s'),
        ];
    }
}
