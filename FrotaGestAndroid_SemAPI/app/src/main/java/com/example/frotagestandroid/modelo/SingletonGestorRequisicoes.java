package com.example.frotagestandroid.modelo;

import android.content.Context;

import com.example.frotagestandroid.R;

import java.util.ArrayList;

//Singleton: é o sítio único onde estão guardados os dados da app.
//Todos os ecrãs (lista, detalhe, novo pedido, receção/entrega) vêm aqui buscar os dados,
//assim vêem todos o mesmo e não há listas diferentes em cada ecrã.
//ATENÇÃO: no projeto só pode haver UM Singleton, é este. As viaturas e as checklists ficam guardadas aqui dentro,
//não se cria um Singleton para cada coisa. O RequisicaoBDHelper não é Singleton, é uma classe normal que este cria.
//Depende de: Requisicao, Viatura, Checklist (modelos) e RequisicaoBDHelper (base de dados).
//Onde se usa: em todos os ecrãs, sempre com SingletonGestorRequisicoes.getInstance(context)
//Para reciclar: para guardar outra coisa (ex: Multas) copio a classe, troco o modelo e o BDHelper,
//e o resto (getInstance, lista, adicionar/editar/remover) fica igual.
public class SingletonGestorRequisicoes {

    //lista das requisições (vem da base de dados quando a app abre)
    private ArrayList<Requisicao> requisicoes;
    //lista das viaturas (por agora são dados de exemplo, ainda nao ha API)
    private ArrayList<Viatura> viaturas;
    //lista das checklists (ainda só ficam em memoria, perdem-se quando a app fecha)
    private ArrayList<Checklist> checklists;
    //o unico objeto desta classe que vai existir
    private static SingletonGestorRequisicoes instance;

    //classe que mexe na base de dados SQLite das requisições
    private RequisicaoBDHelper requisicoesBD;

    //Garante uma unica instancia
    //synchronized: para ser thread safe (conceito de prg assincrona)
    //O context é preciso para abrir a base de dados, mas so e usado na 1ª vez que se chama.
    //Nas Activities uso getApplicationContext() e nos Fragmentos requireContext()
    public static synchronized SingletonGestorRequisicoes getInstance(Context context) {
        //só faço o new da primeira vez, depois devolvo sempre o mesmo objeto
        if (instance == null)
            instance = new SingletonGestorRequisicoes(context);
        return instance;
    }

    //Como o construtor é private, não posso fazer o new fora desta classe
    private SingletonGestorRequisicoes(Context context) {
        //1º abro (ou crio, se for a 1ª vez) a base de dados
        requisicoesBD = new RequisicaoBDHelper(context);
        //2º as requisições vêm da base de dados, assim não se perdem quando a app fecha
        requisicoes = requisicoesBD.getAllRequisicoesBD();
        //3º viaturas de exemplo e checklists vazias
        gerarViaturas();
        checklists = new ArrayList<>();
    }

    //procura a checklist de um pedido pelo tipo ("Receção" ou "Entrega")
    //devolve null se ainda nao foi feita. Percorro a lista porque o id nao é a posição
    public Checklist getChecklist(int idRequisicao, String tipo) {
        for (Checklist c : checklists) {
            if (c.getIdRequisicao() == idRequisicao && c.getTipo().equals(tipo))
                return c;
        }
        return null;
    }

    public void editarChecklist(Checklist c) {
        //nao vou precisar agora, os set da checklist ja alteram o que esta na lista
    }

    public void adicionarChecklist(Checklist c) {
        checklists.add(c);
    }

    //dados de exemplo (ainda não há API), tirados dos mockups
    //quando a API existir, esta lista passa a vir de lá e este metodo deixa de existir
    private void gerarViaturas() {
        viaturas = new ArrayList<>();
        //ordem: id, foto, km, marca, modelo, matricula, categoria
        viaturas.add(new Viatura(1, R.drawable.logo_carro, 48210, "Renault", "Clio", "AA-12-BC", "Ligeiro"));
        viaturas.add(new Viatura(2, R.drawable.logo_carro, 31500, "Toyota", "Corolla", "EG-23-KL", "Ligeiro"));
    }

    // Vai buscar as requisições à base de dados (getAllRequisicoesBD) de cada vez que é chamado
    // Depois, em vez de devolver a lista, envio uma copia
    // Assim não posso eliminar nem alterar a lista fora desta classe
    // (usado pela lista para mostrar e filtrar)
    // É este método que alimenta a RecyclerView. Para outra lista (ex: Viaturas) faço um igual: return new ArrayList<>(viaturas);
    // (ver os ficheiros ligados e os passos no comentário do ListaRecyclerAdaptador.java)
    public ArrayList<Requisicao> getRequisicoesBD() {
        requisicoes = requisicoesBD.getAllRequisicoesBD();
        return new ArrayList<>(requisicoes);
    }

    //Devolve a requisição com o id recebido (null se não existir)
    //atenção: o id não é a posição na lista, por isso tenho de percorrer a lista
    //(usado pelo detalhe e pela receção/entrega, que recebem o id pelo Intent)
    public Requisicao getRequisicao(int id) {
        for (Requisicao r : requisicoes) {
            if (r.getId() == id)
                return r;
        }
        return null;
    }

    //Devolve uma copia da lista das viaturas, assim nao se mexe na original fora desta classe
    //(é este metodo que alimenta a grelha do GrelhaViaturasFragment)
    public ArrayList<Viatura> getViaturas() {
        return new ArrayList<>(viaturas);
    }

    //Devolve a viatura com o id recebido (null se não existir)
    //(usado na lista e no detalhe, a requisição só guarda o id da viatura)
    public Viatura getViatura(int id) {
        for (Viatura v : viaturas) {
            if (v.getId() == id)
                return v;
        }
        return null;
    }

    //grava o pedido na base de dados e so depois o junta à lista
    //o id novo é a base de dados que dá (autoincrement), por isso o pedido volta já com ele
    public void adicionarRequisicaoBD(Requisicao r) {
        Requisicao auxRequisicao = requisicoesBD.adicionarRequisicaoBD(r);
        //se der erro devolve null e nao junto nada à lista
        if (auxRequisicao != null)
            requisicoes.add(auxRequisicao);
    }

    //atualiza o pedido na base de dados
    //a lista nao precisa de mexida porque o objeto que está nela é o mesmo que foi alterado com os set
    //(usado quando o estado muda na receção e na entrega)
    public void editarRequisicaoBD(Requisicao r) {
        requisicoesBD.editarRequisicaoBD(r);
    }

    //primeiro procuro a requisição pelo id, depois tiro da base de dados e só se correu bem tiro da lista
    public void removerRequisicaoBD(int id) {
        Requisicao requisicao = getRequisicao(id);
        if (requisicao != null) {
            if (requisicoesBD.removerRequisicaoBD(requisicao))
                requisicoes.remove(requisicao);
        }
    }
}
