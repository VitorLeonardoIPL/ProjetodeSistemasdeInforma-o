package com.example.frotagestandroid;

import android.content.Context;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.util.Patterns;
import android.view.View;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.example.frotagestandroid.databinding.ActivityServidorBinding;

//ecrã "Configuração do servidor": o utilizador escreve o endereço onde está a API e guarda
//O QUE FAZ: mostra o endereço atual, valida o que foi escrito e guarda no SharedPreferences
//ONDE SE LIGA (abre-se de 2 sítios, por isso é uma Activity e não um Fragment):
//  1. LoginActivity    -> onClickServidor() (link "Configuração do servidor")
//  2. MenuMainActivity -> selecionarItemMenu() (barra lateral)
//DEPENDE DE: activity_servidor.xml, strings.xml (servidor_defeito) e AndroidManifest.xml
//
//COMO LER O ENDEREÇO NOUTRO SÍTIO (ex: quando se fizerem os pedidos à API com o Volley):
//  SharedPreferences shared=context.getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE);
//  String servidor=shared.getString("SERVIDOR", context.getString(R.string.servidor_defeito));
//  e o endereço de um pedido fica, por exemplo, servidor+"/requisicoes"
public class ServidorActivity extends AppCompatActivity {

    //class binding gerada pelo layout activity_servidor
    private ActivityServidorBinding binding;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);

        //1º inicializar o ViewBinding
        binding=ActivityServidorBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        //afasta o conteudo das barras do sistema
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        //2º título da ActionBar
        setTitle(R.string.nav_servidor);

        //3º mostrar o endereço que está guardado
        //se ainda não houver nenhum, aparece o de defeito que está no strings.xml
        SharedPreferences shared=getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE);
        binding.etServidor.setText(shared.getString("SERVIDOR", getString(R.string.servidor_defeito)));

        //4º botão up (seta para voltar)
        if(getSupportActionBar()!=null)
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
    }

    //chamado pelo android:onClick do botão Guardar
    public void onClickGuardar(View view) {
        //trim() tira os espaços do inicio e do fim
        String servidor=binding.etServidor.getText().toString().trim();

        if(!isServidorValido(servidor)){
            binding.etServidor.setError(getString(R.string.erro_servidor));
            return;
        }

        //guardar no mesmo ficheiro de preferências onde está o email, com a chave "SERVIDOR"
        SharedPreferences shared=getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE);
        SharedPreferences.Editor editor=shared.edit();
        editor.putString("SERVIDOR", servidor);
        editor.apply();

        Toast.makeText(this, R.string.servidor_guardado, Toast.LENGTH_SHORT).show();
        //fecha este ecrã e volta para onde estava (login ou menu)
        finish();
    }

    //o endereço tem de começar por http:// ou https:// e ter o formato de um endereço web
    //Patterns.WEB_URL é parecido com o Patterns.EMAIL_ADDRESS usado no login
    private boolean isServidorValido(String servidor){
        if(!servidor.startsWith("http://") && !servidor.startsWith("https://"))
            return false;
        return Patterns.WEB_URL.matcher(servidor).matches();
    }

    //a seta de voltar fecha este ecrã. Não uso parentActivityName no manifesto porque
    //este ecrã tem 2 "pais" (login e menu), com o finish() volta sempre para o certo
    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}
