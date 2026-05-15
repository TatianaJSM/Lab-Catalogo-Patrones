<?php

namespace App\Strategies;

use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;

class AlgoritmoTablaReferencia implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        return new ResultadoEstimacion(
            390.0,
            70.0,
            'Tabla Referencia'
        );
    }
}