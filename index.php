<?php
session_start();
require_once "utils/utils.php";

try{
    $pdo = connectBdd();
    $request = $pdo->prepare(
        "SELECT s.variete, s.quantite, f.nom_famille, m.pseudo FROM semence s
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
            <ul>
                <?php foreach ($semences as $semence) { ?>
                    <li>
                        <strong><?= htmlspecialchars($semence["variete"]) ?></strong>
                        (<?= htmlspecialchars($semence["nom_famille"]) ?>) :
                        <?= formatDisponibilite($semence["quantite"]) ?>,
                        déposée par <?= htmlspecialchars($semence["pseudo"]) ?>
                    </li>
                <?php } ?>
            </ul>
        </section>
<?php include "includes/footer.php"; ?>