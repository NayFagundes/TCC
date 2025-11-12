<?php
include 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Painel de Recursos Educativos</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: cursive, sans-serif;
      color: #6b4847;
      margin: 0;
      padding: 0;
    }

    header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background: #f59c00;
      height: 110px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
      color: white;
      font-weight: bold;
      box-sizing: border-box;
      border-bottom: 3px solid #7b0f20;
      z-index: 11;
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 220px;
      background: #7b0f16;
      color: white;
      padding: 130px 20px 20px;
      box-sizing: border-box;
      z-index: 10;
    }

    .sidebar h3 {
      margin-top: 20px;
      font-size: 16px;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
    }

    .sidebar ul li {
      margin: 15px 0;
    }

    .sidebar ul li a {
      text-decoration: none;
      color: white;
      display: flex;
      align-items: center;
      gap: 10px;
      background: #a81a23;
      padding: 8px;
      border-radius: 8px;
      transition: 0.3s;
    }

    .sidebar ul li a:hover {
      background: #b82d36;
    }

    .container {
      display: flex;
      margin-top: 110px;
      margin-left: 220px;
      min-height: calc(100vh - 110px);
    }

    .tabela {
      flex: 1;
      padding: 30px;
      overflow-x: auto;
    }

    .tabela table {
      width: 100%;
      border-collapse: collapse;
    }

    .tabela th, .tabela td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
      vertical-align: top;
    }

    .tabela th {
      background-color: #6b4847;
      font-weight: 600;
      color: #fff;
    }

    .tabela tr:hover {
      background-color: #fff2e2;
    }

    .tabela a {
      color: #f76105;
      text-decoration: none;
      margin-right: 10px;
    }

    .tabela a:hover {
      text-decoration: underline;
    }
    
    .descricao-curta {
      max-height: 60px;
      max-width: 300px; /* Limita a largura */
      overflow: hidden;
      word-wrap: break-word;
      white-space: normal;
      transition: max-height 0.3s ease;
    }

    .descricao-curta.expanded {
      max-height: none;
    }

    .toggle-btn {
      background: none;
      border: none;
      color: #f76105;
      cursor: pointer;
      font-size: 14px;
      margin-top: 5px;
      padding: 0;
    }

    .toggle-btn:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<header>
  <div class="logo-header">
    <img src="img/logo.png" alt="Logo" style="height:80px; border-radius:50%;">
  </div>
</header>

<div class="container">
  <aside class="sidebar">
    <h3>Menu</h3>
    <ul>
      <li><a href="admin.html"><i class="fa-solid fa-house"></i> Página inicial</a></li>
    </ul>

    <h3>Edite aqui!</h3>
    <ul>
      <li><a href="admin_situacoes.php"><i class="fa-solid fa-plus"></i> Nova Fase</a></li>
      <li><a href="admin_painel.php"><i class="fas fa-pencil"></i> Painel de Jogo</a></li>
      <li><a href="admin_recursos.php"><i class="fa-solid fa-plus"></i> Recursos Educativos</a></li>
      <li><a href="admin_recursos_painel.php"><i class="fas fa-pencil"></i> Painel da Educação</a></li>
    </ul>
    <ul>
      <br><br><br><br>
      <li class="sair"><a href="index.html"><i class="fas fa-right-from-bracket"></i> Sair</a></li>
    </ul>
  </aside>

  <main class="tabela">
    <table>
      <thead>
        <tr>
          <th>Palavra-chave</th>
          <th>Descrição</th>
          <th>Sugestão</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM GLOSSARIO ORDER BY id DESC";
        $resultado = mysqli_query($con, $sql);

        while ($linha = mysqli_fetch_assoc($resultado)):
        ?>
        <tr>
        <td><?= htmlspecialchars($linha['palavra']) ?></td>          <td>
            <div class="descricao-curta">
              <?= nl2br(htmlspecialchars($linha['descricao'])) ?>
            </div>
            <?php if (strlen($linha['descricao']) > 100): ?>
              <button class="toggle-btn">Ver mais</button>
            <?php endif; ?>
          </td>
          <td>
            <?php if (!empty($linha['sugestao'])): ?>
              <a href="<?= $linha['sugestao'] ?>" target="_blank">Ver recurso</a>
            <?php else: ?>
              <span style="color:#999;">—</span>
            <?php endif; ?>
          </td>
          <td>
            <a href='admin_recursos_editar.php?id=<?= $linha['id'] ?>'>Editar</a> |
            <a href='admin_recursos_excluir.php?id=<?= $linha['id'] ?>' onclick='return confirm("Tem certeza que deseja excluir?")'>Excluir</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </main>
</div>

<script>
  document.querySelectorAll('.toggle-btn').forEach(function(button) {
    button.addEventListener('click', function() {
      const descricao = this.previousElementSibling;
      descricao.classList.toggle('expanded');
      this.textContent = descricao.classList.contains('expanded') ? 'Ver menos' : 'Ver mais';
    });
  });
</script>

</body>
</html>