<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class VoucherController extends Controller
{
    /**
     * Übersicht aller Gutscheine anzeigen
     */
    public function index()
    {
        $vouchers = Voucher::latest()->get();
        return view('vouchers.index', compact('vouchers'));
    }

    /**
     * Formular zur Erstellung eines neuen Gutscheins anzeigen
     */
    public function create()
    {
        return view('vouchers.create');
    }

    /**
     * Neuen Gutschein speichern
     */
    public function store(Request $request)
    {
        $voucher = Voucher::create(); // UUID wird automatisch gesetzt

        return redirect()->route('vouchers.index')->with('success', 'Gutschein wurde erstellt: ' . $voucher->code);
    }

    /**
     * Gutschein per QR-Code einlösen (öffentlich erreichbar)
     */
    public function redeem($code)
    {
        $voucher = Voucher::where('code', $code)->first();

        if (!$voucher) {
            return view('vouchers.error', ['message' => '❌ Gutschein nicht gefunden.']);
        }

        if ($voucher->redeemed) {
            return view('vouchers.error', ['message' => '⚠️ Gutschein wurde bereits eingelöst.']);
        }

        $voucher->update([
            'redeemed' => true,
            'redeemed_at' => Carbon::now(),
            // Optional: Später mit Authentifizierung → 'redeemed_at_store_id' => auth()->user()->store_id
        ]);

        return view('vouchers.redeemed', ['code' => $voucher->code]);
    }

    /**
     * Auswertung: eingelöste Gutscheine nach Datum und Geschäft
     */
    public function stats()
    {
        $vouchers = Voucher::with('store')
            ->where('redeemed', true)
            ->latest('redeemed_at')
            ->get();

        return view('vouchers.stats', compact('vouchers'));
    }

    /**
     * PDF-Etikett für einen Gutschein generieren (Visitenkartenformat für Brother QL-500)
     */
    public function print(Voucher $voucher)
    {
        // PNG statt SVG verwenden – kompatibler mit DomPDF
        $qrPng = base64_encode(
            QrCode::format('png')
                ->size(250)
                ->margin(1)
                ->generate(route('vouchers.redeem', $voucher->code))
        );

        $pdf = Pdf::loadView('vouchers.label', [
                'code' => $voucher->code,
                'qrPng' => $qrPng,
            ])
            ->setPaper([0, 0, 175.748, 79.370], 'landscape'); // 62mm x 28mm Querformat

        return $pdf->download("etikett-{$voucher->code}.pdf");

    }
}
