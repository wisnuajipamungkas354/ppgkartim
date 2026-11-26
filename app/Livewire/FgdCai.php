<?php

namespace App\Livewire;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use App\Models\FgdGroup;
use App\Models\FgdNote;
use App\Models\FgdSession;
use App\Models\FgdTheme;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;

class FgdCai extends Component implements HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;

    public $sessions = [];
    public $activeSessionId = '';
    
    public $groups = [];
    public $activeGroupId = '';

    public $themes = [];
    public $activeThemeId = '';

    public ?array $data = [];
    public $isSubmitted = false;

    public function mount()
    {
        $activeSessions = FgdSession::where('status', true)->get();
        $this->sessions = $activeSessions;
        
        if ($activeSessions->count() === 1) {
            $this->activeSessionId = $activeSessions->first()->id;
            $this->updatedActiveSessionId();
        }

        $this->form->fill();
    }

    public function updatedActiveSessionId()
    {
        if ($this->activeSessionId) {
            $this->groups = FgdGroup::where('fgd_session_id', $this->activeSessionId)->get();
            $this->themes = FgdTheme::where('fgd_session_id', $this->activeSessionId)->get();
        } else {
            $this->groups = [];
            $this->themes = [];
        }
        
        $this->activeGroupId = '';
        $this->activeThemeId = '';
        $this->isSubmitted = false;
        $this->loadExistingNote();
    }

    public function updatedActiveGroupId()
    {
        $this->loadExistingNote();
    }

    public function updatedActiveThemeId()
    {
        $this->loadExistingNote();
    }

    public function loadExistingNote()
    {
        $this->isSubmitted = false;

        if ($this->activeGroupId && $this->activeThemeId) {
            $existing = FgdNote::where('fgd_group_id', $this->activeGroupId)
                ->where('fgd_theme_id', $this->activeThemeId)
                ->first();

            if ($existing) {
                $this->form->fill($existing->toArray());
            } else {
                $this->form->fill();
            }
        } else {
            $this->form->fill();
        }
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('INFORMASI NOTULIS')
                    ->schema([
                        Placeholder::make('sesi_fgd')
                            ->label('Sesi FGD')
                            ->content(fn () => collect($this->themes)->firstWhere('id', $this->activeThemeId)?->title ?? '-'),
                        TextInput::make('notulis_name')
                            ->label('Nama Notulis / Pengisi (Opsional)')
                            ->placeholder('Contoh: Ahmad F...'),
                    ])->columns(2),

                Section::make('PROBLEM - PENYEBAB - SOLUSI')
                    ->schema([
                        RichEditor::make('problem')->label('Problem')->placeholder('Tuliskan problem utama...'),
                        RichEditor::make('penyebab')->label('Penyebab')->placeholder('Tuliskan akar penyebab...'),
                        RichEditor::make('solusi')->label('Solusi')->placeholder('Tuliskan usulan solusi...'),
                    ])->columns(1),

                Section::make('ACTION PLAN')
                    ->schema([
                        RichEditor::make('ap_deskripsi')->label('Deskripsi')->placeholder('Tuliskan deskripsi action plan...'),
                        RichEditor::make('ap_nama_kegiatan')->label('Nama Kegiatan')->placeholder('Tuliskan nama kegiatan...'),
                        RichEditor::make('ap_peserta')->label('Peserta')->placeholder('Tuliskan siapa saja pesertanya...'),
                        RichEditor::make('ap_waktu')->label('Waktu')->placeholder('Tuliskan target waktu pelaksanaan...'),
                        RichEditor::make('ap_dana')->label('Dana')->placeholder('Tuliskan rincian kebutuhan dana...'),
                    ])->columns(1),
            ])
            ->statePath('data');
    }

    public function submitFgdNote()
    {
        $this->validate([
            'activeGroupId' => 'required',
            'activeThemeId' => 'required',
        ]);

        $formData = $this->form->getState();

        FgdNote::updateOrCreate(
            [
                'fgd_group_id' => $this->activeGroupId,
                'fgd_theme_id' => $this->activeThemeId,
            ],
            [
                'notulis_name' => $formData['notulis_name'] ?? null,
                'problem' => $formData['problem'] ?? null,
                'penyebab' => $formData['penyebab'] ?? null,
                'solusi' => $formData['solusi'] ?? null,
                'ap_deskripsi' => $formData['ap_deskripsi'] ?? null,
                'ap_nama_kegiatan' => $formData['ap_nama_kegiatan'] ?? null,
                'ap_peserta' => $formData['ap_peserta'] ?? null,
                'ap_waktu' => $formData['ap_waktu'] ?? null,
                'ap_dana' => $formData['ap_dana'] ?? null,
            ]
        );

        $this->isSubmitted = true;
        // Do not clear the form so they can continue editing if they bypass the success message
        // $this->form->fill();
    }

    public function render()
    {
        // Temukan nama grup aktif untuk judul
        $activeGroupName = 'Grup';
        if ($this->activeGroupId) {
            $group = collect($this->groups)->firstWhere('id', $this->activeGroupId);
            if ($group) $activeGroupName = $group->name;
        }

        return view('livewire.fgd-cai', [
            'activeGroupName' => $activeGroupName
        ]); // Hapus layout jika project ini pakai Filament standalone pages atau native layout injection
    }
}
