<?php

namespace App\Services;

use App\Contracts\IAlgoritmoEstimacion;
use App\Strategies\AlgoritmoTablaReferencia;
use App\ValueObjects\ResultadoEstimacion;

class EstimadorPesoService
{
    public function __construct(
        private IAlgoritmoEstimacion $algoritmo
    ) {}

    public function estimar(array $datos): ResultadoEstimacion
    {
        try {
            return $this->algoritmo->ejecutar($datos);
        } catch (\Exception $e) {

            $fallback = new AlgoritmoTablaReferencia();

            return $fallback->ejecutar($datos);
        }
    }
}