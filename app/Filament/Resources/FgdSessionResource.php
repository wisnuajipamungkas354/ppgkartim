<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\FgdSessionResource\Pages\ListFgdSessions;
use App\Filament\Resources\FgdSessionResource\Pages\CreateFgdSession;
use App\Filament\Resources\FgdSessionResource\Pages\EditFgdSession;
use App\Filament\Resources\FgdSessionResource\Pages;
use App\Models\FgdSession;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Traits\HandlesActiveRolePermission;

class FgdSessionResource extends Resource
{
    use HandlesActiveRolePermission;

    protected static ?string $model = FgdSession::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-users';
    
    protected static string | \UnitEnum | null $navigationGroup = 'FGD Management';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Sesi FGD')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->label('Nama Sesi FGD')
                            ->maxLength(255),
                        DatePicker::make('date')
                            ->required()
                            ->label('Tanggal Pelaksanaan'),
                        Toggle::make('status')
                            ->required()
                            ->label('Status Aktif')
                            ->default(true),
                    ]),

                Section::make('Kelompok FGD')
                    ->schema([
                        Repeater::make('groups')
                            ->relationship()
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->label('Nama Kelompok (Contoh: Kelompok 1)')
                                    ->maxLength(255),
                            ])
                            ->columns(1)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Kelompok'),
                    ]),

                Section::make('Tema Pembahasan FGD')
                    ->schema([
                        Repeater::make('themes')
                            ->relationship()
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->label('Judul Tema')
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->label('Deskripsi Singkat (Opsional)')
                                    ->maxLength(65535),
                            ])
                            ->columns(1)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Tema'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Sesi')
                    ->searchable(),
                TextColumn::make('date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                IconColumn::make('status')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('groups_count')
                    ->counts('groups')
                    ->label('Jml Kelompok'),
                TextColumn::make('themes_count')
                    ->counts('themes')
                    ->label('Jml Tema'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('pdf')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(fn (FgdSession $record): string => route('cetak.fgd-session', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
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
            'index' => ListFgdSessions::route('/'),
            'create' => CreateFgdSession::route('/create'),
            'edit' => EditFgdSession::route('/{record}/edit'),
        ];
    }
}
