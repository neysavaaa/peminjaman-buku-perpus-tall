<?php

namespace App\Livewire\Settings;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Appearance settings')]
class Appearance extends Component
{
    public string $layout = 'sidebar';

    public function mount(): void
    {
        $this->layout = Cache::store('file')->get('app_layout', 'sidebar');
    }

    public function saveLayout(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        if (! in_array($this->layout, ['sidebar', 'navbar'], true)) {
            return;
        }

        Cache::store('file')->forever('app_layout', $this->layout);

        session()->flash('success', 'Pengaturan layout berhasil disimpan.');

        $this->redirect(url()->previous());
    }

    public function render(): View
    {
        return view('livewire.settings.appearance');
    }
}
