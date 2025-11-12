<?php
include 'conexao.php';

if (!isset($con) || !$con) {
    die('Erro: conexão com o banco de dados não estabelecida.');
}

// Captura o ID tanto de GET quanto de POST
$id = isset($_POST['id']) ? intval($_POST['id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);

// Se for GET, carrega os dados para exibir no formulário
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM situacoes WHERE id = $id";
    $res = mysqli_query($con, $sql);
    $dados = mysqli_fetch_assoc($res);
    if (!$dados) {
        die("Situação não encontrada.");
    }
    ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $id ?>">
        <label>Descrição:</label>
        <input type="text" name="descricao" value="<?= htmlspecialchars($dados['descricao']) ?>"><br>

        <label>Nível:</label>
        <input type="number" name="nivel" value="<?= $dados['nivel'] ?>"><br>

        <label>Imagem:</label>
        <input type="file" name="imagem"><br>

        <button type="submit">Salvar</button>
    </form>
    <?php
    exit;
}

// Se for POST, processa a atualização
$descricao = isset($_POST['descricao']) ? trim($_POST['descricao']) : '';
$nivel = isset($_POST['nivel']) ? trim($_POST['nivel']) : '';

// Upload seguro
$imagem_nome = '';
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['imagem']['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
    if (isset($allowed[$mime]) && $_FILES['imagem']['size'] <= 2 * 1024 * 1024) {
        $ext = $allowed[$mime];
        $imagem_nome = uniqid('', true) . '.' . $ext;
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        $caminho = $upload_dir . $imagem_nome;
        if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)) {
            error_log("Falha ao mover upload para $caminho");
            $imagem_nome = '';
        }
    } else {
        error_log("Upload inválido: mime=$mime size={$_FILES['imagem']['size']}");
    }
}

// Atualiza situação
if ($imagem_nome !== '') {
    $stmt = mysqli_prepare($con, "UPDATE situacoes SET descricao = ?, nivel = ?, imagem = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sssi", $descricao, $nivel, $imagem_nome, $id);
} else {
    $stmt = mysqli_prepare($con, "UPDATE situacoes SET descricao = ?, nivel = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $descricao, $nivel, $id);
}
if (!$stmt || !mysqli_stmt_execute($stmt)) {
    error_log("Erro MySQL ao atualizar situação (id=$id): " . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($con)));
    header("Location: admin_painel.php?erro=DBUPDATE");
    exit;
}
mysqli_stmt_close($stmt);

// Atualiza alternativas (se existirem)
if (isset($_POST['alternativas']) && is_array($_POST['alternativas'])) {
    $correta_id = isset($_POST['adequada']) ? intval($_POST['adequada']) : 0;
    $stmtAlt = mysqli_prepare($con, "UPDATE alternativas SET descricao = ?, adequada = ? WHERE id = ? AND SITUACOES_id = ?");
    if ($stmtAlt) {
        foreach ($_POST['alternativas'] as $alt_id => $alt_texto) {
            $alt_id = intval($alt_id);
            $alt_texto = trim($alt_texto);
            $adequada = ($alt_id === $correta_id) ? 1 : 0;
            mysqli_stmt_bind_param($stmtAlt, "siii", $alt_texto, $adequada, $alt_id, $id);
            if (!mysqli_stmt_execute($stmtAlt)) {
                error_log("Erro MySQL ao atualizar alternativa (id=$alt_id): " . mysqli_stmt_error($stmtAlt));
            }
        }
        mysqli_stmt_close($stmtAlt);
    } else {
        error_log("Falha ao preparar statement de alternativas: " . mysqli_error($con));
    }
}

header("Location: admin_painel.php");
exit;
?>