<?php

declare(strict_types=1);

namespace App\Support\Facades;

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use JsonException;

class ValidationHelper
{
    /**
     * Normalize incoming request
     *
     * @param  array | string  $arr
     * @return array
     */
    public static function parseRequest(array|string $arr): array
    {
        $rawArr = self::stringToJson($arr);
        $arrFormatted = [];

        if (gettype($rawArr) === 'array' && count($rawArr) > 0) {
            foreach ($rawArr as $item) {
                if (gettype($item) === 'array' && count($item) > 0) {
                    array_push($arrFormatted, ValidationHelper::iterateValue($item));
                }
            }
        }

        return $arrFormatted;
    }

    /**
     * Format string to json
     *
     * @param  array | string  $arr
     * @return mixed
     */
    public static function stringToJson(array|string $arr): mixed
    {
        return gettype($arr) === 'string' ? json_decode($arr, true) : $arr;
    }

    /**
     * Parse string to native date type
     *
     * @param  string  $str
     * @param  string  $format
     * @return string
     */
    public static function parseDate(string $str = '', string $format = 'Y-m-d'): string
    {
        return Carbon::parse($str)->format($format);
    }

    /**
     * Check whether key is type of array
     *
     * @param  mixed  $key
     * @return bool
     */
    private static function isArrayType(mixed $key): bool
    {
        $arrayTypes = [
            'declared_statuses',
            'station_usage',
            // 'station_coordinator',
            'country_territories',
            'coordinates',
            'climate_zones',
            'timezones',
            'supervising_organizations',
            'site_descriptions',
            'predominant_surface_covers',
            'surface_roughnesses',
            'topography_bathymetries',
            'populations',
            'platform_event_logbooks',
            'program_network_affiliations',
            'photo_gallery',
            'observations',
            'programs',
            'deployments',
            'data_urls',
            'photos',
            'coordinates',
            'operating_statuses',
            // 'instrument',
            // 'instrument_specifications',
            'observation_frequency_and_polarization',
            'telecommunication_frequencies',
            'maintenance_logbooks',
            'quality_assurance_logbooks',
            // 'data_generation',
            'time',
            'day',
            'month',
            'attribution',
            'contacts',
            'bibliographic_references',
            'documents',
        ];

        return in_array($key, $arrayTypes, false);
    }

    /**
     * Check whether key is type of date
     *
     * @param  mixed  $key
     * @return bool
     */
    private static function isDateType(mixed $key): bool
    {
        $arrayTypes = [
            'from',
            'to',
            'date_taken',
            'since',
            'until',
            'maintenance_date',
            'diurnal_base_time',
            'year',
        ];

        return in_array($key, $arrayTypes);
    }

    /**
     * Check whether key is type of float
     *
     * @param  mixed  $key
     * @return bool
     */
    private static function isFloatType(mixed $key): bool
    {
        $arrayTypes = [
            'latitude',
            'longitude',
        ];

        return in_array($key, $arrayTypes);
    }

    /**
     * Check whether key is type of integer
     *
     * @param  mixed  $key
     * @return bool
     */
    private static function isIntegerType(mixed $key): bool
    {
        return Str::endsWith($key, '_id') || Str::is('id', $key);
    }

    /**
     * Iterate through value
     *
     * @param  array  $item
     * @return array
     */
    public static function iterateValue(array $item): array
    {
        $newItem = $item;

        foreach ($item as $key => $val) {
            if (self::isArrayType($key)) {
                $valStr = json_encode($val);
                throw_if(gettype($val) === 'string', new JsonException(
                    (string) json_encode([
                        'errors' => [
                            [
                                'key' => 'Invalid Type Error',
                                'value' => "This {$valStr} attribute have to be an array",
                            ],
                        ],
                    ])
                ));

                if (count($val) > 0) {
                    $newItem[$key] = ValidationHelper::parseRequest($val);
                }
            }

            if (
                self::isDateType($key) &&
                $val !== null
            ) {
                $dateVal = '';
                if ($key === 'diurnal_base_time') {
                    $dateVal = self::parseDate($val, 'H:i');
                } elseif ($key === 'year') {
                    $dateVal = self::parseDate($val, 'Y');
                } else {
                    $dateVal = self::parseDate($val);
                }
                $newItem[$key] = $dateVal;
            }

            if (
                self::isFloatType($key) &&
                $val !== null
            ) {
                $floatVal = floatval($val);
                $newItem[$key] = $floatVal;
            }

            if (
                self::isIntegerType($key) &&
                $val !== null
            ) {
                $intVal = intval($val);
                $newItem[$key] = $intVal;
            }

            if (
                $val === 'true' || $val === 'false'
            ) {
                $boolVal = boolval($val);
                $newItem[$key] = $boolVal;
            }
        }

        return $newItem;
    }
}
