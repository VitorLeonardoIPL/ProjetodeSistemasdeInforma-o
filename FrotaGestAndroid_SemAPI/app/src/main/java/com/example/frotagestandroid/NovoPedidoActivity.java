package com.example.frotagestandroid;

import android.os.Bundle;
import android.view.View;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.example.frotagestandroid.databinding.ActivityNovoPedidoBinding;
import com.example.frotagestandroid.modelo.Requisicao;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;

//ecrã "Novo pedido" e "Editar pedido": é a MESMA janela para os dois (como o DetalhesLivroActivity do Books)
//Como sabe qual é? Pelo que vem no Intent:
//  - sem IDREQUISICAO (botão + da lista)     -> campos vazios, INSERE um pedido novo
//  - com IDREQUISICAO (lápis do detalhe)     -> campos preenchidos, EDITA esse pedido
//Valida o que foi escrito e, se estiver certo, grava na base de dados através do Singleton
//e volta ao ecrã anterior com setResult(RESULT_OK) para ele se atualizar.
//Depende de: activity_novo_pedido.xml (os campos), Requisicao e SingletonGestorRequisicoes.
//Para reciclar: para outro formulário troco os campos do layout, o isPedidoValido() e o objeto que se cria.
public class NovoPedidoActivity extends AppCompatActivity {

    //class binding gerada pelo layout activity_novo_pedido
    private ActivityNovoPedidoBinding binding;

    //EDITAR: o pedido que está a ser editado. Fica null quando é um pedido novo
    private Requisicao requisicao;

    //guardam o que foi escrito nas EditText (ficam fora dos métodos para o isPedidoValido() preencher
    //e o onClickSubmeter() usar na criação do pedido)
    private String dataInicio, horaInicio, dataFim, horaFim, categoria, destino, motivo;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);

        //1º inicializar o ViewBinding (substitui setContentView(R.layout.activity_novo_pedido))
        binding=ActivityNovoPedidoBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        //afasta o conteudo das barras do sistema
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        //2º EDITAR: ver se veio um id no Intent (quem o envia é o DetalheRequisicaoActivity)
        //se não vier nada fica 0, não existe pedido 0 e por isso requisicao fica null
        int id=getIntent().getIntExtra("IDREQUISICAO", 0);
        requisicao=SingletonGestorRequisicoes.getInstance(getApplicationContext()).getRequisicao(id);
        if(requisicao!=null){
            //editar: mudo o título, o texto do botão e preencho os campos
            setTitle(R.string.editar_pedido);
            binding.btnSubmeter.setText(R.string.guardar);
            ApresentarRequisicao();
        }else{
            //novo: fica tudo como está no layout
            setTitle(R.string.novo_pedido);
        }

        //3º botão up (seta para voltar)
        if(getSupportActionBar()!=null)
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
    }

    //EDITAR: escreve nas EditText os dados do pedido que se vai editar
    private void ApresentarRequisicao() {
        binding.etDataInicio.setText(requisicao.getDataInicio());
        binding.etHoraInicio.setText(requisicao.getHoraInicio());
        binding.etDataFim.setText(requisicao.getDataFim());
        binding.etHoraFim.setText(requisicao.getHoraFim());
        binding.etCategoria.setText(requisicao.getCategoria());
        binding.etDestino.setText(requisicao.getDestino());
        binding.etMotivo.setText(requisicao.getMotivo());
    }

    //chamado pelo android:onClick do botão Submeter (esta no xml: android:onClick="onClickSubmeter")
    public void onClickSubmeter(View view) {
        if(isPedidoValido()){
            if(requisicao==null){
                //INSERIR
                //id 0 porque quem dá o número é a base de dados, idViatura 0 porque ainda não há viatura
                Requisicao novaRequisicao=new Requisicao(0, 0, destino, dataInicio, horaInicio, dataFim, horaFim,
                        categoria, motivo, "Pendente");
                SingletonGestorRequisicoes.getInstance(getApplicationContext()).adicionarRequisicaoBD(novaRequisicao);
            }else{
                //EDITAR: 1º altero o objeto com os set (o id, a viatura e o estado não mudam)
                requisicao.setDataInicio(dataInicio);
                requisicao.setHoraInicio(horaInicio);
                requisicao.setDataFim(dataFim);
                requisicao.setHoraFim(horaFim);
                requisicao.setCategoria(categoria);
                requisicao.setDestino(destino);
                requisicao.setMotivo(motivo);
                //2º gravo as alterações na base de dados
                SingletonGestorRequisicoes.getInstance(getApplicationContext()).editarRequisicaoBD(requisicao);
            }
            //marco que houve alterações para o ecrã anterior se atualizar quando voltar
            setResult(RESULT_OK);
            finish();
        } else {
            Toast.makeText(this, R.string.dados_incorretos, Toast.LENGTH_SHORT).show();
        }
    }

    //metodo para validar os campos do pedido
    //devolve false assim que um campo estiver mal, o setError mostra o aviso no próprio campo
    private boolean isPedidoValido(){
        //1º vou buscar o texto de cada EditText através do binding
        dataInicio=binding.etDataInicio.getText().toString();
        horaInicio=binding.etHoraInicio.getText().toString();
        dataFim=binding.etDataFim.getText().toString();
        horaFim=binding.etHoraFim.getText().toString();
        categoria=binding.etCategoria.getText().toString().trim();
        destino=binding.etDestino.getText().toString().trim();
        motivo=binding.etMotivo.getText().toString().trim();

        //2º as datas (dd/mm) e as horas (hh:mm) têm sempre 5 caracteres
        if(dataInicio.length()!=5 || horaInicio.length()!=5 || dataFim.length()!=5 || horaFim.length()!=5)
            return false;

        //3º só aceito as 3 categorias que existem
        String aux=categoria.toLowerCase();
        if(!aux.equals("ligeiro") && !aux.equals("comercial") && !aux.equals("elétrico")){
            binding.etCategoria.setError(getString(R.string.erro_categoria));
            return false;
        }

        if(destino.length()<3)
            return false;

        //4º o motivo é obrigatório
        if(motivo.isEmpty()){
            binding.etMotivo.setError(getString(R.string.erro_motivo));
            return false;
        }
        return true;
    }

    //quando se clica na seta up, fecha esta atividade e volta à anterior
    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}
