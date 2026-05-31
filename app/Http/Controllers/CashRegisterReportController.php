<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use Barryvdh\DomPDF\Facade\Pdf;

class CashRegisterReportController extends Controller
{
    public function print(CashRegister $cashRegister)
    {
        $pdf = Pdf::loadView(
            'pdfs.cash-register-report',
            [
                'cashRegister' => $cashRegister,
            ]
        );

        return $pdf->stream(
            'fechamento-caixa-' . $cashRegister->id . '.pdf'
        );
    }
}