<?php
include "conexao.php";

$sql = "SELECT * FROM tarefas ORDER BY id DESC";
$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tarefas</title>
</head>
<body>

    <h1>Lista de Tarefas</h1>

    <form action="cadastrar.php" method="POST">
        <input 
            type="text" 
            name="descricao" 
            placeholder="Digite uma tarefa"
            required
        >
        <button type="submit">Cadastrar</button>
    </form>

    <h2>Tarefas cadastradas</h2>

    <ul>
        <?php while ($tarefa = $resultado->fetch_assoc()): ?>

            <li>
                <?php if ($tarefa["concluida"]): ?>

                    <s><?= htmlspecialchars($tarefa["descricao"]) ?></s>
                    - Concluída

                <?php else: ?>

                    <?= htmlspecialchars($tarefa["descricao"]) ?>

                    <a href="concluir.php?id=<?= $tarefa["id"] ?>">
                        Concluir
                    </a>

                <?php endif; ?>

                <a href="excluir.php?id=<?= $tarefa["id"] ?>">
                    Excluir
                </a>
            </li>

        <?php endwhile; ?>
    </ul>

</body>
</html>
