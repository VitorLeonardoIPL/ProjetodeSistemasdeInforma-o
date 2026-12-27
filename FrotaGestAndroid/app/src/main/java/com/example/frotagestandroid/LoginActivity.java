package com.example.frotagestandroid;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;

import com.example.frotagestandroid.databinding.ActivityLoginBinding;
import com.example.frotagestandroid.listeners.LoginListener;
import com.example.frotagestandroid.modelo.SingletonGestorRequisicoes;

public class LoginActivity extends AppCompatActivity implements LoginListener {

    //Fomos buscar a class ActivityLoginBinding que foi posta automatica quando ativado o Binding
    private ActivityLoginBinding binding;


    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);

        //setContentView(R.layout.activity_login);

        //inicializacao do ViewBinding

        binding=ActivityLoginBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

    }

    public void onClickLogin(View view) {

        //Acesso ao componente etUsername atraves do ViewBinding

        String username=binding.etUsername.getText().toString().trim();
        String password=binding.etPassword.getText().toString();
        if(!isUsernameValido(username)){
            binding.etUsername.setError("Indique o username");
            return;
        }
        if(!isPasswordValida(password)) {
            binding.etPassword.setError("Password inválida");
            return;
        }

        //quem valida o login é a API, a resposta chega ao onValidateLogin
        SingletonGestorRequisicoes.getInstance(getApplicationContext()).loginAPI(username, password, this, this);

    }

    @Override
    public void onValidateLogin(String token, String username) {
        if (token == null) {
            Toast.makeText(this, "Login inválido", Toast.LENGTH_SHORT).show();
            binding.etPassword.setText("");
            return;
        }
        //Criei um intent para a nova atividade
        //Como nao preciso de retornar nada, uso o startActivity
        //enviei no Bundle o username e o token (Chave/valor)
        Intent intent=new Intent(this, MenuMainActivity.class);
        intent.putExtra("USERNAME",username);
        intent.putExtra("TOKEN",token);
        startActivity(intent);
        finish();
    }

    //chamado pelo android:onClick do link "Configuração do servidor" (activity_login.xml)
    //não faço finish(), para a seta de voltar regressar ao login
    public void onClickServidor(View view) {
        Intent intent=new Intent(this, ServidorActivity.class);
        startActivity(intent);
    }

    //o username só não pode ir vazio, quem vê se existe é a API
    public boolean isUsernameValido(String username){
        if(username==null)
            return  false;
        return username.length()>0;
    }

    //Exigir que tenha 4 caracteres
    public boolean isPasswordValida(String pass){
        if(pass==null)
            return  false;
        return pass.length()>=4;
    }


}
