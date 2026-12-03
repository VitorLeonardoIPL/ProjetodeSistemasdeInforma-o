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

//ecrã "Novo pedido": o colaborador preenche os dados e submete
public class NovoPedidoActivity extends AppCompatActivity {

    //class binding gerada pelo layout activity_novo_pedido
    private ActivityNovoPedidoBinding binding;

    //guardam o que foi escrito nas EditText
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

        //2º título da ActionBar
        setTitle("Novo pedido");

        //3º botão up (seta para voltar)
        if(getSupportActionBar()!=null)
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
    }

    //chamado pelo android:onClick do botão Submeter
    public void onClickSubmeter(View view) {
        if(isPedidoValido()){
            //id 0 porque quem dá o número é o Singleton, idViatura 0 porque ainda não há viatura
            Requisicao requisicao=new Requisicao(0, 0, destino, dataInicio, horaInicio, dataFim, horaFim,
                    categoria, motivo, "Pendente");
            SingletonGestorRequisicoes.getInstance().adicionarRequisicao(requisicao);
            //marco que houve alterações para a lista se atualizar quando voltar
            setResult(RESULT_OK);
            finish();
        } else {
            Toast.makeText(this, "Dados incorrectos", Toast.LENGTH_SHORT).show();
        }
    }

    //metodo para validar os campos do pedido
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
            binding.etCategoria.setError("Ligeiro, Comercial ou Elétrico");
            return false;
        }

        if(destino.length()<3)
            return false;

        //4º o motivo é obrigatório
        if(motivo.isEmpty()){
            binding.etMotivo.setError("Indique o motivo para continuar");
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
