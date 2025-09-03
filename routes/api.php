<?php

use App\Domains\Auth\Http\Controllers\Lists\UserListController;
use App\Domains\Auth\Http\Controllers\PermissionController;
use App\Domains\Auth\Http\Controllers\ProfileController;
use App\Domains\Auth\Http\Controllers\RoleController;
use App\Domains\Auth\Http\Controllers\UserController;
use App\Domains\Location\Http\Controllers\AddressController;
use App\Domains\Location\Http\Controllers\CityController;
use App\Domains\Location\Http\Controllers\CoordinateController;
use App\Domains\Location\Http\Controllers\CountryController;
use App\Domains\Location\Http\Controllers\DistrictController;
use App\Domains\Location\Http\Controllers\Lists\TimezoneListController;
use App\Domains\Location\Http\Controllers\PostalCodeController;
use App\Domains\Location\Http\Controllers\ProvinceController;
use App\Domains\Location\Http\Controllers\VillageController;
use App\Domains\Management\Http\Controllers\NewsController;
use App\Domains\Management\Http\Controllers\ParameterTextController;
use App\Domains\Reference\Http\Controllers\Lists\OrganizationListController;
use App\Domains\Reference\Http\Controllers\OrganizationController;
use App\Domains\Station\Http\Controllers\IngestMetadataController;
use App\Domains\Station\Http\Controllers\Lists\ProgramListController;
use App\Domains\Station\Http\Controllers\Lists\StationListController;
use App\Domains\Station\Http\Controllers\Lists\StationWithChildrenController;
use App\Domains\Station\Http\Controllers\StationBibliographyController;
use App\Domains\Station\Http\Controllers\StationContactController;
use App\Domains\Station\Http\Controllers\StationController;
use App\Domains\Station\Http\Controllers\StationDocumentController;
use App\Domains\Station\Http\Controllers\StationObservationController;
use App\Domains\Station\Http\Controllers\StationParameterController;
use App\Domains\Station\Http\Controllers\StationPhotoGalleryController;
use App\Domains\Station\Http\Controllers\StationUserController;
use App\Domains\Station\Http\Controllers\StationWigosController;
use App\Domains\Station\Http\Controllers\StationXmlController;
use App\Domains\Station\Http\Controllers\Statistic\DashboardController;
use App\Domains\Station\Http\Controllers\Statistic\StationStatisticController;
use App\Domains\Station\Http\Controllers\UserStationController;
use App\Domains\UnitType\Http\Controllers\DeclaredStatusController;
use App\Domains\UnitType\Http\Controllers\GeopositioningMethodController;
use App\Domains\UnitType\Http\Controllers\Lists\AltitudeDepthListController;
use App\Domains\UnitType\Http\Controllers\Lists\AngleOfViewController;
use App\Domains\UnitType\Http\Controllers\Lists\ApplicationAreaListController;
use App\Domains\UnitType\Http\Controllers\Lists\ClimateZoneListController;
use App\Domains\UnitType\Http\Controllers\Lists\ControlLocationListController;
use App\Domains\UnitType\Http\Controllers\Lists\ControlStandardListController;
use App\Domains\UnitType\Http\Controllers\Lists\DataCentreController;
use App\Domains\UnitType\Http\Controllers\Lists\DataCommunicationMethodController;
use App\Domains\UnitType\Http\Controllers\Lists\DataFormatListController;
use App\Domains\UnitType\Http\Controllers\Lists\DataPolicyListController;
use App\Domains\UnitType\Http\Controllers\Lists\DirectionOfViewController;
use App\Domains\UnitType\Http\Controllers\Lists\ExposureController;
use App\Domains\UnitType\Http\Controllers\Lists\FrequencyTypeListController;
use App\Domains\UnitType\Http\Controllers\Lists\FrequencyUnitListController;
use App\Domains\UnitType\Http\Controllers\Lists\GeometryController;
use App\Domains\UnitType\Http\Controllers\Lists\GeopositioningMethodListController;
use App\Domains\UnitType\Http\Controllers\Lists\InstrumentControlResultListController;
use App\Domains\UnitType\Http\Controllers\Lists\InstrumentModelListController;
use App\Domains\UnitType\Http\Controllers\Lists\InstrumentStatusListController;
use App\Domains\UnitType\Http\Controllers\Lists\IntervalUnitListController;
use App\Domains\UnitType\Http\Controllers\Lists\LevelOfDataListController;
use App\Domains\UnitType\Http\Controllers\Lists\LocalTopographyController;
use App\Domains\UnitType\Http\Controllers\Lists\ManufacturerListController;
use App\Domains\UnitType\Http\Controllers\Lists\MeasurementUnitListController;
use App\Domains\UnitType\Http\Controllers\Lists\OperatingStatusListController;
use App\Domains\UnitType\Http\Controllers\Lists\PolarizationListController;
use App\Domains\UnitType\Http\Controllers\Lists\QualityFlagSystemListController;
use App\Domains\UnitType\Http\Controllers\Lists\ReferenceSurfaceTypeController;
use App\Domains\UnitType\Http\Controllers\Lists\ReferenceTimeListController;
use App\Domains\UnitType\Http\Controllers\Lists\RelativeElevationController;
use App\Domains\UnitType\Http\Controllers\Lists\RepresentativenessController;
use App\Domains\UnitType\Http\Controllers\Lists\SampleTreatmentListController;
use App\Domains\UnitType\Http\Controllers\Lists\SamplingProcedureListController;
use App\Domains\UnitType\Http\Controllers\Lists\SamplingStrategyListController;
use App\Domains\UnitType\Http\Controllers\Lists\SourceOfObservationController;
use App\Domains\UnitType\Http\Controllers\Lists\StationLocalTypeController;
use App\Domains\UnitType\Http\Controllers\Lists\SurfaceCoverClassificationController;
use App\Domains\UnitType\Http\Controllers\Lists\SurfaceCoverTypeController;
use App\Domains\UnitType\Http\Controllers\Lists\SurfaceRoughnessTypeController;
use App\Domains\UnitType\Http\Controllers\Lists\TimestampMeaningListController;
use App\Domains\UnitType\Http\Controllers\Lists\TopographicContextController;
use App\Domains\UnitType\Http\Controllers\Lists\TransmissionModeListController;
use App\Domains\UnitType\Http\Controllers\Lists\Trees\MethodTree;
use App\Domains\UnitType\Http\Controllers\Lists\Trees\PlatformEventTree;
use App\Domains\UnitType\Http\Controllers\Lists\Trees\ProgramTree;
use App\Domains\UnitType\Http\Controllers\Lists\Trees\VariableTree;
use App\Domains\UnitType\Http\Controllers\Lists\Trees\VariableTreeHelper;
use App\Domains\UnitType\Http\Controllers\Lists\UncertaintyEstimateProcedureListController;
use App\Domains\UnitType\Http\Controllers\Lists\UsageTypeController;
use App\Domains\UnitType\Http\Controllers\OperatingStatusController;
use App\Domains\UnitType\Http\Controllers\StationTypeController;
use App\Http\Controllers\AuditController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

