<?php

//Testes da viatura (ficha 7): validacao e gravar, ler, atualizar e apagar na base de dados
//correm na base de teste (frotagest_test), e no fim de cada teste o Codeception desfaz tudo
namespace common\tests\Unit\Models;

use Codeception\Test\Unit;
use common\models\categoria;
use common\models\viatura;

class ViaturaTest extends Unit
{
    //uma categoria para as viaturas dos testes (a viatura precisa de uma categoria que exista)
    private function criarCategoria()
    {
        $categoria = new categoria();
        $categoria->nome = 'Categoria de teste';
        $this->assertTrue($categoria->save(), print_r($categoria->errors, true));

        return $categoria;
    }

    //uma viatura valida, para os testes mudarem so o que querem
    private function viaturaValida($categoria)
    {
        $viatura = new viatura();
        $viatura->categoria_id = $categoria->id;
        $viatura->matricula = '00-TE-01';
        $viatura->marca = 'Renault';
        $viatura->modelo = 'Clio';
        $viatura->combustivel = 'Diesel';

        return $viatura;
    }

    //Unitario 1: uma viatura vazia nao valida e da erro nos campos obrigatorios
    public function testViaturaVaziaNaoValida()
    {
        $viatura = new viatura();

        $this->assertFalse($viatura->validate());
        $this->assertArrayHasKey('categoria_id', $viatura->errors);
        $this->assertArrayHasKey('matricula', $viatura->errors);
        $this->assertArrayHasKey('marca', $viatura->errors);
        $this->assertArrayHasKey('modelo', $viatura->errors);
        $this->assertArrayHasKey('combustivel', $viatura->errors);
    }

    //Unitario 2: dados errados despoletam as outras regras
    public function testRegrasComDadosErrados()
    {
        $categoria = $this->criarCategoria();

        //uma viatura ja gravada, para testar a matricula repetida
        $primeira = $this->viaturaValida($categoria);
        $this->assertTrue($primeira->save(), print_r($primeira->errors, true));

        $viatura = $this->viaturaValida($categoria);
        //mesma matricula da primeira
        $viatura->matricula = '00-TE-01';
        //estado que nao esta na lista
        $viatura->estado = 'estragada';
        //km negativos
        $viatura->km_atual = -5;
        //combustivel que nao esta na lista
        $viatura->combustivel = 'Agua';

        $this->assertFalse($viatura->validate());
        $this->assertArrayHasKey('matricula', $viatura->errors);
        $this->assertArrayHasKey('estado', $viatura->errors);
        $this->assertArrayHasKey('km_atual', $viatura->errors);
        $this->assertArrayHasKey('combustivel', $viatura->errors);
    }

    //Unitario 3: gravar, ler, atualizar, apagar e confirmar que ja nao existe (passos 6.b a 6.g da ficha)
    public function testGravarLerAtualizarEApagar()
    {
        $categoria = $this->criarCategoria();

        //gravar uma viatura valida
        $viatura = $this->viaturaValida($categoria);
        $this->assertTrue($viatura->save(), print_r($viatura->errors, true));
        $id = $viatura->id;
        $this->assertNotNull($id);

        //ver se esta na base de dados (o estado e os km ficam com os valores por defeito)
        $encontrada = viatura::findOne($id);
        $this->assertNotNull($encontrada);
        $this->assertEquals('00-TE-01', $encontrada->matricula);
        $this->assertEquals('disponivel', $encontrada->estado);
        $this->assertEquals(0, $encontrada->km_atual);

        //atualizar
        $encontrada->modelo = 'Megane';
        $encontrada->km_atual = 1500;
        $this->assertTrue($encontrada->save(), print_r($encontrada->errors, true));

        //ver se a atualizacao ficou na base de dados
        $atualizada = viatura::findOne($id);
        $this->assertEquals('Megane', $atualizada->modelo);
        $this->assertEquals(1500, $atualizada->km_atual);

        //apagar e confirmar que ja nao existe
        $this->assertEquals(1, $atualizada->delete());
        $this->assertNull(viatura::findOne($id));
    }
}
