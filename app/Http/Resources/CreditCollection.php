<?php

namespace App\Http\Resources;

class CreditCollection extends ModelCollection
{
    /**
     * The resource that this resource collects.
     *
     * @var string
     */
    public $collects = CreditResource::class;
}
