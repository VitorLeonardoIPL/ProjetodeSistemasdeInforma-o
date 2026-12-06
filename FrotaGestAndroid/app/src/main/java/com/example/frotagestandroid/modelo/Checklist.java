package com.example.frotagestandroid.modelo;

//modelo da checklist, cada pedido pode ter 2: a da rececao e a da entrega
//Liga-se ao pedido pelo idRequisicao e distingue-se pelo tipo.
//Onde se usa: RececaoEntregaActivity (preencher) e DetalheRequisicaoActivity (ver se já está preenchida).
//Ainda só fica em memória no Singleton (a base de dados só tem as requisições).
public class Checklist {

    //idRequisicao diz de que pedido é esta checklist
    private int idRequisicao;
    //tipo é "Receção" ou "Entrega"
    private String tipo, estadoGeral, documentos, observacoes;

    public Checklist(int idRequisicao, String tipo, String estadoGeral, String documentos, String observacoes) {
        this.idRequisicao = idRequisicao;
        this.tipo = tipo;
        this.estadoGeral = estadoGeral;
        this.documentos = documentos;
        this.observacoes = observacoes;
    }

    //os set servem para alterar uma checklist ja guardada
    public int getIdRequisicao() {
        return idRequisicao;
    }

    public String getTipo() {
        return tipo;
    }

    public String getEstadoGeral() {
        return estadoGeral;
    }

    public void setEstadoGeral(String estadoGeral) {
        this.estadoGeral = estadoGeral;
    }

    public String getDocumentos() {
        return documentos;
    }

    public void setDocumentos(String documentos) {
        this.documentos = documentos;
    }

    public String getObservacoes() {
        return observacoes;
    }

    public void setObservacoes(String observacoes) {
        this.observacoes = observacoes;
    }
}
