<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\PjpReportResource\Pages\ListPjpReports;
use App\Filament\Resources\PjpReportResource\Pages\CreatePjpReport;
use App\Filament\Resources\PjpReportResource\Pages\EditPjpReport;
use App\Filament\Resources\PjpReportResource\Pages;
use App\Filament\Resources\PjpReportResource\RelationManagers;
use App\Helpers\AccessHelper;
use App\Models\PjpKegiatanReport;
use App\Models\PjpReport;
use App\Models\PjpSchedule;
use App\Traits\HandlesActiveRolePermission;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MorphToSelect;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PjpReportResource extends Resource
{
    use HandlesActiveRolePermission;

    protected static ?string $model = PjpReport::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    protected static string | \UnitEnum | null $navigationGroup = 'Laporan';

    protected static ?string $navigationLabel = 'Laporan PJP';

    public static function form(Schema $schema): Schema
    {

        return $schema
            ->components([
                // --- BAGIAN II.a: KEGIATAN RUTIN ---
                Section::make('I.a Kegiatan Rutin')
                    ->description('Laporan kegiatan rutin bulanan berdasarkan jenjang/kelas')
                    ->schema([
                        Repeater::make('kegiatan_rutin')
                            ->relationship('kegiatan', modifyQueryUsing: fn($query) => $query->where('jenis_kegiatan', 'RUTIN')) // Tetap merujuk ke relasi kegiatan yang sama
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextInput::make('jenis_kegiatan')
                                            ->label('Jenis Kegiatan')
                                            ->hidden()
                                            ->required(),
                                        TextInput::make('nm_kegiatan')
                                            ->label('Nama Kelas/Kegiatan')
                                            ->readOnly()
                                            ->required(),

                                        TextInput::make('jml_terlaksana')
                                            ->label('Terlaksana')
                                            ->numeric()
                                            ->suffix('pertemuan')
                                            ->placeholder('0')
                                            ->required(),

                                        TextInput::make('keterangan')
                                            ->label('Keterangan')
                                            ->placeholder('Keterangan singkat'),

                                        // Hidden field untuk menandai ini kegiatan rutin saat simpan
                                        Hidden::make('jenis_kegiatan')
                                            ->default('rutin'),
                                    ]),
                            ])
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false)
                            ->afterStateHydrated(function (Repeater $component, ?PjpReport $record, $state) {
                                if (empty($state)) {
                                    $settings = PjpSchedule::find($record->pjp_schedule_id);

                                    $defaultData = [];
                                    $isDesa = AccessHelper::isDesa() ? 'kegiatan_desa' : 'kegiatan_kelompok';

                                    foreach ($settings['list_laporan'][$isDesa] as $index => $setting) {
                                        $defaultData[$index]['jenis_kegiatan'] = 'RUTIN';
                                        $defaultData[$index]['nm_kegiatan'] = $setting;
                                    }

                                    $component->state($defaultData);
                                }
                            })
                    ]),

                // --- BAGIAN Ib: KEGIATAN KHUSUS ---
                Section::make('I.b Kegiatan Khusus')
                    ->description('Kegiatan di luar jadwal rutin (Seminar, Outbound, dll)')
                    ->schema([
                        Repeater::make('kegiatan_khusus')
                            ->relationship('kegiatan', modifyQueryUsing: fn($query) => $query->where('jenis_kegiatan', 'KHUSUS'))
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('nm_kegiatan')
                                            ->label('Nama Kegiatan')
                                            ->required(),

                                        DatePicker::make('tanggal')
                                            ->required(),

                                        TextInput::make('materi')
                                            ->columnSpanFull()
                                            ->required(),

                                        TextInput::make('peserta')
                                            ->placeholder('Contoh: Semua Generus')
                                            ->required(),

                                        FileUpload::make('dokumentasi')
                                            ->image()
                                            ->directory('pjp-khusus'),

                                        // Hidden field untuk menandai ini kegiatan khusus
                                        Hidden::make('jenis_kegiatan')
                                            ->default('khusus'),
                                    ]),
                            ])
                            ->itemLabel(fn(array $state): ?string => $state['nm_kegiatan'] ?? 'Kegiatan Khusus Baru')
                            ->addActionLabel('Tambah Kegiatan Khusus')
                            ->collapsible(),
                    ]),

                // --- BAGIAN III: MUSYAWAROH ---
                Section::make('II. Musyawaroh')
                    ->description('Ceklis musyawaroh rutin bulanan')
                    ->schema([
                        Repeater::make('musyawaroh_rutin')
                            ->relationship('musyawaroh')
                            ->schema([
                                Grid::make(3) // Membagi baris agar ringkas
                                    ->schema([
                                        // Field Kategori dibuat readonly/disabled agar user tidak mengubah nama musyawaroh rutinnya
                                        TextInput::make('judul_musyawaroh')
                                            ->label('Judul Musyawaroh')
                                            ->readOnly()
                                            ->required(),

                                        // Pengganti ceklis: Jika tidak diisi tanggal, dianggap belum musyawaroh
                                        // Atau bisa tambah field boolean 'is_done' jika di tabel ada
                                        DatePicker::make('tanggal')
                                            ->label('Tanggal Pelaksanaan')
                                            ->placeholder('Pilih tanggal jika terlaksana'),

                                        FileUpload::make('dokumentasi')
                                            ->label('Upload Foto')
                                            ->image()
                                            ->directory('pjp-musyawaroh')
                                            ->multiple()
                                            ->appendFiles(),
                                    ]),
                            ])
                            ->addable(false) // Mencegah user menambah baris baru di luar list rutin
                            ->deletable(false) // Mencegah user menghapus baris rutin
                            ->reorderable(false) // Agar urutan tetap konsisten
                            ->defaultItems(4) // Misal ada 4 musyawaroh rutin wajib
                            ->afterStateHydrated(function (Repeater $component, ?PjpReport $record, $state) {
                                if (empty($state)) {
                                    $settings = PjpSchedule::find($record->pjp_schedule_id);

                                    $defaultData = [];
                                    $isDesa = AccessHelper::isDesa() ? 'musyawaroh_desa' : 'musyawaroh_kelompok';

                                    foreach ($settings['list_laporan'][$isDesa] as $index => $setting) {
                                        $defaultData[$index]['judul_musyawaroh'] = $setting;
                                    }
                                    
                                    $component->state($defaultData);
                                }
                            })
                            ->mutateDehydratedStateUsing(function (array $state) {
                                // Opsional: Filter agar hanya data yang diisi tanggal saja yang masuk ke database
                                return array_filter($state, fn($item) => !empty($item['tanggal']));
                            }),
                    ]),

                // Kepengurusan
                Section::make('III. Kepengurusan')
                    ->description('Ceklis kepengurusan kelompok')
                    ->schema([
                        Repeater::make('pengurus_pjp')
                            ->relationship('pengurus')
                            ->label('Pengurus PJP')
                            ->schema([
                                Grid::make(3) // Membagi baris agar ringkas
                                    ->schema([
                                        Hidden::make('kategori_pengurus'),

                                        TextInput::make('nm_dapukan')
                                            ->label('Nama Dapukan')
                                            ->readOnly()
                                            ->required(),

                                        // Pengganti ceklis: Jika tidak diisi tanggal, dianggap belum musyawaroh
                                        // Atau bisa tambah field boolean 'is_done' jika di tabel ada
                                        TextInput::make('nm_pengurus')
                                            ->label('Nama Pengurus')
                                            ->placeholder('Masukkan Nama Pengurus'),
                                        
                                        TextInput::make('no_telp')
                                            ->label('No. Telepon')
                                            ->placeholder('Masukkan No. Telepon'),
                                    ]),
                            ])
                            ->addable(false) // Mencegah user menambah baris baru di luar list rutin
                            ->deletable(false) // Mencegah user menghapus baris rutin
                            ->reorderable(false) // Agar urutan tetap konsisten
                            ->defaultItems(4) // Misal ada 4 musyawaroh rutin wajib
                            ->afterStateHydrated(function (Repeater $component, ?PjpReport $record, $state) {
                                if (empty($state)) {
                                    $settings = PjpSchedule::find($record->pjp_schedule_id);

                                    $isDesa = AccessHelper::isDesa() ? 'pengurus_pjp_desa' : 'pengurus_pjp_kelompok';
                                    $defaultData = [];
                                    foreach ($settings['list_laporan'][$isDesa] as $index => $setting) {
                                        $defaultData[$index]['kategori_pengurus'] = 'PJP';
                                        $defaultData[$index]['nm_dapukan'] = $setting;
                                    }
                                    
                                    $component->state($defaultData);
                                }
                            }),
                        Repeater::make('pengurus_lima_unsur')
                            ->label('Pengurus 5 Unsur')
                            ->relationship('pengurus')
                            ->schema([
                                Grid::make(3) // Membagi baris agar ringkas
                                    ->schema([
                                        Hidden::make('kategori_pengurus'),

                                        TextInput::make('nm_dapukan')
                                            ->label('Nama Dapukan')
                                            ->readOnly()
                                            ->required(),

                                        TextInput::make('nm_pengurus')
                                            ->label('Nama Pengurus')
                                            ->placeholder('Masukkan Nama Pengurus'),
                                        
                                        TextInput::make('no_telp')
                                            ->label('No. Telepon')
                                            ->placeholder('Masukkan No. Telepon'),
                                    ]),
                            ])
                            ->addable(false) // Mencegah user menambah baris baru di luar list rutin
                            ->deletable(false) // Mencegah user menghapus baris rutin
                            ->reorderable(false) // Agar urutan tetap konsisten
                            ->defaultItems(4) // Misal ada 4 musyawaroh rutin wajib
                            ->hidden(fn() => AccessHelper::isDesa())
                            ->afterStateHydrated(function (Repeater $component, ?PjpReport $record, $state) {
                                if (empty($state)) {
                                    $settings = PjpSchedule::find($record->pjp_schedule_id);

                                    $defaultData = [];
                                    
                                    if(AccessHelper::isKelompok()) {
                                        foreach ($settings['list_laporan']['pengurus_lima_unsur_kelompok'] as $index => $setting) {
                                            $defaultData[$index]['kategori_pengurus'] = 'LIMA UNSUR';
                                            $defaultData[$index]['nm_dapukan'] = $setting;
                                        }
                                    }
                                    
                                    $component->state($defaultData);
                                }
                            }),
                    ]),

                Section::make('IV. Lainnya')
                    ->description('Keterangan tambahan yang ingin disampaikan, bisa berupa masukan, kendala, dan lain-lain')
                    ->schema([
                        Textarea::make('keterangan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pjpSchedule.bulan')
                    ->label('Bulan')
                    ->searchable(),
                TextColumn::make('pjpSchedule.tahun')
                    ->label('Tahun')
                    ->searchable(),
                TextColumn::make('pjpSchedule.deadline_laporan')
                    ->label('Deadline')
                    ->dateTime('d M Y H:i')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state) => match ($state) {
                        'BELUM DIISI' => 'warning',
                        'SELESAI' => 'success',
                        'TIDAK LAPORAN' => 'danger'
                    })
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Isi Laporan')
                    ->hidden(fn(PjpReport $record) => $record->status === 'SELESAI'),
                Action::make('cetak_laporan')
                    ->label('PDF')
                    ->icon('heroicon-o-printer')
                    ->url(fn(PjpReport $record) => route('cetak.pjp', $record->id)) // Panggil nama route
                    ->openUrlInNewTab()
                    ->hidden(fn(PjpReport $record) => $record->status !== 'SELESAI'), // Sembunyikan jika belum selesai
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Tidak ada data laporan')
            ->recordUrl(false);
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
            'index' => ListPjpReports::route('/'),
            'create' => CreatePjpReport::route('/create'),
            'edit' => EditPjpReport::route('/{record}/edit'),
        ];
    }
}
