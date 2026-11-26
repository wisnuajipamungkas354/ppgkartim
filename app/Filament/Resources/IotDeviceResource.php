<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Str;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\IotDeviceResource\Pages\ListIotDevices;
use App\Filament\Resources\IotDeviceResource\Pages\CreateIotDevice;
use App\Filament\Resources\IotDeviceResource\Pages\EditIotDevice;
use App\Filament\Resources\IotDeviceResource\Pages;
use App\Filament\Resources\IotDeviceResource\RelationManagers;
use App\Models\IotDevice;
use App\Traits\HandlesActiveRolePermission;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IotDeviceResource extends Resource
{
    use HandlesActiveRolePermission;

    protected static ?string $model = IotDevice::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cpu-chip';
    
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data';
    
    protected static ?string $navigationLabel = 'IoT Devices';
    
    protected static ?string $modelLabel = 'IoT Device';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Pemilik Device (User)')
                    ->searchable()
                    ->required(),
                TextInput::make('name')
                    ->label('Nama Device')
                    ->required(),
                TextInput::make('api_token')
                    ->label('API Token')
                    ->default(fn () => Str::random(40))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->readOnly()
                    ->helperText('Token ini digunakan untuk autentikasi API pada ESP32. Copy token ini.'),
                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Device')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Pemilik')
                    ->searchable(),
                TextColumn::make('api_token')
                    ->label('API Token')
                    ->copyable()
                    ->copyMessage('Token berhasil disalin')
                    ->limit(15),
                ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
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
            'index' => ListIotDevices::route('/'),
            'create' => CreateIotDevice::route('/create'),
            'edit' => EditIotDevice::route('/{record}/edit'),
        ];
    }
}
