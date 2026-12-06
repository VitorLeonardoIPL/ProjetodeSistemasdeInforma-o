package com.example.frotagestandroid.modelo;

//classe modelo: guarda os dados de UMA requisição (um pedido de viatura)
//É só uma caixa com atributos, não faz mais nada. A lista (ArrayList<Requisicao>) é que junta várias.
//Onde se usa: na lista (ListaRecyclerAdaptador), no detalhe, no novo pedido e na base de dados (RequisicaoBDHelper).
//Cada objeto destes é uma linha da RecyclerView da lista (ver o comentário do ListaRecyclerAdaptador.java).
//Se quiser outro modelo (ex: Multa) copio esta classe e troco os atributos, o construtor e os get/set.
public class Requisicao {

    //id= número do pedido; idViatura= viatura atribuída (0 quer dizer que ainda não tem)
    private int id, idViatura;
    //as datas e horas ficam em texto, tal como vão aparecer no ecrã
    private String destino, dataInicio, horaInicio, dataFim, horaFim, categoria, motivo, estado;

    //construtor: é chamado quando faço new Requisicao(...) e preenche os atributos
    public Requisicao(int id, int idViatura, String destino, String dataInicio, String horaInicio,
                      String dataFim, String horaFim, String categoria, String motivo, String estado) {
        //o this.id é o atributo da classe, o id sozinho é o que veio por parâmetro
        this.id = id;
        this.idViatura = idViatura;
        this.destino = destino;
        this.dataInicio = dataInicio;
        this.horaInicio = horaInicio;
        this.dataFim = dataFim;
        this.horaFim = horaFim;
        this.categoria = categoria;
        this.motivo = motivo;
        this.estado = estado;
    }

    //os atributos são private, por isso fora da classe só se lê com os get e se altera com os set

    public int getId() {
        return id;
    }

    //serve para guardar o id que a base de dados devolver
    public void setId(int id) {
        this.id = id;
    }

    public int getIdViatura() {
        return idViatura;
    }

    public void setIdViatura(int idViatura) {
        this.idViatura = idViatura;
    }

    public String getDestino() {
        return destino;
    }

    public void setDestino(String destino) {
        this.destino = destino;
    }

    public String getDataInicio() {
        return dataInicio;
    }

    public void setDataInicio(String dataInicio) {
        this.dataInicio = dataInicio;
    }

    public String getHoraInicio() {
        return horaInicio;
    }

    public void setHoraInicio(String horaInicio) {
        this.horaInicio = horaInicio;
    }

    public String getDataFim() {
        return dataFim;
    }

    public void setDataFim(String dataFim) {
        this.dataFim = dataFim;
    }

    public String getHoraFim() {
        return horaFim;
    }

    public void setHoraFim(String horaFim) {
        this.horaFim = horaFim;
    }

    public String getCategoria() {
        return categoria;
    }

    public void setCategoria(String categoria) {
        this.categoria = categoria;
    }

    public String getMotivo() {
        return motivo;
    }

    public void setMotivo(String motivo) {
        this.motivo = motivo;
    }

    public String getEstado() {
        return estado;
    }

    public void setEstado(String estado) {
        this.estado = estado;
    }
}
