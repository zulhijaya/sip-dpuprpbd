<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;

class Home extends Component
{
    #[Validate('required', message: 'Nomor surat tidak boleh kosong')]
    public $nomor_surat = '';

    public function search()
    {
        $this->validate();

        // Ganti semua "/" menjadi "_"
        $formattedNomor = str_replace('/', '_', $this->nomor_surat);

        return redirect()->route('tracking.result', ['nomor_surat' => $formattedNomor]);
    }

    #[Title('DPUPR PBD - Sistem Informasi Persuratan')]
    public function render()
    {
        return view('livewire.home');
    }
}
