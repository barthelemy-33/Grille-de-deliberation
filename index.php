<?php
$matieres_s1 = [
["nom" => "INFORMATIQUE","vh" => 120, "credit" => 8, "cotation" => 20],
["nom" => "EDUCATION A LA CITOYENNETE","vh" => 30, "credit" => 2, "cotation" =>20],
["nom" => "PSYCHOLOGIE","vh" => 30, "credit" => 2, "cotation" => 20],
["nom" => "EOE","vh" => 30, "credit" => 2, "cotation" => 20],
["nom" => "ALGORITHMIQUE ET LANGAGE DE PROG.", "vh" => 90, "credit" => 6,"cotation" => 20],
["nom" => "HYGIENE ET ENVIRONNEMENT", "vh" => 30, "credit" => 2, "cotation" =>20],
["nom" => "SYSTÈME D'EXPLOITATION", "vh" => 45, "credit" => 3, "cotation" => 20],
["nom" => "ANGLAIS TECHNIQUE","vh" => 30, "credit" => 2, "cotation" => 20],
];
$matieres_s2 = [
["nom" => "EDUCATION CHRETIENNE","vh" => 30, "credit" => 2, "cotation" =>20],
["nom" => "INTRODUCTION AU DROIT","vh" => 30, "credit" => 2, "cotation" =>20],
["nom" => "MANAGEMENT DES ORGANISATIONS", "vh" => 30, "credit" => 2,"cotation" => 20],
["nom" => "ARCHITECTURE DES ORDINATEURS", "vh" => 45, "credit" => 3,"cotation" => 20],
["nom" => "INTRODUCTION AU RESEAU INFO.", "vh" => 45, "credit" => 3, "cotation"=> 20],
["nom" => "INTRODUCTION A L'ECONOMIE","vh" => 45, "credit" => 3, "cotation"=> 20],
["nom" => "ATHE. ATI. UE POUR INFOR. A", "vh" => 60, "credit" => 4, "cotation" =>20],
["nom" => "PROGRAMMATION GRAPHIQUE","vh" => 90, "credit" => 6, "cotation"=> 20],
["nom" => "STATISTIQUE DESCRIPTIVE","vh" => 45, "credit" => 3, "cotation" =>20],
["nom" => "INTRODUCTION A LA COMPTABILITE", "vh" => 30, "credit" => 2, "cotation"=> 20],
["nom" => "STAGE ET PRATIQUE PROFESSIONNELLE","vh" => 45, "credit" => 3,"cotation" => 20]
];
$etudiants = [
    ["Nom" => "AHOKA YONGO","s1"=>[14,16,12,13,13,14,13,12],"s2"=>[13,12,12,16,14,14,18,15,15,14,12],],
    ["Nom" => "ATEMBE LUHUMA","s1"=>[18,11,11,16,18,14,15,18],"s2"=>[12,12,14,15,15,15,13,14,13,15,10],],
    ["Nom" => "IBANGU MUPEPE","s1"=>[15,11,11,14,14,9,15,14],"s2"=>[14,14,11,10,9,14,10,8,11,15,10]]
];
$i = 0;
$total_p1 = 0;
$total_p2 = 0;
$total_pA = 0;
$pourcentage = 0;
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Bulletin — Première Licence LMD</title>
        <link rel="stylesheet" href="stylec.css">
    </head>
