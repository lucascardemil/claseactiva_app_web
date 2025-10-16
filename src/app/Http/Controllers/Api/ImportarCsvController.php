<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImportarCsvController extends Controller
{
    /**
     * Importa un CSV a la tabla indicada.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
            'table' => 'required|string'
        ]);

        $path = $request->file('file')->getRealPath();
        $table = $request->input('table');

        // Abrir archivo CSV
        if (($handle = fopen($path, "r")) !== FALSE) {
            $header = fgetcsv($handle, 1000, ","); // primera fila como encabezados

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $row = [];

                foreach ($header as $i => $colName) {
                    $row[$colName] = $data[$i] ?? null;
                }

                DB::table($table)->insert($row);
            }
            fclose($handle);
        }

        return response()->json([
            'status' => true,
            'message' => "Datos importados a la tabla {$table}"
        ], 201);
    }
}
