package com.example.frotagestandroid;

import android.os.Bundle;

import androidx.annotation.NonNull;
import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.GridLayoutManager;

import android.view.LayoutInflater;
import android.view.Menu;
import android.view.MenuInflater;
import android.view.MenuItem;
import android.view.View;
import android.view.ViewGroup;
import android.widget.SearchView;
import android.widget.Toast;

import com.example.frotagestandroid.adaptadores.GrelhaRecyclerAdaptador;
import com.example.frotagestandroid.databinding.FragmentGrelhaViaturasBinding;
import com.example.frotagestandroid.listeners.FavoritosListener;
import com.example.frotagestandroid.listeners.ViaturasListener;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;
import com.example.frotagestandroid.modelo.Viatura;
import com.example.frotagestandroid.utils.RequisicaoJsonParser;

import java.util.ArrayList;

//ecrã "Viaturas": catálogo das viaturas da frota em grelha (RecyclerView)
//Tem a grelha, o clique num quadrado (mostra um Toast com os km) e a pesquisa (lupa).
//ONDE SE LIGA: é aberto pelo MenuMainActivity (selecionarItemMenu) dentro do fragmentContainer
//DEPENDE DE: GrelhaRecyclerAdaptador, SingletonGestorRequisicoes (os dados)
//e fragment_grelha_viaturas.xml
//A diferença para a lista dos pedidos é só o GridLayoutManager em vez do LinearLayoutManager.
//
//============ COMO FAZER UMA CÓPIA PARA OUTROS DADOS (ex: Multas) ============
//Os caminhos são a partir de FrotaGestAndroid\app\src\main\
//Criar por esta ordem (cada um precisa dos anteriores):
//  1º java\com\example\frotagestandroid\modelo\Multa.java  (copiar Viatura.java)
//       trocar os atributos, o construtor e os get
//  2º java\com\example\frotagestandroid\modelo\SingletonGestorRequisicoes.java  (NÃO copiar, só há um)
//       acrescentar: a lista (private ArrayList<Multa> multas;), um getMultasBD(), um adicionarAllMultasBD()
//       e um getAllMultasAPI() iguais aos das viaturas (mais o MultaBDHelper, o parser e o MultasListener)
//  3º res\layout\item_grelha_multa.xml  (copiar item_grelha_viatura.xml)
//       trocar os ids (imgViatura, tvMarcaModelo, ...) pelos campos da multa
//  4º java\com\example\frotagestandroid\adaptadores\GrelhaMultasAdaptador.java  (copiar GrelhaRecyclerAdaptador.java)
//       trocar: Viatura -> Multa, ItemGrelhaViaturaBinding -> ItemGrelhaMultaBinding,
//       OnViaturaClickListener -> OnMultaClickListener, e as linhas do bind()
//  5º res\layout\fragment_grelha_multas.xml  (copiar fragment_grelha_viaturas.xml)
//       trocar o id rvViaturas -> rvMultas
//  6º java\com\example\frotagestandroid\GrelhaMultasFragment.java  (copiar este ficheiro)
//       trocar os nomes, o texto do Toast e o campo da pesquisa
//  7º res\menu\menu_drawer.xml  -> item novo (android:id="@+id/navMultas")
//     res\values\strings.xml    -> o título do item (nav_multas)
//     MenuMainActivity.java     -> um else if (id == R.id.navMultas) no selecionarItemMenu()
//
//PARA SER EM LISTA em vez de grelha: trocar
//  new GridLayoutManager(requireContext(), 2)  por  new LinearLayoutManager(requireContext())
//e desenhar o item_ como uma linha (ver item_lista_requisicao.xml)
public class GrelhaViaturasFragment extends Fragment implements ViaturasListener, FavoritosListener {

    //class binding gerada pelo layout fragment_grelha_viaturas
    private FragmentGrelhaViaturasBinding binding;

    private ArrayList<Viatura> viaturas;

    private GrelhaRecyclerAdaptador adaptador;
    private GrelhaRecyclerAdaptador.OnViaturaClickListener listener;

    private SearchView searchView;

