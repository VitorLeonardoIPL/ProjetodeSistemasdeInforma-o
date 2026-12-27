package com.example.frotagestandroid.adaptadores;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.example.frotagestandroid.databinding.ItemListaRequisicaoBinding;
import com.example.frotagestandroid.modelo.Requisicao;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;
import com.example.frotagestandroid.modelo.Viatura;

import java.util.ArrayList;

//O adaptador faz a ligação entre a lista de requisições (dados) e a RecyclerView (ecrã).
//A RecyclerView só desenha as linhas que se veem e vai reutilizando-as no scroll,
//por isso é o adaptador que lhe diz quantas linhas são e o que escrever em cada uma.
//Depende de: item_lista_requisicao.xml (a linha), Requisicao (os dados) e do Singleton (para a viatura).
//Onde se usa: no ListaRequisicoesFragment (configurarRecyclerView).
//
//FICHEIROS LIGADOS À RECYCLERVIEW (todos a partir de FrotaGestAndroid\app\src\main\):
//  1. res\layout\fragment_lista_requisicoes.xml  -> tem a RecyclerView (id rvRequisicoes) e os botões de filtro
//  2. res\layout\item_lista_requisicao.xml       -> o desenho de UMA linha da lista
//  3. java\com\example\frotagestandroid\adaptadores\ListaRecyclerAdaptador.java -> liga os dados às linhas (+ ViewHolder e clique)
//  4. java\com\example\frotagestandroid\ListaRequisicoesFragment.java -> liga tudo no configurarRecyclerView() e faz os filtros
//  5. java\com\example\frotagestandroid\modelo\Requisicao.java -> os dados de cada linha
//  6. java\com\example\frotagestandroid\modelo\SingletonGestorRequisicoes.java -> dá a lista (getRequisicoesBD())
//
//============ COMO FAZER UMA CÓPIA DESTA LISTA PARA OUTROS DADOS (ex: Multas) ============
//Os caminhos são a partir de FrotaGestAndroid\app\src\main\
//Criar por esta ordem (cada um precisa dos anteriores):
//  1º java\com\example\frotagestandroid\modelo\Multa.java  (copiar Requisicao.java)
//  2º java\com\example\frotagestandroid\modelo\SingletonGestorRequisicoes.java  (NÃO copiar, só há um)
//       acrescentar a lista das multas e um getMultas()
//       (com dados de exemplo é como o getViaturas(); para guardar no telemóvel é preciso uma
//       classe como o RequisicaoBDHelper.java e um getMultasBD() como o getRequisicoesBD())
//  3º res\layout\item_lista_multa.xml  (copiar item_lista_requisicao.xml) -> trocar os TextView e os ids
//  4º java\...\adaptadores\ListaMultasAdaptador.java  (copiar este ficheiro) e trocar:
//       Requisicao -> Multa, ItemListaRequisicaoBinding -> ItemListaMultaBinding,
//       OnRequisicaoClickListener -> OnMultaClickListener, e as linhas do bind()
//  5º res\layout\fragment_lista_multas.xml  (copiar fragment_lista_requisicoes.xml) -> RecyclerView com id rvMultas
//  6º java\...\ListaMultasFragment.java  (copiar ListaRequisicoesFragment.java) e trocar os nomes,
//       os filtros e o campo da pesquisa
//  7º res\menu\menu_drawer.xml (item novo), res\values\strings.xml (título do item)
//       e MenuMainActivity.java (um else if no selecionarItemMenu())
//O resto (ViewHolder, onCreateViewHolder, getItemCount, atualizarLista) fica igual.
//Para GRELHA em vez de lista: ver o comentário do GrelhaViaturasFragment.java
public class ListaRecyclerAdaptador extends RecyclerView.Adapter<ListaRecyclerAdaptador.ItemViewHolder> {

    //a lista que está a ser mostrada neste momento
    private ArrayList<Requisicao> requisicoes;

    // quem quiser receber a informaçao do clique num item da recycler tem de implementar o metodo declarado na interface -> onRequisicaoClick
    //o adaptador só avisa que houve um clique, quem decide o que fazer é o Fragmento
    //(assim o adaptador serve para qualquer ecrã, cada um decide o que fazer ao clicar)
    public interface OnRequisicaoClickListener{
        void onRequisicaoClick(Requisicao r);
    }

    //listener que vai ser informado quando se clica numa requisição
    private OnRequisicaoClickListener listener;

    //o construtor recebe a lista e o listener, vêm os dois do fragmento
    public ListaRecyclerAdaptador(ArrayList<Requisicao> requisicoes, OnRequisicaoClickListener listener) {
        this.requisicoes = requisicoes;
        this.listener = listener;
    }

    //cria visualmente uma linha (item_lista_requisicao.xml), sempre que é necessario
    //só é chamado algumas vezes (as suficientes para encher o ecrã), depois reutiliza as linhas
    @NonNull
    @Override
    public ItemViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        //o inflate transforma o xml numa linha de verdade, o binding dá acesso aos campos dela
        ItemListaRequisicaoBinding binding= ItemListaRequisicaoBinding.inflate(LayoutInflater.from(parent.getContext()),parent,false);
        return new ItemViewHolder(binding);
    }

    //coloca os dados na linha que está na posição recebida
    //é chamado sempre que uma linha aparece no ecrã
    @Override
    public void onBindViewHolder(@NonNull ItemViewHolder holder, int position) {
        Requisicao r=requisicoes.get(position);
        holder.bind(r, listener);
    }

    //diz à RecyclerView quantas linhas tem de desenhar
    @Override
    public int getItemCount() {
        return requisicoes.size();
    }

    //troca a lista que está a ser mostrada (usado nos filtros e na pesquisa)
    public void atualizarLista(ArrayList<Requisicao> requisicoes){
        this.requisicoes=requisicoes;
        //avisa que os dados mudaram para voltar a desenhar
        notifyDataSetChanged();
    }

    //Classe interna => ViewHolder
    //guarda os componentes de uma linha para serem reutilizados no scroll
    //(assim não se procura os TextView outra vez de cada vez que a linha aparece)
    static class ItemViewHolder extends RecyclerView.ViewHolder {

        private final ItemListaRequisicaoBinding binding;

        //construtor: é chamado pelo onCreateViewHolder
        public ItemViewHolder(ItemListaRequisicaoBinding binding) {
            super(binding.getRoot());
            this.binding=binding;
        }

        //carrega os dados de uma requisição no layout da linha
        public void bind(Requisicao r, OnRequisicaoClickListener listener) {
            //ex: #1042 - Lisboa
            binding.tvNumero.setText("#"+r.getId()+" - "+r.getDestino());
            binding.tvEstado.setText(r.getEstado());

            //1º vou ao Singleton buscar a viatura desta requisição
            //o getContext() vai buscar o context à propria linha, porque aqui não há Activity
            Viatura viatura= SingletonGestorRequisicoes.getInstance(binding.getRoot().getContext()).getViatura(r.getIdViatura());
            //2º se ainda não tiver viatura (null) mostro só a categoria pedida
            String info=r.getCategoria();
            if(viatura!=null)
                info=viatura.getMarca()+" "+viatura.getModelo()+" "+viatura.getMatricula();
            //3º junto as datas com a informação
            binding.tvInfo.setText(r.getDataInicio()+" a "+r.getDataFim()+" - "+info);

            //quando se clica na linha, chama o onRequisicaoClick() com a requisição selecionada
            binding.getRoot().setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View view) {
                    listener.onRequisicaoClick(r);
                }
            });
        }
    }
}
