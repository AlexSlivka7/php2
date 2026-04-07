<?php 
include "Databaza.php";
include "User.php";

$spojenie = new Database();
$db = $spojenie ->pripojenie();

/*if($db){
    echo "spojenie";
}*/

$sql = "SELECT * FROM users";

$stmt = $db->query($sql);

$users=[];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
   $user = null;

   $user = new User($row["id"], $row["meno"], $row["priezvisko"], $row["email"]);

   if($user){
    $users[] = $user;
   }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "create"){
    
    header("Location: create.php");
    exit();

}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "delete"){

    $sql = "DELETE FROM users WHERE id = :id";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        ":id" => $_POST["user_id"]
    ]);
    
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "update"){
    
    header("Location: update.php?id=" . $_POST["user_id"]);
    exit();

}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "info"){
    
    header("Location: info.php?id=" . $_POST["user_id"]);
    exit();

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>CRUD</h1>

    <form action="" method="post">
        <input type="hidden" name="action" value="create">
        <button type="submit" class="btn btn-success">Create</button>
    </form>

    <div class="tabulka">
    <table>
    <tr>
        <th>Id</th>
        <th>Meno</th>
        <th>Priezvisko</th>
        <th>Email</th>
        <th colspan = "3">Action</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= $user->getId(); ?></td>
        <td><?= $user->getMeno(); ?></td>
        <td><?= $user->getPriezvisko(); ?></td>
        <td><?= $user->getEmail(); ?></td>
        <td>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="user_id" value="<?= $user->getId(); ?>" >
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </td>


        <td>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="user_id" value="<?= $user->getId(); ?>" >
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </td>


        <td>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="info">
                <input type="hidden" name="user_id" value="<?= $user->getId(); ?>" >
                <button type="submit" class="btn btn-warning">Info</button>
            </form>
        </td>
            </tr>
            <?php endforeach?>
    </table>
    </div>
</body>
</html>