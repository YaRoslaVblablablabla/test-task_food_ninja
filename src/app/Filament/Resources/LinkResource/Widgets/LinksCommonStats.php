<?php

namespace App\Filament\Resources\LinkResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LinksCommonStats extends BaseWidget
{
    protected static string $view = 'filament.widgets.links-stats';

    public int $count = 0;

    public function mount(): void
    {
        $this->count = DB::table('statistics')
            ->join('links', 'statistics.link_id', '=', 'links.id')
            ->where('links.user_id', Auth::user()->id)
            ->select('statistics.*')
            ->count();
    }
}
