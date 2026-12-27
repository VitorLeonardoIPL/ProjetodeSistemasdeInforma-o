package com.example.frotagestandroid.adaptadores;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.example.frotagestandroid.R;
import com.example.frotagestandroid.databinding.ItemGrelhaViaturaBinding;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;
import com.example.frotagestandroid.modelo.Viatura;

import java.util.ArrayList;

//O adaptador faz a ligação entre a lista de viaturas (dados) e a RecyclerView em grelha (ecrã).
//É igual ao ListaRecyclerAdaptador, só muda o tipo de dados (Viatura) e o layout de cada item.
//A grelha NÃO se decide aqui, é o fragmento que usa o GridLayoutManager.
//
//O QUE FAZ: cria os quadrados, escreve os dados em cada um e avisa quando se clica num
//DEPENDE DE: res\layout\item_grelha_viatura.xml (o quadrado) e modelo\Viatura.java (os dados)
//ONDE SE LIGA: é criado no GrelhaViaturasFragment (configurarGrelhaRecyclerView)
//
//Para copiar esta grelha para outros dados: os passos estão no comentário do GrelhaViaturasFragment.java
public class GrelhaRecyclerAdaptador extends RecyclerView.Adapter<GrelhaRecyclerAdaptador.ItemViewHolder> {

    //a lista de viaturas que está a ser mostrada neste momento
    private ArrayList<Viatura> viaturas;

    //CLIQUE (1º passo): a interface diz que método tem de existir para receber o clique
    //o adaptador só avisa que houve um clique, quem decide o que fazer é o Fragmento
    public interface OnViaturaClickListener{
        void onViaturaClick(Viatura v);
        //clique na estrela
        void onFavoritoClick(Viatura v);
    }

    //CLIQUE (2º passo): guarda o listener que vai ser avisado
    private OnViaturaClickListener listener;

    //o construtor recebe a lista e o listener, vêm os dois do fragmento
    public GrelhaRecyclerAdaptador(ArrayList<Viatura> viaturas, OnViaturaClickListener listener) {
        this.viaturas = viaturas;
        this.listener = listener;
    }

    //cria visualmente um quadrado (item_grelha_viatura.xml), sempre que é necessario
    @NonNull
    @Override
    public ItemViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        //o inflate transforma o xml num quadrado de verdade, o binding dá acesso aos campos dele
        //o nome ItemGrelhaViaturaBinding sai do nome do xml (item_grelha_viatura)
        ItemGrelhaViaturaBinding binding= ItemGrelhaViaturaBinding.inflate(LayoutInflater.from(parent.getContext()),parent,false);
        return new ItemViewHolder(binding);
    }

    //coloca os dados no quadrado que está na posição recebida
    @Override
    public void onBindViewHolder(@NonNull ItemViewHolder holder, int position) {
        Viatura v=viaturas.get(position);
        holder.bind(v, listener);
    }

    //diz à RecyclerView quantos quadrados tem de desenhar
    @Override
    public int getItemCount() {
        return viaturas.size();
    }

    //troca a lista que está a ser mostrada (usado na pesquisa)
    public void atualizarLista(ArrayList<Viatura> viaturas){
        this.viaturas=viaturas;
        //avisa que os dados mudaram para voltar a desenhar
        notifyDataSetChanged();
    }

    //Classe interna => ViewHolder
    //guarda os componentes de um quadrado para serem reutilizados no scroll
    static class ItemViewHolder extends RecyclerView.ViewHolder {

        private final ItemGrelhaViaturaBinding binding;

        //construtor: é chamado pelo onCreateViewHolder
        public ItemViewHolder(ItemGrelhaViaturaBinding binding) {
            super(binding.getRoot());
            this.binding=binding;
        }

        //carrega os dados de uma viatura no quadrado
        //os nomes (imgViatura, tvMarcaModelo, ...) são os ids do item_grelha_viatura.xml
        public void bind(Viatura v, OnViaturaClickListener listener) {
            binding.imgViatura.setImageResource(v.getFoto());
            binding.tvMarcaModelo.setText(v.getMarca()+" "+v.getModelo());
            binding.tvMatricula.setText(v.getMatricula());
            binding.tvCategoria.setText(v.getCategoria());

            //estrela cheia ou só o contorno, conforme está no SQLite
            boolean favorito=SingletonGestorRequisicoes.getInstance(binding.getRoot().getContext())
                    .isFavorito(binding.getRoot().getContext(), v.getId());
            binding.btnFavorito.setImageResource(favorito ? R.drawable.ic_favorito : R.drawable.ic_favorito_vazio);
            binding.btnFavorito.setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View view) {
                    listener.onFavoritoClick(v);
                }
            });

            //CLIQUE (3º passo): quando se clica no quadrado, avisa o listener e envia a viatura clicada
            binding.getRoot().setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View view) {
                    listener.onViaturaClick(v);
                }
            });
        }
    }
}
