<?php
require_once __DIR__ . '../config/config.php';
session_start();
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

function response($ok, $data = []) {
    echo json_encode(['ok' => $ok] + $data);
    exit;
}

if (!isset($_SESSION['usuario_id'])) {
    response(false, ['error' => 'Usuário não autenticado.']);
}

switch ($action) {
    case 'create':
        $lead_id = intval($_POST['lead_id'] ?? 0);
        $observacao = trim($_POST['observacao'] ?? '');
        if (!$lead_id || !$observacao) response(false, ['error' => 'Dados obrigatórios ausentes.']);
        $corretor_id = $_SESSION['usuario_id'];
        $empresa_id = $_SESSION['empresa_id'];
        $now = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare("INSERT INTO interacoes_leads (lead_id, corretor_id, empresa_id, data_interacao, observacao, tipo_contato) VALUES (?, ?, ?, ?, ?, 'followup')");
        $ok = $stmt->execute([$lead_id, $corretor_id, $empresa_id, $now, $observacao]);
        if ($ok) {
            $id = $pdo->lastInsertId();
            response(true, ['id' => $id, 'data_interacao' => $now]);
        } else {
            response(false, ['error' => 'Erro ao salvar.']);
        }
        break;
    case 'edit':
        $id = intval($_POST['id'] ?? 0);
        $observacao = trim($_POST['observacao'] ?? '');
        if (!$id || !$observacao) response(false, ['error' => 'Dados obrigatórios ausentes.']);
        $stmt = $pdo->prepare("UPDATE interacoes_leads SET observacao = ? WHERE id = ? AND tipo_contato = 'followup' AND corretor_id = ?");
        $ok = $stmt->execute([$observacao, $id, $_SESSION['usuario_id']]);
        response($ok);
        break;
    case 'delete':
        $id = intval($_POST['id'] ?? 0);
        if (!$id) response(false, ['error' => 'ID ausente.']);
        $stmt = $pdo->prepare("DELETE FROM interacoes_leads WHERE id = ? AND tipo_contato = 'followup' AND corretor_id = ?");
        $ok = $stmt->execute([$id, $_SESSION['usuario_id']]);
        response($ok);
        break;
    case 'list':
        $lead_id = intval($_GET['lead_id'] ?? 0);
        if (!$lead_id) response(false, ['error' => 'Lead não informado.']);
        $stmt = $pdo->prepare("SELECT id, observacao, data_interacao, corretor_id FROM interacoes_leads WHERE lead_id = ? AND tipo_contato = 'followup' ORDER BY data_interacao DESC");
        $stmt->execute([$lead_id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        response(true, ['items' => $rows]);
        break;
    default:
        response(false, ['error' => 'Ação inválida.']);
}
