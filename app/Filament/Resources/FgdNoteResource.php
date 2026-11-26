<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\FgdNoteResource\Pages\ListFgdNotes;
use App\Filament\Resources\FgdNoteResource\Pages\ViewFgdNote;
use App\Filament\Resources\FgdNoteResource\Pages;
use App\Models\FgdNote;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Traits\HandlesActiveRolePermission;

class FgdNoteResource extends Resource
{
    use HandlesActiveRolePermission;

    protected static ?string $model = FgdNote::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    protected static string | \UnitEnum | null $navigationGroup = 'FGD Management';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Notulis')
                    ->schema([
                        Select::make('fgd_group_id')
                            ->relationship('group', 'name')
                            ->label('Grup')
                            ->disabled(),
                        Select::make('fgd_theme_id')
                            ->relationship('theme', 'title')
                            ->label('Tema')
                            ->disabled(),
                        TextInput::make('notulis_name')
                            ->label('Nama Notulis')
                            ->disabled(),
                    ])->columns(3),

                Section::make('1. Problem - Penyebab - Solusi')
                    ->schema([
                        RichEditor::make('problem')->disabled(),
                        RichEditor::make('penyebab')->disabled(),
                        RichEditor::make('solusi')->disabled(),
                    ]),

                Section::make('2. Action Plan')
                    ->schema([
                        RichEditor::make('ap_deskripsi')->label('Deskripsi')->disabled(),
                        RichEditor::make('ap_nama_kegiatan')->label('Nama Kegiatan')->disabled(),
                        RichEditor::make('ap_peserta')->label('Peserta')->disabled(),
                        RichEditor::make('ap_waktu')->label('Waktu')->disabled(),
                        RichEditor::make('ap_dana')->label('Dana')->disabled(),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('group.name')
                    ->label('Grup')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('theme.title')
                    ->label('Tema')
                    ->sortable()
                    ->searchable()
                    ->limit(30),
                TextColumn::make('notulis_name')
                    ->label('Notulis')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Waktu Submit')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFgdNotes::route('/'),
            'view' => ViewFgdNote::route('/{record}'),
        ];
    }
}
