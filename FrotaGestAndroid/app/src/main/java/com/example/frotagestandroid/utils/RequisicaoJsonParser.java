package com.example.frotagestandroid.utils;

import android.content.Context;
import android.net.ConnectivityManager;
import android.net.NetworkInfo;

import com.android.volley.VolleyError;
import com.example.frotagestandroid.R;
import com.example.frotagestandroid.modelo.Checklist;
import com.example.frotagestandroid.modelo.Requisicao;
import com.example.frotagestandroid.modelo.Viatura;

import org.json.JSONArray;

import org.json.JSONException;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.LinkedHashMap;
import java.util.Map;

//transforma o JSON que vem da API em coisas que a app usa
//para outros dados (ex: a lista de requisições) acrescenta-se aqui outro método parser
public class RequisicaoJsonParser {

    //resposta do login: {"id":..,"username":..,"email":..,"nome":..,"role":..,"token":".."}
    public static String parserJsonLogin(String response){
        String token=null;
        try {
            JSONObject jsonLogin= new JSONObject (response);
            token=jsonLogin.getString("token");
        } catch (JSONException e) {
            e.printStackTrace();
        }
        return token;
    }

    //lista das viaturas: [{"id":1,"categoria_id":1,"matricula":"..","marca":"..","modelo":"..","km_atual":0,..},..]
    public static ArrayList<Viatura> parserJsonViaturas(JSONArray response){
        ArrayList<Viatura> viaturas=new ArrayList<>();
        for(int i=0; i<response.length();i++){
            try {
                //cada elemento do array é um JsonObject
                JSONObject jsonViatura= (JSONObject) response.get(i);
                Viatura auxViatura=parserJsonViatura(jsonViatura.toString());
                if(auxViatura!=null)
                    viaturas.add(auxViatura);
            } catch (JSONException e) {
                e.printStackTrace();
            }
        }
        return viaturas;
    }

    //uma viatura só, também usado no detalhe do pedido
    public static Viatura parserJsonViatura(String response){
        Viatura auxViatura=null;
        try {
            JSONObject jsonViatura= new JSONObject (response);
            int id=jsonViatura.getInt("id");
            int km=jsonViatura.getInt("km_atual");
            String marca=jsonViatura.getString("marca");
            String modelo=jsonViatura.getString("modelo");
            String matricula=jsonViatura.getString("matricula");
            String categoria=nomeCategoria(jsonViatura.getInt("categoria_id"));
            auxViatura=new Viatura(id, R.drawable.logo_carro, km, marca, modelo, matricula, categoria);
        } catch (JSONException e) {
            e.printStackTrace();
        }
        return auxViatura;
    }

    //favoritos: [{"id":1,"utilizador_id":4,"viatura_id":9},..], só interessa a viatura
    public static ArrayList<Integer> parserJsonFavoritos(JSONArray response){
        ArrayList<Integer> ids=new ArrayList<>();
        for(int i=0; i<response.length();i++){
            try {
                ids.add(response.getJSONObject(i).getInt("viatura_id"));
            } catch (JSONException e) {
                e.printStackTrace();
            }
        }
        return ids;
    }

    //lista dos pedidos, um JsonObject por pedido
    public static ArrayList<Requisicao> parserJsonRequisicoes(JSONArray response){
        ArrayList<Requisicao> requisicoes=new ArrayList<>();
        for(int i=0; i<response.length();i++){
            try {
                JSONObject jsonRequisicao= (JSONObject) response.get(i);
                Requisicao auxRequisicao=parserJsonRequisicao(jsonRequisicao.toString());
                if(auxRequisicao!=null)
                    requisicoes.add(auxRequisicao);
            } catch (JSONException e) {
                e.printStackTrace();
            }
        }
        return requisicoes;
    }

    public static Requisicao parserJsonRequisicao(String response){
        Requisicao auxRequisicao=null;
        try {
            JSONObject json= new JSONObject (response);
            int id=json.getInt("id");
            //o destino pode vir vazio (null) da API
            String destino=json.isNull("destino") ? "" : json.getString("destino");
            String dataInicio=dataParaApp(json.getString("data_inicio"));
            String dataFim=dataParaApp(json.getString("data_fim"));
            String categoria=nomeCategoria(json.getInt("categoria_id"));
            String motivo=json.getString("motivo");
            String estado=estadoParaApp(json.getString("estado"));
            //a viatura só vem no /detalhe, por isso fica 0
            auxRequisicao=new Requisicao(id, 0, destino, dataInicio, dataFim, categoria, motivo, estado);
        } catch (JSONException e) {
            e.printStackTrace();
        }
        return auxRequisicao;
    }

