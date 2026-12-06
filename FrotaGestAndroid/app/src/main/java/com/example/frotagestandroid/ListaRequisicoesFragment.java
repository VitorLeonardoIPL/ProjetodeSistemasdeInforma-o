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
import com.example.frotagestandroid.modelo.Requisicao;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;

import java.util.ArrayList;

//ecrã "As minhas requisições"
//Mostra a lista (RecyclerView) com os filtros Ativas/Pendentes/Histórico, a pesquisa pelo destino
//e o botão + para criar um pedido. É carregado pelo MenuMainActivity dentro do fragmentContainer.
//Depende de: ListaRecyclerAdaptador (desenha as linhas), SingletonGestorRequisicoes (os dados)
//e do layout fragment_lista_requisicoes.xml.
//Para reciclar: para listar outra coisa uso a mesma receita (lista -> adaptador -> LayoutManager -> setAdapter)
//e o filtrarRequisicoes() muda para filtrar os novos dados.
//FICHEIROS LIGADOS À RECYCLERVIEW (todos a partir de FrotaGestAndroid\app\src\main\):
//  1. res\layout\fragment_lista_requisicoes.xml  -> tem a RecyclerView (id rvRequisicoes) e os botões de filtro
//  2. res\layout\item_lista_requisicao.xml       -> o desenho de UMA linha da lista
//  3. java\com\example\frotagestandroid\adaptadores\ListaRecyclerAdaptador.java -> liga os dados às linhas (+ ViewHolder e clique)
//  4. java\com\example\frotagestandroid\ListaRequisicoesFragment.java -> liga tudo no configurarRecyclerView() e faz os filtros
//  5. java\com\example\frotagestandroid\modelo\Requisicao.java -> os dados de cada linha
//  6. java\com\example\frotagestandroid\modelo\SingletonGestorRequisicoes.java -> dá a lista (getRequisicoesBD())
//
//SE QUISER COPIAR ESTA RECYCLERVIEW PARA OUTROS DADOS (ex: Viaturas), O QUE TENHO DE FAZER
//(os caminhos são a partir de FrotaGestAndroid\app\src\main\ e "atual" é o ficheiro que existe agora):
//  1º Modelo: a classe com os dados de cada linha
//       atual: Requisicao -> java\com\example\frotagestandroid\modelo\Requisicao.java
//       para viaturas: a Viatura já existe -> java\com\example\frotagestandroid\modelo\Viatura.java
//       (se fosse outra coisa, criava a classe nova na mesma pasta modelo)
//  2º Singleton: criar um método que devolve a lista
//       atual: getRequisicoesBD() -> java\com\example\frotagestandroid\modelo\SingletonGestorRequisicoes.java
//       fazer no MESMO ficheiro um getViaturas() igual: return new ArrayList<>(viaturas);  (só há um Singleton)
//  3º Layout da linha: o desenho de uma linha
//       atual: res\layout\item_lista_requisicao.xml
//       copiar para res\layout\item_lista_viatura.xml e trocar os TextView e os ids pelos campos da viatura
//  4º Adaptador: liga os dados às linhas
//       atual: java\com\example\frotagestandroid\adaptadores\ListaRecyclerAdaptador.java
//       copiar para java\com\example\frotagestandroid\adaptadores\ListaViaturasAdaptador.java e mudar:
//         - Requisicao por Viatura (na lista, na interface do clique e no bind)
//         - ItemListaRequisicaoBinding por ItemListaViaturaBinding (o nome sai do nome do xml novo)
//         - os setText do bind() para os campos da viatura
//  5º Layout do ecrã: onde está a RecyclerView
//       atual: res\layout\fragment_lista_requisicoes.xml (RecyclerView com id rvRequisicoes)
//       no ecrã novo (ex: res\layout\fragment_lista_viaturas.xml) pôr uma RecyclerView com outro id (ex: rvViaturas)
//  6º Fragmento (ou Activity): onde se liga tudo
//       atual: java\com\example\frotagestandroid\ListaRequisicoesFragment.java -> método configurarRecyclerView()
//       copiar para java\com\example\frotagestandroid\ListaViaturasFragment.java e repetir os passos:
//         lista (Singleton) -> listener do clique -> new Adaptador(lista, listener) -> setLayoutManager -> setAdapter
//       para abrir o ecrã novo pelo menu: item novo em res\menu\menu_drawer.xml e um else if no MenuMainActivity.java
//  O resto (ViewHolder, onCreateViewHolder, getItemCount, atualizarLista) fica igual.

