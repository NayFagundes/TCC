<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "projeto_situacoes";

$con = new mysqli($servername, $username, $password, $dbname);
if ($con->connect_error) {
    die("Erro na conexão: " . $con->connect_error);
}

if (isset($_GET['questao'])) {
    $questao = intval($_GET['questao']);
    $sql = "SELECT * FROM situacoes WHERE ordem = $questao";
    $situacoes = mysqli_query($con, $sql);
    $situacao = mysqli_fetch_assoc($situacoes);

    if ($situacao) {
        $num = $situacao['ordem'];
        $descricao = $situacao['descricao'];
        $imagem = $situacao['imagem'];

        echo "<!DOCTYPE html>
        <html lang='pt-br'>
        <head>
            <meta charset='UTF-8'>
            <title>Questão $num</title>
            <style>
                body, html {
                    margin: 0;
                    padding: 0;
                    height: 100%;
                    font-family: Arial, sans-serif;
                }
                .bg-situacao {
                    background-image: url('$imagem');
                    background-size: cover;
                    background-position: center;
                    background-repeat: no-repeat;
                    height: 100vh;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    padding: 2rem;
                    color: white;
                    text-align: center;
                    position: relative;
                }
                .descricao-box {
                    position: absolute;
                    top: 20px;
                    left: 50%;
                    transform: translateX(-50%);
                    background: rgba(159, 230, 131, 0.85);
                    padding: 20px;
                    border-radius: 10px;
                    max-width: 800px;
                    z-index: 10;
                    font-weight: bold;
                }
                .descricao-box p {
                    margin: 0;
                    font-size: 1.2rem;
                    color: #000000ff;
                    line-height: 1.6;
                }
                .btn-navegacao {
                    color: #fff;
                    background: rgba(0,0,0,0.5);
                    padding: 10px 20px;
                    border-radius: 5px;
                    text-decoration: none;
                    margin: 10px;
                    transition: background 0.3s ease;
                    display: inline-block;
                }
                .btn-navegacao:hover {
                    background: rgba(0,0,0,0.8);
                }
                .btn-container {
                    margin-top: 30px;
                }
            </style>
        </head>
        <body>
            <div class='bg-situacao'>
                <div class='descricao-box'><p>$descricao</p></div>
                <h2>Questão $num</h2>
                <div class='btn-container'>";
                
                if ($num > 1) {
                    echo "<a href='situacoes.php?questao=" . ($num - 1) . "' class='btn-navegacao'>Questão anterior</a>";
                }

                echo "<a href='situacoes.php?questao=" . ($num + 1) . "' class='btn-navegacao'>Próxima questão</a>
                </div>
            </div>
        </body>
        </html>";
    } else {
        echo "Situação não encontrada.";
    }
}
?>