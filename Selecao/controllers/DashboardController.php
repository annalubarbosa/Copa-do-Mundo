<?php
require_once 'Selecao/models/Selecao.php';
require_once 'Selecao/config/Database.php';

class DashboardController {
    private $db;
    private $selecao;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->selecao = new Selecao($this->db);
    }

    public function index() {
        $resumo = $this->selecao->dashboardResumo();
        $selecaoPorGrupo = $this->selecao->titulosPorGrupo();

        $grupoFiltro = $_GET['grupo'] ?? null;

        if ($grupoFiltro) {
            $selecoes = $this->selecao->filtrarPorGrupo($grupoFiltro);
        } else {
            // Carrega TODAS as seleções quando não há filtro
            $selecoes = $this->selecao->buscarSelecoes();
        }

        // Passa TODAS as variáveis necessárias
        require 'Selecao/views/dashboard.php';
    }
}

?>