<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleReceiptController extends Controller
{
    public function print(Sale $sale)
    {
        $sale->load([
    'company',
    'customer',
    'items',
]);

        $pdf = Pdf::loadView(
            'pdfs.sale-receipt',
            [
                'sale' => $sale,
            ]
        );

        return $pdf->stream(
            'comprovante-' . $sale->number . '.pdf'
        );
    }
}