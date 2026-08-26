<?php

include "conexao.php";

if (isset($_GET["id"])) {

    $id = (int) $_GET["id"];

    $sql = "UPDATE tarefas SET concluida = 1 WHERE id = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php");
exit;
?>
