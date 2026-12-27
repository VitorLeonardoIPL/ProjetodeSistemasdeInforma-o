package com.example.frotagestandroid;

import android.content.DialogInterface;
import android.content.Intent;
import android.os.Bundle;
import android.view.Menu;
import android.view.MenuItem;
import android.view.View;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.example.frotagestandroid.databinding.ActivityDetalheRequisicaoBinding;
import com.example.frotagestandroid.listeners.ChecklistListener;
import com.example.frotagestandroid.listeners.DetalheListener;
import com.example.frotagestandroid.listeners.RequisicaoListener;
import com.example.frotagestandroid.modelo.Requisicao;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;
import com.example.frotagestandroid.modelo.Viatura;

//ecrã de detalhe de uma requisição
//É aberto pela lista quando se clica numa linha, e recebe pelo Intent o IDREQUISICAO.
//Mostra a viatura, os km, as datas e o estado das checklists, e tem o botão para a receção/entrega.
//Na barra de cima aparecem o lápis (editar) e o icone de cancelar, mas só se o pedido estiver Pendente.
//O lápis abre o NovoPedidoActivity com o IDREQUISICAO, que assim passa a ser o ecrã de editar.
//Depende de: activity_detalhe_requisicao.xml, menu_remover.xml e SingletonGestorRequisicoes.
//Para reciclar: o icone na barra funciona sempre igual: menu xml + onCreateOptionsMenu + onOptionsItemSelected.
public class DetalheRequisicaoActivity extends AppCompatActivity implements RequisicaoListener, DetalheListener, ChecklistListener {

    //para saber que estou a voltar do ecra da checklist
    private static final int CHECKLIST = 30;

    //class binding gerada pelo layout activity_detalhe_requisicao
    private ActivityDetalheRequisicaoBinding binding;

