<?php
require_once './models/Selecao.php';
require_once './config/Database.php';

class SelecaoController {
    private $db;
    private $selecao;

    //Conexão com banco de dados
    public function __construct(){
        $database = new Database();
        $this->db = $database->getConnection();
    }
    public function index() {
        //pede lista de dados ao Model
        $alunos = $this->estudante->buscarTodos();

        require_once './View/lista.php';
    }
    
    public function buscarSelecoes($dados){
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados = [
                'nome'  => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo'  => htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8'),
                'titulos'  => htmlspecialchars(trim($_POST['matricula']), ENT_QUOTES, 'UTF-8'),
                'criado_em' => htmlspecialchars(trim($_POST['matricula']), ENT_QUOTES, 'UTF-8')
            ];
            //VALIDAR PARA NENHUM CAMPO VAZIO CHEGUE NO BANCO de DADOS
            if (empty($dados['nome']) || empty($dados['grupo']) || empty($dados['titulos']) || empty($dados['criado_em'])){
                header("Location: index.php?status=erro&msg=Preencha todos os campos!");
                exit;
         
            }

            //Chamar o Model para salvar dados limpos
            if ($this->selecao->salvar($dados)){
                //Redireciona o status de sucesso
                header("Location: index.php?status=sucesso");
                exit;

            } else {
                header("Location: index.php?status=erro&msg=Erro ao salvar");
                exit;
            }
        }
    }

    public function criarFormulario(){
        require_once './views/create.php';
    }

    public function editar($id){
        $time = $this->selecao->buscarSelecoesPorId($id);
        if ($time) {
            require_once './views/editar.php';
        } else {
            header("Location: index.php?status=erro&msg=Aluno não encontrado");
        }
    }

    public function atualizarDados() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'id'    => (int)$_POST['id'],
                'nome'  => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo'  => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos'  => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
                'criado_em' => htmlspecialchars(trim($_POST['criado_em']), ENT_QUOTES, 'UTF-8')
            ];

            if($this->selecao->atualizarDados($dados)){
                header("Location: index.php?status=sucesso&msg=Atualizado!");
            }
        }
    }

    public function deletar($id) {
        if ($this->estudante-> deletar($id)){
            header("Location: index.php?status=sucesso&msg=Excluído!");
        }
    }


}
?>