<?php

namespace Model;

use Model\ConexaoMysql;

class UsuariosModel
{
    protected $id;
    protected $nome;
    protected $email;
    protected $senha;
    protected $cpf;
    protected $telefone;

    public function __construct() {}

    public function getId()
    {
        return $this->id;
    }
    public function setId($id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNome()
    {
        return $this->nome;
    }
    public function setNome($nome): self
    {
        $this->nome = $nome;
        return $this;
    }

    public function getEmail()
    {
        return $this->email;
    }
    public function setEmail($email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getSenha()
    {
        return $this->senha;
    }
    public function setSenha($senha): self
    {
        $this->senha = $senha;
        return $this;
    }

    public function getCpf()
    {
        return $this->cpf;
    }
    public function setCpf($cpf): self
    {
        $this->cpf = $cpf;
        return $this;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }
    public function setTelefone($telefone): self
    {
        $this->telefone = $telefone;
        return $this;
    }

    public function loadById($id)
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "SELECT * FROM clientes WHERE id = " . $id;
        $result = $db->Consultar($sql);

        if ($db->total > 0) {
            $value = $result->fetch_assoc();
            $this->id = $value['id'];
            $this->nome = $value['nome'];
            $this->email = $value['email'];
            $this->senha = $value['senha'];
            $this->cpf = $value['cpf'];
            $this->telefone = $value['telefone'];
        }
        $db->Desconectar();

        return $this;
    }

    public function loadAll()
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "SELECT * FROM clientes";
        $result = $db->Consultar($sql);
        $db->Desconectar();

        $resultListObject = [];
        while ($value = $result->fetch_assoc()) {
            $obj = new UsuariosModel();
            $obj->id = $value['id'];
            $obj->nome = $value['nome'];
            $obj->email = $value['email'];
            $obj->senha = $value['senha'];
            $obj->cpf = $value['cpf'];
            $obj->telefone = $value['telefone'];
            $resultListObject[] = $obj;
        }
        return $resultListObject;
    }

    // SALVAR OU ATUALIZAR
    public function save()
    {
        $db = new ConexaoMysql();
        $db->Conectar();

        if (empty($this->getId())) {
            $sql = "INSERT INTO clientes (nome, email, senha, cpf, telefone) 
                    VALUES ('" . $this->nome . "', '" . $this->email . "', '" . $this->senha . "', '" . $this->cpf . "', '" . $this->telefone . "')";
        } else {
            $sql = "UPDATE clientes
                    SET nome='" . $this->nome . "', 
                        email='" . $this->email . "', 
                        senha='" . $this->senha . "', 
                        cpf='" . $this->cpf . "',
                        telefone='" . $this->telefone . "' 
                    WHERE id=" . $this->id;
        }

        $db->Executar($sql);
        $db->Desconectar();
    }

    public function delete($id)
    {
        $db = new ConexaoMysql();
        $db->Conectar();
        $sql = "DELETE FROM clientes WHERE id = " . $id;
        $db->Executar($sql);
        $db->Desconectar();
    }
}
