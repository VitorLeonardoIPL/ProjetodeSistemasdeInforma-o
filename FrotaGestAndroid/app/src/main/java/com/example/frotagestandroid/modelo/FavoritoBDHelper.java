package com.example.frotagestandroid.modelo;

import android.content.ContentValues;
import android.content.Context;
import android.database.Cursor;
import android.database.sqlite.SQLiteDatabase;
import android.database.sqlite.SQLiteOpenHelper;

import androidx.annotation.Nullable;

import java.util.ArrayList;

//favoritos guardados no telemóvel, funciona sem rede
//está numa tabela à parte porque as viaturas são apagadas e gravadas de novo quando vêm da API
//favorito = 1 marcada, 0 desmarcada          porenviar = 1 a API ainda não sabe
//guardo o username para os favoritos de um utilizador não irem para a conta de outro
public class FavoritoBDHelper extends SQLiteOpenHelper {

    private static final String BD_NAME="dbfavoritos";
    private static final String TABLE_NAME="favoritos";
    private static final String USERNAME="username", ID_VIATURA="idviatura", FAVORITO="favorito", POR_ENVIAR="porenviar";
    private final SQLiteDatabase db;

    public FavoritoBDHelper(@Nullable Context context) {
        super(context, BD_NAME, null, 1);
        db = getWritableDatabase();
    }

    @Override
    public void onCreate(SQLiteDatabase db) {
        //a chave são os dois campos, cada viatura só aparece uma vez por utilizador
        db.execSQL("CREATE TABLE " + TABLE_NAME + "("
                + USERNAME + " Text Not Null, "
                + ID_VIATURA + " Integer Not Null, "
                + FAVORITO + " Integer Not Null, "
                + POR_ENVIAR + " Integer Not Null, "
                + "Primary Key(" + USERNAME + ", " + ID_VIATURA + ")); ");
    }

    @Override
    public void onUpgrade(SQLiteDatabase db, int oldVersion, int newVersion) {
        db.execSQL("DROP TABLE IF EXISTS " + TABLE_NAME);
        onCreate(db);
    }

    public boolean isFavorito(String username, int idViatura){
        Cursor cursor=db.query(TABLE_NAME,new String[]{FAVORITO}, USERNAME+"=? AND "+ID_VIATURA+"=?",
                new String[]{username, idViatura+""}, null, null, null);
        boolean favorito=cursor.moveToFirst() && cursor.getInt(0)==1;
        cursor.close();
        return favorito;
    }

    //grava (ou substitui) a escolha de uma viatura
    public void guardarFavoritoBD(String username, int idViatura, boolean favorito, boolean porEnviar){
        ContentValues content=new ContentValues();
        content.put(USERNAME, username);
        content.put(ID_VIATURA, idViatura);
        content.put(FAVORITO, favorito ? 1 : 0);
        content.put(POR_ENVIAR, porEnviar ? 1 : 0);
        db.replace(TABLE_NAME, null, content);
    }

    //ids das viaturas que ainda falta enviar
    public ArrayList<Integer> getPorEnviar(String username){
        ArrayList<Integer> ids=new ArrayList<>();
        Cursor cursor=db.query(TABLE_NAME,new String[]{ID_VIATURA}, USERNAME+"=? AND "+POR_ENVIAR+"=1",
                new String[]{username}, null, null, null);
        while(cursor.moveToNext())
            ids.add(cursor.getInt(0));
        cursor.close();
        return ids;
    }

    //a API já sabe. Só se a escolha ainda for a que enviei (podem ter carregado na estrela entretanto)
    public void marcarEnviado(String username, int idViatura, boolean favorito){
        ContentValues content=new ContentValues();
        content.put(POR_ENVIAR, 0);
        db.update(TABLE_NAME, content, USERNAME+"=? AND "+ID_VIATURA+"=? AND "+FAVORITO+"=?",
                new String[]{username, idViatura+"", favorito ? "1" : "0"});
    }

    //a API recusou esta viatura (já não existe), deixo de tentar
    public void removerFavoritoBD(String username, int idViatura){
        db.delete(TABLE_NAME, USERNAME+"=? AND "+ID_VIATURA+"=?", new String[]{username, idViatura+""});
    }

    //troca pelos favoritos que vieram da API, menos os que ainda falta enviar
    public void substituirEnviadosBD(String username, ArrayList<Integer> idsViaturas){
        db.delete(TABLE_NAME, USERNAME+"=? AND "+POR_ENVIAR+"=0", new String[]{username});
        ArrayList<Integer> porEnviar=getPorEnviar(username);
        for(int id : idsViaturas){
            if(!porEnviar.contains(id))
                guardarFavoritoBD(username, id, true, false);
        }
    }
}
