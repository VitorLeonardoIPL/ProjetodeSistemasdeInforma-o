package com.example.frotagestandroid.modelo;

import android.content.Context;
import android.content.SharedPreferences;
import android.util.Base64;
import android.widget.Toast;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;
import com.example.frotagestandroid.MenuMainActivity;
import com.example.frotagestandroid.R;
import com.example.frotagestandroid.listeners.ChecklistListener;
import com.example.frotagestandroid.listeners.DetalheListener;
import com.example.frotagestandroid.listeners.FavoritosListener;
import com.example.frotagestandroid.listeners.RequisicaoListener;
import com.example.frotagestandroid.listeners.RequisicoesListener;
import com.example.frotagestandroid.listeners.LoginListener;
import com.example.frotagestandroid.listeners.ViaturasListener;
import com.example.frotagestandroid.utils.RequisicaoJsonParser;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.HashMap;
import java.util.Map;

//Singleton: é o sítio único onde estão guardados os dados da app.
//Todos os ecrãs (lista, detalhe, novo pedido, receção/entrega) vêm aqui buscar os dados,
//assim vêem todos o mesmo e não há listas diferentes em cada ecrã.
//ATENÇÃO: no projeto só pode haver UM Singleton, é este. As viaturas e as checklists ficam guardadas aqui dentro,
//não se cria um Singleton para cada coisa. O RequisicaoBDHelper não é Singleton, é uma classe normal que este cria.
//Depende de: Requisicao, Viatura, Checklist (modelos) e RequisicaoBDHelper (base de dados).
//Onde se usa: em todos os ecrãs, sempre com SingletonGestorRequisicoes.getInstance(context)
//Para reciclar: para guardar outra coisa (ex: Multas) copio a classe, troco o modelo e o BDHelper,
//e o resto (getInstance, lista, adicionar/editar/remover) fica igual.
public class SingletonGestorRequisicoes {

    //lista das requisições (vem da base de dados quando a app abre)
    private ArrayList<Requisicao> requisicoes;
    //lista das viaturas (vêm da API e ficam guardadas na BD local)
    private ArrayList<Viatura> viaturas;
    //lista das checklists (vêm da API, ficam em memoria)
    private ArrayList<Checklist> checklists;
    //o unico objeto desta classe que vai existir
    private static SingletonGestorRequisicoes instance;

    //classe que mexe na base de dados SQLite das requisições
    private RequisicaoBDHelper requisicoesBD;
    //classe que mexe na base de dados SQLite das viaturas
    private ViaturaBDHelper viaturasBD;
    //classe que mexe na base de dados SQLite dos favoritos
    private FavoritoBDHelper favoritosBD;
    //true enquanto estou a falar com a API sobre favoritos, para não enviar duas vezes
    private boolean aSincronizar = false;

    //fila do Volley, é aqui que se metem os pedidos à API (como no Books_Login)
    private static RequestQueue volleyQueue = null;

    //Garante uma unica instancia
    //synchronized: para ser thread safe (conceito de prg assincrona)
    //O context é preciso para abrir a base de dados, mas so e usado na 1ª vez que se chama.
    //Nas Activities uso getApplicationContext() e nos Fragmentos requireContext()
    public static synchronized SingletonGestorRequisicoes getInstance(Context context) {
        //só faço o new da primeira vez, depois devolvo sempre o mesmo objeto
        if (instance == null) {
            instance = new SingletonGestorRequisicoes(context);
            //a fila do Volley também só se cria uma vez
            volleyQueue = Volley.newRequestQueue(context);
        }
        return instance;
    }

