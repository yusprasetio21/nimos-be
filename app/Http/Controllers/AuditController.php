<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use OwenIt\Auditing\Models\Audit;
use Spatie\QueryBuilder\QueryBuilder;

class AuditController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $query = QueryBuilder::for(Audit::class)
            ->allowedFilters([
                'user.email',
                'auditable.name',
            ])
            ->allowedSorts([
                'id',
            ])
            ->with([
                'user',
                'auditable',
            ])
            ->jsonPaginate();

        return response()->json($query);
    }
}
