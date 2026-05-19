<link rel="stylesheet" href="<?= BASE_URL ?>/styles/kepek.css">
<?php
require __DIR__ . '/../../includes/db.inc.php';

if (isset($_GET["torles"]) && isset($_SESSION["user"])) {
    $id = intval($_GET["torles"]);
    $stmt = $conn->prepare("SELECT filename, feltolto FROM kepek WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultDel = $stmt->get_result();
    $rowDel = $resultDel->fetch_assoc();

    if ($rowDel && $rowDel["feltolto"] === $_SESSION["user"]["felnev"]) {
        $file = __DIR__ . '/../../uploads/' . $rowDel["filename"];
        if (file_exists($file)) {
            unlink($file);
        }
        $stmt = $conn->prepare("DELETE FROM kepek WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: " . BASE_URL . "/index.php?oldal=kepek");
    exit();
}

if (isset($_POST["feltolt"]) && isset($_SESSION["user"])) {
    $file = isset($_FILES["kep"]) ? $_FILES["kep"] : null;
    if ($file && $file["error"] === 0) {
        $filename = time() . "_" . basename($file["name"]);
        $target = __DIR__ . '/../../uploads/' . $filename;
        move_uploaded_file($file["tmp_name"], $target);
        chmod($target, 0777);
        $stmt = $conn->prepare("INSERT INTO kepek (filename, feltolto) VALUES (?, ?)");
        $stmt->bind_param("ss", $filename, $_SESSION["user"]["felnev"]);
        $stmt->execute();
    }
}

$result = $conn->query("SELECT * FROM kepek ORDER BY id DESC");
?>

<h2 style="text-align:center;">Képgaléria</h2>

<?php if (isset($_SESSION["user"])): ?>
    <form method="POST" enctype="multipart/form-data" style="text-align:center; margin:20px;">
        <input type="file" name="kep" required>
        <button type="submit" name="feltolt">Feltöltés</button>
    </form>
<?php else: ?>
    <p style="text-align:center; color:red;">Csak bejelentkezve tölthetsz fel képet!</p>
<?php endif; ?>

<div class="galeria">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="kep">
            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($row["filename"], ENT_QUOTES, 'UTF-8') ?>" alt="">
            <p><?= htmlspecialchars($row["feltolto"], ENT_QUOTES, 'UTF-8') ?></p>

            <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["felnev"] === $row["feltolto"]): ?>
                <a
                        href="<?= BASE_URL ?>/index.php?oldal=kepek&torles=<?= intval($row["id"]) ?>"
                        onclick="return confirm('Biztos törlöd?')"
                        class="torles"
                >
                    TÖRLÉS
                </a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>