<?php

namespace App\Strategies;

use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;

class AlgoritmoRegresionLineal implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $peso = ($datosEntrada['altura'] * 2.5) + 100;

        return new ResultadoEstimacion(
            $peso,
            80.0,
            'Regresion Lineal'
        );
    }
}