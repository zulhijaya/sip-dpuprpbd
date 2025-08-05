<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Proposal;
use Livewire\Attributes\Title;

class TrackingResult extends Component
{
    public $proposal;

    public function mount($nomor_surat)
    {
        // Ganti semua "_" menjadi "/"
        $no_surat = str_replace('_', '/', $nomor_surat);

        $this->proposal = Proposal::where('no_surat', $no_surat)->first();
    }

    #[Title('DPUPR PBD - Tracking Surat')]
    public function render()
    {
        return view('livewire.tracking-result', [
            'proposal' => $this->proposal ? $this->proposal->load([
                'progresses' => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }
            ]) : null,
        ]);
    }
}
