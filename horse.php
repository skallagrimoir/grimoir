<?php
$slug = $_GET['slug'] ?? '';
if (!$slug) { die("Hevosta ei määritelty."); }

$filename = __DIR__ . "/data/horses/$slug.json";
if (!file_exists($filename)) { die("Hevosta ei löytynyt."); }

$horse = json_decode(file_get_contents($filename), true);
$kilpailuMaara = count($horse['kilpailut']);

function renderLink($nimi, $url) {
    if (!empty($url)) {
        return '<a href="' . htmlspecialchars($url) . '">' . htmlspecialchars($nimi) . '</a>';
    } else {
        return htmlspecialchars($nimi);
    }
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($horse['nimi']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Meie+Script&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="main-container">

<h1><?php echo htmlspecialchars($horse['nimi']); ?></h1>

<!-- Kuvan ja perustietojen flexbox -->
<table class="taulukko tiedot">
        <tr><td class="kuva" rowspan="8">
            <?php if (!empty($horse['kuvat'][0]['url'])): ?>
                <figure>
                    <img src="<?php echo htmlspecialchars($horse['kuvat'][0]['url']); ?>" alt="">
                    <?php if (!empty($horse['kuvat'][0]['kuvaaja'])): ?>
                        <figcaption class="image-credit">
                            Kuva:
                            <?php if (!empty($horse['kuvat'][0]['linkki'])): ?>
                                <a href="<?php echo htmlspecialchars($horse['kuvat'][0]['linkki']); ?>" target="_blank">
                                    <?php echo htmlspecialchars($horse['kuvat'][0]['kuvaaja']); ?>
                                </a>
                            <?php else: ?>
                                <?php echo htmlspecialchars($horse['kuvat'][0]['kuvaaja']); ?>
                            <?php endif; ?>
                        </figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>
            </td>
        <td class="t">Rotu, skp</td>
        <td class="v"><?php echo htmlspecialchars($horse['rotu']); ?>, <?php echo htmlspecialchars($horse['sukupuoli']); ?></td></tr>

        <td class="t">Syntymäaika</td>
        <td class="v"><?php echo htmlspecialchars($horse['syntymapaiva']); ?></td></tr>

        <td class="t">Rekisterinumero</td>
        <td class="v"><?php echo renderLink($horse['rekisterinumero']['nro'], $horse['rekisterinumero']['url']); ?></td></tr>

        <td class="t">Kasvattaja</td>
        <td class="v"><?php echo renderLink($horse['kasvattaja']['nimi'], $horse['kasvattaja']['url']); ?></td></tr>

        <td class="t">Omistaja</td>
        <td class="v"><?php echo renderLink($horse['omistaja']['nimi'], $horse['omistaja']['url']); ?></td></tr>

        <td class="t">Koulutus</td>
        <td class="v"><?php echo htmlspecialchars($horse['koulutus']); ?></td></tr>


    </table>



<!-- Tekstit -->
<div class="historia">
    <p><?php echo nl2br(htmlspecialchars($horse['tekstit']['historia'])); ?></p>
</div>
<div class="tekstit">
    <p><?php echo nl2br(htmlspecialchars($horse['tekstit']['luonne'])); ?></p>
</div>

<!-- Sukutaulu -->
<div class="section table-section">
<h2>Sukutaulu</h2>
<table id="suku" aling="center" cellpadding="0" cellspacing="0">
    <tbody>
        <tr>
        <td class="v" rowspan="2">
            <span>i. <?php echo renderLink($horse['sukutaulu']['isa']['nimi'], $horse['sukutaulu']['isa']['url']); ?></span><br />
            <?php echo htmlspecialchars($horse['sukutaulu']['isa']['tiedot']); ?>
        </td>
        <td><span>ii. <?php echo renderLink($horse['sukutaulu']['isa']['isa']['nimi'], $horse['sukutaulu']['isa']['isa']['url']); ?></span>  <br>
        <?php echo htmlspecialchars($horse['sukutaulu']['isa']['isa']['tiedot']); ?></td></tr>

        <tr><td class="v"><span>ie. <?php echo renderLink($horse['sukutaulu']['isa']['ema']['nimi'], $horse['sukutaulu']['isa']['ema']['url']); ?></span><br>
         <?php echo htmlspecialchars($horse['sukutaulu']['isa']['ema']['tiedot']); ?></td></tr>
    <tr>
    <td rowspan="2" class="v"><span>e. <?php echo renderLink($horse['sukutaulu']['ema']['nimi'], $horse['sukutaulu']['ema']['url']); ?></a></span> <br>
    <?php echo htmlspecialchars($horse['sukutaulu']['ema']['tiedot']); ?></td>
    <td><span>ei. <?php echo renderLink($horse['sukutaulu']['ema']['isa']['nimi'], $horse['sukutaulu']['ema']['isa']['url']); ?></span> <br>
    <?php echo htmlspecialchars($horse['sukutaulu']['ema']['isa']['tiedot']); ?></td>
    </tr>
<tr>
     <td class="v"><span>ee. <?php echo renderLink($horse['sukutaulu']['ema']['ema']['nimi'], $horse['sukutaulu']['ema']['ema']['url']); ?></a></span><br>
     <?php echo htmlspecialchars($horse['sukutaulu']['ema']['ema']['tiedot']); ?></td></tr>
   </tbody>
</table>
   </div>

<div class="section">
    <h2>Sukuselvitys</h2>
    <p><?php echo nl2br(htmlspecialchars($horse['tekstit']['sukuselvitys'])); ?></p>
</div>

<!-- Jälkeläiset -->
<div class="section table-section">
    <h2>Jälkeläiset</h2>
    <table aling="center">
        <thead><tr>
            <th>Rotu, skp</th>
            <th>Syntymäaika</th>
            <th>Nimi</th>
            <th>Vanhempi</th>
            <th>Meriitit</th>
            </tr>
        <tbody><?php foreach($horse['jalkelaiset'] as $j): ?>
            <tr>
                <td><?php echo htmlspecialchars($j['rotu']); ?>, <?php echo htmlspecialchars($j['skp']); ?></td>
                <td><?php echo htmlspecialchars($j['syntymapaiva']); ?></td>
                <td><?php echo renderLink($j['nimi']['nimi'], $j['nimi']['url']); ?></td>
                <td><?php echo renderLink($j['vanhempi']['nimi'], $j['vanhempi']['url']); ?></td>
                <td><?php echo htmlspecialchars($j['meriitit']); ?></td>
                </tr>
        <?php endforeach; ?>

</tbody>
</table>
</div>

<!-- Kilpailut -->
<div class="section table-section">
    <h2>Kilpailumenestys (<?php echo count($horse['kilpailut']); ?> kpl)</h2>
    <table><thead>
        <tr><th>Päivämäärä</th><th>Paikka</th><th>Luokka</th><th>Sija</th><th>Prosentit</th></tr></thead>
        <tbody><?php foreach($horse['kilpailut'] as $k): ?>
            <tr>
                <td><?php echo htmlspecialchars($k['paivamaara']); ?></td>
                <td><?php echo htmlspecialchars($k['paikka']); ?></td>
                <td><?php echo htmlspecialchars($k['luokka']); ?></td>
                <td><?php echo htmlspecialchars($k['sija']); ?></td>
                <td><?php echo htmlspecialchars($k['prosentit']); ?></td>
            </tr>
        <?php endforeach; ?></tbody>
    </table>
</div>

<!-- Päiväkirja -->
<div class="section">
  <h2>Päiväkirja & Valmennukset</h2>
  <?php if (!empty($horse['tekstit']['paivakirja'])): ?>
      <ul class="paivakirja">
      <?php foreach($horse['tekstit']['paivakirja'] as $entry): ?>
         <li class="entry">
             <div class="header">
                 <div class="pvm"><?php echo htmlspecialchars($entry['pvm']); ?></div>
                 <div class="otsikko"><?php echo htmlspecialchars($entry['otsikko']); ?> | <?php echo htmlspecialchars($entry['tapahtuma']); ?> </div>
             </div>
             <div class="teksti"><?php echo nl2br(htmlspecialchars($entry['merkinta'])); ?></div>
         </li>
      <?php endforeach; ?>
      </ul>
  <?php else: ?>
      <p>Ei merkintöjä.</p>
  <?php endif; ?>
</div>




<footer class="site-footer">
    <div class="footer-copy">
        &copy; <?php echo date("Y"); ?> VRL-15253
    </div>
    <div class="footer-text">
        Tämä on virtuaalihevonen
    </div>
</footer>
</div>
</body>
</html>
