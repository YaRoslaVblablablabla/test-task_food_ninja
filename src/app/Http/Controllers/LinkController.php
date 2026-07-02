<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Statistic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function checkLink(string $code): RedirectResponse
    {
        $originalLink = Link::firstWhere('code', $code);
        $userIp = request()->getClientIp();

        Statistic::create([
            'link_id' => $originalLink->id,
            'user_ip' => $userIp
        ]);

        return redirect($originalLink->url);
    }
}
