<?php

namespace App\Domains\Location\Events;

use App\Domains\Location\Models\Address\Address;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AddressSaved
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        public Address $address
    ) {
    }
}
