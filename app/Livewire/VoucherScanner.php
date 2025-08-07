<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;

class VoucherScanner extends Component
{
    public string $code = '';
    public ?string $message = null;
    public ?string $status = null;

    public function redeem()
    {
        $voucher = Voucher::where('code', $this->code)->first();

        if (! $voucher) {
            $this->status = 'error';
            $this->message = '❌ Gutschein ungültig.';
            return;
        }

        if (! $voucher->sold) {
            $this->status = 'warning';
            $this->message = '⚠️ Gutschein wurde noch nicht verkauft.';
            return;
        }

        if ($voucher->redeemed) {
            $this->status = 'warning';
            $this->message = '⚠️ Gutschein wurde bereits am ' . $voucher->redeemed_at->format('d.m.Y H:i') . ' eingelöst.';
            return;
        }

        $voucher->update([
            'redeemed' => true,
            'redeemed_at' => now(),
            'redeemed_at_store_id' => Auth::user()->store_id,
        ]);

        $this->status = 'success';
        $this->message = '✅ Gutschein erfolgreich eingelöst!';
        $this->code = '';
    }

    public function render()
    {
        return view('livewire.voucher-scanner');
    }
}
