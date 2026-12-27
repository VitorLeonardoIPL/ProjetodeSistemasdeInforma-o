package com.example.frotagestandroid.modelo;

import android.content.ContentValues;
import android.content.Context;
import android.database.Cursor;
import android.database.sqlite.SQLiteDatabase;
import android.database.sqlite.SQLiteOpenHelper;

import androidx.annotation.Nullable;

import com.example.frotagestandroid.R;

import java.util.ArrayList;

//copia local das viaturas, para a grelha aparecer mesmo sem rede (como o LivroBDHelper do Books)
//quem usa: SingletonGestorRequisicoes
//é uma base de dados à parte, assim não mexe na das requisições
public class ViaturaBDHelper extends SQLiteOpenHelper {

    //nome da bd
    private static final String BD_NAME="dbviaturas";
    //nome da tabela
    private static final String TABLE_NAME="viaturas";
    //nome dos campos
    private static  final String ID="id", MARCA="marca", MODELO="modelo", MATRICULA="matricula", CATEGORIA="categoria", KM="km";
    private final SQLiteDatabase db;

    public ViaturaBDHelper(@Nullable Context context) {
        super(context, BD_NAME, null, 1);
        db = getWritableDatabase();
    }

    @Override
    public void onCreate(SQLiteDatabase db) {
        //criaçao da tabela viaturas
        String criacaoTabela ="CREATE TABLE " +TABLE_NAME + "("
                + ID +" Integer Primary key , "
                + MARCA +" Text Not Null, "
                + MODELO +" Text Not Null, "
                + MATRICULA +" Text Not Null, "
                + CATEGORIA +" Text Not Null, "
                + KM +" Integer Not Null ); ";
        db.execSQL(criacaoTabela);
    }

    @Override
    public void onUpgrade(SQLiteDatabase db, int oldVersion, int newVersion) {
        //atualizar bd: vou apagar e recriar de novo
        db.execSQL("DROP TABLE IF EXISTS " + TABLE_NAME);
        onCreate(db);
    }

    //region CRUD da BD local

    public void adicionarViaturaBD(Viatura v){
        ContentValues content=new ContentValues();
        //o ID é o que vem da API
        content.put(ID, v.getId());
        content.put(MARCA, v.getMarca());
        content.put(MODELO, v.getModelo());
        content.put(MATRICULA, v.getMatricula());
        content.put(CATEGORIA, v.getCategoria());
        content.put(KM, v.getKm());
        db.insert(TABLE_NAME, null, content);
    }

    public void removerViaturaBD(int id){
        db.delete(TABLE_NAME,ID + "=?", new String[]{id+""});
    }

    public void removerTodasViaturasBD(){
        db.delete(TABLE_NAME,null, null);
    }

    public ArrayList<Viatura> getAllViaturasBD(){
        ArrayList<Viatura> viaturas = new ArrayList<>();
        Cursor cursor=db.query(TABLE_NAME,new String[]{ID,KM,MARCA,MODELO,MATRICULA,CATEGORIA},null,null,null, null, null);
        if(cursor.moveToFirst()){
            do{
                //a foto ainda nao vem da API, fica o logo do carro
                Viatura auxViatura=new Viatura(cursor.getInt(0), R.drawable.logo_carro, cursor.getInt(1),
                        cursor.getString(2), cursor.getString(3), cursor.getString(4), cursor.getString(5));
                viaturas.add(auxViatura);
            }while(cursor.moveToNext());
            cursor.close();
        }
        return viaturas;
    }

    //endregion
}
