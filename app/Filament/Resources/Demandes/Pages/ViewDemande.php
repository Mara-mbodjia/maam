<?php

namespace App\Filament\Resources\Demandes\Pages;

use App\Filament\Resources\Demandes\DemandeResource;
use App\Models\Demande;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDemande extends ViewRecord
{
    protected static string $resource = DemandeResource::class;

    public function getTitle(): string
    {
        return 'Demande '.$this->record->reference;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('en_cours')->label('Passer « En cours »')->color('warning')
                ->visible(fn (Demande $record) => $record->statut === 'nouvelle')
                ->action(fn (Demande $record) => $record->update(['statut' => 'en_cours'])),
            EditAction::make()->label('Statut et notes')->icon('heroicon-o-pencil-square')->modalHeading('Suivi de la demande'),
            DeleteAction::make(),
        ];
    }
}
