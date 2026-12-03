package com.example.frotagestandroid;

import android.content.DialogInterface;
import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.annotation.Nullable;
import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.example.frotagestandroid.databinding.ActivityDetalheRequisicaoBinding;
import com.example.frotagestandroid.modelo.Requisicao;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;
import com.example.frotagestandroid.modelo.Viatura;

//ecrã de detalhe de uma requisição
public class DetalheRequisicaoActivity extends AppCompatActivity {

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
        requisicao= SingletonGestorRequisicoes.getInstance().getRequisicao(id);
        if(requisicao!=null){
            ApresentarRequisicao();
        }else{
            //se não existir não há nada para mostrar
            finish();
        }

        //4º botão up (seta para voltar)
        if(getSupportActionBar()!=null)
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
    }

    //usa o atributo requisicao para preencher o ecrã
    private void ApresentarRequisicao() {
        setTitle("Pedido #"+requisicao.getId());
        binding.tvEstado.setText(requisicao.getEstado());

        //1º procurar a viatura atribuida (null quando o pedido não tem viatura)
        viatura=SingletonGestorRequisicoes.getInstance().getViatura(requisicao.getIdViatura());
        if(viatura!=null){
            binding.imgViatura.setImageResource(viatura.getFoto());
            binding.tvViatura.setText(viatura.getMarca()+" "+viatura.getModelo());
            binding.tvMatricula.setText(viatura.getMatricula()+" · "+viatura.getCategoria());
            //o +"" transforma o int em texto
            binding.tvKm.setText(viatura.getKm()+" km");
        }else{
            binding.tvViatura.setText("Sem viatura atribuída");
            binding.tvMatricula.setText(requisicao.getCategoria());
            binding.tvKm.setText("—");
        }

        //2º dados do pedido
        binding.tvLevantamento.setText("Levantamento: "+requisicao.getDataInicio()+" · "+requisicao.getHoraInicio());
        binding.tvEntrega.setText("Entrega: "+requisicao.getDataFim()+" · "+requisicao.getHoraFim());
        binding.tvDestino.setText("Destino: "+requisicao.getDestino());
        binding.tvMotivo.setText("Motivo: "+requisicao.getMotivo());

        //3º ver quais as checklists que ja estao feitas
        if(SingletonGestorRequisicoes.getInstance().getChecklist(requisicao.getId(), "Receção")!=null)
            binding.tvRececao.setText("Receção: Preenchida");
        if(SingletonGestorRequisicoes.getInstance().getChecklist(requisicao.getId(), "Entrega")!=null)
            binding.tvChecklistEntrega.setText("Entrega: Preenchida");
    }

    //chamado pelo android:onClick do botao Rececao e entrega
    public void onClickChecklist(View view) {
        //so ha checklist se ja houver viatura e o pedido nao for pendente ou recusado
        if(viatura==null || requisicao.getEstado().equals("Pendente") || requisicao.getEstado().equals("Recusada")){
            Toast.makeText(this, "Este pedido não tem receção nem entrega", Toast.LENGTH_SHORT).show();
        }else{
            Intent intent=new Intent(this, RececaoEntregaActivity.class);
            intent.putExtra("IDREQUISICAO", requisicao.getId());
            startActivityForResult(intent, CHECKLIST);
        }
    }

    //volta aqui quando se fecha o ecra da checklist
    @Override
    protected void onActivityResult(int requestCode, int resultCode, @Nullable Intent data) {
        if(requestCode==CHECKLIST && resultCode==RESULT_OK){
            //atualizo este ecra
            ApresentarRequisicao();
            //e passo o OK para a lista tambem se atualizar
            setResult(RESULT_OK);
        }
        super.onActivityResult(requestCode, resultCode, data);
    }

    //chamado pelo android:onClick do botão Cancelar pedido
    public void onClickCancelar(View view) {
        //so se pode cancelar um pedido pendente
        if(requisicao.getEstado().equals("Pendente")){
            confirmarCancelamento();
        }else{
            Toast.makeText(this, "Só pode cancelar pedidos pendentes", Toast.LENGTH_SHORT).show();
        }
    }

    private void confirmarCancelamento() {
        //pergunta primeiro se quer mesmo cancelar
        AlertDialog.Builder builder=new AlertDialog.Builder(this);
        builder.setTitle("Cancelar pedido");
        builder.setMessage("Tens a certeza que quer cancelar este pedido?");
        builder.setPositiveButton("Sim", new DialogInterface.OnClickListener() {
            @Override
            public void onClick(DialogInterface dialog, int which) {
                SingletonGestorRequisicoes.getInstance().removerRequisicao(requisicao.getId());
                //marco como tendo havido alteraçoes para ser tratado no onActivityResult
                setResult(RESULT_OK);
                finish();
            }
        });
        builder.setNegativeButton("Nao", new DialogInterface.OnClickListener() {
            @Override
            public void onClick(DialogInterface dialog, int which) {
                //se clicar no Não, nao acontece nada
            }
        });
        builder.show();
    }

    //quando se clica na seta up, fecha esta atividade e volta à anterior
    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}
