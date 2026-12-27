package com.example.frotagestandroid.listeners;

//o detalhe de um pedido (estado e viatura atribuída) chegou da API
//quem implementa: DetalheRequisicaoActivity     quem chama: getDetalheRequisicaoAPI()
public interface DetalheListener {
    void onRefreshDetalheRequisicao();
}
