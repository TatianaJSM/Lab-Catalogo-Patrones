<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).




# Lab: Catálogo de Patrones en BovWeight CR

## Descripción

Este proyecto corresponde al laboratorio de implementación de patrones de diseño en Laravel para el caso BovWeight CR.

Se desarrollaron los siguientes patrones:

- Factory
- Repository
- Observer
- Strategy

El objetivo fue aplicar patrones de diseño para reducir acoplamiento, mejorar la mantenibilidad y facilitar la extensión del sistema.

---

# Patrones Implementados

## 1. Factory Method

Se implementó una fábrica de razas bovinas utilizando:

- IRazaFactory
- RazaFactory
- Brahman
- Nelore
- Angus

La creación de objetos quedó centralizada y desacoplada del código cliente.

También se registró la factory como singleton en Laravel y se utilizaron servicios con inyección de dependencias.

---

## 2. Repository

Se creó una capa de persistencia abstracta mediante:

- IAnimalRepository
- EloquentAnimalRepository
- InMemoryAnimalRepository

ReporteService fue refactorizado para depender de la interfaz y no directamente de Eloquent.

---

## 3. Observer

Se implementó el patrón Observer para los eventos de registro de peso mediante:

- IRegistroPesoObserver
- RegistroPesoSubject
- NotificadorPropietario
- RecalculadorICC
- WebhookSenasa
- AlertaSMS

También se desarrolló una prueba para verificar la notificación a múltiples observadores.

---

## 4. Strategy

Se implementó el patrón Strategy para algoritmos de estimación de peso utilizando:

- IAlgoritmoEstimacion
- AlgoritmoYolov8
- AlgoritmoRegresionLineal
- AlgoritmoTablaReferencia
- ResultadoEstimacion

EstimadorPesoService fue refactorizado eliminando completamente los bloques if-else.

Además, se implementó un mecanismo fallback utilizando TablaReferencia cuando falla YOLOv8.

---

## Tecnologías

- PHP
- Laravel 13
- PHPUnit

---

## Autor

Tatiana JSM