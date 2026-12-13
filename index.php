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

//Liste déroulante des familles

$idFamille = filter_var($_GET["famille"] ?? "", FILTER_VALIDATE_INT) ?: 0;

try{
    $pdo = connectBdd();
    $request = $pdo->prepare("SELECT f.id_famille, f.nom_famille FROM famille f ORDER BY f.nom_famille");
    $request->execute();
    $familles = $request->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $error){
    die($error->getMessage());
}

// Liste des semences
try{
    $pdo = connectBdd();
    $request = $pdo->prepare(
        "SELECT s.id_semence, s.variete, s.quantite, f.nom_famille, m.pseudo FROM semence s
            INNER JOIN famille f ON s.id_famille = f.id_famille
            INNER JOIN membre m ON s.id_membre = m.id_membre
                WHERE ? = 0 OR s.id_famille = ?
                    ORDER BY s.variete"
    );
    $request->bindParam(1,$idFamille,PDO::PARAM_INT);
    $request->bindParam(2,$idFamille,PDO::PARAM_INT);
    $request->execute();
    $semences = $request->fetchAll(PDO::FETCH_ASSOC);

}catch(Exception $error){
    die($error->getMessage());
}
?>

    <?php include "includes/header.php"; ?>

        <section>
            <p><?= $message ?></p>

            <h2>Liste déroulante des familles</h2>
            <form action="" method="get">
                <label for="famille">Famille</label>
                <select name="famille" id="famille">
                    <option value="0">Toutes les familles</option>
                    <?php foreach ($familles as $famille) { ?>
                        <option value="<?= $famille["id_famille"] ?>" <?= $famille["id_famille"] == $idFamille ? "selected" : "" ?>>
                            <?= htmlspecialchars($famille["nom_famille"]) ?>
                        </option>
                    <?php } ?>
                </select>
                <input type="submit" value="Filtrer">
            </form>

            <h2>Liste des semences</h2>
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