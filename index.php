<?php 
//roteamento para a web
 require_once './controllers/SelecaoController.php';
 require_once './config/Database.php';
 require_once './models/Selecao.php';


 $app = new SelecaoController();
//Aqu fez um requerimento de todos os dados do arquivo SelecaoController, 
//que serão representados pela variável $app

 $action = $_GET['action'] ?? '';
 $id = $_GET['id'] ?? null;

 if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if($action === 'atualizar'){
        $app->atualizarDados();

    } else {
        $app-> salvar();
    }
 } else {

    switch ($action) {
        case 'novo':
            require_once './views/lista.php'; //mostrar a lista
            break;
        case 'editar':
            $app->editar($id);
            break;
        case 'deletar':
            $app->deletar($id);
            break;
        default:
            $app->index();
            break;
    }
 }
?>