<?php

declare(strict_types=1);

namespace App\Domains\Station\Data;

use App\Domains\Station\Models\Wigos\Wigos;
use App\Domains\UnitType\Models\UsageType\UsageType;
use Illuminate\Support\Str;
use Spatie\LaravelData\Data;

class WigosData extends Data
{
    /** @var string WIGOS_IDENTIFIER */
    public const WIGOS_IDENTIFIER = '0';

    /** @var string ISSUER_IDENTIFIER */
    public const ISSUER_IDENTIFIER = '360';

    public function __construct(
        public string $wigosIdentifier,
        public string $issuerIdentifier,
        public ?string $usageType,
        public string $sequence,
    ) {
    }

    public static function fromModel(Wigos $wigos): self
    {
        // /** @var UsageType $usageType */
        // $usageType = $wigos->usageType;

        return new self(
            empty($wigos->wigos_identifier) ? WigosData::WIGOS_IDENTIFIER : strval($wigos->wigos_identifier),
            empty($wigos->issuer_identifier) ? WigosData::ISSUER_IDENTIFIER : strval($wigos->issuer_identifier),
            strval($wigos->usage_type_id),
            Str::padLeft(strval($wigos->sequence), 5, '0')
        );
    }

    public static function fromString(string $string): self
    {
        [
            $wigosIdentifier,
            $issuerIdentifier,
            $usageType,
            $sequence
        ] = explode('-', $string);

        return new self(
            $wigosIdentifier,
            $issuerIdentifier,
            $usageType,
            $sequence
        );
    }

    public function toString(): string
    {
        return implode('-', $this->transform());
    }
}
