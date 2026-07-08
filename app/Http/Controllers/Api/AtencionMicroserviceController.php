<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AtencionMedicaMicroservice;
use Illuminate\Http\Request;

class AtencionMicroserviceController extends Controller
{
    public function validar(Request $request, AtencionMedicaMicroservice $atencionService)
    {
        $data = $request->validate($atencionService->reglasValidacion());

        return response()->json([
            'success' => true,
            'message' => 'Datos de atencion validos.',
            'microservicio' => 'AtencionMedicaMicroservice',
            'data' => $data,
        ]);
    }
}
