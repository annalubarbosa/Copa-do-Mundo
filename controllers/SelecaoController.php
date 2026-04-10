<?php
require_once './models/Selecao.php';
require_once './config/Database.php';

class SelecaoController {
    private $db;
    private $selecao;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->selecao = new Selecao($this->db);  
    }

    public function index() {
        $dados = $this->selecao->buscarSelecoes();

        require_once './views/lista.php';  
    }

    public function salvar() {  
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados = [
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),  // ← Corrigido 'email' → 'grupo'
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
                'criado_em' => date('Y-m-d H:i:s')  // ← Auto-gerado, não de POST
            ];

            if (empty($dados['nome']) || empty($dados['grupo']) || empty($dados['titulos'])) {
                header("Location: index.php?status=erro&msg=Preencha todos os campos!");
                exit;
            }

            if ($this->selecao->salvar($dados)) {
                header("Location: index.php?status=sucesso");
            } else {
                header("Location: index.php?status=erro&msg=Erro ao salvar");
            }
            exit;
        }
    }

    public function criarFormulario() {
        require_once './views/create.php';
    }

    public function editar($id) {
        if ($id <= 0) {
            header("Location: index.php?status=erro&msg=ID inválido");
            exit;
        }
        $time = $this->selecao->buscarSelecoesPorId($id);
        if ($time) {
            require_once './views/editar.php';
        } else {
            header("Location: index.php?status=erro&msg=Seleção não encontrada");
            exit;
        }
    }

    public function atualizarDados() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'id' => (int)$_POST['id'],
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
                'criado_em' => htmlspecialchars(trim($_POST['criado_em']), ENT_QUOTES, 'UTF-8')
            ];

            if (empty($dados['nome']) || empty($dados['grupo'])) {  // ← Validação adicionada
                header("Location: index.php?status=erro&msg=Preencha os campos obrigatórios");
                exit;
            }

            if ($this->selecao->atualizarDados($dados)) {
                header("Location: index.php?status=sucesso&msg=Atualizado!");
            } else {
                header("Location: index.php?status=erro&msg=Erro ao atualizar");
            }
            exit;
        }
    }

    public function deletar($id) {
        if ($id <= 0) {
            header("Location: index.php?status=erro&msg=ID inválido");
            exit;
        }
        if ($this->selecao->deletar($id)) {  // ← Corrigido 'estudante' → 'selecao'
            header("Location: index.php?status=sucesso&msg=Excluído!");
        } else {
            header("Location: index.php?status=erro&msg=Erro ao excluir");
        }
        exit;
    }
}
?>