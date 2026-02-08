<?php
namespace Model;

use mysqli;
use exception;

class ConexaoMysql {
	
	protected $mysqli;
    protected $server = '127.0.0.1'; //Endereço do servidor
    protected $user = 'root'; //Usuario que acessa o banco
    protected $pass = ''; //Senha do usuário
    protected $dataBase = 'lavanne'; //Nome da base de dados

    //Informa o TOTAL de qualquer registro afetado (SELECT, INSERT, UPDATE, DELETE) na base. */
    public $total = 0;

    public function __construct() {
    
    }

    //Informa o ultimo id do registro inserido  na base de dados 
    public $lastInsertId = 0; //Retorna a chave primária do registro

    public function getConnection(){
        return $this->mysqli;
    }

    //Converte datas para o banco
    public function ConvertToDate($data){
        $data = explode('-', $data);
        return ' ' . $data[2] . '-' . $data[1] . '-' . $data[0];
    }

    /** Conectar com banco de dados */
    public function Conectar(){
        $this->mysqli = new mysqli($this->server, $this->user, $this->pass, $this->dataBase);
       //Verifica se Não(!) conseguiu conectar
       if ($this->mysqli->connect_error) {
            //echo("Problema na conexao com banco de dados. Erro:" . $this->mysqli->connect_errno);
            //exit();
            throw new \Exception("Erro de conexão: " . $this->mysqli->connect_error);
       }
       
       $this->mysqli->set_charset('utf8');
   }


    /** Realiza as consultas (SELECT) */
    public function Consultar($sql){
        try {
            //Receber o parametro $sql e realizar a consulta            
            if ($result = $this->mysqli->query($sql)){
                //Atualizar o contador informando o número de registros retornados na consulta
                $this->total = $result->num_rows;
                return $result;
            } else {
                $this->total = 0;
               // echo "Erro na consulta: " . $this->mysqli->error;
                throw new \Exception("Erro na consulta: " . $this->mysqli->error);
            }
        } catch (Exception $exc) {
            //Desconectar....
            $this->Desconectar();
        }
    }
   /** Realiza INSERT, UPDATE e DELETE */
    public function Executar($sql){
        try {
            //Realiza a query(INSERT, UPDATE e DELETE)
            if ($resultado = $this->mysqli->query($sql)){
                //Guarda o último ID inserido na tabela
                $lastId = $this->mysqli->insert_id;
                //Atualiza o contador com os registos afetados
                $this->total = $this->mysqli->affected_rows;
                //Comita a transação
                $this->mysqli->commit();

                return $lastId;
            }
            else {
                //Nenhum registro foi afetado a partir da consulta enviada.
                $this->total = 0;
                //echo "Erro na execução: " . $this->mysqli->error;
                throw new \Exception("Erro na execução: " . $this->mysqli->error);
            }
        } catch (Exception $exc) {
            //Em caso de erro volta ao estado anterior.
            $this->mysqli->rollback();
           // throw $exc; // Re-lança a exceção para tratamento posterior
        }
    }
    public function Desconectar(){
        //$this->mysqli->close();
    }


}