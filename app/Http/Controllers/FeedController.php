<?php

namespace App\Http\Controllers;

use App\Services\GmcFeedGenerator;

class FeedController extends Controller
{
    public function googleShopping(GmcFeedGenerator $generator)
    {
        $xml = $generator->getCached() ?? $generator->generate();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
