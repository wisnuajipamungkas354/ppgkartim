<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\UangKasResource\Pages\ListUangKas;
use App\Filament\Resources\UangKasResource\Pages\CreateUangKas;
use App\Filament\Resources\UangKasResource\Pages\EditUangKas;
use App\Filament\Resources\UangKasResource\Pages;
use App\Filament\Resources\UangKasResource\RelationManagers;
use App\Filament\Resources\UangKasResource\Widgets\KasOverview;
use App\Models\UangKas;
use App\Traits\HandlesActiveRolePermission;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class UangKasResource extends Resource
{
    use HandlesActiveRolePermission;

    protected static ?string $model = UangKas::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Kas';

    protected static string | \UnitEnum | null $navigationGroup = 'Database';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tgl_transaksi')
                    ->label('Tanggal')
                    ->default(date('d-m-Y'))
                    ->required(),
                TextInput::make('nm_penginput')
                    ->label('Nama Penginput')
                    ->placeholder('Masukkan Nama Penginput')
                    ->maxLength(255),
                Select::make('jenis_kas')
                    ->label('Jenis Kas')
                    ->options([
                        'PEMASUKAN' => 'Pemasukan',
                        'PENGELUARAN' => 'Pengeluaran'
                    ])
                    ->required(),
                TextInput::make('nominal')
                    ->prefix('Rp')
                    ->required()
                    ->numeric()
                    ->minValue(1),
                Textarea::make('keterangan')
                    ->placeholder('Masukkan Keterangan. Contoh : Snack Musyawaroh')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tgl_transaksi')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->default(date('d-m-Y'))
                    ->sortable(),
                TextColumn::make('nm_penginput')
                    ->label('Penginput')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('keterangan'),
                TextColumn::make('jenis_kas')
                    ->label('Jenis Kas')
                    ->formatStateUsing(fn(string $state) => Str::title($state))
                    ->badge()
                    ->color(fn(string $state) => match($state) {
                        'PEMASUKAN' => 'success',
                        'PENGELUARAN' => 'danger'
                    }),
                TextColumn::make('nominal')
                    ->formatStateUsing(fn(string $state, UangKas $record) => $record->jenis_kas === 'PEMASUKAN' ? '+Rp ' . number_format($state, 0, ',', '.'): '-Rp ' . number_format($state, 0, ',', '.'))
                    ->color(fn(string $state, UangKas $record) => match($record->jenis_kas) {
                        'PEMASUKAN' => 'success',
                        'PENGELUARAN' => 'danger'
                    })
                    ->alignEnd()
                    ->weight(FontWeight::SemiBold)
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('filter')
                ->form([
                    DatePicker::make('dari')
                        ->label('Dari'),
                    DatePicker::make('sampai')
                        ->label('Sampai'),
                    Select::make('jenis_kas')
                        ->placeholder('Pilih Jenis Kas')
                        ->options(['PEMASUKAN' => 'Pemasukan', 'PENGELUARAN' => 'Pengeluaran'])
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['dari'] ?? null,
                            fn (Builder $query, $dari): Builder => $query->where('tgl_transaksi', '>=', $dari),
                        )
                        ->when(
                            $data['sampai'] ?? null,
                            fn (Builder $query, $sampai): Builder => $query->where('tgl_transaksi', '<=', $sampai),
                        )
                        ->when(
                            $data['jenis_kas'] ?? null,
                            fn (Builder $query, $jenisKas): Builder => $query->where('jenis_kas', '=', $jenisKas),
                        );
                })
                ->indicateUsing(function (array $data): array {
                    $indicators = [];
                    if ($data['dari'] ?? null) {
                        $indicators['dari'] = 'Dari ' . $data['dari'];
                    }
                    if ($data['sampai'] ?? null) {
                        $indicators['sampai'] = 'Sampai ' .$data['sampai'];
                    }

                    return $indicators;
                }),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit Kas')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->modalCancelActionLabel('Batal'),
                DeleteAction::make()
                    ->label('Hapus')
                    ->modalHeading('Hapus Data')
                    ->modalSubmitActionLabel('Hapus')
                    ->modalDescription('Apakah kamu yakin data kas ini dihapus ?')
                    ->modalCancelActionLabel('Batal')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada catatan kas')
            ->emptyStateDescription('Klik Tambah Data untuk menambah catatan keuangan')
            ->striped();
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
            'index' => ListUangKas::route('/'),
            'create' => CreateUangKas::route('/create'),
            'edit' => EditUangKas::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->orderBy('tgl_transaksi', 'DESC');
    }
}
