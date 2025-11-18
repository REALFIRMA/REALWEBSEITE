document.addEventListener("DOMContentLoaded", () => {

    /* ==========================
       ELEMENTE
    ========================== */
    const pageTitle = document.getElementById("pageTitle");
    const mainTitle = document.getElementById("mainTitle");

    const step1 = document.getElementById("step1");
    const stepLogin = document.getElementById("stepLogin");
    const step2 = document.getElementById("step2");
    const step3 = document.getElementById("step3");

    const emailField = document.getElementById("email");
    const btnCheck = document.getElementById("btnCheck");
    const noAcc = document.getElementById("noAccountInfo");

    const gotoCreate = document.getElementById("gotoCreate");
    const goBack = document.getElementById("goBack");
    const goBack2 = document.getElementById("goBackToStep2");
    const backToEmail = document.getElementById("backToEmail");

    const loginEmailInfo = document.getElementById("loginEmailDisplay");
    const loginPw = document.getElementById("loginPw");
    const loginBtn = document.getElementById("loginBtn");
    const loginError = document.getElementById("loginError");

    const pwToggle = document.getElementById("pwToggle");
    const rememberMe = document.getElementById("rememberMe");

    const step2Next = document.getElementById("step2Next");

    const regEmail = document.getElementById("reg_email");
    const regBirth = document.getElementById("reg_birth");
    const regVorname = document.getElementById("vorname");
    const regNachname = document.getElementById("nachname");
    const regPw = document.getElementById("passwort");
    const regAnzeigename = document.getElementById("anzeigename");
    const regLand = document.getElementById("land");

    const agbCheck = document.getElementById("agbCheck");
    const privacyCheck = document.getElementById("privacyCheck");
    const createBtn = document.getElementById("createAccountBtn");


    /* ==========================
       PASSWORT SICHTBAR
    ========================== */
    pwToggle.onclick = () => {
        loginPw.type = loginPw.type === "password" ? "text" : "password";
    };


    /* ==========================
       STEP 1 → STEP 2
    ========================== */
    gotoCreate.onclick = () => {
        mainTitle.textContent = "Registrierung für ein Real Konto";
        pageTitle.textContent = "Registrierung / REAL";

        noAcc.style.display = "none";
        step1.style.display = "none";
        step2.style.display = "block";
    };

    goBack.onclick = () => {
        mainTitle.textContent = "Anmeldung bei deinem Real Konto";
        pageTitle.textContent = "Anmeldung / REAL";

        step2.style.display = "none";
        step1.style.display = "block";
    };

    goBack2.onclick = () => {
        mainTitle.textContent = "Geburtsdatum eingeben";
        step3.style.display = "none";
        step2.style.display = "block";
    };

    backToEmail.onclick = () => {
        stepLogin.style.display = "none";
        step1.style.display = "block";
    };


    /* ==========================
       EMAIL CHECK
    ========================== */
    btnCheck.onclick = async () => {

        let email = emailField.value.trim();
        if (!email) return alert("Bitte E-Mail eingeben!");

        let form = new FormData();
        form.append("email", email);

        let req = await fetch("../Backend/checkEmail.php", {
            method: "POST",
            body: form
        });


        let data = await req.json();

        if (data.status === "new") {
            noAcc.style.display = "block";

            mainTitle.textContent = "Registrierung für ein Real Konto";
            pageTitle.textContent = "Registrierung / REAL";

            step1.style.display = "none";
            step2.style.display = "block";
            return;
        }

        if (data.status === "exists") {

            loginEmailInfo.textContent = email;
            loginPw.value = "";
            loginError.style.display = "none";

            step1.style.display = "none";
            stepLogin.style.display = "block";

            mainTitle.textContent = "Anmeldung";
            pageTitle.textContent = "Anmeldung / REAL";

            document.body.classList.add("step-login-active");
        }
    };


/* ==========================
   PASSWORT CHECK & 2FA
========================== */
loginBtn.onclick = async () => {

    let email = emailField.value.trim();
    let pw = loginPw.value.trim();
    if (!pw) return;

    let form = new FormData();
    form.append("email", email);
    form.append("passwort", pw);

    let req = await fetch("../Backend/logincheck.php", {
        method: "POST",
        body: form
    });

    let data = await req.json();

    if (data.status === "wrong") {
        loginError.style.display = "block";
        return;
    }

    // --------------------------
    // 2FA Code prüfen
    // --------------------------
    if (data.uses2fa === "yes") {

        const twoFaPopup = document.getElementById("twoFaPopup");
        const twoFaCode = document.getElementById("twoFaCode");
        const twoFaSubmit = document.getElementById("twoFaSubmit");
        const twoFaCancel = document.getElementById("twoFaCancel");
        const twoFaError = document.getElementById("twoFaError");

        // Reset Input & Error
        twoFaCode.value = "";
        twoFaError.style.display = "none";

        // Popup anzeigen
        twoFaPopup.style.display = "flex";

        // Submit Button
        twoFaSubmit.onclick = async () => {
            let code = twoFaCode.value.trim();

            if (!code || code.length !== 6) {
                twoFaError.textContent = "Ungültiger Code!";
                twoFaError.style.display = "block";
                return;
            }

            let f2 = new FormData();
            f2.append("email", email);
            f2.append("code", code);

            let req2 = await fetch("../Backend/verify2fa.php", {
                method: "POST",
                body: f2
            });

            let res2 = await req2.json();

            if (res2.status !== "ok") {
                twoFaError.textContent = "Falscher Code!";
                twoFaError.style.display = "block";
                return;
            }

            // Erfolg → Popup schließen & weiterleiten
            twoFaPopup.style.display = "none";
            window.location.href = "../Home.html";
        };

        // Cancel Button
        twoFaCancel.onclick = () => {
            twoFaPopup.style.display = "none";
        };

        return; // wichtig, damit der Rest der Funktion nicht sofort weiterleitet
    }

    // Kein 2FA → direkt weiter
    window.location.href = "../Home.html";
};



    /* ==========================
       STEP 2 → STEP 3
    ========================== */
    step2Next.onclick = () => {

        let tag = document.getElementById("tag").value;
        let monat = document.getElementById("monat").value;
        let jahr = document.getElementById("jahr").value;

        if (tag === "Tag" || monat === "Monat" || jahr === "Jahr")
            return alert("Bitte vollständiges Geburtsdatum auswählen!");

        regEmail.value = emailField.value.trim();
        regBirth.value = `${tag}.${monat}.${jahr}`;
        regAnzeigename.value = emailField.value.split("@")[0];

        step2.style.display = "none";
        step3.style.display = "block";

        mainTitle.textContent = "Registrierung für ein Real Konto";
        pageTitle.textContent = "Registrierung / REAL";
    };


    /* ==========================
       KONTO ERSTELLEN
    ========================== */
    createBtn.onclick = async () => {

        document.querySelector("label[for='agbCheck']").classList.remove("input-error");
        document.querySelector("label[for='privacyCheck']").classList.remove("input-error");

        if (!regVorname.value || !regNachname.value || !regPw.value || !regAnzeigename.value) {
            return alert("Bitte alle Felder ausfüllen!");
        }

        let ok = true;

        if (!agbCheck.checked) {
            document.querySelector("label[for='agbCheck']").classList.add("input-error");
            ok = false;
        }
        if (!privacyCheck.checked) {
            document.querySelector("label[for='privacyCheck']").classList.add("input-error");
            ok = false;
        }

        if (!ok) return;

        let form = new FormData();
        form.append("email", regEmail.value);
        form.append("vorname", regVorname.value);
        form.append("nachname", regNachname.value);
        form.append("passwort", regPw.value);
        form.append("anzeigename", regAnzeigename.value);
        form.append("land", regLand.value);

        let tag = document.getElementById("tag").value;
        let monat = document.getElementById("monat").value;
        let jahr = document.getElementById("jahr").value;

        form.append("geburtsdatum", `${jahr}-${monat}-${tag}`);

        let req = await fetch("../Backend/createAccount.php", {
            method: "POST",
            body: form
        });

        let data = await req.json();

        if (data.status === "ok") {
            window.location.href = "../Home.html";
        } else {
            alert("Fehler: " + data.message);
        }
    };


    /* ==========================
       DROPDOWNS FÜLLEN
    ========================== */
    let tag = document.getElementById("tag");
    let monat = document.getElementById("monat");
    let jahr = document.getElementById("jahr");

    for (let i = 1; i <= 31; i++) tag.innerHTML += `<option>${i}</option>`;
    ["Jan","Feb","Mär","Apr","Mai","Jun","Jul","Aug","Sep","Okt","Nov","Dez"]
        .forEach((m,i)=> monat.innerHTML += `<option value="${i+1}">${m}</option>`);
    for (let y = 2025; y >= 1900; y--) jahr.innerHTML += `<option>${y}</option>`;

});
