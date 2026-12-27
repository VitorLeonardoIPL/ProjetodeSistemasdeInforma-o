package com.example.frotagestandroid.listeners;

//as checklists de um pedido chegaram da API
//quem implementa: DetalheRequisicaoActivity     quem chama: getChecklistsAPI()
public interface ChecklistListener {
    void onRefreshChecklists();
}
