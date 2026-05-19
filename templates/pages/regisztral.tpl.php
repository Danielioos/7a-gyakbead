<link rel="stylesheet" href="<?= BASE_URL ?>/styles/regisztral.css">
<div class="container">
    <article>
        <h2>Regisztráció:</h2>

        <?php
        if (isset($_SESSION['reg_hiba'])) {
            echo '<div style="color:#f30101; margin-bottom:15px;">' . htmlspecialchars($_SESSION['reg_hiba'], ENT_QUOTES, 'UTF-8') . '</div>';
            unset($_SESSION['reg_hiba']);
        }
        ?>

        <form action="<?= BASE_URL ?>/index.php?oldal=regisztral" method="POST">
            <input type="text" id="vnev" name="vnev" placeholder="Vezetéknév:" required>
            <br><br>

            <input type="text" id="knev" name="knev" placeholder="Keresztnév:" required>
            <br><br>

            <input type="text" id="felnev" name="felnev" placeholder="Felhasználónév:" required>
            <br><br>

            <div class="password-wrapper">
                <input type="password" id="jelszo" name="jelszo" placeholder="Jelszó:" required>
                <span onclick="togglePassword(event)" class="eye">👁️</span>
            </div>

            <br><br>

            <input type="email" id="email" name="email" placeholder="E-mail:" required>

            <br><br>

            <button type="submit">Küldés</button>
            <button type="reset">Törlés</button>
            <button type="button" onclick="login()" class="buttonbej">Bejelentkezés</button>
        </form>
    </article>

    <aside>
        <img src="<?= BASE_URL ?>/uploads/image2.png" alt="Web programozás">
    </aside>
</div>

<script>
    function login() {
        window.location.href = "<?= BASE_URL ?>/index.php?oldal=belepes";
    }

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