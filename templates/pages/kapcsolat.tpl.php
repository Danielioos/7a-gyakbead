<link rel="stylesheet" href="<?= BASE_URL ?>/styles/crud.css">
<?php
require __DIR__ . '/../../includes/db.inc.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : '';
    $uzenet = isset($_POST["uzenet"]) ? trim($_POST["uzenet"]) : '';

    if ($email === '' || $uzenet === '') {
        $hiba = "Email és üzenet kötelező!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $hiba = "Hibás email!";
    } else {
        $nev = isset($_SESSION["user"]) ? $_SESSION["user"]["felnev"] : null;

        $stmt = $conn->prepare("INSERT INTO kapcsolat (nev, email, uzenet) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nev, $email, $uzenet);
        $stmt->execute();

        $siker = "Üzenet elküldve!";
    }
}

$adatok = $conn->query("SELECT * FROM kapcsolat ORDER BY id DESC");
?>

<h1>Kapcsolat</h1>

<main>

    <div class="box">
        <?php if (isset($hiba)) echo "<p style='color:red'>" . htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8') . "</p>"; ?>
        <?php if (isset($siker)) echo "<p style='color:green'>" . htmlspecialchars($siker, ENT_QUOTES, 'UTF-8') . "</p>"; ?>

        <form method="POST" onsubmit="return ellenoriz()">
            <input type="text" name="email" id="email" placeholder="Email">
            <br><br>
            <textarea name="uzenet" id="uzenet" placeholder="Üzenet"></textarea>
            <br><br>
            <button class="mentes" type="submit">Küldés</button>
        </form>

        <hr>

        <h3>Beérkezett üzenetek:</h3>

        <?php if ($adatok->num_rows == 0): ?>
            <p>Nincs üzenet</p>
        <?php endif; ?>

        <?php while ($row = $adatok->fetch_assoc()): ?>
            <div class="item">
                <b>
                    <?= empty(trim($row["nev"])) ? "Vendég" : htmlspecialchars($row["nev"], ENT_QUOTES, 'UTF-8') ?>
                </b>
                (<?= htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8') ?>)<br>
                <?= htmlspecialchars($row["uzenet"], ENT_QUOTES, 'UTF-8') ?><br>
                <small><?= htmlspecialchars($row["datum"], ENT_QUOTES, 'UTF-8') ?></small>
            </div>
            <hr>
        <?php endwhile; ?>
    </div>
</main>

<script>
    function ellenoriz() {
        var email = document.getElementById("email").value.trim();
        var uzenet = document.getElementById("uzenet").value.trim();

        if (email === "" || uzenet === "") {
            alert("Email és üzenet kötelező!");
            return false;
        }

        if (email.indexOf("@") === -1) {
            alert("Hibás email!");
            return false;
        }

        return true;
    }
</script>