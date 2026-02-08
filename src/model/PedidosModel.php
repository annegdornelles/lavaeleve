<?php
namespace Model;

use Model\ConexaoMysql;

class PedidosModel
{
    protected $id;
    protected $admId;
    protected $clienteId;
    protected $separarCores;
    protected $passarRoupas;
    protected $dataPedido;
    protected $horaEntrega;
    protected $dataDevolucao;
    protected $horaRetirada;
    protected $status; // novo atributo

    public function __construct() {
        $this->status = "pendente"; // valor padrão
    }

    // GETTERS e SETTERS
    public function getId() { return $this->id; }
    public function setId($id): self { $this->id = $id; return $this; }

    public function getAdmId() { return $this->admId; }
    public function setAdmId($admId): self { $this->admId = $admId; return $this; }

    public function getClienteId() { return $this->clienteId; }
    public function setClienteId($clienteId): self { $this->clienteId = $clienteId; return $this; }

    public function getSepararCores() { return $this->separarCores; }
    public function setSepararCores($separarCores): self { $this->separarCores = $separarCores; return $this; }

    public function getPassarRoupas() { return $this->passarRoupas; }
    public function setPassarRoupas($passarRoupas): self { $this->passarRoupas = $passarRoupas; return $this; }

    public function getDataPedido() { return $this->dataPedido; }
    public function setDataPedido($dataPedido): self { $this->dataPedido = $dataPedido; return $this; }

    public function getHoraEntrega() { return $this->horaEntrega; }
    public function setHoraEntrega($horaEntrega): self { $this->horaEntrega = $horaEntrega; return $this; }

    public function getDataDevolucao() { return $this->dataDevolucao; }
    public function setDataDevolucao($dataDevolucao): self { $this->dataDevolucao = $dataDevolucao; return $this; }

    public function getHoraRetirada() { return $this->horaRetirada; }
    public function setHoraRetirada($horaRetirada): self { $this->horaRetirada = $horaRetirada; return $this; }

    public function getStatus() { return $this->status; }
    public function setStatus($status): self { $this->status = $status; return $this; }

    // SALVAR OU ATUALIZAR
    public function save()
    {
        $db = new ConexaoMysql();
        $db->Conectar();

        $admId = $this->admId ?? 1;
        $separar = $this->separarCores ? 1 : 0;
        $passar = $this->passarRoupas ? 1 : 0;
        $status = $this->status ?? "pendente";

        try {
            if (empty($this->id)) {
                $stmt = $db->getConnection()->prepare(
                    "INSERT INTO pedidos
                    (admId, clientesId, separarCores, passarRoupas, dataPedido, horaEntrega, dataDevolucao, horaRetirada, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param(
                    "iiiisssss",
                    $admId,
                    $this->clienteId,
                    $separar,
                    $passar,
                    $this->dataPedido,
                    $this->horaEntrega,
                    $this->dataDevolucao,
                    $this->horaRetirada,
                    $status
                );

                if (!$stmt->execute()) {
                    die("Erro ao salvar pedido: " . $stmt->error);
                }

                $this->id = $stmt->insert_id;
                $stmt->close();
            } else {
                
                $sql = "UPDATE pedidos SET
                            admId='$admId',
                            clientesId='{$this->clienteId}',
                            separarCores='$separar',
                            passarRoupas='$passar',
                            dataPedido='{$this->dataPedido}',
                            horaEntrega='{$this->horaEntrega}',
                            dataDevolucao='{$this->dataDevolucao}',
                            horaRetirada='{$this->horaRetirada}',
                            status='{$this->status}'
                        WHERE id={$this->id}";
                $db->Executar($sql);
            }
        } catch (\Exception $e) {
            $db->Desconectar();
            throw $e;
        }

        $db->Desconectar();
    }

    public function loadById($id)
{
    $db = new ConexaoMysql();
    $db->Conectar();
    $sql = "SELECT * FROM pedidos WHERE id = $id";
    $result = $db->Consultar($sql);

    if ($result && $result->num_rows > 0) {
        $value = $result->fetch_assoc();
        $this->id = $value['id'];
        $this->admId = $value['admId'];
        $this->clienteId = $value['clientesId'];
        $this->separarCores = $value['separarCores'];
        $this->passarRoupas = $value['passarRoupas'];
        $this->dataPedido = $value['dataPedido'];
        $this->horaEntrega = $value['horaEntrega'];
        $this->dataDevolucao = $value['dataDevolucao'];
        $this->horaRetirada = $value['horaRetirada'];
        $this->status = $value['status'] ?? 'pendente';
    }

    $db->Desconectar();
    return $this;
}


    public function loadAll()
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "SELECT * FROM pedidos";
        $result = $db->Consultar($sql);

        $pedidos = [];
        while ($row = $result->fetch_assoc()) {
            $obj = new PedidosModel();
            $obj->id = $row['id'];
            $obj->admId = $row['admId'];
            $obj->clienteId = $row['clientesId'];
            $obj->separarCores = $row['separarCores'];
            $obj->passarRoupas = $row['passarRoupas'];
            $obj->dataPedido = $row['dataPedido'];
            $obj->horaEntrega = $row['horaEntrega'];
            $obj->dataDevolucao = $row['dataDevolucao'];
            $obj->horaRetirada = $row['horaRetirada'];
            $obj->status = $row['status'] ?? "pendente";
            $pedidos[] = $obj;
        }

        $db->Desconectar();
        return $pedidos;
    }

    public function delete()
    {
        if (empty($this->id)) return;
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "DELETE FROM pedidos WHERE id={$this->id}";
        $db->Executar($sql);
        $db->Desconectar();
    }
}
