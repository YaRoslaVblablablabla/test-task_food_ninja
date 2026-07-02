<?php

namespace App\Filament\Resources\LinkResource\Pages;

use App\Filament\Resources\LinkResource;
use App\Models\Link;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateLink extends CreateRecord
{
    protected static string $resource = LinkResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['code'] = $this->generateCode();
        $data['user_id'] = Auth::user()->id;
        return $data;
    }

    function generateCode(): string
    {
        $characters = 'abcdefghijklmnopqrstuvwxyz0123456789';
        do {
            $code = '';
            for ($i = 0; $i < 6; $i++) {
                $code .= $characters[random_int(0, strlen($characters) - 1)];
            }
        } while (Link::where('code', $code)->exists());

        return $code;
    }
}
