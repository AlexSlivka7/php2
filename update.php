<?php 
include "User.php";
include "Databaza.php";

$spojenie = new Database();
$db = $spojenie->pripojenie();


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "update") {
    
    $sql = "UPDATE users 
            SET meno = :meno, 
                priezvisko = :priezvisko, 
                email = :email 
            WHERE id = :id";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        ":id" => $_POST["id"],
        ":meno" => $_POST["meno"],
        ":priezvisko" => $_POST["priezvisko"],
        ":email" => $_POST["email"],
    ]);

    header("Location: index.php");
    exit(); 
}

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
    <title>Update</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post" action="">
    <fieldset>
        <h1>Update</h1>

        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= $user ? $user->getId() : '' ?>">

        <label>Meno</label><br>
        <input type="text" name="meno" value="<?= $user ? $user->getMeno() : ''?>"><br>

        <label>Priezvisko</label><br>
        <input type="text" name="priezvisko" value="<?= $user ? $user->getPriezvisko() : ''?>"><br>

        <label>Email</label><br>
        <input type="text" name="email" value="<?= $user ? $user->getEmail() : ''?>"><br>

        

        <button class="btn btn-success" type="submit">Odoslať</button>
        <a href="index.php" class="btn btn-secondary">Späť</a>
    </fieldset>
</form>

</body>
</html>