<?php

namespace App\Filament\Resources\LinkResource\Pages;

use App\Filament\Resources\LinkResource;
use App\Models\Link;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms\Form;

class DetailLink extends ViewRecord
{
    protected static string $resource = LinkResource::class;

    public Link $link;

    public function getTitle(): string
    {
        return 'Statistic';
    }
    public function form(Form $form): Form
    {
        return $form->schema([]);
    }
}
