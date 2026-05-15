<?php

namespace App\Factories;

use App\Contracts\IRazaFactory;
use App\Domain\Razas\Angus;
use App\Domain\Razas\Brahman;
use App\Domain\Razas\Nelore;
use App\Domain\Razas\Raza;
use InvalidArgumentException;

class RazaFactory implements IRazaFactory
{
    private array $razas;

    public function __construct()
    {
        $this->razas = [
            'brahman' => Brahman::class,
            'nelore' => Nelore::class,
            'angus' => Angus::class,
        ];
    }

    public function create(string $nombreRaza): Raza
    {
        $clave = strtolower(trim($nombreRaza));

        if (!array_key_exists($clave, $this->razas)) {
            throw new InvalidArgumentException("La raza {$nombreRaza} no está registrada.");
        }

        $claseRaza = $this->razas[$clave];

        return new $claseRaza();
    }
}