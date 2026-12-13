<?php
session_start();
require_once "utils/utils.php";

$message = "";

if(isset($_POST["reserver"])){


// Vérifier qu'un membre est connecté
    if(isset($_SESSION["id"])){


// Vérifier que l'id reçu est un nombre entier
        $id = filter_var($_POST["id_semence"] ?? "", FILTER_VALIDATE_INT);

        if($id !== false){
            try{
                $pdo = connectBdd();


// Retirer un sachet, uniquement s'il en reste au moins un
                $request = $pdo->prepare("UPDATE semence SET quantite = quantite - 1 WHERE id_semence = ? AND quantite >= 1");
                $request->bindParam(1,$id,PDO::PARAM_INT);
                $request->execute();


// Méthode rowCount()
                if($request->rowCount() > 0){
                    $message = "Votre sachet est réservé.";
                }else{
                    $message = "Réservation impossible";
                }
            }catch(Exception $error){
                die($error->getMessage());
            }
        }else{
            $message = "Erreur de saisie";
        }

    }else{
        $message = "La réservation n'est possible que si vous êtes connecté";
    }
}

// Liste des semences
try{
    $pdo = connectBdd();
    $request = $pdo->prepare(
        "SELECT s.id_semence, s.variete, s.quantite, f.nom_famille, m.pseudo FROM semence s
            INNER JOIN famille f ON s.id_famille = f.id_famille
            INNER JOIN membre m ON s.id_membre = m.id_membre
                ORDER BY s.variete"
    );
    $request->execute();
    $semences = $request->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $error){
    die($error->getMessage());
}
?>

    <?php include "includes/header.php"; ?>
        <section>
            <h2>Liste des semences</h2>
            <p><?= $message ?></p>
            <ul>
                <?php foreach ($semences as $semence) { ?>
                    <li>
                        <strong><?= htmlspecialchars($semence["variete"]) ?></strong>
                        (<?= htmlspecialchars($semence["nom_famille"]) ?>) :
                        <?= formatDisponibilite($semence["quantite"]) ?>,
                        déposée par <?= htmlspecialchars($semence["pseudo"]) ?>

                        <?php if (isset($_SESSION["id"]) && $semence["quantite"] >= 1) { ?>
                            <form action="" method="post">
                                <input type="hidden" name="id_semence" value="<?= $semence["id_semence"] ?>">
                                <input type="submit" name="reserver" value="Réserver un sachet">
                            </form>
                        <?php } ?>
                    </li>
                <?php } ?>
            </ul>
        </section>
    <?php include "includes/footer.php"; ?>