package com.example.frotagestandroid.listeners;

import com.example.frotagestandroid.modelo.Requisicao;

import java.util.ArrayList;

//a lista de pedidos chegou da API (como o LivrosListener)
//quem implementa: ListaRequisicoesFragment     quem chama: getAllRequisicoesAPI()
public interface RequisicoesListener {
    void onRefreshListaRequisicoes(ArrayList<Requisicao> requisicoes);
}
