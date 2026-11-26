<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\DaerahResource\Pages\ManageDaerahs;
use App\Filament\Resources\DaerahResource\Pages;
use App\Filament\Resources\DaerahResource\RelationManagers;
use App\Helpers\AccessHelper;
use App\Models\Daerah;
use App\Traits\HandlesActiveRolePermission;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DaerahResource extends Resource
{
    use HandlesActiveRolePermission;

    protected static ?string $model = Daerah::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Daerah';

    protected static string | \UnitEnum | null $navigationGroup = 'Manajemen Wilayah';


    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nm_daerah')
                    ->label('Nama Daerah')
                    ->required(),
                TextInput::make('alias')
                    ->label('Alias')
                    ->placeholder('Masukkan nama DPD')                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID Daerah'),
                TextColumn::make('nm_daerah')
                    ->label('Nama Daerah'),
                TextColumn::make('alias')
                    ->label('Alias'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->label('Hapus')
                    ->modalHeading('Hapus Data')
                    ->modalDescription('Menghapus daerah, berarti menghapus semua data desa, kelompok, generus, dan hal-hal lain yang berkaitan dengannya. Apakah kamu yakin ?')
                    ->modalSubmitActionLabel('Ya')
                    ->modalCancelActionLabel('Batal')
                    ->successNotification(fn(Notification $notification) => $notification->title('Dihapus')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDaerahs::route('/'),
        ];
    }
}
