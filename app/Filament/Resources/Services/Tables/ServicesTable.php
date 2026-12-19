<?php

namespace App\Filament\Resources\Services\Tables;

use App\Models\Service;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('ordre')
            ->reorderable('ordre')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->imageHeight(48),
                TextColumn::make('titre')->label('Service')->searchable()->weight('bold')->description(fn (Service $r) => $r->resume),
                IconColumn::make('est_principal')->label('Accueil')->boolean(),
                ToggleColumn::make('est_publie')->label('Publié'),
                TextColumn::make('demandes_count')->counts('demandes')->label('Demandes')->badge(),
            ])
            ->recordActions([
                Action::make('voir')->label('Voir')->icon('heroicon-o-eye')->url(fn (Service $r) => route('service', $r), true),
                EditAction::make(),
            ]);
    }
}
