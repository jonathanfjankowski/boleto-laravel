Installation
============

**Requirements**

- `Intl Extension <http://php.net/manual/pt_BR/book.intl.php>`_
- PHP ^8.3
- Laravel ^13.0

.. note::
   PHP 7.x is intentionally **not** supported on this branch: PHP 7.4 is EOL
   since 2022 and Laravel 8 (the last release compatible with PHP 7.4) has
   received no security patches since 2023. Keeping PHP 7 support would pin
   the package to that dead stack and double the maintenance (CI matrix,
   dependencies and CNAB fix backports). A legacy PHP 7.4 environment, if
   needed, should be served by a separate ``legacy`` branch.


At the command line::

    composer require "jonathanfjankowski/boleto-laravel"

Or, Put in your composer.json file::

    {
        "jonathanfjankowski/boleto-laravel": "*"
    }