require __DIR__.'/auth.php';

// StationPhotoGalleries
Route::get('stations/{station}/photo-galleries', [StationPhotoGalleryController::class, 'index'])->name('stations.photo-galleries.index');
// StationXML
Route::get('stations/{station}/xml', StationXmlController::class)->name('stations.xml.index');

Route::group([
    'middleware' => [
        'auth:api', 'verified',
    ],
], function () {
    Route::get('/profile', [ProfileController::class, 'index']);
    Route::put('/profiles/{id}', [ProfileController::class, 'update']);
    Route::put('/profiles/changePassword/{id}', [ProfileController::class, 'changePassword']);

    // Audit routes
    Route::get('audit', AuditController::class)->name('audit');

    // Organization except index
    Route::apiResource('organizations', OrganizationController::class)->names('organizations');
    Route::post('organizations/destroy', [OrganizationController::class, 'destroyMany'])->name('organizations.destroy.many');

    // Destroy User berjamaah
    Route::post('users/destroy', [UserController::class, 'destroyMany'])->name('users.destroy.many');

    /**
     * Station Relations
     */
    // Station
    Route::get('stations/{station}/edit', [StationController::class, 'edit'])->name('stations.edit');
    Route::post('stations/destroy', [StationController::class, 'destroyMany'])->name('stations.destroy.many');
    Route::apiResource('stations', StationController::class)->except(['index', 'show']);
    // Station Assignment
    Route::post('stations/{station}/users', [StationUserController::class, 'store'])->name('stations.users.store');
    Route::post('users/{user}/stations', [UserStationController::class, 'store'])->name('users.stations.store');
    Route::post('users/{user}/stations/{station}/attach', [UserStationController::class, 'attach'])->name('users.stations.attach');
    Route::post('users/{user}/stations/{station}/detach', [UserStationController::class, 'detach'])->name('users.stations.detach');
    // Station Contact
    Route::post('stations/{station}/contacts', [StationContactController::class, 'store'])->name('stations.contacts.store');
    // StationBibliographies
    Route::post('stations/{station}/bibliographies', [StationBibliographyController::class, 'store'])->name('stations.bibliographies.store');
    // StationPhotoGalleries
    Route::post('stations/{station}/photo-galleries', [StationPhotoGalleryController::class, 'store'])->name('stations.photo-galleries.store');
    Route::delete('stations/{station}/photo-galleries/{photo-gallery}', [StationPhotoGalleryController::class, 'destroy'])->name('stations.photo-galleries.destroy');
    // StationDocuments
    Route::post('stations/{station}/documents', [StationDocumentController::class, 'store'])->name('stations.documents.store');
    Route::delete('stations/{station}/documents/{document}', [StationDocumentController::class, 'destroy'])->name('stations.documents.destroy');
    // StationWigos
    Route::apiResource('stations.wigos', StationWigosController::class)->except('show', 'destroy', 'update');
    Route::post('stations/wigos', [StationWigosController::class, 'bulkStore'])->name('stations.wigos.bulk.store');
    Route::post('stations/wigos/delete', [StationWigosController::class, 'bulkDestroy'])->name('stations.wigos.bulk.destroy');
    Route::delete('stations/{station}/wigos', [StationWigosController::class, 'destroy'])->name('stations.wigos.destroy');
    Route::get('wigos/usage-types/{usage_type}/latest', [StationWigosController::class, 'latestWigosByUsageType'])->name('wigos.usage-types.latest');
    // StationParameter
    Route::get('stations/{station}/parameters', StationParameterController::class)->name('stations.parameters');
    // StationType
    Route::apiResource('station-types', StationTypeController::class)->except('index');
    // Ingest Metadata
    Route::post('stations/ingest-metadata', IngestMetadataController::class)->name('stations.ingest-metadata');
    // StationObservation
    Route::apiResource('stations.observations', StationObservationController::class);

    // ParameterText
    Route::apiResource('parameter-texts', ParameterTextController::class)->except('index', 'show');

    // News
    Route::apiResource('news', NewsController::class)->except('index');

    // Authenticated Lists
    Route::group([
        'prefix' => 'lists',
        'as' => 'lists.',
    ], function () {
        Route::get('users', UserListController::class)->name('users');
    });

    Route::apiResources([
        'addresses' => AddressController::class,
        'cities' => CityController::class,
        'coordinates' => CoordinateController::class,
        'countries' => CountryController::class,
        'declared-statuses' => DeclaredStatusController::class,
        'districts' => DistrictController::class,
        'geopositioning-methods' => GeopositioningMethodController::class,
        'operating-statuses' => OperatingStatusController::class,
        'permissions' => PermissionController::class,
        'postal-codes' => PostalCodeController::class,
        'provinces' => ProvinceController::class,
        'roles' => RoleController::class,
        'users' => UserController::class,
        'villages' => VillageController::class,
    ]);
});

