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
public class ListaRequisicoesFragment extends Fragment {

    //servem para saber de que ecrã se está a voltar
    private static final int CRIAR = 10, DETALHE = 20;

    //class binding gerada pelo layout fragment_lista_requisicoes
    private FragmentListaRequisicoesBinding binding;

    private ArrayList<Requisicao> requisicoes;

    private ListaRecyclerAdaptador adaptador;
    private ListaRecyclerAdaptador.OnRequisicaoClickListener listener;

    private SearchView searchView;

    //guardam o botão de filtro escolhido e o texto escrito na pesquisa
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

    private void configurarRecyclerView() {
        //1º obter a lista de requisições => SingletonGestorRequisicoes
        requisicoes= SingletonGestorRequisicoes.getInstance().getRequisicoes();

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
    //Obs: nao alterar o modelo que está no Singleton
    private void filtrarRequisicoes() {
        ArrayList<Requisicao> tempRequisicoes=new ArrayList<>();
        for(Requisicao r:SingletonGestorRequisicoes.getInstance().getRequisicoes()){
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

    //volta aqui quando se fecha o novo pedido ou o detalhe
    //RESULT_OK quer dizer que houve alterações (é definido no setResult())
    @Override
    public void onActivityResult(int requestCode, int resultCode, @Nullable Intent data) {
        if(requestCode==CRIAR || requestCode==DETALHE){
            if(resultCode== Activity.RESULT_OK){
                //volto a filtrar para a lista mostrar os dados atualizados
                filtrarRequisicoes();
                Toast.makeText(getContext(), "pedido atualizado com sucesso", Toast.LENGTH_SHORT).show();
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
