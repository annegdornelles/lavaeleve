<?php
session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
use Model\RoupasModel;

//agr é meio inutil td isso

class RoupasController {

    public function criar($roupas, $pedidoId)
    {
        if (!empty($roupas) && $pedidoId) {
            foreach ($roupas as $r) {
                $roupa = new RoupasModel();
                $roupa->setCor($r['cor'] ?? '')
                      ->setTecido($r['tecido'] ?? '')
                      ->setPedidosId($pedidoId);
                $roupa->save();
            }
        }
    }

    public function listarPorPedido($pedidoId)
    {
        $model = new RoupasModel();
        return $model->loadByPedido($pedidoId);
    }

    public function deletar($id)
    {
        $model = new RoupasModel();
        $model->delete($id);
    }
}

$controller = new RoupasController();
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action === 'listar' && isset($_GET['pedidoId'])) {
        $controller->listarPorPedido($_GET['pedidoId']);
    }
}
