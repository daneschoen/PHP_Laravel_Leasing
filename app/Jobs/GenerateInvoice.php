<?php
namespace App\Jobs;

use Barryvdh\DomPDF\Facade\Pdf;

class GenerateInvoice {
public function handle($contract){
$pdf = Pdf::loadView('pdf.invoice',['contract'=>$contract]);
\Storage::put('invoices/'.$contract->id.'.pdf',$pdf->output());
}
}
