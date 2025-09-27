<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function export()
    {
        $estudiantes = Estudiante::with('facultad')->get();

        $pdf = Pdf::loadView('pdf.estudiantes', compact('estudiantes'));
        return $pdf->download('estudiantes.pdf');
    }
}