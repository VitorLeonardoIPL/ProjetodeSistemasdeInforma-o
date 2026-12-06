package com.example.frotagestandroid;

import android.os.Bundle;
import android.view.View;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.example.frotagestandroid.databinding.ActivityRececaoEntregaBinding;
import com.example.frotagestandroid.modelo.Checklist;
import com.example.frotagestandroid.modelo.Requisicao;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;

//ecra da rececao e entrega da viatura
//É aberto pelo detalhe com o IDREQUISICAO. Tem 2 separadores (botões) que mostram a checklist
//da Receção ou da Entrega. Ao confirmar, a 1ª vez, muda o estado do pedido:
//  Aprovada -> (receção) -> Em curso -> (entrega) -> Concluída
//Depende de: activity_rececao_entrega.xml, Checklist, Requisicao e SingletonGestorRequisicoes.
//Para reciclar: a ideia de um ecrã com vários "separadores" é guardar o escolhido num atributo (tipo)
//e ter um método (ApresentarChecklist) que volta a preencher os campos conforme esse atributo.
public class RececaoEntregaActivity extends AppCompatActivity {

    //class binding gerada pelo layout activity_rececao_entrega
    private ActivityRececaoEntregaBinding binding;

    private Requisicao requisicao;
    //separador escolhido, "Receção" ou "Entrega"
    private String tipo;
    //o que o user escreveu
    private String estadoGeral, documentos, observacoes;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);

        //1º inicializar o ViewBinding
        binding=ActivityRececaoEntregaBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        //para o conteudo nao ficar por baixo das barras do telemovel
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        //2º receber o id do pedido que o detalhe enviou
        int id=getIntent().getIntExtra("IDREQUISICAO", 0);
        //3º ir buscar o pedido ao Singleton
        requisicao= SingletonGestorRequisicoes.getInstance(getApplicationContext()).getRequisicao(id);
        if(requisicao!=null){
            //4º se o pedido esta aprovado começa na rececao, senao na entrega
            if(requisicao.getEstado().equals("Aprovada"))
                tipo="Receção";
            else
                tipo="Entrega";
            ApresentarChecklist();
        }else{
            finish();
        }

        //botoes que trocam de separador
        binding.btnRececao.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                tipo="Receção";
                ApresentarChecklist();
            }
        });
        binding.btnEntrega.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {
                tipo="Entrega";
                ApresentarChecklist();
            }
        });

        //seta para voltar
        if(getSupportActionBar()!=null)
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
    }

    //mostra o separador escolhido: se a checklist já existir preenche os campos, senão limpa-os
    private void ApresentarChecklist() {
        setTitle(tipo+getString(R.string.da_viatura));

        //ver se esta checklist ja foi preenchida (null = ainda nao)
        Checklist checklist=SingletonGestorRequisicoes.getInstance(getApplicationContext()).getChecklist(requisicao.getId(), tipo);
        if(checklist!=null){
            binding.etEstadoGeral.setText(checklist.getEstadoGeral());
            binding.etDocumentos.setText(checklist.getDocumentos());
            binding.etObservacoes.setText(checklist.getObservacoes());
        }else{
            //limpar os campos ao trocar de separador
            binding.etEstadoGeral.setText("");
            binding.etDocumentos.setText("");
            binding.etObservacoes.setText("");
        }
    }

    //chamado pelo android:onClick do botao Confirmar
    public void onClickConfirmar(View view) {
        if(isChecklistValida()){
            guardarChecklist();
        }else{
            Toast.makeText(this, R.string.dados_incorretos, Toast.LENGTH_SHORT).show();
        }
    }

    //decide o que fazer ao confirmar: editar uma que já existe ou criar uma nova (se a ordem estiver certa)
    private void guardarChecklist() {
        Checklist checklist=SingletonGestorRequisicoes.getInstance(getApplicationContext()).getChecklist(requisicao.getId(), tipo);
        if(checklist!=null){
            //ja existe, so altero o que o user escreveu
            checklist.setEstadoGeral(estadoGeral);
            checklist.setDocumentos(documentos);
            checklist.setObservacoes(observacoes);
            SingletonGestorRequisicoes.getInstance(getApplicationContext()).editarChecklist(checklist);
            setResult(RESULT_OK);
            finish();
        }
        //checklist nova: rececao so num pedido Aprovado e entrega so num Em curso
        else if(tipo.equals("Receção") && requisicao.getEstado().equals("Aprovada")){
            adicionarNovaChecklist("Em curso");
        }
        else if(tipo.equals("Entrega") && requisicao.getEstado().equals("Em curso")){
            adicionarNovaChecklist("Concluída");
        }
        else{
            Toast.makeText(this, R.string.primeiro_rececao, Toast.LENGTH_SHORT).show();
        }
    }

    //guarda a checklist nova e muda o estado do pedido
    //o estado novo tem de ir também para a base de dados, senão perdia-se quando a app fechava
    private void adicionarNovaChecklist(String novoEstado) {
        Checklist checklist=new Checklist(requisicao.getId(), tipo, estadoGeral, documentos, observacoes);
        SingletonGestorRequisicoes.getInstance(getApplicationContext()).adicionarChecklist(checklist);
        requisicao.setEstado(novoEstado);
        //grava o estado novo na base de dados
        SingletonGestorRequisicoes.getInstance(getApplicationContext()).editarRequisicaoBD(requisicao);
        //avisar o detalhe que houve alteraçoes e fechar
        setResult(RESULT_OK);
        finish();
    }

    //validar os campos que o user preencheu
    //o trim() tira os espaços do inicio e do fim, para " Sim " contar como "Sim"
    private boolean isChecklistValida(){
        estadoGeral=binding.etEstadoGeral.getText().toString().trim();
        documentos=binding.etDocumentos.getText().toString().trim();
        observacoes=binding.etObservacoes.getText().toString().trim();

        if(estadoGeral.length()<3){
            binding.etEstadoGeral.setError(getString(R.string.erro_estado_geral));
            return false;
        }
        //nos documentos so aceito sim ou nao
        String aux=documentos.toLowerCase();
        if(!aux.equals("sim") && !aux.equals("não") && !aux.equals("nao")){
            binding.etDocumentos.setError(getString(R.string.erro_documentos));
            return false;
        }
        //as observaçoes podem ficar vazias
        return true;
    }

    //seta de voltar fecha este ecra
    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}
