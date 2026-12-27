package com.example.frotagestandroid.listeners;

//avisa que a operação (adicionar, editar ou cancelar) terminou na API (como o LivroListener)
//quem implementa: NovoPedidoActivity e DetalheRequisicaoActivity
public interface RequisicaoListener {
    void onRefreshDetalhes(int operacao);
}