    private Requisicao requisicao;
    private Viatura viatura;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);

        //1º inicializar o ViewBinding
        binding=ActivityDetalheRequisicaoBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        //afasta o conteudo das barras do sistema
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        //2º receber do intent o IDREQUISICAO que a lista enviou (se não vier nada, fica 0)
        int id=getIntent().getIntExtra("IDREQUISICAO", 0);

        //3º obter a requisição ao Singleton e mostrar no layout
        requisicao= SingletonGestorRequisicoes.getInstance(getApplicationContext()).getRequisicao(id);
        if(requisicao!=null){
            //primeiro mostra o que está na BD local, depois pede o detalhe à API
            ApresentarRequisicao();
            SingletonGestorRequisicoes.getInstance(getApplicationContext()).getDetalheRequisicaoAPI(id, this, this);
            //e a receção e a entrega que já estejam gravadas
            SingletonGestorRequisicoes.getInstance(getApplicationContext()).getChecklistsAPI(id, this, this);
        }else{
            //se não existir não há nada para mostrar
            finish();
        }

        //4º botão up (seta para voltar)
        if(getSupportActionBar()!=null)
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
    }

    //usa o atributo requisicao para preencher o ecrã
    //é chamado no onCreate e outra vez quando se volta da checklist ou do editar
    private void ApresentarRequisicao() {
        setTitle(getString(R.string.titulo_pedido)+requisicao.getId());
        binding.tvEstado.setText(requisicao.getEstado());

        //1º procurar a viatura atribuida (null quando o pedido não tem viatura)
        viatura=SingletonGestorRequisicoes.getInstance(getApplicationContext()).getViatura(requisicao.getIdViatura());
        if(viatura!=null){
            binding.imgViatura.setImageResource(viatura.getFoto());
            binding.tvViatura.setText(viatura.getMarca()+" "+viatura.getModelo());
            binding.tvMatricula.setText(viatura.getMatricula()+" - "+viatura.getCategoria());
            //o +"" transforma o int em texto
            binding.tvKm.setText(viatura.getKm()+" km");
        }else{
            binding.tvViatura.setText(getString(R.string.sem_viatura));
            binding.tvMatricula.setText(requisicao.getCategoria());
            binding.tvKm.setText("-");
        }

        //2º dados do pedido
        binding.tvLevantamento.setText(getString(R.string.levantamento)+requisicao.getDataInicio());
        binding.tvEntrega.setText(getString(R.string.entrega_dois_pontos)+requisicao.getDataFim());
        binding.tvDestino.setText(getString(R.string.destino)+requisicao.getDestino());
        binding.tvMotivo.setText(getString(R.string.motivo)+requisicao.getMotivo());

        //3º ver quais as checklists que ja estao feitas
        if(SingletonGestorRequisicoes.getInstance(getApplicationContext()).getChecklist(requisicao.getId(), "Receção")!=null)
            binding.tvRececao.setText(R.string.rececao_preenchida);
        if(SingletonGestorRequisicoes.getInstance(getApplicationContext()).getChecklist(requisicao.getId(), "Entrega")!=null)
            binding.tvChecklistEntrega.setText(R.string.entrega_preenchida);
    }

    //chamado pelo android:onClick do botao Rececao e entrega
    public void onClickChecklist(View view) {
        //so ha checklist se ja houver viatura e o pedido nao for pendente, recusado ou cancelado
        if(viatura==null || requisicao.getEstado().equals("Pendente") || requisicao.getEstado().equals("Recusada") || requisicao.getEstado().equals("Cancelada")){
            Toast.makeText(this, R.string.sem_checklist, Toast.LENGTH_SHORT).show();
        }else{
            Intent intent=new Intent(this, RececaoEntregaActivity.class);
            intent.putExtra("IDREQUISICAO", requisicao.getId());
            startActivityForResult(intent, CHECKLIST);
        }
    }

    //volta aqui quando se fecha o ecra da checklist ou o de editar
    @Override
    protected void onActivityResult(int requestCode, int resultCode, @Nullable Intent data) {
        if((requestCode==CHECKLIST || requestCode==MenuMainActivity.EDIT) && resultCode==RESULT_OK){
            //vou buscar outra vez o pedido ao Singleton, já com as alterações
            requisicao=SingletonGestorRequisicoes.getInstance(getApplicationContext()).getRequisicao(requisicao.getId());
            //atualizo este ecra
            ApresentarRequisicao();
            //depois da receção ou entrega os km da viatura mudam no servidor, peço o detalhe outra vez
            if(requestCode==CHECKLIST)
                SingletonGestorRequisicoes.getInstance(getApplicationContext()).getDetalheRequisicaoAPI(requisicao.getId(), this, this);
            //e passo o OK para a lista tambem se atualizar
            setResult(RESULT_OK);
        }
        super.onActivityResult(requestCode, resultCode, data);
    }

    //cria os icones da barra de cima (igual ao DetalhesLivroActivity do Books)
    //é chamado pelo android depois do onCreate. Se devolver false, a barra fica sem icones
    @Override
    public boolean onCreateOptionsMenu(Menu menu) {
        //so se pode editar ou cancelar um pedido pendente, por isso so nesse caso os icones aparecem
        if(requisicao!=null && requisicao.getEstado().equals("Pendente")){
            getMenuInflater().inflate(R.menu.menu_remover, menu);
            return super.onCreateOptionsMenu(menu);
        }
        return false;
    }

    //chamado quando se clica num icone da barra de cima
    //os ids (itemEditar e itemRemover) vêm do menu_remover.xml, há um if para cada icone
    @Override
    public boolean onOptionsItemSelected(@NonNull MenuItem item) {
        if(item.getItemId()==R.id.itemEditar){
            //EDITAR: abro o ecrã do pedido e envio o id, é o id que o faz abrir em modo editar
            Intent intent=new Intent(this, NovoPedidoActivity.class);
            intent.putExtra("IDREQUISICAO", requisicao.getId());
            startActivityForResult(intent, MenuMainActivity.EDIT);
            return true;
        }
        if(item.getItemId()==R.id.itemRemover){
            confirmarCancelamento();
            return true;
        }
        return super.onOptionsItemSelected(item);
    }

    //abre a janela de Sim/Nao antes de cancelar de vez
    //o setResult(RESULT_OK) avisa a lista que houve alterações para ela voltar a desenhar
    private void confirmarCancelamento() {
        //pergunta primeiro se quer mesmo cancelar
        AlertDialog.Builder builder=new AlertDialog.Builder(this);
        builder.setTitle(R.string.cancelar_pedido);
        builder.setMessage(R.string.confirmar_cancelar);
        builder.setPositiveButton(R.string.sim, new DialogInterface.OnClickListener() {
            @Override
            public void onClick(DialogInterface dialog, int which) {
                //quem cancela é a API, a resposta chega ao onRefreshDetalhes
                SingletonGestorRequisicoes.getInstance(getApplicationContext()).removerRequisicaoAPI(requisicao,
                        DetalheRequisicaoActivity.this, DetalheRequisicaoActivity.this);
            }
        });
        builder.setNegativeButton(R.string.nao, new DialogInterface.OnClickListener() {
            @Override
            public void onClick(DialogInterface dialog, int which) {
                //se clicar no Não, nao acontece nada
            }
        });
        builder.show();
    }

    //chamado quando o detalhe chega da API
    @Override
    public void onRefreshDetalheRequisicao() {
        requisicao=SingletonGestorRequisicoes.getInstance(getApplicationContext()).getRequisicao(requisicao.getId());
        ApresentarRequisicao();
        //o estado pode ter mudado, volta a decidir se mostra o editar e o cancelar
        invalidateOptionsMenu();
    }

    //chamado quando as checklists chegam da API
    @Override
    public void onRefreshChecklists() {
        ApresentarRequisicao();
    }

    //chamado quando a API confirma o cancelamento
    @Override
    public void onRefreshDetalhes(int operacao) {
        setResult(RESULT_OK);
        finish();
    }

    //quando se clica na seta up, fecha esta atividade e volta à anterior
    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}
