
<?php

use Livewire\Component;
use Illuminate\Support\Facades\Session;

new class extends Component
{
    public $locale;

    public function mount()
    {
        $this->locale = app()->getLocale();
    }

    public function changeLanguage($locale)
    {
        if (! in_array($locale, ['id', 'en'])) {
            return;
        }

        Session::put('locale', $locale);

        $this->locale = $locale;

        return redirect(request()->header('Referer'));
    }
};
?>

<div class="w-full">

    <flux:dropdown position="right" align="start">

        {{-- Language Button --}}
        <flux:button
            variant="ghost"
            icon-trailing="chevron-down"
            class="w-full justify-center"
            size="sm"
            title="Pilih bahasa"
        >
            {{ strtoupper($locale) }}
        </flux:button>

        {{-- Language Options --}}
        <flux:menu>

            <flux:menu.item
                as="button"
                wire:click="changeLanguage('id')"
                :icon="$locale === 'id' ? 'check' : null"
            >
                Bahasa Indonesia
            </flux:menu.item>

            <flux:menu.item
                as="button"
                wire:click="changeLanguage('en')"
                :icon="$locale === 'en' ? 'check' : null"
            >
                English
            </flux:menu.item>

        </flux:menu>

    </flux:dropdown>

</div>
