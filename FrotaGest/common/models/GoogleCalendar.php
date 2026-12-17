<?php

namespace common\models;

use DateTimeImmutable;
use DomainException;
use RuntimeException;
use yii\base\Model;

class GoogleCalendar extends Model
{
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const EVENTS_URL = 'https://www.googleapis.com/calendar/v3/calendars/';

    /**
     * Recebe o ID do calendário associado à matrícula e devolve o ID do evento.
     * GOOGLE_APPLICATION_CREDENTIALS indica o caminho local do JSON da conta de serviço.
     */
    public function criarEventoReserva($atribuicao, $calendarId)
    {
        $pedido = $atribuicao->requisicao;
        //a viatura pode nao ter calendario preenchido
        if (!$calendarId || $calendarId === 'primary') {
            throw new DomainException('Indica o ID do calendário da viatura.');
        }
        //tirar espacos que venham ao colar o ID
        $calendarId = trim($calendarId);
        if (!$pedido || !$pedido->id || $pedido->estado !== requisicao::ESTADO_APROVADA || !$atribuicao->viatura) {
            throw new DomainException('A requisição deve estar aprovada e ter viatura atribuída.');
        }

        $inicio = $this->dataReserva($pedido->data_inicio);
        $fim = $this->dataReserva($pedido->data_fim);
        if ($fim < $inicio) {
            throw new DomainException('A data final é anterior à data inicial.');
        }
        $eventoId = hash('sha256', 'frotagest:requisicao:' . $pedido->id);
        $evento = [
            'id' => $eventoId,
            'summary' => 'Reserva #' . $pedido->id . ' · ' . $atribuicao->viatura->matricula,
            'start' => ['date' => $inicio->format('Y-m-d')],
            'end' => ['date' => $fim->modify('+1 day')->format('Y-m-d')],
        ];

        $url = self::EVENTS_URL . rawurlencode($calendarId) . '/events';
        $headers = ['Authorization: Bearer ' . $this->obterToken(), 'Content-Type: application/json'];
        [$status, $dados] = $this->pedidoHttp('POST', $url, $headers, json_encode($evento, JSON_THROW_ON_ERROR));
        if ($status === 409) {
            // Uma tentativa anterior pode ter criado o evento antes de perder a ligação.
            [$status, $dados] = $this->pedidoHttp('GET', $url . '/' . $eventoId, $headers);
        }
        if ($status < 200 || $status >= 300) {
            throw new RuntimeException("Falha no calendário da viatura (HTTP $status).");
        }
        if (($dados['id'] ?? null) !== $eventoId || ($dados['status'] ?? null) === 'cancelled') {
            throw new RuntimeException('O Google Calendar não confirmou o evento da reserva.');
        }

        return $eventoId;
    }

    //testar a ligacao: pede o token ao Google, se falhar da erro (usa-se no ecra Servicos externos)
    public function testarLigacao()
    {
        $this->obterToken();

        return true;
    }

    //caminho do ficheiro com a chave da conta de servico
    //primeiro o que o administrador guardou no ecra Servicos externos
    private function ficheiroCredenciais()
    {
        $servico = servico_externo::findOne(['nome' => servico_externo::NOME_CALENDAR]);
        if ($servico && $servico->credenciais) {
            return \Yii::getAlias('@backend/runtime/') . $servico->credenciais;
        }

        return getenv('GOOGLE_APPLICATION_CREDENTIALS')
            ?: dirname(__DIR__, 2) . '/backend/frotagest-e8eb45f37deb.json';
    }

    private function dataReserva($valor)
    {
        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
        if (!$data || $data->format('Y-m-d') !== $valor) {
            throw new DomainException('Data de reserva inválida.');
        }
        return $data;
    }

    // Codigo exemplo do google
    private function obterToken()
    {
        $ficheiro = $this->ficheiroCredenciais();
        $conteudo = is_file($ficheiro) ? @file_get_contents($ficheiro) : false;
        if ($conteudo === false) {
            throw new RuntimeException('Não há credenciais do Google. Carrega o ficheiro no ecrã Serviços externos.');
        }
        $conta = json_decode($conteudo, true);
        if (($conta['type'] ?? null) !== 'service_account' || empty($conta['client_email']) || empty($conta['private_key'])) {
            throw new RuntimeException('A credencial deve pertencer a uma conta de serviço Google.');
        }

        $umaHoraSegundos = 3600;
        $agora = time();
        $claims = [
            'iss' => $conta['client_email'],
            'scope' => 'https://www.googleapis.com/auth/calendar.events',
            'aud' => self::TOKEN_URL,
            'iat' => $agora,
            'exp' => $agora + $umaHoraSegundos,
        ];
        $jwt = self::base64Url('{"alg":"RS256","typ":"JWT"}') . '.'
            . self::base64Url(json_encode($claims, JSON_THROW_ON_ERROR));
        if (!openssl_sign($jwt, $assinatura, $conta['private_key'], OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Falha ao assinar o pedido de autenticação.');
        }
        $formulario = http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt . '.' . self::base64Url($assinatura),
        ]);
        [$status, $dados] = $this->pedidoHttp('POST', self::TOKEN_URL, ['Content-Type: application/x-www-form-urlencoded'], $formulario);
        if ($status !== 200 || empty($dados['access_token'])) {
            throw new RuntimeException("Falha na autenticação Google (HTTP $status).");
        }
        return $dados['access_token'];
    }

    /** @return array{int, array} Código HTTP e resposta JSON. */
    protected function pedidoHttp($metodo, $url, $cabecalhos, $corpo = null)
    {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $metodo,
            CURLOPT_HTTPHEADER => $cabecalhos,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA,
        ]);
        if ($corpo !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $corpo);
        }
        $resposta = curl_exec($curl);
        if ($resposta === false) {
            throw new RuntimeException('Falha de ligação ao Google Calendar (cURL ' . curl_errno($curl) . ').');
        }
        return [curl_getinfo($curl, CURLINFO_RESPONSE_CODE), json_decode($resposta, true) ?? []];
    }

    private static function base64Url(string $valor): string
    {
        return rtrim(strtr(base64_encode($valor), '+/', '-_'), '=');
    }
}
