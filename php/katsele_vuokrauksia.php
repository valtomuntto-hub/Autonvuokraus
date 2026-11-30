<?php
require_once('db.php');
$sql = "SELECT v.vuokraus_id, v.pvm, v.palautettu,
               a.etunimi, a.sukunimi,
               au.rekisterinumero, au.merkki, au.malli
        FROM vuokraukset v
        JOIN asiakkaat a ON v.asiakas_id = a.asiakas_id
        JOIN autot au ON v.auto_id = au.auto_id
        ORDER BY v.pvm DESC";
$tulos = mysqli_query($yhteys, $sql);
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <title>Katsele vuokrauksia</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Vuokraukset</h1>
    <p><a href="../index.php">Takaisin etusivulle</a></p>

<table>
    <!-- TEE: otsikkorivi -->
    <tr>
        <th>Asiakas</th>
        <th>Auto</th>
        <th>Rekisterinumero</th>
        <th>Vuokrauspäivä</th>
        <th>Tila</th>
    </tr>
<?php while ($rivi = mysqli_fetch_assoc($tulos)) { ?>
    <tr>
        <td><?= htmlspecialchars($rivi['etunimi'] . " " . $rivi['sukunimi']) ?></td>
        <!-- TEE: auto (valmistaja + malli) ja päivät muodossa d.m.Y -->
        <td><?= htmlspecialchars($rivi['merkki'] . " " . $rivi['malli']) ?></td>
        <td><?= htmlspecialchars($rivi['rekisterinumero']) ?></td>
        <td><?= date('d.m.Y', strtotime($rivi['pvm'])) ?></td>
        <td>
            <?php if ($rivi['palautettu'] === null) { ?>
                Vuokrattu
            <?php } else { ?>
                Palautettu <?= date('d.m.Y', strtotime($rivi['palautettu'])) ?>
            <?php } ?>
        </td>
    </tr>
<?php } ?>
</table>
</body>
</html>