    public GrelhaViaturasFragment() {

    }

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container,
                             Bundle savedInstanceState) {

        binding= FragmentGrelhaViaturasBinding.inflate(inflater,container,false);
        //PESQUISA: diz que este fragmento tem icones na barra de cima (ver onCreateOptionsMenu)
        setHasOptionsMenu(true);
        configurarGrelhaRecyclerView();
        //primeiro mostra o que está na BD local, depois pede as viaturas à API
        SingletonGestorRequisicoes.getInstance(requireContext()).getAllViaturasAPI(requireContext(), this);
        //envia os favoritos que ficaram por enviar e traz os do servidor
        SingletonGestorRequisicoes.getInstance(requireContext()).sincronizarFavoritosAPI(requireContext(), this);
        //num fragmento não há setContentView, devolve-se a raiz do layout
        return binding.getRoot();
    }

    //Receita da RecyclerView: lista -> listener -> adaptador -> LayoutManager -> setAdapter
    private void configurarGrelhaRecyclerView() {
        //1º obter a lista de viaturas => SingletonGestorRequisicoes
        viaturas= SingletonGestorRequisicoes.getInstance(requireContext()).getViaturasBD();

        //CLIQUE: aqui decide-se o que acontece quando se clica num quadrado
        listener=new GrelhaRecyclerAdaptador.OnViaturaClickListener(){

            @Override
            public void onViaturaClick(Viatura v) {
                //TOAST: aviso pequeno que aparece em baixo e desaparece sozinho
                //Toast.makeText(onde, "texto a mostrar", quanto tempo).show();
                //  onde  -> getContext() num fragmento, this numa activity
                //  texto -> junto os dados com +
                //  tempo -> Toast.LENGTH_SHORT (curto) ou Toast.LENGTH_LONG (comprido)
                //sem o .show() no fim nao aparece nada
                Toast.makeText(getContext(), v.getMarca()+" "+v.getModelo()+": "+v.getKm()+" km", Toast.LENGTH_SHORT).show();
            }

            //ESTRELA: grava no telemóvel (funciona sem rede) e depois tenta enviar para a API
            @Override
            public void onFavoritoClick(Viatura v) {
                SingletonGestorRequisicoes gestor=SingletonGestorRequisicoes.getInstance(requireContext());
                gestor.alterarFavoritoBD(requireContext(), v.getId());
                adaptador.notifyDataSetChanged();
                if(RequisicaoJsonParser.isConnectionInternet(requireContext()))
                    gestor.sincronizarFavoritosAPI(requireContext(), GrelhaViaturasFragment.this);
                else
                    Toast.makeText(getContext(), R.string.favorito_sem_rede, Toast.LENGTH_SHORT).show();
            }
        };

        //2º inicializar o adaptador => envio a lista e o listener no construtor
        adaptador=new GrelhaRecyclerAdaptador(viaturas,listener);

        //3º definir 2 colunas => GridLayoutManager (grelha). Para 3 colunas troco o 2 por 3
        binding.rvViaturas.setLayoutManager(new GridLayoutManager(requireContext(), 2));

        //4º associar o adaptador á recyclerView
        binding.rvViaturas.setAdapter(adaptador);
    }

    //chamado quando os favoritos ficam acertados com a API
    @Override
    public void onRefreshFavoritos() {
        adaptador.notifyDataSetChanged();
    }

    //chamado quando as viaturas chegam da API
    @Override
    public void onRefreshListaViaturas(ArrayList<Viatura> lista) {
        viaturas=lista;
        adaptador.atualizarLista(lista);
    }

    //PESQUISA (igual à do Books_Login): a lupa vem do res\menu\menu_pesquisa.xml,
    //o mesmo ficheiro que a lista dos pedidos usa
    //Procura pela marca, pelo modelo ou pela matrícula
    @Override
    public void onCreateOptionsMenu(@NonNull Menu menu, @NonNull MenuInflater inflater) {
        super.onCreateOptionsMenu(menu, inflater);
        inflater.inflate(R.menu.menu_pesquisa,menu);
        MenuItem itemPesquisa= menu.findItem(R.id.itemPesquisa);
        searchView= (SearchView) itemPesquisa.getActionView();
        searchView.setOnQueryTextListener(new SearchView.OnQueryTextListener() {
            @Override
            public boolean onQueryTextChange(String newText) {
                //sempre que ha alteraçoes no texto do SearchView executa este metodo
                //Crio uma lista temporaria com as viaturas filtradas
                //Obs: nao alterar o modelo que está no Singleton
                ArrayList<Viatura> tempViaturas=new ArrayList<>();
                for(Viatura v:SingletonGestorRequisicoes.getInstance(requireContext()).getViaturasBD()){
                    //junto os 3 campos num texto só, para procurar em todos de uma vez
                    String texto=v.getMarca()+" "+v.getModelo()+" "+v.getMatricula();
                    if(texto.toLowerCase().contains(newText.toLowerCase()))
                        tempViaturas.add(v);
                }
                adaptador.atualizarLista(tempViaturas);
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
