<?php

namespace App\Services\SproutGigs\Exceptions;

class SproutGigsBatchException extends SproutGigsException
{
    /** @param list<array<string, mixed>> $failedTasks
     * @param  array<string, mixed>  $response
     */
    public function __construct(public readonly array $failedTasks, public readonly array $response)
    {
        parent::__construct(collect($failedTasks)->pluck('message')->filter()->unique()->implode('; '));
    }
}
