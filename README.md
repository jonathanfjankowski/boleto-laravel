[![build](https://github.com/jonathanfjankowski/boleto-laravel/actions/workflows/build.yml/badge.svg)](https://github.com/jonathanfjankowski/boleto-laravel/actions/workflows/build.yml)
[![Packagist](https://img.shields.io/packagist/v/jonathanfjankowski/boleto-laravel)](https://packagist.org/packages/jonathanfjankowski/boleto-laravel)
[![Downloads](https://img.shields.io/packagist/dt/jonathanfjankowski/boleto-laravel)](https://packagist.org/packages/jonathanfjankowski/boleto-laravel)
[![license](https://img.shields.io/packagist/l/jonathanfjankowski/boleto-laravel)](LICENSE)

# Boleto Laravel

Biblioteca para geração de boletos, remessas CNAB (240/400) e leitura de retorno para Laravel.

- **PHP:** ^7.4 (com Laravel 8) ou ^8.3 (com Laravel 13)
- **Laravel:** ^8.0 ou ^13.0

| PHP | Laravel | PHPUnit (dev) |
|---|---|---|
| 7.4 | 8.x | ^9.5 |
| ^8.3 | 13.x | ^12.0 |

> **Nota:** PHP 8.0–8.2 ficam fora intencionalmente (nem o Laravel 8 os
> recomenda, nem o 13 os aceita). O stack PHP 7.4/Laravel 8 está EOL
> (2022/2023) e sem patches de segurança — mantido para ambientes legados
> existentes; prefira PHP ^8.3/Laravel ^13 em instalações novas.

## Instalação

```bash
composer require jonathanfjankowski/boleto-laravel
```

Disponível no [Packagist](https://packagist.org/packages/jonathanfjankowski/boleto-laravel).

## Uso

```php
use JonathanFjankowski\LaravelBoleto\Pessoa;
use JonathanFjankowski\LaravelBoleto\Boleto\Banco\Bb;

$beneficiario = new Pessoa([
    'nome' => 'Empresa Exemplo',
    'cnpj' => '12345678000190',
]);

$pagador = new Pessoa([
    'nome' => 'Cliente Exemplo',
    'cpf' => '12345678901',
]);

$boleto = new Bb([
    'dataVencimento' => new DateTime('2026-12-31'),
    'valor' => 100.00,
    'numero' => 1,
    'numeroDocumento' => 1,
    'pagador' => $pagador,
    'beneficiario' => $beneficiario,
    'carteira' => 17,
    'agencia' => '1234',
    'conta' => '12345',
]);
```

Veja exemplos completos em [`exemplos/`](exemplos/) e a documentação em [`docs/`](docs/).

## Créditos

Este pacote é baseado no trabalho original de **Eduardo Gusmão**
([github.com/eduardokum](https://github.com/eduardokum)), distribuído sob a
licença MIT. O aviso de copyright original é mantido no arquivo
[`LICENSE`](LICENSE), conforme exigido pela licença.

## Licença

MIT — veja [`LICENSE`](LICENSE).
