<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LinkResource\Pages;
use App\Filament\Resources\LinkResource\Widgets\NumberOfClicksWidget;
use App\Models\Link;
use App\Models\Statistic;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Tables\Columns\TextColumn;

class LinkResource extends Resource
{
    protected static ?string $model = Link::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('url')
                    ->label('URL для сокращения')
                    ->url()
                    ->required()
                    ->maxLength(2048)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('short_link')
                    ->label('Short link')
                    ->getStateUsing(fn($record) => env('APP_URL') . '/link/' . $record->code)
                    ->url(fn($record) => env('APP_URL') . '/link/' . $record->code),

                TextColumn::make('original_link')
                    ->label('Original link')
                    ->getStateUsing(fn($record) => $record->url)
                    ->url(fn($record) => $record->url),

                TextColumn::make('redirect_count')
                    ->label('Number of clicks')
                    ->state(fn($record) => Statistic::where('link_id', $record->id)->count() ?? 0),

                TextColumn::make('statistic')
                    ->label('Check detail statistic')
                    ->getStateUsing(fn($record) => 'satistic')
                    ->url(fn($record) => 'links/'.$record->id . '/statistic'),

            ])
            ->filters([])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [\App\Filament\Resources\LinkResource\RelationManagers\StatisticsRelationManager::class,];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLinks::route('/'),
            'create' => Pages\CreateLink::route('/create'),
            'detail' => Pages\DetailLink::route('/{record}/statistic'),
        ];
    }
}
