<?php
session_start();
require_once "utils/utils.php";

$message = "";
$pseudo = "";
$email = "";

if(isset($_POST["submit"])){
    $pseudo = trim($_POST["pseudo"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if($pseudo !== "" && $email !== "" && $password !== ""){

        //Vérification de l'email
        if(filter_var($email, FILTER_VALIDATE_EMAIL)){

            // Vérification du mot de passe
            if(strlen($password) >= 12){

                // Hasher le mot de passe
                $hash = password_hash($password, PASSWORD_DEFAULT);

                try{
                    $pdo = connectBdd();
                    $request = $pdo->prepare("SELECT m.id_membre FROM membre m WHERE m.email = ?");
                    $request->bindParam(1,$email,PDO::PARAM_STR);
                    $request->execute();
                    $data = $request->fetch(PDO::FETCH_ASSOC);

                    //Vérifier si le tableau est vide
                    if(empty($data)){
                        $request = $pdo->prepare("INSERT INTO membre (pseudo, email, mot_de_passe) VALUES(?, ?, ?)");
                        $request->bindParam(1,$pseudo,PDO::PARAM_STR);
                        $request->bindParam(2,$email,PDO::PARAM_STR);
                        $request->bindParam(3,$hash,PDO::PARAM_STR);

                        $request->execute();

                        $message = "L'utilisateur est enregistré : ".htmlspecialchars("{$pseudo} - {$email}");
                        $pseudo = "";
                        $email = "";

                    }else{
                        $message = "L'email est déjà utilisé";
                    }

                }catch(Exception $error){
                    die($error->getMessage());
                }

            }else{
                $message = "Le mot de passe doit faire au moins 12 caractères";
            }

        }else{
            $message = "L'email n'est pas au bon format";
        }

    }else{
        $message = "Le formulaire doit être complété intégralement";
    }

}


?>


    <?php include "includes/header.php"; ?>
        <section>
            <h2>Inscription</h2>
            <form action="" method="post">
                <label for="pseudo">Pseudo <input type="text" name="pseudo" id="pseudo" value="<?= htmlspecialchars($pseudo)?>"></label>
                <label for="email">Email <input type="text" name="email" id="email" value="<?= htmlspecialchars($email)?>"></label>
                <label for="password">Mot de Passe <input type="password" name="password" id="password"></label>
                <input type="submit" name="submit">
            </form>
            <p>
                <?php echo($message) ?>
            </p>
        </section>
    <?php include "includes/footer.php"; ?>