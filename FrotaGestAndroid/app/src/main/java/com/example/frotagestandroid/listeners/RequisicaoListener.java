package com.example.frotagestandroid.listeners;

//avisa que a operação (adicionar, editar ou cancelar) terminou na API (como o LivroListener)
//quem implementa: NovoPedidoActivity, DetalheRequisicaoActivity e RececaoEntregaActivity
public interface RequisicaoListener {
    void onRefreshDetalhes(int operacao);
}
