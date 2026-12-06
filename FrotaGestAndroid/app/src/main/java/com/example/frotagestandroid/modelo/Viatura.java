package com.example.frotagestandroid.modelo;

//classe modelo: guarda os dados de UMA viatura da frota
//Por agora as viaturas são criadas no Singleton (gerarViaturas), quando houver API vêm de lá.
//A Requisicao só guarda o idViatura, e quem precisa dos dados da viatura vai ao Singleton buscá-la pelo id.
public class Viatura {

    //foto é um int porque é o id de uma imagem da pasta drawable (R.drawable.nome)
    private int id, foto, km;
    private String marca, modelo, matricula, categoria;

    //construtor: preenche os atributos quando faço new Viatura(...)
    public Viatura(int id, int foto, int km, String marca, String modelo, String matricula, String categoria) {
        this.id = id;
        this.foto = foto;
        this.km = km;
        this.marca = marca;
        this.modelo = modelo;
        this.matricula = matricula;
        this.categoria = categoria;
    }

    //só tem get porque na app o colaborador não altera as viaturas

    public int getId() {
        return id;
    }

    public int getFoto() {
        return foto;
    }

    //quilómetros que a viatura tem
    public int getKm() {
        return km;
    }

    public String getMarca() {
        return marca;
    }

    public String getModelo() {
        return modelo;
    }

    public String getMatricula() {
        return matricula;
    }

    public String getCategoria() {
        return categoria;
    }
}
