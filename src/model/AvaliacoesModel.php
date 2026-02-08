<?php

namespace Model;

use Model\ConexaoMysql;

class AvaliacoesModel
{
    protected $id;
    protected $clientesId;
    protected $assunto;
    protected $nota;
    protected $comentario;

    public function __construct() {}

    // GETTERS E SETTERS
    public function getId()
    {
        return $this->id;
    }
    public function setId($id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getClientesId()
    {
        return $this->clientesId;
    }
    public function setClientesId($clientesId): self
    {
        $this->clientesId = $clientesId;
        return $this;
    }

    public function getAssunto()
    {
        return $this->assunto;
    }
    public function setAssunto($assunto): self
    {
        $this->assunto = $assunto;
        return $this;
    }

    public function getNota()
    {
        return $this->nota;
    }
    public function setNota($nota): self
    {
        $this->nota = $nota;
        return $this;
    }

    public function getComentario()
    {
        return $this->comentario;
    }
    public function setComentario($comentario): self
    {
        $this->comentario = $comentario;
        return $this;
    }

    // Carregar avaliação pelo ID
    public function loadById($id)
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "SELECT * FROM avaliacoes WHERE id = " . $id;
        $result = $db->Consultar($sql);

        if ($db->total > 0) {
            $value = $result->fetch_assoc();
            $this->id         = $value['id'];
            $this->clientesId = $value['clientesId'];
            $this->assunto    = $value['assunto'];
            $this->nota       = $value['nota'];
            $this->comentario = $value['comentario'];
        }
        $db->Desconectar();

        return $this;
    }

    // Carregar todas as avaliações
    public function loadAll()
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "SELECT * FROM avaliacoes";
        $result = $db->Consultar($sql);
        $db->Desconectar();

        $resultListObject = [];
        while ($value = $result->fetch_assoc()) {
            $obj = new AvaliacoesModel();
            $obj->id         = $value['id'];
            $obj->clientesId = $value['clientesId'];
            $obj->assunto    = $value['assunto'];
            $obj->nota       = $value['nota'];
            $obj->comentario = $value['comentario'];
            $resultListObject[] = $obj;
        }
        return $resultListObject;
    }

    // Salvar (inserir ou atualizar)
    public function save()
    {
        $db = new ConexaoMysql();
        $db->Conectar();

        if (empty($this->getId())) {
            $sql = "INSERT INTO avaliacoes (clientesId, assunto, nota, comentario)
                    VALUES ('" . $this->clientesId . "', 
                            '" . $this->assunto . "', 
                            '" . $this->nota . "', 
                            '" . $this->comentario . "')";
        } else {
            $sql = "UPDATE avaliacoes
                    SET clientesId='" . $this->clientesId . "', 
                        assunto='" . $this->assunto . "', 
                        nota='" . $this->nota . "', 
                        comentario='" . $this->comentario . "' 
                    WHERE id=" . $this->id;
        }

        $db->Executar($sql);
        $db->Desconectar();
    }

    // Excluir avaliação
    public function delete($id)
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "DELETE FROM avaliacoes WHERE id = " . $id;
        $db->Executar($sql);
        $db->Desconectar();
    }
}
