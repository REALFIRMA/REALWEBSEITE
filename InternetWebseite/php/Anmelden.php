<?php session_start(); ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title id="pageTitle">Anmeldung bei deinem Real Konto</title>


    <!-- favicon (relativer Pfad zum Root) -->
    <link rel="icon" type="image/x-icon" href="../logo.ico">

    <link rel="stylesheet" href="../css/Anmelden.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-box">

        <!-- TITEL -->
        <h1 id="mainTitle">Anmeldung bei deinem Real Konto</h1>

        <!-- INFO (wird angezeigt, wenn E-Mail nicht existiert) -->
        <p id="noAccountInfo" style="display:none;text-align:center;color:#ff6e6e;margin-bottom:20px;font-size:18px;">
            Es wurde kein Konto mit dieser E-Mail gefunden.<br>
            Erstelle jetzt ein Konto oder kehre zurück und versuche es erneut!
        </p>

        <!-- ========== STEP 1: EMAIL PRÜFEN ========== -->
        <div id="step1">
            <div class="section-box">
                <p class="section-title">Hast du auf PC oder Mobilgeräten gespielt?</p>

                <label>Anmeldung mit E-Mail-Adresse</label>
                <input type="email" id="email" placeholder="E-Mail-Adresse">

                <button class="glow-login-btn" id="btnCheck">Fortfahren</button>
            </div>

            <div class="section-box bottom-line">
                <span>Bist du zum ersten Mal hier?</span>
                <a id="gotoCreate" style="cursor:pointer">Konto erstellen</a>
            </div>
        </div>

        <!-- ========== STEP 2: GEBURTSDATUM ========== -->
        <div id="step2" style="display:none;">
            <div class="back-btn" id="goBack">← Zurück</div>

            <div class="section-box">
                <h2 class="step-title" style="font-size:28px;margin-bottom:10px;">Geburtsdatum eingeben</h2>

                <p style="color:#d2d2d2;margin-bottom:22px;font-size:18px;">
                    Wir wollen dafür sorgen, dass dein Erlebnis sicher ist.
                </p>

                <label>Geburtsdatum</label>
                <div class="date-row">
                    <select id="tag"><option>Tag</option></select>
                    <select id="monat"><option>Monat</option></select>
                    <select id="jahr"><option>Jahr</option></select>
                </div>

                <button class="glow-login-btn" id="step2Next">Fortfahren</button>
            </div>
        </div>

        <!-- ========== STEP 3: KONTO ERSTELLEN (VOLLSTÄNDIG) ========== -->
        <div id="step3" style="display:none;">
            <div class="back-btn" id="goBackToStep2">← Zurück</div>

            <h2 class="step-title">Registrierung für ein Real Konto</h2>

            <div class="section-box">

                <label>E-Mail-Adresse</label>
                <input type="email" id="reg_email" readonly>

                <label>Geburtsdatum</label>
                <input type="text" id="reg_birth" readonly>

                <div class="name-row">
                    <div class="name-half">
                        <label>Vorname</label>
                        <input type="text" id="vorname" placeholder="Vorname">
                    </div>

                    <div class="name-half">
                        <label>Nachname</label>
                        <input type="text" id="nachname" placeholder="Nachname">
                    </div>
                </div>

                <label>Passwort erstellen</label>
                <input type="password" id="passwort" placeholder="Passwort">

                <label>Anzeigename</label>
                <input type="text" id="anzeigename" placeholder="Anzeigename">

                <label>Land</label>
                <select id="land">
                    <option>Germany</option>
                    <option>Austria</option>
                    <option>Switzerland</option>
                    <option>Other</option>
                </select>

                <div class="check-row">
                    <input type="checkbox" id="agbCheck">
                    <label for="agbCheck">Ich stimme den Nutzungsbedingungen zu.</label>
                </div>

                <div class="check-row">
                    <input type="checkbox" id="privacyCheck">
                    <label for="privacyCheck">Ich stimme der Datenschutzerklärung zu.</label>
                </div>

                <button class="glow-login-btn" id="createAccountBtn">Konto erstellen</button>
            </div>

            <div class="bottom-line" style="margin-top:14px;">
                <span>Du hast bereits ein Konto?</span>
                <a href="Anmelden.php">Anmelden</a>
            </div>
        </div>

        <!-- Footer links (unten in der Box) -->
        <div class="footer-links" style="margin-top:18px;">
            <a href="#">Probleme bei der Anmeldung?</a>
            <a href="#">Datenschutzrichtlinie</a>
        </div>

    </div><!-- /.login-box -->
</div><!-- /.login-wrapper -->

<!-- ========== STEP 1.1: PASSWORT-EINGABE ========== -->
<div id="stepLogin" style="display:none;">
    <div class="back-btn" id="backToEmail">← Zurück</div>

    <h2 class="step-title">Anmeldung</h2>

    <p id="loginEmailInfo" style="color:#cfcfcf; margin-bottom: 20px;">
        Du meldest dich an als <b id="loginEmailDisplay"></b>
    </p>

    <!-- Fehlerbox -->
    <div id="loginError" style="
        display:none;
        background:#2d1b1b;
        border:1px solid #ff6e6e;
        padding:15px;
        border-radius:12px;
        color:#fff;
        margin-bottom:20px;">
        <b>⚠️ E-Mail-Adresse und Passwort stimmen nicht überein</b>
        <p style="margin-top:10px;">
            Wenn du sicher bist, dass die eingegebenen Daten korrekt sind, versuche dein Konto wiederherzustellen.
        </p>
        <a href="PasswortReset.php" style="color:#6cbcff;">Konto wiederherstellen</a>
    </div>

    <label>Passwort</label>
    <div class="pw-box">
        <input type="password" id="loginPw">
        <img id="pwToggle" src="../icons/eye.png" style="width:26px;cursor:pointer;">
    </div>

    <a href="PasswortReset.php" style="color:#6cbcff; display:block; margin-top:8px;">
        Passwort vergessen?
    </a>

    <div class="check-row" style="margin-top:15px;">
        <input type="checkbox" id="rememberMe">
        <label for="rememberMe">Merken für Spiele und Apps, die Real zum Anmelden verwendet</label>
    </div>

    <button class="glow-login-btn" id="loginBtn">Anmelden</button>
</div>

<!-- 2FA Code Eingabe -->
<div id="twoFaPopup" style="display:none;">
    <div class="twoFaBox">
        <h3>Bestätigungscode eingeben</h3>
        <p>Bitte gib den 6-stelligen Code aus deiner Authentifizierungs-App ein:</p>
        <input type="text" id="twoFaCode" maxlength="6" placeholder="XXXXXX">
        <div id="twoFaError" class="error-box" style="display:none;"></div>
        <button id="twoFaSubmit" class="glow-login-btn">Code bestätigen</button>
        <button id="twoFaCancel" class="glow-login-btn" style="margin-top:10px; background:#333; border-color:#555;">Abbrechen</button>
    </div>
</div>


<script src="../js/Anmelden.js"></script>
</body>
</html>
