    <?php
    require_once('db.php');
    $virhe = '';  $viesti = '';
    $vuokrausid = 0;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $vuokrausid = (int)$_POST['sopimusid'];      // valikko lähettää id-numeron

        if ($vuokrausid == 0) {
            $virhe = "Valitse palautettava vuokraus.";
        }

        if ($virhe == '') {
            // Haetaan ensin valittu vuokraus, josta saadaan auton id
            $sql = "SELECT vuokraus_id, auto_id FROM vuokraukset WHERE vuokraus_id = ? AND palautettu IS NULL";
            $stmt = mysqli_prepare($yhteys, $sql);
            mysqli_stmt_bind_param($stmt, "i", $vuokrausid);
            mysqli_stmt_execute($stmt);
            $sopimus = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if (!$sopimus) {
                $virhe = "Vuokrausta ei löytynyt tai auto on jo palautettu.";
            } else {
                // Kun nappia painetaan:
                $tanaan = date('Y-m-d');
                $sql = "UPDATE vuokraukset SET palautettu = ? WHERE vuokraus_id = ?";   // 1) palautuspäivä
                // ... prepare, bind_param("si", $tanaan, $id), execute
                $stmt = mysqli_prepare($yhteys, $sql);
                mysqli_stmt_bind_param($stmt, "si", $tanaan, $vuokrausid);
                mysqli_stmt_execute($stmt);

                $sql = "UPDATE autot SET onkovapaa = 1 WHERE auto_id = ?";        // 2) auto vapaaksi
                // ... prepare, bind_param("i", $sopimus['autoid']), execute
                $stmt = mysqli_prepare($yhteys, $sql);
                mysqli_stmt_bind_param($stmt, "i", $sopimus['auto_id']);
                mysqli_stmt_execute($stmt);

                $viesti = "Auto palautettiin.";
                $vuokrausid = 0;
            }
        }
    }

    // Valikkoon vain palauttamattomat vuokraukset
    $sql = "SELECT v.vuokraus_id, v.pvm, a.etunimi, a.sukunimi, au.rekisterinumero, au.malli
            FROM vuokraukset v
            JOIN asiakkaat a ON v.asiakas_id = a.asiakas_id
            JOIN autot au ON v.auto_id = au.auto_id
            WHERE v.palautettu IS NULL";
    $vuokraukset = mysqli_query($yhteys, $sql);
    ?>
    <!DOCTYPE html>
    <html lang="fi">
    <head>
        <title>Palauta auto</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <h1>Palauta auto</h1>
        <p><a href="../index.php">Takaisin etusivulle</a></p>

    <?php if ($virhe != '') { ?><p class="viesti virhe"><?= htmlspecialchars($virhe) ?></p><?php } ?>
    <?php if ($viesti != '') { ?><p class="viesti"><?= htmlspecialchars($viesti) ?></p><?php } ?>
    <form method="post">
        <p>
            <label>Vuokraus:</label>
            <select name="sopimusid">
                <option value="0">-- Valitse --</option>
                <?php while ($rivi = mysqli_fetch_assoc($vuokraukset)) { ?>
                    <option value="<?= (int)$rivi['vuokraus_id'] ?>">
                        <?= htmlspecialchars($rivi['etunimi'] . " " . $rivi['sukunimi'] . " - " . $rivi['rekisterinumero'] . " " . $rivi['malli']) ?>
                    (päivä <?= date('d.m.Y', strtotime($rivi['pvm'])) ?>)
                    </option>
                <?php } ?>
            </select>
        </p>
        <input type="submit" value="Palauta auto">
    </form>
    </body>
    </html>