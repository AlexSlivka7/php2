<?php 
include "User.php";
include "Databaza.php";

$spojenie = new Database();
$db = $spojenie->pripojenie();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "create"){

    $sql = "INSERT INTO users (meno, priezvisko, email)
            VALUES(:meno , :priezvisko, :email)";

    $stmt = $db->prepare($sql);
    
    $stmt->execute([
        ":meno" => $_POST["meno"],
        ":priezvisko" => $_POST["priezvisko"],
        ":email" => $_POST["email"],
    ]);
    

    header("Location: index.php");
    exit();
    
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Create</h1>

    <form action="create.php" method="post">
        <fieldset>
            <legend>Pridanie uživateľa</legend><br>
        
        <input type="hidden" name="action" value="create"> 

        <input type="text" name="meno" placeholder="Meno"><br>

        <input type="text" name="priezvisko" placeholder="Priezvisko"><br>

        <input type="text" name="email" placeholder="Email"><br>

        <button  type="submit" class="btn btn-success">Pridať</button>
        <a href="index.php" class="btn btn-secondary">Späť</a>
        </fieldset>
    </form>

</body>
</html>