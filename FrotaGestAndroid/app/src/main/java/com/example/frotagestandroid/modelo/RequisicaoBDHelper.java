package com.example.frotagestandroid.modelo;

import android.content.ContentValues;
import android.content.Context;
import android.database.Cursor;
import android.database.sqlite.SQLiteDatabase;
import android.database.sqlite.SQLiteOpenHelper;

import androidx.annotation.Nullable;

import java.util.ArrayList;

//classe que trata da base de dados local (SQLite) das requisições
//O SQLiteOpenHelper cria a base de dados no telemóvel na 1ª vez e depois só a abre.
//Quem usa esta classe é o SingletonGestorRequisicoes (ele cria um RequisicaoBDHelper no construtor),
//os ecrãs nunca falam diretamente com a base de dados, falam sempre com o Singleton.
//Para reciclar para outra tabela (ex: Multas): copio a classe, mudo o nome da tabela,
//as colunas, o CREATE TABLE e os métodos de inserir/ler (o resto fica igual).
public class RequisicaoBDHelper extends SQLiteOpenHelper {
    //nome da bd
    private static final String BD_NAME="dbfrota";

    //nome da tabela
    private static final String TABLE_NAME="requisicoes";

    //nome dos campos (colunas da tabela)
    private static final String ID="id", ID_VIATURA="idviatura", DESTINO="destino", DATA_INICIO="datainicio",
            HORA_INICIO="horainicio", DATA_FIM="datafim", HORA_FIM="horafim", CATEGORIA="categoria",
            MOTIVO="motivo", ESTADO="estado";

    //é por este objeto que se mexe na base de dados
    private final SQLiteDatabase db;


    public RequisicaoBDHelper(@Nullable Context context) {
        //o 1 é a versão da base de dados
        super(context, BD_NAME, null, 1);
        //abre a base de dados para ler e escrever
        db = getWritableDatabase();
    }

    //só é executado quando a base de dados ainda não existe
    @Override
    public void onCreate(SQLiteDatabase db) {
        //criaçao da tabela requisicoes
        String criacaoTabela ="CREATE TABLE " +TABLE_NAME + "("
                + ID +" Integer Primary key autoincrement, "
                + ID_VIATURA +" Integer, "
                + DESTINO +" Text Not Null, "
                + DATA_INICIO +" Text Not Null, "
                + HORA_INICIO +" Text Not Null, "
                + DATA_FIM +" Text Not Null, "
                + HORA_FIM +" Text Not Null, "
                + CATEGORIA +" Text Not Null, "
                + MOTIVO +" Text Not Null, "
                + ESTADO +" Text Not Null ); ";
        db.execSQL(criacaoTabela);
    }

    //é executado quando a versão muda
    @Override
    public void onUpgrade(SQLiteDatabase db, int oldVersion, int newVersion) {
        //atualizar bd: vou apagar e recriar de novo
        db.execSQL("DROP TABLE IF EXISTS " + TABLE_NAME);
        onCreate(db);
    }

    //region CRUD da BD local

    public Requisicao adicionarRequisicaoBD(Requisicao r){
        //o ContentValues junta os pares coluna/valor que vão ser gravados
        ContentValues content=new ContentValues();
        //nao coloco o ID pois é autoincrimental
        content.put(ID_VIATURA, r.getIdViatura());
        content.put(DESTINO, r.getDestino());
        content.put(DATA_INICIO, r.getDataInicio());
        content.put(HORA_INICIO, r.getHoraInicio());
        content.put(DATA_FIM, r.getDataFim());
        content.put(HORA_FIM, r.getHoraFim());
        content.put(CATEGORIA, r.getCategoria());
        content.put(MOTIVO, r.getMotivo());
        content.put(ESTADO, r.getEstado());
        //retorna -1 se nao inseriu e o id caso contrario
        long id=db.insert(TABLE_NAME, null, content);
        if(id>-1){
            r.setId((int)id);
            return r;
        }
        return null;
    }

    public boolean editarRequisicaoBD(Requisicao r){
        ContentValues content=new ContentValues();
        //nao coloco o ID pois é autoincrimental
        content.put(ID_VIATURA, r.getIdViatura());
        content.put(DESTINO, r.getDestino());
        content.put(DATA_INICIO, r.getDataInicio());
        content.put(HORA_INICIO, r.getHoraInicio());
        content.put(DATA_FIM, r.getDataFim());
        content.put(HORA_FIM, r.getHoraFim());
        content.put(CATEGORIA, r.getCategoria());
        content.put(MOTIVO, r.getMotivo());
        content.put(ESTADO, r.getEstado());
        //retorna o n de linhas atualziadas
        //o ? é substituido pelo id da requisição
        int numLinhas=db.update(TABLE_NAME,content,ID + "=?", new String[]{r.getId()+""});
        return numLinhas>0;
    }

    public boolean removerRequisicaoBD(Requisicao r){
        //retorna o n de linhas eliminadas
        int numLinhas=db.delete(TABLE_NAME,ID + "=?", new String[]{r.getId()+""});
        return numLinhas==1;
    }

    public ArrayList<Requisicao> getAllRequisicoesBD(){
        ArrayList<Requisicao> requisicoes = new ArrayList<>();
        //a ordem das colunas aqui é a mesma do construtor da Requisicao
        Cursor cursor=db.query(TABLE_NAME,new String[]{ID,ID_VIATURA,DESTINO,DATA_INICIO,HORA_INICIO,
                DATA_FIM,HORA_FIM,CATEGORIA,MOTIVO,ESTADO},null,null,null, null, null);

        //o cursor percorre o resultado linha a linha
        if(cursor.moveToFirst()){
            do{
                Requisicao auxRequisicao=new Requisicao(cursor.getInt(0),cursor.getInt(1),cursor.getString(2),
                        cursor.getString(3),cursor.getString(4),cursor.getString(5),cursor.getString(6),
                        cursor.getString(7),cursor.getString(8),cursor.getString(9));
                requisicoes.add(auxRequisicao);
            }while(cursor.moveToNext());
        }
        //fecho o cursor fora do if, para fechar mesmo quando a tabela está vazia
        cursor.close();
        return requisicoes;
    }
    //endregion
}
