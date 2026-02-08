<?php

namespace Model;

use Model\ConexaoMysql;

class AdminModel
{
    protected $id;
    protected $nome;
    protected $email;
    protected $senha;

    public function __construct() {}

    // GETTERS E SETTERS
    public function getId() { return $this->id; }
    public function setId($id): self { $this->id = $id; return $this; }

    public function getNome() { return $this->nome; }
    public function setNome($nome): self { $this->nome = $nome; return $this; }

    public function getEmail() { return $this->email; }
    public function setEmail($email): self { $this->email = $email; return $this; }

    public function getSenha() { return $this->senha; }
    public function setSenha($senha): self { $this->senha = $senha; return $this; }

    public function loadById($id)
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "SELECT * FROM adm WHERE id = " . (int)$id;
        $result = $db->Consultar($sql);

        if ($result && $db->total > 0) {
            $value = $result->fetch_assoc();
            $this->id = $value['id'];
            $this->nome = $value['nome'];
            $this->email = $value['email'];
            $this->senha = $value['senha'];
        }

        $db->Desconectar();
        return $this;
    }

    public function loadAll()
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "SELECT * FROM adm";
        $result = $db->Consultar($sql);

        $resultListObject = [];
        if ($result) {
            while ($value = $result->fetch_assoc()) {
                $obj = new AdminModel();
                $obj->id = $value['id'];
                $obj->nome = $value['nome'];
                $obj->email = $value['email'];
                $obj->senha = $value['senha'];
                $resultListObject[] = $obj;
            }
        }
        $db->Desconectar();
        return $resultListObject;
    }

    public function save()
    {
        $db = new ConexaoMysql();
        $db->Conectar();

        if (empty($this->getId())) {
            $sql = "INSERT INTO adm (nome, email, senha) 
                    VALUES ('" . $db->getConnection()->real_escape_string($this->nome) . "',
                            '" . $db->getConnection()->real_escape_string($this->email) . "',
                            '" . $db->getConnection()->real_escape_string($this->senha) . "')";
        } else {
            $sql = "UPDATE adm
                    SET nome='" . $db->getConnection()->real_escape_string($this->nome) . "', 
                        email='" . $db->getConnection()->real_escape_string($this->email) . "', 
                        senha='" . $db->getConnection()->real_escape_string($this->senha) . "' 
                    WHERE id=" . (int)$this->id;
        }

        $db->Executar($sql);
        $db->Desconectar();
    }

    // DELETAR
    public function delete($id)
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "DELETE FROM adm WHERE id = " . (int)$id;
        $db->Executar($sql);
        $db->Desconectar();
    }
}
