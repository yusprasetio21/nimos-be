<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers;

use App\Domains\Station\Http\Resources\XML\StationXmlResource;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Services\StationService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Spatie\ArrayToXml\ArrayToXml;

class StationXmlController extends Controller
{
    /**
     * Create the controller instance.
     *
     * @return void
     */
    public function __construct(
        public StationService $stationService
    ) {
    }

    public function __invoke(Station $station): Response
    {
        $resource = new StationXmlResource($this->stationService->loadForResponse($station));

        /** @var array $collection */
        $collection = $resource->toArray($station);

        $xml = ArrayToXml::convert(
            array: $collection,
            rootElement: [
                'rootElementName' => 'wmdr:WIGOSMetadataRecord',
                '_attributes' => [
                    'xmlns:gml' => 'http://www.opengis.net/gml/3.2',
                    'xmlns:xlink' => 'http://www.w3.org/1999/xlink',
                    'xmlns:wmdr' => 'http://def.wmo.int/wmdr/2017',
                    'xmlns:gco' => 'http://www.isotc211.org/2005/gco',
                    'xmlns:gmd' => 'http://www.isotc211.org/2005/gmd',
                    'xmlns:ns6' => 'http://def.wmo.int/opm/2013',
                    'xmlns:ns7' => 'http://def.wmo.int/metce/2013',
                    'xmlns:om' => 'http://www.opengis.net/om/2.0',
                    'xmlns:ns9' => 'http://www.isotc211.org/2005/gts',
                    'xmlns:sam' => 'http://www.opengis.net/sampling/2.0',
                    'xmlns:sams' => 'http://www.opengis.net/samplingSpatial/2.0',
                    'xmlns:xsi' => 'http://www.w3.org/2001/XMLSchema-instance',
                    'xsi:schemaLocation' => 'http://def.wmo.int/wmdr/2017 http://schemas.wmo.int/wmdr/1.0RC9/wmdr.xsd',
                ],

            ],
            xmlEncoding: 'UTF-8',
            xmlStandalone: true
        );

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
