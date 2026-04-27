<?php

// Carregar dados do JSON
$arquivo = "dados.json";

if (file_exists($arquivo)) {
    $conteudo = file_get_contents($arquivo);
    $pontos = json_decode($conteudo, true);
} else {
    $pontos = [
        "9° ANO" => 0,
        "1° EM" => 0,
        "2° EM" => 0,
        "3° EM" => 0
    ];
}

// Cadastro de jogo
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $vencedor = $_POST["vencedor"];

    // Soma 1 ponto
    if (isset($pontos[$vencedor])) {
        $pontos[$vencedor]++;
    }

    // Salvar no JSON usando fopen
    $abrir = fopen($arquivo, "w");
    fwrite($abrir, json_encode($pontos));
    fclose($abrir);

    // Atualizar página
    header("Location: index.php");
    exit();
}

// Ordenar classificação
arsort($pontos);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Gincana SENAI</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Gincana Esportiva SENAI</h1>
</header>

<section>
    <h2>Cadastrar Jogo</h2>

    <form method="POST">
        
        <label>Equipe 1:</label>
        <select name="time1">
            <option>9° ANO</option>
            <option>1° EM</option>
            <option>2° EM</option>
            <option>3° EM</option>
        </select>

        <label>Equipe 2:</label>
        <select name="time2">
            <option>9° ANO</option>
            <option>1° EM</option>
            <option>2° EM</option>
            <option>3° EM</option>
        </select>

        <label>Modalidade:</label>
        <select name="modalidade">
            <option>Vôlei</option>
            <option>Pebolim</option>
            <option>Cabo de Guerra</option>
            <option>Penalidades</option>
            <option>Tênis de Mesa</option>
            <option>Embaixadinha</option>
            <option>Campo Minado</option>
            <option>Lance Livre</option>
            <option>Queimada</option>
        </select>

        <label>Vencedor:</label>
        <select name="vencedor">
            <option>9° ANO</option>
            <option>1° EM</option>
            <option>2° EM</option>
            <option>3° EM</option>
        </select>

        <button type="submit">Salvar Resultado</button>
    </form>
</section>

<section>
    <h2>Classificação</h2>
    <ul>
        <?php foreach ($pontos as $turma => $pontuacao): ?>
            <li><?= $turma ?> - <?= $pontuacao ?> pontos</li>
        <?php endforeach; ?>
    </ul>
</section>

<section>
    <h2>Tabela de Jogos</h2>

    <h3>Bloco 1</h3>
    <ul>
        <li>9° ANO x 3° EM - 07:10</li>
        <li>1° EM x 2° EM - 07:25</li>
        <li>9° ANO x 2° EM - 07:40</li>
        <li>3° EM x 1° EM - 07:55</li>
        <li>9° ANO x 1° EM - 08:10</li>
        <li>2° EM x 3° EM - 08:25</li>
    </ul>

    <h3>Bloco 2</h3>
    <ul>
        <li>9° ANO x 3° EM - 08:40</li>
        <li>1° EM x 2° EM - 08:55</li>
        <li>9° ANO x 2° EM - 09:10</li>
        <li>3° EM x 1° EM - 09:25</li>
        <li>9° ANO x 1° EM - 10:00</li>
        <li>2° EM x 3° EM - 10:15</li>
    </ul>

    <h3>Bloco 3</h3>
    <ul>
        <li>9° ANO x 3° EM - 10:30</li>
        <li>1° EM x 2° EM - 10:45</li>
        <li>9° ANO x 2° EM - 11:00</li>
        <li>3° EM x 1° EM - 11:15</li>
        <li>9° ANO x 1° EM - 11:30</li>
        <li>2° EM x 3° EM - 11:45</li>
    </ul>

</section>

</body>
</html>