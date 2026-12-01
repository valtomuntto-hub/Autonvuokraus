<?php
require_once('db.php');
$virhe = '';  $viesti = '';
$asiakasid = 0;  $autoid = 0;  $aloituspvm = '';  $lopetuspvm = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $asiakasid = (int)$_POST['asiakasid'];      // valikko lähettää id-numeron
    $autoid = (int)$_POST['autoid'];
    $aloituspvm = trim($_POST['aloituspvm']);
    $lopetuspvm = trim($_POST['lopetuspvm']);

    if ($asiakasid == 0 || $autoid == 0 || $aloituspvm == '' || $lopetuspvm == '') {
        $virhe = "Valitse asiakas ja auto sekä anna molemmat päivämäärät.";
    }

    if ($virhe == '') {
        // 1) uusi rivi sopimus-tauluun
        $sql = "INSERT INTO vuokraukset (asiakas_id, auto_id, pvm, palautettu) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($yhteys, $sql);
        mysqli_stmt_bind_param($stmt, "iiss", $asiakasid, $autoid, $aloituspvm, $lopetuspvm);
        if (mysqli_stmt_execute($stmt)) {
            // 2) TEE: auto ei ole enää vapaa: UPDATE auto SET onkovapaa = 0 WHERE id = ?
            $sql = "UPDATE autot SET onkovapaa = 0 WHERE auto_id = ?";
            $stmt = mysqli_prepare($yhteys, $sql);
            mysqli_stmt_bind_param($stmt, "i", $autoid);
            mysqli_stmt_execute($stmt);
            $viesti = "Vuokraus lisättiin.";
            // TEE: tyhjennä lomakkeen muuttujat
            $asiakasid = 0;  $autoid = 0;  $aloituspvm = '';  $lopetuspvm = '';
        } else {
            $virhe = "Tallennus epäonnistui.";
        }
    }
}
// Valikoiden tiedot (while-silmukalla <option>-rivit HTML-osassa)
$asiakkaat = mysqli_query($yhteys, "SELECT asiakas_id, etunimi, sukunimi FROM asiakkaat");
$autot = mysqli_query($yhteys, "SELECT auto_id, merkki, malli FROM autot WHERE onkovapaa = 1");  // TEE: vain vapaat
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <title>Lisää vuokraus</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Lisää vuokraus</h1>
    <p><a href="../index.php">Takaisin etusivulle</a></p>

<!-- HTML-osa -->
<?php if ($virhe != '') { ?><p class="viesti virhe"><?= htmlspecialchars($virhe) ?></p><?php } ?>
<?php if ($viesti != '') { ?><p class="viesti"><?= htmlspecialchars($viesti) ?></p><?php } ?>
<form method="post">
    <p>
        <label>Asiakas:</label>
        <select name="asiakasid">
            <option value="0">-- Valitse --</option>
            <?php while ($rivi = mysqli_fetch_assoc($asiakkaat)) { ?>
                <option value="<?= (int)$rivi['asiakas_id'] ?>">
                    <?= htmlspecialchars($rivi['etunimi'] . " " . $rivi['sukunimi']) ?>
                </option>
            <?php } ?>
        </select>
    </p>
    <!-- TEE: auto-valikko samalla tavalla: name="autoid" ja rivit $autot-haulla (valmistaja ja malli) -->
    <p>
        <label>Auto:</label>
        <select name="autoid">
            <option value="0">-- Valitse --</option>
            <?php while ($rivi = mysqli_fetch_assoc($autot)) { ?>
                <option value="<?= (int)$rivi['auto_id'] ?>">
                    <?= htmlspecialchars($rivi['merkki'] . " " . $rivi['malli']) ?>
                </option>
            <?php } ?>
        </select>
    </p>
    <p><label>Alkaa:</label>
       <input type="date" name="aloituspvm" value="<?= htmlspecialchars($aloituspvm) ?>"></p>
    <!-- TEE: lopetuspvm samalla tavalla -->
    <p><label>Päättyy:</label>
       <input type="date" name="lopetuspvm" value="<?= htmlspecialchars($lopetuspvm) ?>"></p>
    <input type="submit" value="Lisää vuokraus">
</form>
</body>
</html>