<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Projets</title>
    <link rel="icon" type="image/webp" href="vue/logo.webp" />
    <link rel="stylesheet" href="vue/style.css">
    <style>
        button {
            margin-top: 12px;
            width: 200px;
        }

        a {
            width: 200px;
        }

        a:hover {
            color: white;
        }
    </style>
</head>

<body>
    <h2>Liste des Projets</h2>
    <?php
    if (isset($message)) {
        echo "<p>$message</p>";
    } else {
    ?>
        <table>
            <thead>
                <tr>
                    <th>Numero d'ordre</th>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Ateliers</th>
                    <th>Date d'Ajout</th>
                    <th>Proposition</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $numero = 1;

                foreach ($table as $line) {
                ?>
                    <tr>
                        <td><?= $numero ?></td>
                        <td><?= $line["nom"] ?></td>
                        <td><?= $line["prenom"] ?></td>
                        <td class="nonCenter">
                            <?php
                            $ateliers = explode(',', $line["ateliers"]);
                            ?>
                            <ul>
                                <?php
                                foreach ($ateliers as $atelier) {
                                    echo "<li>$atelier</li>";
                                }
                                ?>
                            </ul>
                        </td>
                        <td><?= $line["dateAjout"] ?></td>
                        <td>
                            <?php
                            if (array_key_exists("audio", $line)) { ?>
                                <audio src="<?= $line["audio"] ?>" controls alt="Projet de <?php echo $line["nom"] . " " . $line["prenom"]; ?>"></audio>
                            <?php } else {
                                echo $line["Proposition"];
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                    $numero++;
                }
                ?>
            </tbody>
        </table>
    <?php
    }
    ?>
    <div>
        <a href="index.php?action=form"><button class="btn-list">Retour au formulaire</button></a>
    </div>
</body>

</html>