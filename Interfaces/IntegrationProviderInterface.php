<?php

namespace App\Interfaces;

use Illuminate\Http\Request;

interface IntegrationProviderInterface
{
    public function index(Request $request, bool $httpResponse = false): mixed;
}
