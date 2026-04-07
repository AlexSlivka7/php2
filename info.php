<?php
include "User.php";
include "Databaza.php";

$spojenie = new Database();
$db = $spojenie->pripojenie();

$user = null;

if (isset($_GET["id"])) {
    $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([":id" => $_GET["id"]]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $user = new User($row["id"], $row["meno"], $row["priezvisko"], $row["email"]);
        $user->setId($row["id"]);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Informácie o používateľovi:</h1>
    <div class="info">

    <div>Meno: <?= $user ? $user->getMeno() : ''?></div>
    <div>Priezvisko: <?= $user ? $user->getPriezvisko() : ''?></div>
    <div>Email: <?= $user ? $user->getEmail() : ''?></div>
    
    <a href="index.php" class="btn btn-secondary">Späť</a>


    </div>
</body>
</html>