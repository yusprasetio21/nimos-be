<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\Bibliography\Bibliography;

class StationBibliographyService
{
    /**
     * Create new Bibliography
     *
     * @param  array  $bibliography
     * @param  Station  $station
     * @return Bibliography
     */
    public function createNew(array $bibliography, Station $station): Bibliography
    {
        /** @var Bibliography $bibliography */
        $bibliography = $station->bibliographies()->save(new Bibliography([
            'bibtex' => $bibliography['bibtex'],
            'author' => $bibliography['author'],
            'year' => $bibliography['year'],
        ]));

        return $bibliography;
    }

    public function update(array $arr): Bibliography
    {
        /** @var Bibliography $bibliography */
        $bibliography = Bibliography::find($arr['id']);
        $bibliography->bibtex = $arr['bibtex'];
        $bibliography->author = $arr['author'];
        $bibliography->year = $arr['year'];

        if ($bibliography->isDirty()) {
            $bibliography->save();
        }

        return $bibliography;
    }

    /**
     * Bulk Create Bibliography
     *
     * @param  array  $bibliographies
     * @param  Station  $station
     * @return array
     */
    public function bulkProcess(array $bibliographies, Station $station): array
    {
        // Convert to Collection
        $collection = collect($bibliographies);

        // Biblography without id Collection
        $withoutId = $collection->reject(function ($value, $key) {
            return array_key_exists('id', $value) && $value['id'] !== null;
        });
        // Biblography with id Collection
        $withId = $collection->filter(function ($value, $key) {
            return array_key_exists('id', $value) && $value['id'] !== null;
        });

        // Create new Bibliography
        $newBibliographies = $withoutId->map(function ($bibliography) use ($station) {
            return $this->createNew($bibliography, $station);
        });

        // Update Bibliography
        $updatedBibliographies = $withId->map(function ($bibliography) {
            return $this->update($bibliography);
        });

        $ids = $newBibliographies->merge($updatedBibliographies)->pluck('id')->toArray();

        return $station->bibliographies()->sync($ids);
    }
}
