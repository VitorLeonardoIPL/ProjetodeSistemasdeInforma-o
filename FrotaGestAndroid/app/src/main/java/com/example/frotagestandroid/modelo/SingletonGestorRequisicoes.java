package com.example.frotagestandroid.modelo;

import com.example.frotagestandroid.R;

import java.util.ArrayList;

//Singleton: é o sítio único onde estão guardados os dados da app
//todos os ecrãs vêm aqui buscar as requisições, assim vêem todos o mesmo
public class SingletonGestorRequisicoes {

    private ArrayList<Requisicao> requisicoes;
    private ArrayList<Viatura> viaturas;
    private ArrayList<Checklist> checklists;
    private static SingletonGestorRequisicoes instance;

    //Garante uma unica instancia
    //synchronized: para ser thread safe (conceito de prg assincrona)
    public static synchronized SingletonGestorRequisicoes getInstance() {
        //só faço o new da primeira vez, depois devolvo sempre o mesmo objeto
        if (instance == null)
            instance = new SingletonGestorRequisicoes();
        return instance;
    }

    //Como o construtor é private, não posso fazer o new fora desta classe
    private SingletonGestorRequisicoes() {
        gerarViaturas();
        gerarRequisicoes();
        gerarChecklists();
    }

    //checklists de exemplo, para bater certo com o estado dos pedidos
    private void gerarChecklists() {
        checklists = new ArrayList<>();
        //o 1031 esta em curso, so tem a rececao
        checklists.add(new Checklist(1031, "Receção", "Bom", "Sim", ""));
        //o 1005 esta concluido, tem as duas
        checklists.add(new Checklist(1005, "Receção", "Bom", "Sim", ""));
        checklists.add(new Checklist(1005, "Entrega", "Bom", "Sim", ""));
    }

    //procura a checklist de um pedido pelo tipo (null se ainda nao foi feita)
    public Checklist getChecklist(int idRequisicao, String tipo) {
        for (Checklist c : checklists) {
            if (c.getIdRequisicao() == idRequisicao && c.getTipo().equals(tipo))
                return c;
        }
        return null;
    }

    public void editarChecklist(Checklist c) {
        //nao vou precisar agora, os set ja alteram o que esta na lista
    }

    public void adicionarChecklist(Checklist c) {
        checklists.add(c);
    }

    //dados de exemplo (ainda não há API), tirados dos mockups
    private void gerarViaturas() {
        viaturas = new ArrayList<>();
        //ordem: id, foto, km, marca, modelo, matricula, categoria
        viaturas.add(new Viatura(1, R.drawable.logo_carro, 48210, "Renault", "Clio", "AA-12-BC", "Ligeiro"));
        viaturas.add(new Viatura(2, R.drawable.logo_carro, 31500, "Toyota", "Corolla", "EG-23-KL", "Ligeiro"));
    }

    //dados de exemplo das requisições
    private void gerarRequisicoes() {
        requisicoes = new ArrayList<>();
        //ordem: id, idViatura, destino, dataInicio, horaInicio, dataFim, horaFim, categoria, motivo, estado
        requisicoes.add(new Requisicao(1031, 2, "Coimbra", "06/10", "09:00", "07/10", "18:00", "Ligeiro", "Reunião com cliente", "Em curso"));
        requisicoes.add(new Requisicao(1042, 1, "Lisboa", "20/10", "09:00", "22/10", "18:00", "Ligeiro", "Visita a cliente", "Aprovada"));
        //idViatura a 0 porque o pedido pendente ainda não tem viatura
        requisicoes.add(new Requisicao(1048, 0, "Porto", "03/11", "09:00", "04/11", "18:00", "Ligeiro", "Formação", "Pendente"));
        requisicoes.add(new Requisicao(1019, 0, "Aveiro", "22/09", "09:00", "22/09", "18:00", "Ligeiro", "Entrega de material", "Recusada"));
        requisicoes.add(new Requisicao(1005, 1, "Leiria", "02/09", "09:00", "02/09", "13:00", "Ligeiro", "Visita a fornecedor", "Concluída"));
    }

    // Em vez de devolver as requisições, envio uma copia
    // Assim não posso eliminar nem alterar a lista fora desta classe
    public ArrayList<Requisicao> getRequisicoes() {
        return new ArrayList<>(requisicoes);
    }

    //Devolve a requisição com o id recebido (null se não existir)
    //atenção: o id não é a posição na lista, por isso tenho de percorrer a lista
    public Requisicao getRequisicao(int id) {
        for (Requisicao r : requisicoes) {
            if (r.getId() == id)
                return r;
        }
        return null;
    }

    //Devolve a viatura com o id recebido (null se não existir)
    public Viatura getViatura(int id) {
        for (Viatura v : viaturas) {
            if (v.getId() == id)
                return v;
        }
        return null;
    }

    public void adicionarRequisicao(Requisicao r) {
        //como ainda não uso a base de dados, o número novo é o maior que existe + 1
        int maior=0;
        for (Requisicao aux : requisicoes) {
            if (aux.getId() > maior)
                maior = aux.getId();
        }
        r.setId(maior+1);
        requisicoes.add(r);
    }

    public void editarRequisicao(Requisicao r) {
        //nao vou precisar agora
    }

    //primeiro procuro a requisição pelo id e só depois a tiro da lista
    public void removerRequisicao(int id) {
        Requisicao requisicao = getRequisicao(id);
        if (requisicao != null)
            requisicoes.remove(requisicao);
    }
}
