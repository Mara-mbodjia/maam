<?php

namespace App\Filament\Resources\Documents\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageDocuments extends ManageRecords
{
    protected static string $resource = DocumentResource::class;

    public function getTitle(): string
    {
        return 'Images et documents';
    }

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Ajouter un fichier')];
    }
}
