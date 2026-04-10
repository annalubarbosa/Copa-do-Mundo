<?php
class Selecao {
    private $conn;
    private $table = "selecoes";

    public function __construct($db){
        $this ->conn = $db;
    }

    //Create
    public function criarSelecao(){ //create: adicionar e salvar novas seleções
        $query = "INSERT INTO " . $this->table. "(nome, grupo, titulos, criado_em) VALUES (:nome, :grupo, :titulos, :criado_em)";
        $stmt = $this->conn->prepare($query);

        //Blindar SQL
        $stmt -> bindParam(':nome', $dados['nome']);
        $stmt -> bindParam(':grupo', $dados['grupo']);
        $stmt -> bindParam(':titulos', $dados['titulos']);
        $stmt -> bindParam(':criado_em', $dados['criado_em']);

        return $stmt->execute();

    }

    //Read
    public function buscarSelecoes(){ //read: ler e buscar todas as seleções disponíveis
        $query = "SELECT * FROM " . $this->table. " ORDER BY nome ASC";
        $stmt = $this->conn->prepare($query); //prepara a consulta SQL
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    //Read
    public function buscarSelecoesPorId(){ //read: buscar uma única seleção pelo ID 
        $query = "SELECT * FROM " . $this->table. "WHERE id= ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query); 
        $stmt->bindParam(1, $id);
        $stmt-> execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }
    //Update
    public function atualizarDados(){
        $query = "UPDATE " . $this->table. "
            SET nome =:nome, grupo =:grupo, titulos =:titulos, criado_em =:criado_em
            WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        //Blindar SQL
        $stmt -> bindParam(':nome', $dados['nome']);
        $stmt -> bindParam(':grupo', $dados['grupo']);
        $stmt -> bindParam(':titulos', $dados['titulos']);
        $stmt -> bindParam(':criado_em', $dados['criado_em']);
        $stmt -> bindParam(':id', $dados['id']);
        return $stmt->execute();
    }

    public function deletar($id){
        $query = "DELETE FROM " . $this->table . " WHERE id= ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();

    }
}
?>