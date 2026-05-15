<?php

namespace App\Services;

use App\Contracts\IAnimalRepository;

class ReporteService
{
    public function __construct(
        private IAnimalRepository $animalRepository
    ) {}

    public function generarReporteInventario(int $ranchoId): array
    {
        return $this->animalRepository->findAllByRancho($ranchoId);
    }

    public function buscarAnimalPorArete(string $arete): ?object
    {
        return $this->animalRepository->findByArete($arete);
    }
}