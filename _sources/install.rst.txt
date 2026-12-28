Installation
============

**Requirements**

- `Intl Extension <http://php.net/manual/pt_BR/book.intl.php>`_
- PHP 7.4 with Laravel 8, or PHP ^8.3 with Laravel ^13

.. note::
   PHP 8.0-8.2 are intentionally not supported. The PHP 7.4/Laravel 8 stack
   is EOL (2022/2023) and receives no security patches; it is kept for
   existing legacy environments — prefer PHP ^8.3/Laravel ^13 for new
   installations.


At the command line::

    composer require "jonathanfjankowski/boleto-laravel"

Or, Put in your composer.json file::

    {
        "jonathanfjankowski/boleto-laravel": "*"
    }
