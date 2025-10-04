<?php
// Ladataan kaikki hevoset data/horses/ -kansiosta
$horsesData = [];
$dir = __DIR__ . "/data/horses/";

if (is_dir($dir)) {
    foreach (glob($dir . "*.json") as $filename) {
        $json = file_get_contents($filename);
        $horse = json_decode($json, true);
        if (is_array($horse)) {
            $horsesData[] = $horse;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Virtuaalihevossivu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="main-container">
    <h1>Grimoir Stable</h1>
    <div class="historia">
        <p>Kun ensimmäistä kertaa astuin tallin tiluksille vastassani oli hieman rempallaan oleva päärakennus, sekä parhaat päivänsä nähnyt tallirakennus. Mutta tilaa ja mahdollisuuksia tällä Sveitsissä sijaitsevalla tallilla oli. 30 paikkainen talli, maneesin pohjat valmiiksi tehtynä, kaksi isoa kenttää, sekä paljon laidunmaata. Entinen omistaja oli ollut kilparatsastaja, mutta loukkaantunut vakavasti maastoestokilpailuissa. Toisen harmi, minun onneni. Tilan kunnostaminen vaatisi aikaa, hermoja, uuden opettelua ja varmaan tuhansia tunteja, mutta miksi ei? Kukapa ei haaveilisi Sveitsissä sijaitsevasta tallista täynnä toinen toistaan hienompia puoliverisiä. </p>
        </div>
    <p>Grimoir Stable on virtuaalisessa Sveitsissä sijaitseva talli, jonka toiminta on alkanut lokakuussa 2025. Ensisijaisesti Grimoir on koti Skallan omille ratsuille, toissijaisesti siellä harjoitetaan kasvatus-, valmennus- ja kilpailu-toimintaa. Kattomme alta löytyy paloa niin koulu-, este- kuin kenttäratsastukseenkin. Omat hevosemme kilpailevat painotuksensa alaisissa lajeissa ja siirtyvät ennen pitkään siitoskäyttöön. </p>

       <p>Grimoir on nuoren naisen haave omasta tallista upeilla vuoristomaisemilla. Joukossamme on tallinpitäjän lisäksi kourallinen hevosten kanssa toimivia ihmisiä, jotka mahdollistavat tallin pyörimisen ja kisaamisen ympäri Eurooppaa.</p>

    <div class="section hevos-lista">
        <h2>Hevoset</h2>
        <div class="hevoset-grid">
            <?php if (!empty($horsesData)): ?>
                <?php foreach ($horsesData as $h): ?>
                    <div class="hevonen">
                        <?php if (!empty($h['kuvat'][0]['url'])): ?>
                            <img src="<?php echo htmlspecialchars($h['kuvat'][0]['url']); ?>" alt="">
                        <?php endif; ?>
                        <h3>
                            <a href="horse.php?slug=<?php echo urlencode($h['slug']); ?>">
                                <?php echo htmlspecialchars($h['nimi']); ?>
                            </a>
                        </h3>
                        <p><?php echo htmlspecialchars($h['rotu']); ?>, <?php echo htmlspecialchars($h['sukupuoli']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Ei hevosia löytynyt.</p>
            <?php endif; ?>
        </div>
    </div>
<div class="section kasvatti-lista">
    <h2>Kasvattien lista</h2>
    <table>
        <tr><th>Rotu</th><th>Syntymäaika</th><th>Nimi</th><th>Sukupuoli</th><th>Isä</th><th>Emä</th></tr>

            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>

    </table>
</div>
    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> VRL-15253 – Tämä on virtuaalitalli</p>
    </footer>
</div>
</body>
</html>
