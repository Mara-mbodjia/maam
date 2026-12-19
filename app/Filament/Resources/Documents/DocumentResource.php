<?php

namespace App\Filament\Resources\Documents;

use App\Models\Document;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ManageRecords;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $modelLabel = 'fichier';

    protected static ?string $pluralModelLabel = 'images et documents';

    protected static ?string $navigationLabel = 'Images et documents';

    protected static string|\UnitEnum|null $navigationGroup = 'Contenu du site';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('titre')->required(),
            Select::make('type')->options(['image' => 'Image', 'document' => 'Document (PDF)'])->default('image')->required()->live(),
            FileUpload::make('fichier')->label('Fichier')->disk('public')->directory('bibliotheque')->required()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'application/pdf'])->maxSize(20480)
                ->downloadable()->openable(),
            Textarea::make('description')->label('Description / droits d’usage')->rows(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('fichier')->label('')->disk('public')->imageHeight(48)
                    ->visible(true)->defaultImageUrl(asset('images/logos/MAAM_icone_simplifiee_couleur.svg')),
                TextColumn::make('titre')->searchable()->weight('bold'),
                TextColumn::make('type')->badge(),
                TextColumn::make('created_at')->label('Ajouté le')->date('d/m/Y'),
            ])
            ->filters([SelectFilter::make('type')->options(['image' => 'Image', 'document' => 'Document'])])
            ->recordActions([
                Action::make('lien')->label('Copier le lien')->icon('heroicon-o-link')
                    ->url(fn (Document $r) => $r->url(), true),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageDocuments::route('/')];
    }
}
