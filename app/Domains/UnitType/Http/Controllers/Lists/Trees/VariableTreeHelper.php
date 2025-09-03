<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Controllers\Lists\Trees;

use App\Domains\UnitType\Models\ObservedVariable\ObservedVariable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

/**
 * @group Variable Tree
 *
 * API for getting ObservedVariable Tree
 *
 * @unauthenticated
 */
class VariableTreeHelper extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $first = ObservedVariable::whereNull('parent_id')->get();
        $second = $this->getFirstTree($first);
        $next = $second->map(function ($s) {
            $q = ObservedVariable::where('parent_id', $s['id'])->get();

            return [
                'id' => $s['id'],
                'text' => $s['text'],
                'children' => $q->map(function ($t) use ($s) {
                    $t->load('children');
                    if ($t->children->all() === []) {
                        return [
                            'id' => $t->id,
                            'text' => "{$s['original']} > {$t->text}",
                            'children' => [],
                        ];
                    }

                    return $this->getVariable($t->children, $t->id);
                }),
            ];
        });

        return response()->json($next);
    }

    private function getFirstTree(Collection $collection): Collection
    {
        $arr = collect([]);

        foreach ($collection as $item) {
            $q = ObservedVariable::where('parent_id', $item->id)->get();

            $arr->push($q->map(function ($s) use ($item) {
                return [
                    'id' => $s->id,
                    'text' => "{$item->text} > {$s->text}",
                    'original' => $s->text,
                    'children' => [],
                ];
            }));
        }

        return $arr->flatten(1);
    }

    private function getVariable(Collection $children, int $parentId = null): Collection
    {
        foreach ($children as $child) {
            $parent = ObservedVariable::with('children')->where('parent_id', $parentId)->get();

            return $parent->map(function ($g) use ($child) {
                if ($g->children->all() === []) {
                    return [
                        'id' => $g->id,
                        'text' => "{$g->text}",
                        'children' => [],
                    ];
                }
                $text = "{$child->text} > {$g->text}";

                return [
                    'id' => $child->id,
                    'text' => $text,
                    'children' => $this->getVariable($g->children, $g->id),
                ];
            });
        }
    }
}
