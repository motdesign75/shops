<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;

class StoreController extends Controller
{
    /**
     * Zeigt eine Übersicht aller Stores mit QR-Codes.
     */
    public function qrCodes()
    {
        $stores = Store::all();

        return view('stores.qr-codes', compact('stores'));
    }

    /**
     * Generiert ein PDF mit allen QR-Codes.
     */
    public function qrCodesPdf()
    {
        $stores = Store::all();

        $pdf = Pdf::loadView('stores.qr-codes-pdf', compact('stores'))->setPaper('a4', 'portrait');

        return $pdf->download('store-qr-codes.pdf');
    }
}