    //endereço guardado no ecrã Configuração do servidor (no Books era fixo no código)
    public String getEnderecoAPI(Context context) {
        SharedPreferences shared = context.getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE);
        return shared.getString("SERVIDOR", context.getString(R.string.servidor_defeito));
    }

    //Como o construtor é private, não posso fazer o new fora desta classe
    private SingletonGestorRequisicoes(Context context) {
        //1º abro (ou crio, se for a 1ª vez) a base de dados
        requisicoesBD = new RequisicaoBDHelper(context);
        //2º as requisições vêm da base de dados, assim não se perdem quando a app fecha
        requisicoes = requisicoesBD.getAllRequisicoesBD();
        //3º as viaturas que ficaram guardadas e as checklists vazias
        viaturasBD = new ViaturaBDHelper(context);
        favoritosBD = new FavoritoBDHelper(context);
        //e os nomes das categorias guardados no último login
        RequisicaoJsonParser.carregarCategorias(context.getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE)
                .getString("CATEGORIAS", "[]"));
        viaturas = viaturasBD.getAllViaturasBD();
        checklists = new ArrayList<>();
    }

    //procura a checklist de um pedido pelo tipo ("Receção" ou "Entrega")
    //devolve null se ainda nao foi feita. Percorro a lista porque o id nao é a posição
    public Checklist getChecklist(int idRequisicao, String tipo) {
        for (Checklist c : checklists) {
            if (c.getIdRequisicao() == idRequisicao && c.getTipo().equals(tipo))
                return c;
        }
        return null;
    }

    //mete a checklist na lista (tiro primeiro a antiga, para não ficar repetida)
    private void guardarChecklist(Checklist c) {
        Checklist antiga = getChecklist(c.getIdRequisicao(), c.getTipo());
        if (antiga != null)
            checklists.remove(antiga);
        checklists.add(c);
    }

    // Vai buscar as requisições à base de dados (getAllRequisicoesBD) de cada vez que é chamado
    // Depois, em vez de devolver a lista, envio uma copia
    // Assim não posso eliminar nem alterar a lista fora desta classe
    // (usado pela lista para mostrar e filtrar)
    // É este método que alimenta a RecyclerView. Para outra lista (ex: Viaturas) faço um igual: return new ArrayList<>(viaturas);
    // (ver os ficheiros ligados e os passos no comentário do ListaRecyclerAdaptador.java)
    public ArrayList<Requisicao> getRequisicoesBD() {
        requisicoes = requisicoesBD.getAllRequisicoesBD();
        return new ArrayList<>(requisicoes);
    }

    //Devolve a requisição com o id recebido (null se não existir)
    //atenção: o id não é a posição na lista, por isso tenho de percorrer a lista
    //(usado pelo detalhe e pela receção/entrega, que recebem o id pelo Intent)
    public Requisicao getRequisicao(int id) {
        for (Requisicao r : requisicoes) {
            if (r.getId() == id)
                return r;
        }
        return null;
    }

    //Devolve uma copia das viaturas guardadas na BD local, assim nao se mexe na original fora desta classe
    //(é este metodo que alimenta a grelha do GrelhaViaturasFragment)
    public ArrayList<Viatura> getViaturasBD() {
        viaturas = viaturasBD.getAllViaturasBD();
        return new ArrayList<>(viaturas);
    }

    //troca as viaturas guardadas pelas que vieram da API
    public void adicionarAllViaturasBD(ArrayList<Viatura> viaturas) {
        viaturasBD.removerTodasViaturasBD();
        for (Viatura v : viaturas)
            viaturasBD.adicionarViaturaBD(v);
    }

    //Devolve a viatura com o id recebido (null se não existir)
    //(usado na lista e no detalhe, a requisição só guarda o id da viatura)
    public Viatura getViatura(int id) {
        for (Viatura v : viaturas) {
            if (v.getId() == id)
                return v;
        }
        return null;
    }

    //grava o pedido na base de dados e so depois o junta à lista
    //o id novo é a base de dados que dá (autoincrement), por isso o pedido volta já com ele
    public void adicionarRequisicaoBD(Requisicao r) {
        requisicoesBD.adicionarRequisicaoBD(r);
        requisicoes = requisicoesBD.getAllRequisicoesBD();
    }

    //atualiza o pedido na base de dados
    //(usado quando o estado muda na receção e na entrega)
    public void editarRequisicaoBD(Requisicao r) {
        requisicoesBD.editarRequisicaoBD(r);
        requisicoes = requisicoesBD.getAllRequisicoesBD();
    }

    //troca os pedidos guardados pelos que vieram da API
    public void adicionarAllRequisicoesBD(ArrayList<Requisicao> lista) {
        //a lista da API não traz a viatura, guardo a que já sabia pelo detalhe
        for (Requisicao r : lista) {
            Requisicao antiga = getRequisicao(r.getId());
            if (antiga != null)
                r.setIdViatura(antiga.getIdViatura());
        }
        requisicoesBD.removerTodasRequisicoesBD();
        for (Requisicao r : lista)
            requisicoesBD.adicionarRequisicaoBD(r);
        requisicoes = requisicoesBD.getAllRequisicoesBD();
    }

    //username que o MenuMainActivity guardou no login
    private String getUsername(Context context) {
        return context.getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE).getString("USERNAME", "");
    }

    public boolean isFavorito(Context context, int idViatura) {
        return favoritosBD.isFavorito(getUsername(context), idViatura);
    }

    //carregaram na estrela: grava logo no telemóvel como "por enviar"
    public void alterarFavoritoBD(Context context, int idViatura) {
        String username = getUsername(context);
        favoritosBD.guardarFavoritoBD(username, idViatura, !favoritosBD.isFavorito(username, idViatura), true);
    }

    //region acesso api

    //token que o MenuMainActivity guardou no login, a nossa API pede-o também para ler
    private String getToken(Context context) {
        return context.getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE).getString("TOKEN", "");
    }

    public void getAllViaturasAPI(final Context context, final ViaturasListener viaturasListener) {
        //sem internet mostro o que está guardado na BD local
        if (!RequisicaoJsonParser.isConnectionInternet(context)) {
            Toast.makeText(context, "Não tem ligação", Toast.LENGTH_SHORT).show();
            if (viaturasListener != null)
                viaturasListener.onRefreshListaViaturas(getViaturasBD());
            return;
        }
        //o token vai no endereço (no Books ia no cabeçalho)
        //per-page=50 porque senão a API só devolve 20 de cada vez
        String mUrlAPIViaturas = getEnderecoAPI(context) + "/viaturas?per-page=50&access-token=" + getToken(context);

        JsonArrayRequest req = new JsonArrayRequest(Request.Method.GET, mUrlAPIViaturas, null, new Response.Listener<JSONArray>() {
            @Override
            public void onResponse(JSONArray response) {
                //as viaturas da API substituem as da BD local
                adicionarAllViaturasBD(RequisicaoJsonParser.parserJsonViaturas(response));
                if (viaturasListener != null)
                    viaturasListener.onRefreshListaViaturas(getViaturasBD());
            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {
                Toast.makeText(context, "Erro ao obter as viaturas: " + error, Toast.LENGTH_SHORT).show();
            }
        });
        volleyQueue.add(req);
    }

    //o login não leva token, é o login que o devolve
    //a nossa API quer o username e a password no cabeçalho (Basic), no Books iam no JSON
    public void loginAPI(final String username, final String password, final Context context, final LoginListener loginListener) {
        if (!RequisicaoJsonParser.isConnectionInternet(context)) {
            Toast.makeText(context, "Não tem ligação", Toast.LENGTH_SHORT).show();
            return;
        }
        String mUrlAPILogin = getEnderecoAPI(context) + "/auth/login";

        JsonObjectRequest req = new JsonObjectRequest(Request.Method.POST, mUrlAPILogin, null, new Response.Listener<JSONObject>() {
            @Override
            public void onResponse(JSONObject response) {
                String token = RequisicaoJsonParser.parserJsonLogin(response.toString());
                //guardo o nome (do condutor) e a função para mostrar no Perfil
                String funcao = response.optString("role");
                if (!funcao.isEmpty())
                    funcao = funcao.substring(0, 1).toUpperCase() + funcao.substring(1);
                context.getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE).edit()
                        .putString("NOME", response.optString("nome"))
                        .putString("FUNCAO", funcao).apply();
                //antes de entrar vou buscar os nomes das categorias
                getAllCategoriasAPI(context, token, username, loginListener);
            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {
                Toast.makeText(context, "Erro no login: " + error, Toast.LENGTH_SHORT).show();
            }
        }) {
            @Override
            public Map<String, String> getHeaders() {
                //"username:password" em Base64, é assim que o Basic funciona
                String dados = username + ":" + password;
                Map<String, String> headers = new HashMap<>();
                headers.put("Authorization", "Basic " + Base64.encodeToString(dados.getBytes(), Base64.NO_WRAP));
                return headers;
            }
        };
        volleyQueue.add(req);
    }

    //GET /categorias: guardo a lista no SharedPreferences e só depois o login continua
    //recebe o token porque ainda não foi guardado (é o MenuMainActivity que o guarda)
    private void getAllCategoriasAPI(final Context context, final String token, final String username, final LoginListener loginListener) {
        String url = getEnderecoAPI(context) + "/categorias?per-page=50&access-token=" + token;

        JsonArrayRequest req = new JsonArrayRequest(Request.Method.GET, url, null, new Response.Listener<JSONArray>() {
            @Override
            public void onResponse(JSONArray response) {
                context.getSharedPreferences("PREFERENCIAS", Context.MODE_PRIVATE).edit()
                        .putString("CATEGORIAS", response.toString()).apply();
                RequisicaoJsonParser.carregarCategorias(response.toString());
                if (loginListener != null)
                    loginListener.onValidateLogin(token, username);
            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {
                //entro na mesma, ficam as categorias que já tinha
                Toast.makeText(context, "Erro ao obter as categorias: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_LONG).show();
                if (loginListener != null)
                    loginListener.onValidateLogin(token, username);
            }
        });
        volleyQueue.add(req);
    }

    //endereço dos pedidos: id 0 = todos, outro = só esse
    private String urlRequisicoes(Context context, int id) {
        String url = getEnderecoAPI(context) + "/requisicoes";
        if (id > 0)
            url += "/" + id;
        return url + "?per-page=50&access-token=" + getToken(context);
    }

    //JSON com os dados do pedido, igual para adicionar e editar
    private JSONObject requisicaoParaJson(Requisicao r) throws JSONException {
        JSONObject body = new JSONObject();
        body.put("categoria_id", RequisicaoJsonParser.idCategoria(r.getCategoria()));
        body.put("data_inicio", RequisicaoJsonParser.dataParaAPI(r.getDataInicio()));
        body.put("data_fim", RequisicaoJsonParser.dataParaAPI(r.getDataFim()));
        body.put("destino", r.getDestino());
        body.put("motivo", r.getMotivo());
        return body;
    }

    public void getAllRequisicoesAPI(final Context context, final RequisicoesListener requisicoesListener) {
        //sem internet mostro o que está guardado na BD local
        if (!RequisicaoJsonParser.isConnectionInternet(context)) {
            Toast.makeText(context, "Não tem ligação", Toast.LENGTH_SHORT).show();
            if (requisicoesListener != null)
                requisicoesListener.onRefreshListaRequisicoes(getRequisicoesBD());
            return;
        }
        JsonArrayRequest req = new JsonArrayRequest(Request.Method.GET, urlRequisicoes(context, 0), null, new Response.Listener<JSONArray>() {
            @Override
            public void onResponse(JSONArray response) {
                adicionarAllRequisicoesBD(RequisicaoJsonParser.parserJsonRequisicoes(response));
                if (requisicoesListener != null)
                    requisicoesListener.onRefreshListaRequisicoes(getRequisicoesBD());
            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {
                Toast.makeText(context, "Erro ao obter os pedidos: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_LONG).show();
            }
        });
        volleyQueue.add(req);
    }

    public void adicionarRequisicaoAPI(final Requisicao r, final Context context, final RequisicaoListener requisicaoListener) {
        if (!RequisicaoJsonParser.isConnectionInternet(context)) {
            Toast.makeText(context, "Não tem ligação", Toast.LENGTH_SHORT).show();
            return;
        }
        try {
            JsonObjectRequest req = new JsonObjectRequest(Request.Method.POST, urlRequisicoes(context, 0), requisicaoParaJson(r), new Response.Listener<JSONObject>() {
                @Override
                public void onResponse(JSONObject response) {
                    //o pedido devolvido pela API já traz o id
                    Requisicao nova = RequisicaoJsonParser.parserJsonRequisicao(response.toString());
                    if (nova != null)
                        adicionarRequisicaoBD(nova);
                    if (requisicaoListener != null)
                        requisicaoListener.onRefreshDetalhes(MenuMainActivity.CREATE);
                }
            }, new Response.ErrorListener() {
                @Override
                public void onErrorResponse(VolleyError error) {
                    Toast.makeText(context, "Erro ao adicionar pedido: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_LONG).show();
                }
            });
            volleyQueue.add(req);
        } catch (JSONException e) {
            Toast.makeText(context, "Erro ao criar JSON: " + e.getMessage(), Toast.LENGTH_SHORT).show();
        }
    }

    public void editarRequisicaoAPI(final Requisicao r, final Context context, final RequisicaoListener requisicaoListener) {
        if (!RequisicaoJsonParser.isConnectionInternet(context)) {
            Toast.makeText(context, "Não tem ligação", Toast.LENGTH_SHORT).show();
            return;
        }
        try {
            JsonObjectRequest req = new JsonObjectRequest(Request.Method.PUT, urlRequisicoes(context, r.getId()), requisicaoParaJson(r), new Response.Listener<JSONObject>() {
                @Override
                public void onResponse(JSONObject response) {
                    Requisicao editada = RequisicaoJsonParser.parserJsonRequisicao(response.toString());
                    if (editada != null)
                        editarRequisicaoBD(editada);
                    if (requisicaoListener != null)
                        requisicaoListener.onRefreshDetalhes(MenuMainActivity.EDIT);
                }
            }, new Response.ErrorListener() {
                @Override
                public void onErrorResponse(VolleyError error) {
                    Toast.makeText(context, "Erro ao editar pedido: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_LONG).show();
                }
            });
            volleyQueue.add(req);
        } catch (JSONException e) {
            Toast.makeText(context, "Erro ao criar JSON: " + e.getMessage(), Toast.LENGTH_SHORT).show();
        }
    }

    //DELETE: o servidor não apaga o pedido, muda o estado para cancelada
    public void removerRequisicaoAPI(final Requisicao r, final Context context, final RequisicaoListener requisicaoListener) {
        if (!RequisicaoJsonParser.isConnectionInternet(context)) {
            Toast.makeText(context, "Não tem ligação", Toast.LENGTH_SHORT).show();
            return;
        }
        //StringRequest porque o DELETE não devolve um objeto JSON
        StringRequest req = new StringRequest(Request.Method.DELETE, urlRequisicoes(context, r.getId()), new Response.Listener<String>() {
            @Override
            public void onResponse(String response) {
                r.setEstado("Cancelada");
                editarRequisicaoBD(r);
                if (requisicaoListener != null)
                    requisicaoListener.onRefreshDetalhes(MenuMainActivity.DELETE);
            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {
                Toast.makeText(context, "Erro ao cancelar pedido: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_LONG).show();
            }
        });
        volleyQueue.add(req);
    }

    //GET /requisicoes/{id}/detalhe: o pedido e a viatura que o coordenador atribuiu
    public void getDetalheRequisicaoAPI(final int idRequisicao, final Context context, final DetalheListener detalheListener) {
        //sem internet fica o que já está no ecrã (vem da BD local)
        if (!RequisicaoJsonParser.isConnectionInternet(context)) {
            Toast.makeText(context, "Não tem ligação", Toast.LENGTH_SHORT).show();
            return;
        }
        String mUrlAPIDetalhe = getEnderecoAPI(context) + "/requisicoes/" + idRequisicao + "/detalhe?access-token=" + getToken(context);

        JsonObjectRequest req = new JsonObjectRequest(Request.Method.GET, mUrlAPIDetalhe, null, new Response.Listener<JSONObject>() {
            @Override
            public void onResponse(JSONObject response) {
                try {
                    Requisicao r = RequisicaoJsonParser.parserJsonRequisicao(response.getJSONObject("requisicao").toString());
                    if (r == null)
                        return;
                    //a viatura vem a null enquanto o pedido não for aprovado
                    if (!response.isNull("viatura")) {
                        Viatura v = RequisicaoJsonParser.parserJsonViatura(response.getJSONObject("viatura").toString());
                        if (v != null) {
                            //guardo a viatura (tiro a antiga para não ficar repetida)
                            viaturasBD.removerViaturaBD(v.getId());
                            viaturasBD.adicionarViaturaBD(v);
                            viaturas = viaturasBD.getAllViaturasBD();
                            r.setIdViatura(v.getId());
                        }
                    }
                    editarRequisicaoBD(r);
                    if (detalheListener != null)
                        detalheListener.onRefreshDetalheRequisicao();
                } catch (JSONException e) {
                    e.printStackTrace();
                }
            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {
                Toast.makeText(context, "Erro ao obter o detalhe: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_LONG).show();
            }
        });
        volleyQueue.add(req);
    }

    //GET das checklists de um pedido (receção e entrega)
    public void getChecklistsAPI(final int idRequisicao, final Context context, final ChecklistListener checklistListener) {
        //sem internet ficam as que já estão em memória
        if (!RequisicaoJsonParser.isConnectionInternet(context))
            return;
        String url = getEnderecoAPI(context) + "/requisicoes/" + idRequisicao + "/checklists?access-token=" + getToken(context);

        JsonArrayRequest req = new JsonArrayRequest(Request.Method.GET, url, null, new Response.Listener<JSONArray>() {
            @Override
            public void onResponse(JSONArray response) {
                for (Checklist c : RequisicaoJsonParser.parserJsonChecklists(response, idRequisicao))
                    guardarChecklist(c);
                if (checklistListener != null)
                    checklistListener.onRefreshChecklists();
            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {
                Toast.makeText(context, "Erro ao obter as checklists: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_LONG).show();
            }
        });
        volleyQueue.add(req);
    }

    //POST da receção ou da entrega. O servidor muda o estado do pedido e a app faz o mesmo na BD local
    public void gravarChecklistAPI(final Checklist c, final Context context, final RequisicaoListener requisicaoListener) {
        if (!RequisicaoJsonParser.isConnectionInternet(context)) {
            Toast.makeText(context, "Não tem ligação", Toast.LENGTH_SHORT).show();
            return;
        }
        String url = getEnderecoAPI(context) + "/requisicoes/" + c.getIdRequisicao() + "/checklists?access-token=" + getToken(context);
        try {
            JSONObject json = new JSONObject();
            json.put("tipo", c.getTipo().equals("Receção") ? "rececao" : "entrega");
            json.put("km", c.getKm());
            json.put("estado_geral", c.getEstadoGeral());
            json.put("docs_a_bordo", c.getDocumentos().equalsIgnoreCase("Sim") ? 1 : 0);
            json.put("observacoes", c.getObservacoes());

            JsonObjectRequest req = new JsonObjectRequest(Request.Method.POST, url, json, new Response.Listener<JSONObject>() {
                @Override
                public void onResponse(JSONObject response) {
                    //se é nova (não uma correção), o estado do pedido avança
                    boolean nova = getChecklist(c.getIdRequisicao(), c.getTipo()) == null;
                    guardarChecklist(c);
                    Requisicao r = getRequisicao(c.getIdRequisicao());
                    if (nova && r != null) {
                        r.setEstado(c.getTipo().equals("Receção") ? "Em curso" : "Concluída");
                        editarRequisicaoBD(r);
                    }
                    if (requisicaoListener != null)
                        requisicaoListener.onRefreshDetalhes(MenuMainActivity.EDIT);
                }
            }, new Response.ErrorListener() {
                @Override
                public void onErrorResponse(VolleyError error) {
                    Toast.makeText(context, "Erro ao gravar: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_LONG).show();
                }
            });
            volleyQueue.add(req);
        } catch (JSONException e) {
            Toast.makeText(context, "Erro ao criar JSON: " + e.getMessage(), Toast.LENGTH_SHORT).show();
        }
    }

    //1º envia o que falta, um de cada vez   2º quando não faltar nada vai buscar os do servidor
    //sem internet não faz nada, fica para a próxima vez
    public void sincronizarFavoritosAPI(final Context context, final FavoritosListener favoritosListener) {
        if (aSincronizar || !RequisicaoJsonParser.isConnectionInternet(context))
            return;
        aSincronizar = true;
        enviarFavoritoAPI(context, favoritosListener);
    }

    private void enviarFavoritoAPI(final Context context, final FavoritosListener favoritosListener) {
        final String username = getUsername(context);
        ArrayList<Integer> porEnviar = favoritosBD.getPorEnviar(username);
        if (porEnviar.isEmpty()) {
            getAllFavoritosAPI(context, favoritosListener);
            return;
        }
        final int idViatura = porEnviar.get(0);
        final boolean favorito = favoritosBD.isFavorito(username, idViatura);

        //marcada -> POST /favoritos          desmarcada -> DELETE /favoritos/{idViatura}
        String url = getEnderecoAPI(context) + "/favoritos" + (favorito ? "" : "/" + idViatura) + "?access-token=" + getToken(context);
        int metodo = favorito ? Request.Method.POST : Request.Method.DELETE;

        StringRequest req = new StringRequest(metodo, url, new Response.Listener<String>() {
            @Override
            public void onResponse(String response) {
                favoritosBD.marcarEnviado(username, idViatura, favorito);
                //passo ao seguinte
                enviarFavoritoAPI(context, favoritosListener);
            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {
                //422 = a viatura já não existe, tiro e continuo
                if (error.networkResponse != null && error.networkResponse.statusCode == 422) {
                    favoritosBD.removerFavoritoBD(username, idViatura);
                    enviarFavoritoAPI(context, favoritosListener);
                    return;
                }
                //outro erro: fica por enviar
                aSincronizar = false;
                Toast.makeText(context, "Erro ao enviar favoritos: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_SHORT).show();
            }
        }) {
            //o POST leva o JSON no corpo, o DELETE não leva nada
            @Override
            public byte[] getBody() {
                return favorito ? ("{\"viatura_id\":" + idViatura + "}").getBytes() : null;
            }

            @Override
            public String getBodyContentType() {
                return "application/json";
            }
        };
        volleyQueue.add(req);
    }

    private void getAllFavoritosAPI(final Context context, final FavoritosListener favoritosListener) {
        final String username = getUsername(context);
        String url = getEnderecoAPI(context) + "/favoritos?per-page=50&access-token=" + getToken(context);

        JsonArrayRequest req = new JsonArrayRequest(Request.Method.GET, url, null, new Response.Listener<JSONArray>() {
            @Override
            public void onResponse(JSONArray response) {
                favoritosBD.substituirEnviadosBD(username, RequisicaoJsonParser.parserJsonFavoritos(response));
                aSincronizar = false;
                if (favoritosListener != null)
                    favoritosListener.onRefreshFavoritos();
                //carregaram numa estrela enquanto esperava pela resposta
                if (!favoritosBD.getPorEnviar(username).isEmpty())
                    sincronizarFavoritosAPI(context, favoritosListener);
            }
        }, new Response.ErrorListener() {
            @Override
            public void onErrorResponse(VolleyError error) {
                aSincronizar = false;
                Toast.makeText(context, "Erro ao obter os favoritos: " + RequisicaoJsonParser.mensagemErro(error), Toast.LENGTH_SHORT).show();
            }
        });
        volleyQueue.add(req);
    }

    //endregion
}
