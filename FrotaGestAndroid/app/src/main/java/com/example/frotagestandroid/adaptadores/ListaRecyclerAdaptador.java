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

//o adaptador faz a ligação entre a lista de requisições (dados) e a RecyclerView (ecrã)
public class ListaRecyclerAdaptador extends RecyclerView.Adapter<ListaRecyclerAdaptador.ItemViewHolder> {

    private ArrayList<Requisicao> requisicoes;

    // quem quiser receber a informaçao do clique num item da recycler tem de implementar o metodo declarado na interface -> onRequisicaoClick
    //o adaptador só avisa que houve um clique, quem decide o que fazer é o Fragmento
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
    @NonNull
    @Override
    public ItemViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        ItemListaRequisicaoBinding binding= ItemListaRequisicaoBinding.inflate(LayoutInflater.from(parent.getContext()),parent,false);
        return new ItemViewHolder(binding);
    }

    //coloca os dados na linha que está na posição recebida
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
    static class ItemViewHolder extends RecyclerView.ViewHolder {

        private final ItemListaRequisicaoBinding binding;

        //construtor: é chamado pelo onCreateViewHolder
        public ItemViewHolder(ItemListaRequisicaoBinding binding) {
            super(binding.getRoot());
            this.binding=binding;
        }

        //carrega os dados de uma requisição no layout da linha
        public void bind(Requisicao r, OnRequisicaoClickListener listener) {
            //ex: #1042 · Lisboa
            binding.tvNumero.setText("#"+r.getId()+" · "+r.getDestino());
            binding.tvEstado.setText(r.getEstado());

            //1º vou ao Singleton buscar a viatura desta requisição
            Viatura viatura= SingletonGestorRequisicoes.getInstance().getViatura(r.getIdViatura());
            //2º se ainda não tiver viatura (null) mostro só a categoria pedida
            String info=r.getCategoria();
            if(viatura!=null)
                info=viatura.getMarca()+" "+viatura.getModelo()+" "+viatura.getMatricula();
            //3º junto as datas com a informação
            binding.tvInfo.setText(r.getDataInicio()+" → "+r.getDataFim()+" · "+info);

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
