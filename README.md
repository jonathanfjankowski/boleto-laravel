[![build](https://github.com/jonathanfjankowski/boleto-laravel/actions/workflows/build.yml/badge.svg)](https://github.com/jonathanfjankowski/boleto-laravel/actions/workflows/build.yml)
[![license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

# Boleto Laravel

Biblioteca para geração de boletos, remessas CNAB (240/400) e leitura de retorno para Laravel.

- **PHP:** ^8.3
- **Laravel:** ^13.0

> **Decisão de suporte (registrada):** esta linha principal **não** suporta
> PHP 7.x. O PHP 7.4 está EOL desde 2022 e o Laravel 8 (último compatível com
> PHP 7.4) sem patches de segurança desde 2023 — manter retrocompatibilidade
> exigiria pinar esse stack morto e manutenção dupla (CI, dependências e
> backport de correções CNAB). Se um ambiente legado em PHP 7.4 surgir, ele
> deve ser atendido por uma branch `legacy` separada, sem rebaixar esta linha.

## Instalação

```bash
composer require jonathanfjankowski/boleto-laravel
```

Enquanto o pacote não estiver no Packagist, declare o repositório VCS no `composer.json`:

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/jonathanfjankowski/boleto-laravel" }
    ]
}
```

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
