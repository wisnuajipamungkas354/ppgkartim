<?php

namespace App\Filament\Resources\KelompokResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\KelompokResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Contracts\Support\Htmlable;

class ManageKelompoks extends ManageRecords
{
    protected static string $resource = KelompokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah')
                ->modalHeading('Tambah Kelompok')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false)
                ->modalSubmitActionLabel('Simpan')
                ->successNotificationTitle('Berhasil ditambahkan')
        ];
    }

    public function getTitle(): string|Htmlable
    {
        return 'Kelompok';
    }
}
