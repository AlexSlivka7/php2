<?php 
include "Databaza.php";
include "User.php";

$spojenie = new Database();
$db = $spojenie ->pripojenie();

if($db){
    echo "spojenie";
}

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

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <h1>CRUD</h1>

    <form action="" method="post">
        <input type="hidden" name="create" value="create">
        <button type="submit" class="btn btn-success">Create</button>
    </form>

    <table border="1">
    <tr>
        <th>Id</th>
        <th>Meno</th>
        <th>Priezvisko</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= $user->getId(); ?></td>
        <td><?= $user->getMeno(); ?></td>
        <td><?= $user->getPriezvisko(); ?></td>
        <td><?= $user->getEmail(); ?></td>
        <td>

        </td>
    </tr>
    <?php endforeach; ?>

</table>
</body>
</html>