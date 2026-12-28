<?php

namespace Retorno;

use Exception;
use JonathanFjankowski\LaravelBoleto\Tests\TestCase;

class FactoryTest extends TestCase
{
    public function testCriarEmBranco()
    {
        $this->expectException(Exception::class);
        $retorno = \JonathanFjankowski\LaravelBoleto\Cnab\Retorno\Factory::make('');
        $retorno->processar();
    }

    public function testCriarComRemessa()
    {
        $this->expectException(Exception::class);
        $retorno = \JonathanFjankowski\LaravelBoleto\Cnab\Retorno\Factory::make(__DIR__.'/files/cnab400/remessa.txt');
        $retorno->processar();
    }

    public function testCriarComPathQueNaoExiste()
    {
        $this->expectException(Exception::class);
        $retorno = \JonathanFjankowski\LaravelBoleto\Cnab\Retorno\Factory::make(__DIR__.'/files/cnab400/naoexiste.txt');
        $retorno->processar();
    }

    public function testCriarComRetornoBancoNaoExiste()
    {
        $this->expectException(Exception::class);
        $retorno = \JonathanFjankowski\LaravelBoleto\Cnab\Retorno\Factory::make(__DIR__.'/files/cnab400/retorno_banco_fake.ret');
        $retorno->processar();
    }

    public function testCriarComFile()
    {
        $retorno = \JonathanFjankowski\LaravelBoleto\Cnab\Retorno\Factory::make(__DIR__.'/files/cnab400/bradesco.ret');
        $retorno->processar();
        $this->assertTrue(true);
    }

    public function testCriarComString()
    {
        $retorno = \JonathanFjankowski\LaravelBoleto\Cnab\Retorno\Factory::make(file_get_contents(__DIR__.'/files/cnab400/bradesco.ret'));
        $retorno->processar();
        $this->assertTrue(true);
    }
}
