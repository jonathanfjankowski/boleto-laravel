# Changelog

Todas as mudanças relevantes deste pacote são documentadas aqui.
Formato baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/).

## [1.0.0] - 2026-12-28

### Adicionado

- Geração de boletos (PDF/HTML), remessas CNAB 240/400 e leitura de retorno
  para os principais bancos (BB, Itaú, Bradesco, Caixa, Santander, Sicredi,
  Banrisul, Bancoob/Sicoob, Inter, C6, Vortx, Grafeno, Delbank e outros).
- Boleto com Pix (QR Code e copia e cola) e webhook do Banco Inter.
- Suporte duplo de versão:
  - PHP 7.4 + Laravel 8 (ambientes legados)
  - PHP ^8.3 + Laravel 13
- CI com matriz PHP 7.4/Laravel 8 e PHP 8.4/Laravel 13 (121 testes).

### Alterado

- Pacote renomeado para `jonathanfjankowski/boleto-laravel`, namespace
  `JonathanFjankowski\LaravelBoleto\`.
- Webhook do Inter usa `switch` (compatível com PHP 7.4) em vez de `match`.

### Créditos

- Baseado no trabalho original de Eduardo Gusmão
  ([github.com/eduardokum](https://github.com/eduardokum)), sob a licença MIT —
  aviso de copyright mantido no arquivo `LICENSE`.
