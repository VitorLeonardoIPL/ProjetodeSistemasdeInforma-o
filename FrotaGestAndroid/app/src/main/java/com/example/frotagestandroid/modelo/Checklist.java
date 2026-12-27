package com.example.frotagestandroid.modelo;

//modelo da checklist, cada pedido pode ter 2: a da rececao e a da entrega
//Liga-se ao pedido pelo idRequisicao e distingue-se pelo tipo.
//Onde se usa: RececaoEntregaActivity (preencher) e DetalheRequisicaoActivity (ver se já está preenchida).
//É gravada na API e fica em memória no Singleton (a base de dados local não guarda checklists).
public class Checklist {

    //idRequisicao diz de que pedido é esta checklist
    private int idRequisicao;
    //quilómetros da viatura na altura
    private int km;
    //tipo é "Receção" ou "Entrega"
    private String tipo, estadoGeral, documentos, observacoes;

    public Checklist(int idRequisicao, String tipo, int km, String estadoGeral, String documentos, String observacoes) {
        this.idRequisicao = idRequisicao;
        this.tipo = tipo;
        this.km = km;
        this.estadoGeral = estadoGeral;
        this.documentos = documentos;
        this.observacoes = observacoes;
    }

    public int getIdRequisicao() {
        return idRequisicao;
    }

    public String getTipo() {
        return tipo;
    }

    public int getKm() {
        return km;
    }

    public String getEstadoGeral() {
        return estadoGeral;
    }

    public String getDocumentos() {
        return documentos;
    }

    public String getObservacoes() {
        return observacoes;
    }
}
