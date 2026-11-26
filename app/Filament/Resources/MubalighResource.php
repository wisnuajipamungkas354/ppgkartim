<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\MubalighResource\Pages\ListMubalighs;
use App\Filament\Resources\MubalighResource\Pages\CreateMubaligh;
use App\Filament\Resources\MubalighResource\Pages\EditMubaligh;
use App\Filament\Resources\MubalighResource\Pages;
use App\Filament\Resources\MubalighResource\RelationManagers;
use App\Models\Mubaligh;
use App\Traits\HandlesActiveRolePermission;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MubalighResource extends Resource
{
    use HandlesActiveRolePermission;
    
    protected static ?string $model = Mubaligh::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Mubaligh';

    protected static string | \UnitEnum | null $navigationGroup = 'Database';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('insan_id')
                    ->required()
                    ->numeric(),
                TextInput::make('kategori')
                    ->required(),
                TextInput::make('tingkatan_tugas'),
                TextInput::make('asal_pondok')
                    ->required()
                    ->maxLength(255),
                TextInput::make('tugasan_ke')
                    ->numeric(),
                DatePicker::make('tgl_mulai_tugas'),
                DatePicker::make('tgl_selesai_tugas'),
                Toggle::make('selesai_tugas'),
                TextInput::make('jml_tugas')
                    ->numeric(),
                TextInput::make('lama_tugas')
                    ->maxLength(255),
                Toggle::make('aktif_mengajar'),
                TextInput::make('konfirmasi_kesiapan_tugas')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('insan.kelompok.nm_kelompok')
                    ->label('Kelompok')
                    ->sortable(),
                TextColumn::make('insan.nama')
                    ->label('Nama Lengkap')
                    ->sortable(),
                TextColumn::make('kategori'),
                TextColumn::make('asal_pondok')
                    ->searchable(),
                TextColumn::make('insan.perkawinan')
                    ->label('Status')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->label('Hapus'),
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
            'index' => ListMubalighs::route('/'),
            'create' => CreateMubaligh::route('/create'),
            'edit' => EditMubaligh::route('/{record}/edit'),
        ];
    }
}
