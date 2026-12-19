<?php

namespace App\Filament\Resources\Demandes\Tables;

use App\Models\Demande;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class DemandesTable
{
    public static function couleurStatut(?string $statut): string
    {
        return match ($statut) {
            'nouvelle' => 'danger',
            'en_cours' => 'warning',
            'traitee' => 'success',
            default => 'gray',
        };
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference')->label('Réf.')->searchable()->size('sm')->color('gray'),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i', 'Africa/Dakar')->sortable(),
                TextColumn::make('nom')->label('Demandeur')->searchable()->weight('bold')
                    ->description(fn (Demande $r) => $r->telephone),
                TextColumn::make('email')->label('E-mail')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('motif')->label('Motif')->formatStateUsing(fn ($state, Demande $r) => $r->motifLibelle())->badge()->color('gray'),
                TextColumn::make('adresse_batiment')->label('Adresse')->searchable()->limit(30)->toggleable(),
                TextColumn::make('photos_count')->counts('photos')->label('Photos')->alignCenter(),
                SelectColumn::make('statut')->label('Statut')->options(Demande::STATUTS)->selectablePlaceholder(false),
            ])
            ->filters([
                SelectFilter::make('statut')->label('Statut')->options(Demande::STATUTS)->multiple(),
                SelectFilter::make('motif')->label('Motif')->options(Demande::motifOptions())->multiple(),
                SelectFilter::make('type_ouvrage')->label('Type d’ouvrage')->options(Demande::TYPES_OUVRAGE),
                Filter::make('periode')->schema([
                    DatePicker::make('du')->label('Du'),
                    DatePicker::make('au')->label('Au'),
                ])->query(fn (Builder $q, array $data) => $q
                    ->when($data['du'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
                    ->when($data['au'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))),
            ])
            ->recordActions([ViewAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('statut')->label('Changer le statut')->icon('heroicon-o-arrow-path')
                        ->schema([Select::make('statut')->options(Demande::STATUTS)->required()])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['statut' => $data['statut']]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('exporter')->label('Exporter la sélection (CSV)')->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (Collection $records) => self::exporterCsv($records)),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function exporterCsv(iterable $records)
    {
        $nom = 'demandes-maam-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM pour Excel
            fputcsv($out, ['Référence', 'Date', 'Nom', 'Téléphone', 'E-mail', 'Type d’ouvrage', 'Adresse', 'Motif', 'Message', 'Statut', 'Photos', 'Notes internes'], ';');
            foreach ($records as $d) {
                fputcsv($out, [
                    $d->reference, $d->created_at->timezone('Africa/Dakar')->format('d/m/Y H:i'), $d->nom, $d->telephone, $d->email,
                    $d->typeOuvrageLibelle(), $d->adresse_batiment, $d->motifLibelle(), $d->message,
                    Demande::STATUTS[$d->statut] ?? $d->statut, $d->photos()->count(), $d->notes_internes,
                ], ';');
            }
            fclose($out);
        }, $nom, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
