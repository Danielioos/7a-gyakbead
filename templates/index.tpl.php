<?php
$logged = isset($_SESSION["user"]);
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReNew KFT</title>
</head>

<body>
<nav>
    <?php foreach ($oldalak as $url => $oldal): ?>
        <?php
        $mutat =
                ($logged && $oldal['menun'][0]) ||
                (!$logged && $oldal['menun'][1]);
        ?>
        <?php if ($mutat && $oldal['szoveg'] !== ''): ?>

            <a href="<?= $url === '/'
                    ? BASE_URL . '/index.php'
                    : BASE_URL . '/index.php?oldal=' . $url ?>">
                <?= htmlspecialchars($oldal['szoveg'], ENT_QUOTES, 'UTF-8') ?>
            </a>

        <?php endif; ?>
    <?php endforeach; ?>
</nav>

<?php if ($logged): ?>
    <div class="belepett">
        Bejelentkezett:
        <?= htmlspecialchars($_SESSION["user"]["vnev"], ENT_QUOTES, 'UTF-8') ?>
        <?= htmlspecialchars($_SESSION["user"]["knev"], ENT_QUOTES, 'UTF-8') ?>
        (<?= htmlspecialchars($_SESSION["user"]["felnev"], ENT_QUOTES, 'UTF-8') ?>)
    </div>
<?php endif; ?>
<main>
    <?php
    include __DIR__ . '/pages/' . $keres['fajl'] . '.tpl.php';
    ?>
</main>

<footer>
    <p>© 2026 - ReNew KFT</p>
</footer>

</body>
</html>