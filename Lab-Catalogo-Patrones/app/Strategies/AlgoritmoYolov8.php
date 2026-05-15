<?php

namespace App\Strategies;

use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;

class AlgoritmoYolov8 implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        return new ResultadoEstimacion(
            450.5,
            95.0,
            'YOLOv8'
        );
    }
}