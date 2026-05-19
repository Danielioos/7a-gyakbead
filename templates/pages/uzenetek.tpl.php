<link rel="stylesheet" href="<?= BASE_URL ?>/styles/crud.css">
<?php
require __DIR__ . '/../../includes/db.inc.php';

$logged = isset($_SESSION["user"]);

if ($logged) {
    $result = $conn->query("SELECT * FROM kapcsolat ORDER BY id DESC");
}
?>

<h1>Beérkezett üzenetek</h1>
<main>
    <div class="box">
        <?php if (!$logged): ?>
            <p style="text-align:center; color:red; font-weight:bold;">
                Ehhez a funkcióhoz be kell jelentkezni!
            </p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Név</th>
                    <th>Email</th>
                    <th>Üzenet</th>
                    <th>Dátum</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= empty(trim($row["nev"])) ? "Vendég" : htmlspecialchars($row["nev"], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row["uzenet"], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row["datum"], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php endif; ?>
    </div>
</main>