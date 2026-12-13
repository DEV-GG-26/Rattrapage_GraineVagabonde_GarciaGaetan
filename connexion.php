<?php
session_start();
require_once "utils/utils.php";

$message = "";

if(isset($_POST["submit"])){

    //Nettoyage des données avec trim()
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    //Vérifier que tout soit rempli
    if($email !== "" && $password !== ""){

        try{
            $pdo = connectBdd();
            $request = $pdo->prepare("SELECT m.id_membre, m.pseudo, m.email, m.mot_de_passe FROM membre m WHERE m.email = ?");
            $request->bindParam(1,$email,PDO::PARAM_STR);
            $request->execute();
            $data = $request->fetch(PDO::FETCH_ASSOC);

            //Vérifier que le membre existe + que le mot de passe correspond au hash
            if(!empty($data) && password_verify($password, $data["mot_de_passe"])){
                $_SESSION["id"] = $data["id_membre"];
                $_SESSION["pseudo"] = $data["pseudo"];
                $_SESSION["email"] = $data["email"];

                //Rediriger vers l'accueil
                header("Location: index.php");
                exit;

            }else{
                $message = "Saisie de l'email et/ou du mot de passe incorrect";
            }

        }catch(Exception $error){
            die($error->getMessage());
        }

    }else{
        $message = "Le formulaire doit être complété intégralement";
    }

}
?>
    <?php include "includes/header.php"; ?>
        <section>
            <h1>Connexion</h1>
            <form action="" method="post">
                <label for="email">Email <input type="text" name="email" id="email"></label>
                <label for="password">Mot de Passe <input type="password" name="password" id="password"></label>
                <input type="submit" name="submit" value="Se connecter">
            </form>
            <p>
                <?php echo($message) ?>
            </p>
        </section>
    <?php include "includes/footer.php"; ?>