Route::group([
    'prefix' => 'lists',
    'as' => 'lists.',
], function () {
    Route::get('organizations', [OrganizationListController::class, 'index'])->name('organizations');
    Route::get('organizations/with-station-user-id/{userId}', [OrganizationListController::class, 'withStationUserId'])->name('organizations.stations.users.id');
    Route::get('programs', ProgramListController::class)->name('programs');
    Route::get('parameter-texts', [ParameterTextController::class, 'list'])->name('parameter-texts.list');

    Route::group([
        'prefix' => 'stations',
        'as' => 'stations.',
    ], function () {
        Route::get('', [StationListController::class, 'index'])->name('index');
        Route::get('{station}/programs', [StationWithChildrenController::class, 'programs'])->name('programs');
        Route::get('{station}/programs/{program}', [StationWithChildrenController::class, 'program'])->name('programs.show');
        Route::get('{station}/observations', [StationWithChildrenController::class, 'observations'])->name('observations');
        Route::get('{station}/observations/{observation}', [StationWithChildrenController::class, 'observation'])->name('observations.show');
        Route::get('{station}/observations/{observation}/deployments', [StationWithChildrenController::class, 'deployments'])->name('observations.deployments');
        Route::get('{station}/observations/{observation}/deployments/{deployment}', [StationWithChildrenController::class, 'deployment'])->name('observations.deployments.show');
        Route::get('{station}/observations/{observation}/deployments/{deployment}/instruments', [StationWithChildrenController::class, 'instruments'])->name('observations.deployments.instruments');
        Route::get('{station}/observations/{observation}/deployments/{deployment}/data-generations', [StationWithChildrenController::class, 'dataGenerations'])->name('observations.deployments.data-generations');

        Route::get('statistics', StationStatisticController::class)->name('statistics');

        Route::get('users/{user}/assigned', [StationListController::class, 'assigned'])->name('users.assigned');

        Route::group([
            'prefix' => 'count',
            'as' => 'count.',
        ], function () {
            Route::get('supervising-organizations', [DashboardController::class, 'totalSupervisingOrganizations'])->name('supervising-organizations');

            Route::get('users', [DashboardController::class, 'totalStationUsers'])->name('users');
            Route::get('locations', [DashboardController::class, 'totalLocationByOrganizations'])->name('locations');

            Route::get('instruments', [DashboardController::class, 'totalInstruments'])->name('instruments');
            Route::get('instruments/locations', [DashboardController::class, 'totalLocationByInstruments'])->name('instruments.locations');
            Route::get('instruments/active', [DashboardController::class, 'totalActiveInstruments'])->name('instruments.active');
            Route::get('instruments/active/locations', [DashboardController::class, 'totalLocationByActiveInstruments'])->name('instruments.active.locations');
        });
    });

    Route::group([
        'prefix' => 'top-ten',
        'as' => 'top-ten.',
    ], function () {
        Route::get(
            'organizations/locations',
            [DashboardController::class, 'topTenOrganizationsLocation']
        )->name('organizations.locations');

        Route::get(
            'organizations/instruments',
            [DashboardController::class, 'topTenOrganizationsInstrument']
        )->name('organizations.instruments');
    });

    Route::get('instruments/group-by/statuses', [StationListController::class, 'instrumentGroupByStatus'])->name('instruments.group-by.statuses');

    Route::group([
        'prefix' => 'types',
        'as' => 'types.',
    ], function () {
        Route::get('altitude-depths', AltitudeDepthListController::class)->name('altitude-depths');
        Route::get('angle-of-views', AngleOfViewController::class)->name('angle-of-views');
        Route::get('application-areas', ApplicationAreaListController::class)->name('application-areas');
        Route::get('climate-zones', ClimateZoneListController::class)->name('climate-zones');
        Route::get('control-locations', ControlLocationListController::class)->name('control-locations');
        Route::get('control-standards', ControlStandardListController::class)->name('control-standards');
        Route::get('data-centers', DataCentreController::class)->name('data-centers');
        Route::get('data-communication-methods', DataCommunicationMethodController::class)->name('data-communication-methods');
        Route::get('data-formats', DataFormatListController::class)->name('data-formats');
        Route::get('data-policies', DataPolicyListController::class)->name('data-policies');
        Route::get('direction-of-views', DirectionOfViewController::class)->name('direction-of-views');
        Route::get('exposure-of-instruments', ExposureController::class)->name('exposure-of-instruments');
        Route::get('frequency-types', FrequencyTypeListController::class)->name('frequency-types');
        Route::get('frequency-units', FrequencyUnitListController::class)->name('frequency-units');
        Route::get('geometries', GeometryController::class)->name('geometries');
        Route::get('geopositioning-methods', GeopositioningMethodListController::class)->name('geopositioning-methods');
        Route::get('instrument-control-results', InstrumentControlResultListController::class)->name('instrument-control-results');
        Route::get('instrument-models', InstrumentModelListController::class)->name('instrument-models');
        Route::get('instrument-statuses', InstrumentStatusListController::class)->name('instrument-statuses');
        Route::get('interval-units', IntervalUnitListController::class)->name('interval-units');
        Route::get('level-of-data', LevelOfDataListController::class)->name('level-of-data');
        Route::get('local-topographies', LocalTopographyController::class)->name('local-topographies');
        Route::get('manufacturers', ManufacturerListController::class)->name('manufacturers');
        Route::get('measurement-units', MeasurementUnitListController::class)->name('measurement-units');
        Route::get('operating-statuses', OperatingStatusListController::class)->name('operating-statuses');
        Route::get('polarizations', PolarizationListController::class)->name('polarizations');
        Route::get('quality-flag-systems', QualityFlagSystemListController::class)->name('quality-flag-systems');
        Route::get('reference-surface-types', ReferenceSurfaceTypeController::class)->name('reference-surface-types');
        Route::get('reference-times', ReferenceTimeListController::class)->name('reference-times');
        Route::get('relative-elevations', RelativeElevationController::class)->name('relative-elevations');
        Route::get('representativeness', RepresentativenessController::class)->name('representativeness');
        Route::get('sample-treatments', SampleTreatmentListController::class)->name('sample-treatments');
        Route::get('sampling-procedures', SamplingProcedureListController::class)->name('sampling-procedures');
        Route::get('sampling-strategies', SamplingStrategyListController::class)->name('sampling-strategies');
        Route::get('source-of-observations', SourceOfObservationController::class)->name('source-of-observations');
        Route::get('station-local-types', StationLocalTypeController::class)->name('station-local-types');
        Route::get('station-types', [StationTypeController::class, 'index'])->name('station-types');
        Route::get('surface-cover-classifications', SurfaceCoverClassificationController::class)->name('surface-cover-classifications');
        Route::get('surface-cover-types', SurfaceCoverTypeController::class)->name('surface-cover-types');
        Route::get('surface-roughness-types', SurfaceRoughnessTypeController::class)->name('surface-roughness-types');
        Route::get('timestamp-meanings', TimestampMeaningListController::class)->name('timestamp-meanings');
        Route::get('timezones', TimezoneListController::class)->name('timezones');
        Route::get('topographic-contexts', TopographicContextController::class)->name('topographic-contexts');
        Route::get('transmission-modes', TransmissionModeListController::class)->name('transmission-modes');
        Route::get('uncertainty-estimate-procedures', UncertaintyEstimateProcedureListController::class)->name('uncertainty-estimate-procedures');
        Route::get('usage-types', UsageTypeController::class)->name('usage-types');
    });

    Route::group([
        'prefix' => 'tree',
        'as' => 'tree.',
    ], function () {
        Route::get('methods', MethodTree::class)->name('methods');
        Route::get('platform-events', PlatformEventTree::class)->name('platform-events');
        Route::get('programs', ProgramTree::class)->name('programs');
        Route::get('variables', VariableTree::class)->name('variables');
        Route::get('variables-helper', VariableTreeHelper::class)->name('variables.helper');
    });
});

/**
 * Station
 */
// Station
Route::get('stations', [StationController::class, 'index'])->name('stations.index');
Route::get('stations/{station}', [StationController::class, 'show'])->name('stations.show');
// Station Assignment
Route::get('stations/{station}/users', [StationUserController::class, 'index'])->name('stations.users.index');
Route::get('users/{user}/stations', [UserStationController::class, 'index'])->name('users.stations.index');
// Station Contact
Route::get('stations/{station}/contacts', [StationContactController::class, 'index'])->name('stations.contacts.index');
// StationBibliographies
Route::get('stations/{station}/bibliographies', [StationBibliographyController::class, 'index'])->name('stations.bibliographies.index');
// StationDocuments
Route::get('stations/{station}/documents', [StationDocumentController::class, 'index'])->name('stations.documents.index');

// ParameterText
Route::get('parameter-texts', [ParameterTextController::class, 'index'])->name('parameter-texts.index');
Route::get('parameter-texts/{parameter_text}', [ParameterTextController::class, 'show'])->name('parameter-texts.show');

/**
 * News
 */
Route::get('news', [NewsController::class, 'index'])->name('news.index');
