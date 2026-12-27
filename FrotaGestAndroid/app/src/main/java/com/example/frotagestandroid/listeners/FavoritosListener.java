package com.example.frotagestandroid.listeners;

//os favoritos ficaram acertados com a API, é preciso voltar a desenhar as estrelas
//quem implementa: GrelhaViaturasFragment     quem chama: sincronizarFavoritosAPI()
public interface FavoritosListener {
    void onRefreshFavoritos();
}
