package com.example.frotagestandroid;

import android.app.Activity;
import android.content.Intent;
import android.os.Bundle;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.LinearLayoutManager;

import android.view.LayoutInflater;
import android.view.Menu;
import android.view.MenuInflater;
import android.view.MenuItem;
import android.view.View;
import android.view.ViewGroup;
import android.widget.SearchView;
import android.widget.Toast;

import com.example.frotagestandroid.adaptadores.ListaRecyclerAdaptador;
import com.example.frotagestandroid.databinding.FragmentListaRequisicoesBinding;
import com.example.frotagestandroid.listeners.RequisicoesListener;
import com.example.frotagestandroid.modelo.Requisicao;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;

import java.util.ArrayList;

//ecrã "As minhas requisições"
//Mostra a lista (RecyclerView) com os filtros Ativas/Pendentes/Histórico, a pesquisa pelo destino
//e o botão + para criar um pedido. É carregado pelo MenuMainActivity dentro do fragmentContainer.
//Depende de: ListaRecyclerAdaptador (desenha as linhas), SingletonGestorRequisicoes (os dados)
//e do layout fragment_lista_requisicoes.xml.
//Para reciclar: para listar outra coisa uso a mesma receita (lista -> adaptador -> LayoutManager -> setAdapter)
//Os passos todos para fazer uma cópia estão no comentário do ListaRecyclerAdaptador.java
//FICHEIROS LIGADOS À RECYCLERVIEW (todos a partir de FrotaGestAndroid\app\src\main\):
//  1. res\layout\fragment_lista_requisicoes.xml  -> tem a RecyclerView (id rvRequisicoes) e os botões de filtro
//  2. res\layout\item_lista_requisicao.xml       -> o desenho de UMA linha da lista
//  3. java\com\example\frotagestandroid\adaptadores\ListaRecyclerAdaptador.java -> liga os dados às linhas (+ ViewHolder e clique)
//  4. java\com\example\frotagestandroid\ListaRequisicoesFragment.java -> liga tudo no configurarRecyclerView() e faz os filtros
//  5. java\com\example\frotagestandroid\modelo\Requisicao.java -> os dados de cada linha
//  6. java\com\example\frotagestandroid\modelo\SingletonGestorRequisicoes.java -> dá a lista (getRequisicoesBD())
//

public class ListaRequisicoesFragment extends Fragment implements RequisicoesListener {

    //class binding gerada pelo layout fragment_lista_requisicoes
    private FragmentListaRequisicoesBinding binding;

    private ArrayList<Requisicao> requisicoes;

    private ListaRecyclerAdaptador adaptador;
    private ListaRecyclerAdaptador.OnRequisicaoClickListener listener;

    private SearchView searchView;

    //FILTROS: guarda o botão escolhido ("Ativas", "Pendentes" ou "Historico")
    //está fora dos métodos para o filtrarRequisicoes() o poder usar sempre que é chamado
    //começa em "Ativas", que é o que aparece quando o ecrã abre
    private String filtro="Ativas";

