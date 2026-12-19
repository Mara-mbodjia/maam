<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('voir')->label('Voir la page')->icon('heroicon-o-eye')->color('gray')
                ->url(fn () => PageResource::urlPublique($this->record), true),
        ];
    }
}
