<?php

namespace Model;

use Model\ConexaoMysql;

class RoupasModel
{
    protected $id;
    protected $cor;
    protected $tecido;
    protected $pedidosId;

    public function __construct() {}

    // Getters e Setters
    public function getId() { return $this->id; }
    public function setId($id): self { $this->id = $id; return $this; }

    public function getCor() { return $this->cor; }
    public function setCor($cor): self { $this->cor = $cor; return $this; }

    public function getTecido() { return $this->tecido; }
    public function setTecido($tecido): self { $this->tecido = $tecido; return $this; }

    public function getPedidosId() { return $this->pedidosId; }
    public function setPedidosId($pedidosId): self { $this->pedidosId = $pedidosId; return $this; }

    // Carregar roupa pelo ID
    public function loadById($id)
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "SELECT * FROM roupas WHERE id = " . intval($id);
        $result = $db->Consultar($sql);

        if ($db->total > 0) {
            $row = $result->fetch_assoc();
            $this->id = $row['id'];
            $this->cor = $row['cor'];
            $this->tecido = $row['tecido'];
            $this->pedidosId = $row['pedidosId'];
        }

        $db->Desconectar();
        return $this;
    }

    // Carregar todas as roupas de um pedido
    public function loadByPedido($pedidosId)
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "SELECT * FROM roupas WHERE pedidosId = " . intval($pedidosId);
        $result = $db->Consultar($sql);

        $roupas = [];
        while ($row = $result->fetch_assoc()) {
            $obj = new RoupasModel();
            $obj->id = $row['id'];
            $obj->cor = $row['cor'];
            $obj->tecido = $row['tecido'];
            $obj->pedidosId = $row['pedidosId'];
            $roupas[] = $obj;
        }

        $db->Desconectar();
        return $roupas;
    }

    // Salvar ou atualizar roupa
    public function save()
    {
        $db = new ConexaoMysql();
        $db->Conectar();

        if (empty($this->id)) {
            $sql = "INSERT INTO roupas (cor, tecido, pedidosId) 
                    VALUES ('{$this->cor}', '{$this->tecido}', '{$this->pedidosId}')";
        } else {
            $sql = "UPDATE roupas SET 
                        cor='{$this->cor}', 
                        tecido='{$this->tecido}', 
                        pedidosId='{$this->pedidosId}'
                    WHERE id={$this->id}";
        }

        $db->Executar($sql);
        $db->Desconectar();
    }

    // Deletar roupa
    public function delete($id)
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "DELETE FROM roupas WHERE id = " . intval($id);
        $db->Executar($sql);
        $db->Desconectar();
    }
}
