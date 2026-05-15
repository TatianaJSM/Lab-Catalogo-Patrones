<?php

namespace Tests;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use App\Observers\RegistroPesoSubject;
use PHPUnit\Framework\TestCase;

class RegistroPesoSubjectTest extends TestCase
{
    public function test_notifica_a_todos_los_observadores(): void
    {
        $subject = new RegistroPesoSubject();

        $observer1 = $this->createMock(IRegistroPesoObserver::class);
        $observer2 = $this->createMock(IRegistroPesoObserver::class);
        $observer3 = $this->createMock(IRegistroPesoObserver::class);

        $observer1
            ->expects($this->once())
            ->method('onPesoRegistrado');

        $observer2
            ->expects($this->once())
            ->method('onPesoRegistrado');

        $observer3
            ->expects($this->once())
            ->method('onPesoRegistrado');

        $subject->suscribir($observer1);
        $subject->suscribir($observer2);
        $subject->suscribir($observer3);

        $registro = $this->createMock(RegistroPeso::class);

        $subject->registrarPeso($registro);
    }
}