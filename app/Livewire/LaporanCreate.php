<?php

namespace App\Livewire;



use App\Models\Laporan;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class LaporanCreate extends Component
{
    use WithFileUploads;

    public string $judul;
    public string $detail;
    public $foto = null;

    protected $rules = [
        'judul'     => ['required', 'string', 'min:5',],
        'detail'    => ['required', 'min:10'],
        'foto'      => ['nullable', 'image', 'max:2048']
    ];


    public function save() : void
    {

        $this->validate();

        $path = null;
        if ($this->foto) {
            $path = $this->foto->store('laporans', 'public');
        }

        Laporan::create([
            'pelapor_id'    => Auth::id(),
            'judul'         => $this->judul,
            'detail'        => $this->detail,
            'foto_path'     => $path,
            'status'        => 'proses',
        ]);

        $this->reset(['judul', 'detail', 'foto']);
        session()->flash('success', 'Laporan berhasil disimpan');
        $this->dispatch('laporan-created');

    }

    public function render()
    {
        return view('livewire.laporan-create');
    }
}