<body>
    <h2 class = "igi">INGERIERE DE SYSTEME D'INFORMATIQUE</h2>
    <h1>GRILLE DE DELIBERATION SESSION DE RATTRAPAGE</h1>
    <h2 class = "annee">2023-2024</h2>
    <h2 class = "lmd">PREMIERE LICENCE LMD</h2>
    <table cellpadding = "10" cellspacing="0" border = "1">
    <tr>
        <td></td>
        <td class = "mat chill matt">MATIERES</td>
        <?php foreach ($matieres_s1 as $mat): ?>
        <td class = "mat chill"><?= htmlspecialchars($mat['nom']) ?></td>
        <?php endforeach; ?>
            <td class = "mat chill " style = "background-color:#f6d3a6">TOTAL PONDERE 1er SEM.</td>
        <?php foreach ($matieres_s2 as $mat): ?>
            <td class = "mat chill"><?= htmlspecialchars($mat['nom']) ?></td>
        <?php endforeach; ?>
        <td class = "mat chill" style = "background-color:#f6d3a6">TOTAL PONDERE 2e SEM.</td>
        <td class = "mat chill" style = "background-color:#f6d3a6">TOTAL PONDERE ANNUEL</td>
        <td class = "mat chill">POURCENTAGE</td>
        <td class = "mat chill">ÉCHEC LÉGER</td>
        <td class = "mat chill">ÉCHEC GRAVE</td>
        <td class = "mat chill">DÉCISION</td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td colspan = "8" class = "chill" style = "background-color:#f6d3a6">PREMIER SEMESTRE</td>
        <td style = "background-color:#f6d3a6"></td>
        <td colspan = "12" class = "chill" style = "background-color:#f6d3a6">DEUXIÈME SEMESTRE</td>
        <td style = "background-color:#61da61"></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td class = "chill">VOLUMES HORAIRES</td>
        <?php foreach ($matieres_s1 as $mat): ?>
            <td style = "color:blue"><?= $mat['vh'] ?></td>
        <?php endforeach; ?>
        <td style = "background-color:#f6d3a6"></td>
        <?php foreach ($matieres_s2 as $mat): ?>
            <td style = "color:blue"><?= $mat['vh'] ?></td>
        <?php endforeach; ?>
        <td style = "background-color:#f6d3a6"></td>
        <td style = "background-color:#61da61"></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        </tr>
    <tr>
        <td></td>
        <td class = "chill">CRÉDITS</td>
        <?php foreach ($matieres_s1 as $mat): ?>
        <td style = "color:blue"><?= $mat['credit'] ?></td>
        <?php endforeach; ?>
        <td style = "background-color:#f6d3a6">540</td>
        <?php foreach ($matieres_s2 as $mat): ?>
        <td style = "color:blue"><?= $mat['credit'] ?></td>
        <?php endforeach; ?>
        <td style = "background-color:#f6d3a6">600</td>
        <td style = "background-color:#61da61">1140</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td class = "chill">COTATIONS</td>
        <?php foreach ($matieres_s1 as $mat): ?>
        <td style = "color:blue"><?= $mat['cotation'] ?></td>
        <?php endforeach; ?>
        <td style = "background-color:#f6d3a6"></td>
        <?php foreach ($matieres_s2 as $mat): ?>
        <td style = "color:blue"><?= $mat['cotation'] ?></td>
        <?php endforeach; ?>
        <td style = "background-color:#f6d3a6"></td>
        <td style = "background-color:#61da61"></td>
        <td>100%</td>
        <td></td>
        <td></td>
        <td></td>
        </tr>
    <tr class = "colo">
        <td class = "chill">N°</td>
        <td class = "chill">NOMS ET POST-NOMS</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td style = "background-color:#f6d3a6"></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td style = "background-color:#f6d3a6"></td>
        <td style = "background-color:#61da61"></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <?php foreach ($etudiants as $etu): 
      $i++; 
      $total_p1 = array_sum($etu["s1"]);
      $total_p2 = array_sum($etu["s2"]);
      $total_pA = $total_p1 + $total_p2;
      $pourcentage = ($total_pA / 1140)*100;
    ?>
        <tr>
            <td class = "chill"><?= number_format($i) ?></td>
            <td class = "chill"><?= htmlspecialchars($etu["Nom"]) ?></td>
            <?php foreach ($etu["s1"] as $note): ?>
                <td>
                    <?php 
                        if ($note !== ""){
                        echo $note;
                        } else {
                            echo "--";
                        }
                    ?>
                </td>
            <?php endforeach; ?>
            <td class = "chill" style = "background-color:#f6d3a6"><?= number_format($total_p1) ?></td>
            <?php foreach ($etu["s2"] as $note2): ?>
                <td>
                    <?php 
                        if ($note2 !== ""){
                        echo $note2;
                        } else {
                            echo "--";
                        }
                    ?>
                </td>
            <?php endforeach; ?>
            <td class = "chill" style = "background-color:#f6d3a6"><?= number_format($total_p2) ?></td>
            <td class = "chill" style = "background-color:#61da61"><?= number_format($total_pA) ?></td>
            <td class = "chill"><?= number_format($pourcentage) ?>%</td>
            <td></td>
            <td></td>
            <td>
                <?php 
                    if ($pourcentage >= 80){
                    echo "B";
                    } 
                    else if($pourcentage >= 60){
                        echo "AB";
                    }
                     else if($pourcentage >= 50){
                        echo "P";
                    }
                    else{
                        echo "A";
                    }
                ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </table>
</body>
</html>
