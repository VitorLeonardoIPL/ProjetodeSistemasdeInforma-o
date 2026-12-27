package com.example.frotagestandroid.listeners;

import com.example.frotagestandroid.modelo.Viatura;

import java.util.ArrayList;

//quem quiser saber quando a lista de viaturas chega da API implementa esta interface
//quem implementa: GrelhaViaturasFragment     quem chama: SingletonGestorRequisicoes.getAllViaturasAPI()
public interface ViaturasListener {
    void onRefreshListaViaturas(ArrayList<Viatura> viaturas);
}
