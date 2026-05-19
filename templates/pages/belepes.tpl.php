<link rel="stylesheet" href="<?= BASE_URL ?>/styles/regisztral.css">
<div class="container">
    <article>
        <h2>Bejelentkezés:</h2>

        <?php
        if (isset($_SESSION['login_hiba'])) {
            echo '<div style="color:#f30101; margin-bottom:15px;">' . htmlspecialchars($_SESSION['login_hiba'], ENT_QUOTES, 'UTF-8') . '</div>';
            unset($_SESSION['login_hiba']);
        }

        if (isset($_SESSION['reg_siker'])) {
            echo '<div style="color:green; margin-bottom:15px;">' . htmlspecialchars($_SESSION['reg_siker'], ENT_QUOTES, 'UTF-8') . '</div>';
            unset($_SESSION['reg_siker']);
        }
        ?>

        <form action="<?= BASE_URL ?>/index.php?oldal=belep" method="POST">
            <input type="text" name="felnev" placeholder="Felhasználónév:" required>
            <br><br>

            <div class="password-wrapper">
                <input type="password" id="jelszo" name="jelszo" placeholder="Jelszó:" required>
                <span onclick="togglePassword(event)" class="eye">👁️</span>
            </div>

            <br><br>

            <button type="submit">Küldés</button>
            <button type="button" class="buttonbej" onclick="window.location.href='<?= BASE_URL ?>/index.php?oldal=regisztral'">Regisztráció</button>
        </form>
    </article>

    <aside>
        <img src="<?= BASE_URL ?>/uploads/image2.png" alt="Web programozás">
    </aside>
</div>

<script>
    function togglePassword(e) {
        e.preventDefault();

        var input = document.getElementById("jelszo");
        if (input.type === "password") {
            input.type = "text";
        } else {
            input.type = "password";
        }
    }
</script>