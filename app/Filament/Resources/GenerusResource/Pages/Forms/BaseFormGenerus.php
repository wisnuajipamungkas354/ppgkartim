<?php

namespace App\Filament\Resources\GenerusResource\Pages\Forms;

use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use App\Helpers\AccessHelper;
use App\Models\Daerah;
use App\Models\Desa;
use App\Models\Kelompok;
use App\Models\Minat;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\HtmlString;

class BaseFormGenerus
{
  public static function getBaseForm(): array
    {
        return [
            Step::make('Jenis Data')
                ->schema([
                    Select::make('kategori')
                        ->label('Kategori Generus')
                        ->options(function() {
                            $roleName = AccessHelper::getActiveRoleName();
                            if(in_array($roleName, ['ph_ppg', 'pjp_desa', 'pjp_kelompok', 'kurikulum', 'super_admin'])) {
                                return [
                                    'PAUD' => 'Paud/TK',
                                    'CABERAWIT' => 'Caberawit (SD)',
                                    'PRA_REMAJA' => 'Pra Remaja (SMP)',
                                    'REMAJA' => 'Remaja (SMA/K)',
                                    'PRA_NIKAH' => 'Pra Nikah (Lepas Pelajar)'
                                ];
                            } elseif(in_array($roleName, ['mudamudi_daerah', 'mudamudi_desa', 'mudamudi_kelompok'])) {
                                return [
                                    'PRA_REMAJA' => 'Pra Remaja (SMP)',
                                    'REMAJA' => 'Remaja (SMA/K)',
                                    'PRA_NIKAH' => 'Pra Nikah (Lepas Pelajar)'
                                ];
                            }
                        })
                        ->required()
                ]),
            Step::make('Data Diri')
                ->schema(fn(Get $get) => GenerusForm::getForms($get)),
            Step::make('Sambung')
                ->schema([
                    Select::make('daerah_id')
                        ->label('Daerah')
                        ->options(function() {
                            if(AccessHelper::isSuperAdmin()) {
                                return Daerah::query()->pluck('nm_daerah', 'id');
                            }
                        })
                        ->required()
                        ->live()
                        ->preload()
                        ->visible(fn() => AccessHelper::isSuperAdmin()),
                    Select::make('desa_id')
                        ->label('Desa')
                        ->options(function(Get $get){
                            if(AccessHelper::isDaerah() || AccessHelper::isSuperAdmin()) {
                                if(auth()->user()->hasRole(['super_admin'])) {
                                    return Desa::query()->where('daerah_id', $get('daerah_id'))->pluck('nm_desa', 'id');
                                } else {
                                    return Desa::query()->pluck('nm_desa', 'id');
                                }
                            }
                        })
                        ->required()
                        ->searchable()
                        ->afterStateUpdated(fn (Set $set) => $set('kelompok_id', null))
                        ->live()
                        ->preload()
                        ->visible(fn() => AccessHelper::isDaerah() || AccessHelper::isSuperAdmin()),
                    Select::make('kelompok_id')
                        ->label('Kelompok')
                        ->options(function (Get $get) {
                            if(!AccessHelper::isKelompok()) {
                                return Kelompok::query()->where('desa_id', $get('desa_id'))->pluck('nm_kelompok', 'id');
                            }
                        })
                        ->required()
                        ->searchable()
                        ->live()
                        ->preload()
                        ->visible(fn() => !AccessHelper::isKelompok()),
            ])->visible(fn() => !AccessHelper::isKelompok()),
            Step::make('Orang Tua')
                ->schema([
                    TextInput::make('nm_ayah')
                        ->label('Nama Ayah Kandung')
                        ->placeholder('Masukkan nama ayah')
                        ->required(),
                    TextInput::make('nm_ibu')
                        ->label('Nama Ibu Kandung')
                        ->placeholder('Masukkan nama ibu')
                        ->required(),
                    TextInput::make('no_hp_wali')
                        ->label('Nomor HP/WhatsApp Orang Tua')
                        ->placeholder('Masukkan nomor HP/WA'),
                ]),
            Step::make('Minat & Bakat')
                ->schema([
                    Select::make('minat_bakat')
                        ->label('Minat & Bakat')
                        ->options(fn() => Minat::all()->pluck('nm_minat', 'slug'))
                        ->searchable()
                        ->multiple()
                        ->required(fn(Get $get) => $get('kategori') == 'PRA_NIKAH'),
                    TextInput::make('bakat_lainnya')
                        ->label('Minat & Bakat Lainnya (Jika tidak ada dalam list)')
                        ->placeholder('Masukkan disini')
                ])
                ->visible(fn(Get $get) => !$get('kategori') == null && !in_array($get('kategori'), ['PAUD', 'CABERAWIT']))
        ];
    }
}