<?php

namespace App\Http\Controllers;

use App\Exports\RegisterationsExport;
use Maatwebsite\Excel\Facades\Excel;

class RegisterationExportController extends Controller
{
    public function exportExcel()
    {
        return Excel::download(
            new RegisterationsExport,
            'registerations.xlsx'
        );
    }
}