    //a lista de checklists de um pedido. A API escreve "rececao"/"entrega", a app "Receção"/"Entrega"
    public static ArrayList<Checklist> parserJsonChecklists(JSONArray response, int idRequisicao){
        ArrayList<Checklist> checklists=new ArrayList<>();
        for(int i=0; i<response.length();i++){
            try {
                JSONObject json=response.getJSONObject(i);
                String tipo=json.getString("tipo").equals("rececao") ? "Receção" : "Entrega";
                //docs_a_bordo vem 1 ou 0
                String documentos=json.getInt("docs_a_bordo")==1 ? "Sim" : "Não";
                String observacoes=json.isNull("observacoes") ? "" : json.getString("observacoes");
                checklists.add(new Checklist(idRequisicao, tipo, json.getInt("km"), json.getString("estado_geral"), documentos, observacoes));
            } catch (JSONException e) {
                e.printStackTrace();
            }
        }
        return checklists;
    }

    //a API usa 2027-01-10 e a app mostra 10/01/2027
    private static String dataParaApp(String data){
        String[] partes=data.split("-");
        if(partes.length!=3)
            return data;
        return partes[2]+"/"+partes[1]+"/"+partes[0];
    }

    //o contrario: 10/01/2027 -> 2027-01-10
    public static String dataParaAPI(String data){
        String[] partes=data.split("/");
        if(partes.length!=3)
            return data;
        return partes[2]+"-"+partes[1]+"-"+partes[0];
    }

    //a API escreve os estados em minusculas e sem acentos
    private static String estadoParaApp(String estado){
        if(estado.equals("concluida"))
            return "Concluída";
        if(estado.isEmpty())
            return estado;
        //primeira letra maiuscula: "em curso" -> "Em curso"
        return estado.substring(0,1).toUpperCase()+estado.substring(1);
    }

    //texto do erro que o servidor devolve (ex: "pouca antecedência")
    public static String mensagemErro(VolleyError error){
        if(error.networkResponse!=null && error.networkResponse.data!=null){
            String resposta=new String(error.networkResponse.data, java.nio.charset.StandardCharsets.UTF_8);
            try {
                //422 = dados recusados, vem [{"field":"..","message":".."}]
                if(error.networkResponse.statusCode==422)
                    return new JSONArray(resposta).getJSONObject(0).getString("message");
                return new JSONObject(resposta).getString("message");
            } catch (JSONException e) {
                e.printStackTrace();
            }
        }
        return error.toString();
    }

    //categorias que vieram da API: número -> nome
    private static final Map<Integer,String> categorias=new LinkedHashMap<>();

    //lê a lista [{"id":6,"nome":"Ligeiro"},..], chamado pelo Singleton
    public static void carregarCategorias(String response){
        try {
            JSONArray lista=new JSONArray(response);
            categorias.clear();
            for(int i=0; i<lista.length();i++){
                JSONObject jsonCategoria=lista.getJSONObject(i);
                categorias.put(jsonCategoria.getInt("id"), jsonCategoria.getString("nome"));
            }
        } catch (JSONException e) {
            e.printStackTrace();
        }
    }

    //a API só manda o número da categoria nas viaturas e nos pedidos
    private static String nomeCategoria(int categoriaId){
        if(categorias.containsKey(categoriaId))
            return categorias.get(categoriaId);
        return "Categoria "+categoriaId;
    }

    //o contrario, para enviar o pedido (0 = não existe)
    public static int idCategoria(String nome){
        for(Map.Entry<Integer,String> c : categorias.entrySet()){
            if(c.getValue().equalsIgnoreCase(nome))
                return c.getKey();
        }
        return 0;
    }

    //todos os nomes, para dizer ao utilizador o que pode escrever
    public static String nomesCategorias(){
        return String.join(", ", categorias.values());
    }

    //ver se há ligação antes de fazer o pedido
    public static boolean isConnectionInternet(Context context){
        ConnectivityManager cm= (ConnectivityManager) context.getSystemService(Context.CONNECTIVITY_SERVICE);
        NetworkInfo ni=cm.getActiveNetworkInfo();
        return ni!=null && ni.isConnected();
    }
}
