<?php

namespace App\Domains\Station\Events;

use App\Domains\Station\Models\Station\Station;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StationUpdated
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        public Station $station
    ) {
    }
}