    public ListaRequisicoesFragment() {
        // Required empty public constructor
    }

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container,
                             Bundle savedInstanceState) {

        binding= FragmentListaRequisicoesBinding.inflate(inflater,container,false);
        //Apresentar a pesquisa na ActionBar
        setHasOptionsMenu(true);
        configurarRecyclerView();

        //FILTROS: cada botão faz 2 coisas: 1º guarda o seu nome em filtro  2º manda filtrar a lista
        //Os botões (btnAtivas, btnPendentes, btnHistorico) estão no fragment_lista_requisicoes.xml
        //e o texto deles no strings.xml (filtro_ativas, filtro_pendentes, filtro_historico)
        //Para ter outro botão: criar no xml, copiar um bloco destes e acrescentar um else if no filtrarRequisicoes()
        binding.btnAtivas.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                requireActivity().setTitle(R.string.nav_pedidos);
                filtro="Ativas";
                filtrarRequisicoes();
            }
        });
        binding.btnPendentes.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                requireActivity().setTitle(R.string.nav_pedidos);
                filtro="Pendentes";
                filtrarRequisicoes();
            }
        });
        binding.btnHistorico.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                filtro="Historico";
                filtrarRequisicoes();
            }
        });

        //botão + que abre o ecrã do novo pedido
        binding.fabLista.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                Intent intent=new Intent(requireActivity(), NovoPedidoActivity.class);
                startActivityForResult(intent,MenuMainActivity.CREATE);
            }
        });

        //se vim do item Histórico da barra lateral, o filtro vem no Bundle
        if(getArguments()!=null)
            filtro=getArguments().getString("FILTRO", filtro);
        //mostra logo os pedidos do filtro (normalmente as ativas)
        filtrarRequisicoes();
        //primeiro mostra o que está na BD local, depois pede os pedidos à API
        SingletonGestorRequisicoes.getInstance(requireContext()).getAllRequisicoesAPI(requireContext(), this);
        //num fragmento não há setContentView, devolve-se a raiz do layout
        return binding.getRoot();
    }

    //Receita da RecyclerView (é sempre igual, para outros dados só mudo a lista e o adaptador)
    private void configurarRecyclerView() {
        //1º obter a lista de requisições => SingletonGestorRequisicoes
        requisicoes= SingletonGestorRequisicoes.getInstance(requireContext()).getRequisicoesBD();

        //o click num item da lista vai abrir o pedido
        listener=new ListaRecyclerAdaptador.OnRequisicaoClickListener(){

            @Override
            public void onRequisicaoClick(Requisicao r) {
                //envio o id do pedido clicado para o ecrã de detalhe
                Intent intent=new Intent(requireActivity(), DetalheRequisicaoActivity.class);
                intent.putExtra("IDREQUISICAO", r.getId());
                startActivityForResult(intent,MenuMainActivity.EDIT);
            }
        };

        //2º inicializar o adaptador => envio a lista e o listener no construtor
        adaptador=new ListaRecyclerAdaptador(requisicoes,listener);

        //3º Definir a forma como são apresentadas: em lista usa-se o LinearLayoutManager
        binding.rvRequisicoes.setLayoutManager(new LinearLayoutManager(requireContext()));

        //4º associar o adaptador á recyclerView
        binding.rvRequisicoes.setAdapter(adaptador);
    }

    //FILTROS: cria uma lista temporaria só com as requisições do botão escolhido
    //Obs: nao alterar o modelo que está no Singleton, por isso copio para uma lista nova
    //é chamado: ao abrir o ecrã, ao clicar num botão de filtro e ao voltar de outro ecrã
    //no fim o adaptador recebe a lista nova (atualizarLista) e a RecyclerView volta a desenhar
    //  Pendentes -> estado Pendente
    //  Historico -> estado Concluída, Recusada ou Cancelada (os pedidos que já acabaram)
    //  Ativas    -> todos os outros (Pendente, Aprovada e Em curso)
    private void filtrarRequisicoes() {
        ArrayList<Requisicao> tempRequisicoes=new ArrayList<>();
        for(Requisicao r:SingletonGestorRequisicoes.getInstance(requireContext()).getRequisicoesBD()){
            if(filtro.equals("Pendentes")){
                if(r.getEstado().equals("Pendente"))
                    tempRequisicoes.add(r);
            }else if(filtro.equals("Historico")){
                if(r.getEstado().equals("Concluída") || r.getEstado().equals("Recusada") || r.getEstado().equals("Cancelada"))
                    tempRequisicoes.add(r);
            }else{
                //ativas: tiro as concluidas, as recusadas e as canceladas (o ! quer dizer "nao")
                if(!r.getEstado().equals("Concluída") && !r.getEstado().equals("Recusada") && !r.getEstado().equals("Cancelada"))
                    tempRequisicoes.add(r);
            }
        }
        adaptador.atualizarLista(tempRequisicoes);
    }

    //chamado quando os pedidos chegam da API
    @Override
    public void onRefreshListaRequisicoes(ArrayList<Requisicao> lista) {
        //se entretanto mudei de ecrã não faço nada
        if(isAdded())
            filtrarRequisicoes();
    }

    //volta aqui quando se fecha o novo pedido ou o detalhe (porque foram abertos com startActivityForResult)
    //RESULT_OK quer dizer que houve alterações (é definido no setResult())
    @Override
    public void onActivityResult(int requestCode, int resultCode, @Nullable Intent data) {
        //CREATE e EDIT estão declarados no MenuMainActivity
        if(requestCode==MenuMainActivity.CREATE || requestCode==MenuMainActivity.EDIT){
            if(resultCode== Activity.RESULT_OK){
                //volto a filtrar para a lista mostrar os dados atualizados
                //pedir outra vez os pedidos à API
                SingletonGestorRequisicoes.getInstance(requireContext()).getAllRequisicoesAPI(requireContext(), this);
                Toast.makeText(getContext(), R.string.pedido_atualizado, Toast.LENGTH_SHORT).show();
            }
        }
        super.onActivityResult(requestCode, resultCode, data);
    }

    //PESQUISA (igual à do Books_Login): a lupa vem do res\menu\menu_pesquisa.xml
    //e só aparece porque no onCreateView está o setHasOptionsMenu(true)
    //Procura pelo destino em TODOS os pedidos, não liga ao botão de filtro escolhido
    @Override
    public void onCreateOptionsMenu(@NonNull Menu menu, @NonNull MenuInflater inflater) {
        super.onCreateOptionsMenu(menu, inflater);
        //coloca a lupa (menu_pesquisa.xml) na toolbar
        inflater.inflate(R.menu.menu_pesquisa,menu);
        MenuItem itemPesquisa= menu.findItem(R.id.itemPesquisa);
        searchView= (SearchView) itemPesquisa.getActionView();
        searchView.setOnQueryTextListener(new SearchView.OnQueryTextListener() {
            @Override
            public boolean onQueryTextChange(String newText) {
                //sempre que ha alteraçoes no texto do SearchView executa este metodo
                //Crio uma lista temporaria com os pedidos filtrados
                //Obs: nao alterar o modelo que está no Singleton
                ArrayList<Requisicao> tempRequisicoes=new ArrayList<>();
                for(Requisicao r:SingletonGestorRequisicoes.getInstance(requireContext()).getRequisicoesBD()){
                    //passo os 2 textos para minusculas para "lisboa" encontrar "Lisboa"
                    //para procurar por outro campo troco o r.getDestino()
                    if(r.getDestino().toLowerCase().contains(newText.toLowerCase()))
                        tempRequisicoes.add(r);
                }
                adaptador.atualizarLista(tempRequisicoes);
                return true;
            }

            @Override
            public boolean onQueryTextSubmit(String query) {
                //É chamado quando o user submete a pesquisa
                return false;
            }
        });
    }
}
