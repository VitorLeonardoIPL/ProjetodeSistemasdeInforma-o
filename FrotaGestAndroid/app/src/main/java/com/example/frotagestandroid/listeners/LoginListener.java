package com.example.frotagestandroid.listeners;

//devolve a resposta do login (token a null se o login falhar)
//quem implementa: LoginActivity          quem chama: SingletonGestorRequisicoes.loginAPI()
public interface LoginListener {
    void onValidateLogin(final String token, final String username);
}
