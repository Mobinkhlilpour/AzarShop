<?php

namespace App\Http\Controllers\Public;

use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;

use Illuminate\Routing\Controller as BaseController;
use test\Mockery\ReturnTypeIterableTypeHint;

class Controller extends BaseController

{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests , SEOToolsTrait;



}
