<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;

class MerrellController extends Controller
{
    public function index()
    {
        return view('merrell.index'); // Asegúrate de que esté en resources/views/merrell/index.blade.php
    }

    public function enviar(Request $request)
    {
        $data = $request->all();

        // Cargar la librería de Google BigQuery
        $projectId = env('BIGQUERY_PROJECT_ID');
        $dataset = env('BIGQUERY_DATASET');
        $table = env('BIGQUERY_TABLE');
        // Permitir rutas relativas a storage/app o base_path
        $keyFileEnv = env('BIGQUERY_KEY_FILE');
        if (str_starts_with($keyFileEnv, 'storage/app/')) {
            $keyFile = storage_path('app/' . substr($keyFileEnv, strlen('storage/app/')));
        } elseif (str_starts_with($keyFileEnv, 'storage/')) {
            $keyFile = storage_path(substr($keyFileEnv, strlen('storage/')));
        } else {
            $keyFile = base_path($keyFileEnv);
        }

        // Convertir arrays a string para BigQuery
        $si_preg_01_01 = $data['si_preg_01_01'] ?? '';
        if (is_array($si_preg_01_01)) {
            $si_preg_01_01 = implode(', ', $si_preg_01_01);
        }
        $si_preg_01_02 = $data['si_preg_01_02'] ?? '';
        if (is_array($si_preg_01_02)) {
            $si_preg_01_02 = implode(', ', $si_preg_01_02);
        }
        $si_preg_02_01 = $data['si_preg_02_01'] ?? '';
        if (is_array($si_preg_02_01)) {
            $si_preg_02_01 = implode(', ', $si_preg_02_01);
        }
        $row = [
            'id' => uniqid(),
            'pais' => $data['pais'] ?? '',
            'ciudad' => $data['ciudad'] ?? '',
            'nombre' => $data['nombre'] ?? '',
            'correo' => $data['correo'] ?? '',
            'preg_01' => $data['preg_01'] ?? '',
            'no_preg_01_01' => $data['no_preg_01_01'] ?? '',
            'no_preg_01_02' => $data['no_preg_01_02'] ?? '',
            'si_preg_01_01' => $si_preg_01_01,
            'si_preg_01_02' => $si_preg_01_02,
            'preg_02' => $data['preg_02'] ?? '',
            'no_preg_02_01' => $data['no_preg_02_01'] ?? '',
            'no_preg_02_02' => $data['no_preg_02_02'] ?? '',
            'si_preg_02_01' => $si_preg_02_01,
            'preg_03' => $data['preg_03'] ?? '',
        ];

        try {
            $bigQuery = new \Google\Cloud\BigQuery\BigQueryClient([
                'projectId' => $projectId,
                'keyFilePath' => $keyFile,
            ]);
            $datasetObj = $bigQuery->dataset($dataset);
            $tableObj = $datasetObj->table($table);
            $insertResponse = $tableObj->insertRows([
                ['data' => $row]
            ]);

            if ($insertResponse->isSuccessful()) {
                return response()->json(['mensaje' => 'Formulario enviado correctamente']);
            } else {
                return response()->json(['mensaje' => 'Error al enviar a BigQuery', 'errores' => $insertResponse->info()], 500);
            }
        } catch (\Exception $e) {
            Log::error('BigQuery error', [
                'exception' => $e,
                'data' => $data
            ]);
            return response()->json(['mensaje' => 'Error al conectar con BigQuery', 'error' => $e->getMessage()], 500);
        }
    }
}