public class ListaRequisicoesFragment extends Fragment {

    //servem para saber de que ecrã se está a voltar (o onActivityResult recebe este número de volta)
    private static final int CRIAR = 10, DETALHE = 20;

    //class binding gerada pelo layout fragment_lista_requisicoes
    private FragmentListaRequisicoesBinding binding;

    private ArrayList<Requisicao> requisicoes;

    private ListaRecyclerAdaptador adaptador;
    private ListaRecyclerAdaptador.OnRequisicaoClickListener listener;

    private SearchView searchView;

    //guardam o botão de filtro escolhido e o texto escrito na pesquisa
    //estão fora dos métodos para o filtrarRequisicoes() poder usá-los sempre que é chamado
    private String filtro="Ativas";
    private String textoPesquisa="";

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

        //cada botão muda o filtro e volta a mostrar a lista
        binding.btnAtivas.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                filtro="Ativas";
                filtrarRequisicoes();
            }
        });
        binding.btnPendentes.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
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
                startActivityForResult(intent,CRIAR);
            }
        });

        //mostra logo as ativas quando o ecrã abre
        filtrarRequisicoes();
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
                startActivityForResult(intent,DETALHE);
            }
        };

        //2º inicializar o adaptador => envio a lista e o listener no construtor
        adaptador=new ListaRecyclerAdaptador(requisicoes,listener);

        //3º Definir a forma como são apresentadas: em lista usa-se o LinearLayoutManager
        binding.rvRequisicoes.setLayoutManager(new LinearLayoutManager(requireContext()));

        //4º associar o adaptador á recyclerView
        binding.rvRequisicoes.setAdapter(adaptador);
    }

    //cria uma lista temporaria só com as requisições do filtro e da pesquisa
    //Obs: nao alterar o modelo que está no Singleton, por isso copio para uma lista nova
    //é chamado: ao abrir o ecrã, ao clicar num botão de filtro, ao escrever na pesquisa e ao voltar de outro ecrã
    //no fim o adaptador recebe a lista nova e a RecyclerView volta a desenhar
    private void filtrarRequisicoes() {
        ArrayList<Requisicao> tempRequisicoes=new ArrayList<>();
        for(Requisicao r:SingletonGestorRequisicoes.getInstance(requireContext()).getRequisicoesBD()){
            //o destino tem de conter o texto pesquisado
            if(r.getDestino().toLowerCase().contains(textoPesquisa.toLowerCase())){
                if(filtro.equals("Pendentes")){
                    if(r.getEstado().equals("Pendente"))
                        tempRequisicoes.add(r);
                }else if(filtro.equals("Historico")){
                    if(r.getEstado().equals("Concluída") || r.getEstado().equals("Recusada"))
                        tempRequisicoes.add(r);
                }else{
                    //ativas: todas menos as que já foram concluidas (como no mockup)
                    if(!r.getEstado().equals("Concluída"))
                        tempRequisicoes.add(r);
                }
            }
        }
        adaptador.atualizarLista(tempRequisicoes);
    }

    //volta aqui quando se fecha o novo pedido ou o detalhe (porque foram abertos com startActivityForResult)
    //RESULT_OK quer dizer que houve alterações (é definido no setResult())
    @Override
    public void onActivityResult(int requestCode, int resultCode, @Nullable Intent data) {
        if(requestCode==CRIAR || requestCode==DETALHE){
            if(resultCode== Activity.RESULT_OK){
                //volto a filtrar para a lista mostrar os dados atualizados
                filtrarRequisicoes();
                Toast.makeText(getContext(), R.string.pedido_atualizado, Toast.LENGTH_SHORT).show();
            }
        }
        super.onActivityResult(requestCode, resultCode, data);
    }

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
                textoPesquisa=newText;
                filtrarRequisicoes();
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
