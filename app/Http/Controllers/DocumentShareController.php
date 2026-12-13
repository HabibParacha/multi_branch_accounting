<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class DocumentShareController extends Controller
{


    public function generate()
    {
        $token = Str::random(64);

        Cache::put(
            'mobile_token_'.$token,
            true,
            now()->addMinutes(15)
        );

        return url('/mobile/'.$token);
    }


    public function show($token)
    {
        if (!Cache::has('mobile_token_'.$token)) {
            abort(403, 'Link expired');
        }

        return '<h1>Hello</h1>';
    }
}
