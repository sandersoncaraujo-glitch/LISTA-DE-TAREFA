<?php

include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $descricao = trim($_POST["descricao"]);

    if ($descricao !== "") {

        $sql = "INSERT INTO tarefas (descricao) VALUES (?)";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("s", $descricao);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: index.php");
exit;
?>
