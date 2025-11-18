// ==========================================================
// COOKIE UTILS
// ==========================================================
function setCookie(name, value, days = 1) {
    const d = new Date();
    d.setTime(d.getTime() + days * 86400000);
    document.cookie = `${name}=${value};expires=${d.toUTCString()};path=/;SameSite=Lax`;
}

function getCookie(name) {
    return document.cookie
        .split("; ")
        .find(row => row.startsWith(name + "="))
        ?.split("=")[1] ?? null;
}

// ==========================================================
// GLOBAL STATES
// ==========================================================
let redirectDone = false;
let isAdmin = false;

// ==========================================================
// SAFE FETCH (Timeout + Fail-Safe)
// ==========================================================
async function safeFetch(url, timeout = 3000) {
    const controller = new AbortController();
    const t = setTimeout(() => controller.abort(), timeout);

    try {
        const r = await fetch(url, { signal: controller.signal });
        clearTimeout(t);
        if (!r.ok) throw new Error("HTTP Error");
        return await r.json();
    } catch {
        return { error: true };
    }
}

// ==========================================================
// ADMIN CHECK
// ==========================================================
async function checkAdmin() {
    const c = getCookie("realAdmin");
    if (c !== null) {
        isAdmin = c === "1";
        return;
    }

    const data = await safeFetch("Backend/isAdmin.php");
    isAdmin = data?.admin === true;
    setCookie("realAdmin", isAdmin ? "1" : "0");

    console.log(`ADMIN: ${isAdmin ? "JA" : "NEIN"}`);
}

// ==========================================================
// STATUS CHECK
// ==========================================================
async function checkStatus() {
    if (redirectDone || isAdmin) return;

    const data = await safeFetch("Backend/getStatus.php");
    const s = data?.status ?? "OFFLINE";

    if (s !== "ONLINE") {
        redirectDone = true;
        window.location.href = "/wartungs.php";
    }
}

// ==========================================================
// INIT
// ==========================================================
(async () => {
    await checkAdmin();
    await checkStatus();
    setInterval(checkStatus, 1000);
})();

// ==========================================================
// LOGO CLICK → RELOAD
// ==========================================================
document.querySelector(".nav-logo")?.addEventListener("click", () => {
    location.reload();
});

// ==========================================================
// DROPDOWNS (Smooth Transition + Anti-Flicker)
// ==========================================================
(function setupDropdowns() {
    const components = document.querySelectorAll(
        ".nav-dropdown, .logo-dropdown, .mega-trigger"
    );

    components.forEach(item => {
        const menu = item.querySelector(".dropdown-menu, .mega-menu");
        if (!menu) return;

        let enterT = null;
        let leaveT = null;

        // OPEN
        item.addEventListener("mouseenter", () => {
            clearTimeout(leaveT);
            enterT = setTimeout(() => {
                menu.classList.add("open");
                menu.setAttribute("aria-hidden", "false");
            }, 70);
        });

        // CLOSE
        item.addEventListener("mouseleave", () => {
            clearTimeout(enterT);
            leaveT = setTimeout(() => {
                menu.classList.remove("open");
                menu.setAttribute("aria-hidden", "true");
            }, 220);
        });

        // KEEP OPEN when hovering menu
        menu.addEventListener("mouseenter", () => {
            clearTimeout(leaveT);
            menu.classList.add("open");
        });

        menu.addEventListener("mouseleave", () => {
            leaveT = setTimeout(() => {
                menu.classList.remove("open");
                menu.setAttribute("aria-hidden", "true");
            }, 220);
        });
    });
})();

// ==========================================================
// STORE SLIDESHOW – Titel, Headline, Beschreibung, Preis, Rabatt, Vorbestellen
// ==========================================================

const slideImg = document.getElementById("store-slideshow");
const progressBar = document.querySelector(".slideshow-progress");

const titleBox = document.querySelector(".slide-title");
const headlineBox = document.querySelector(".slide-headline");
const descBox = document.querySelector(".slide-desc");
const featuresBox = document.querySelector(".slide-features");
const sysMinBox = document.querySelector(".sys-min");
const sysRecBox = document.querySelector(".sys-rec");
const priceBox = document.querySelector(".slide-price");
const buttonBox = document.querySelector(".slide-button");

let slideshowImages = [];
let slideIndex = 0;

function getBaseName(fullPath) {
    return fullPath.split("/").pop().split(".")[0];
}

async function loadGameInfo(imageUrl) {
    const base = getBaseName(imageUrl);
    const jsonUrl = `https://192.168.188.185:91/InternetWebseiteBilder/${base}.json`;
    try {
        const res = await fetch(jsonUrl);
        if (!res.ok) throw new Error("JSON fehlt");
        return await res.json();
    } catch {
        return { title:"Bald verfügbar", headline:"", description:"", features:[], price:null };
    }
}

async function showSlide(index) {
    const imgUrl = slideshowImages[index];
    slideImg.src = imgUrl;
    const info = await loadGameInfo(imgUrl);

    titleBox.textContent = info.title || "";
    headlineBox.textContent = info.headline || "";
    descBox.textContent = info.description || "";

    // Features
    featuresBox.innerHTML = "";
    if(info.features && info.features.length > 0){
        info.features.forEach(f => {
            const li = document.createElement("li");
            li.textContent = f;
            featuresBox.appendChild(li);
        });
    }

    // Systemanforderungen
    sysMinBox.textContent = info.system_requirements?.minimum
        ? `CPU: ${info.system_requirements.minimum.cpu}, GPU: ${info.system_requirements.minimum.gpu}, RAM: ${info.system_requirements.minimum.ram}, Speicher: ${info.system_requirements.minimum.storage}`
        : "";
    sysRecBox.textContent = info.system_requirements?.recommended
        ? `CPU: ${info.system_requirements.recommended.cpu}, GPU: ${info.system_requirements.recommended.gpu}, RAM: ${info.system_requirements.recommended.ram}, Speicher: ${info.system_requirements.recommended.storage}`
        : "";

    if (info.price === null) { 
        priceBox.textContent = ""; 
        buttonBox.style.display="none"; 
        return; 
    }

    buttonBox.style.display="block";

    // Button Logik: MERKLISTE, VORBESTELLEN, KOSTENLOS, KAUFEN
    if(info.coming_soon){
        buttonBox.textContent = "MERKLISTE";
        priceBox.textContent = info.release ? `Verfügbar ab: ${info.release}` : "";
        buttonBox.classList.remove("preorder");
    } else if(info.preorder){
        buttonBox.textContent = `JETZT VORBESTELLEN – ${info.price} €`;
        priceBox.textContent = `${info.price} € • Release: ${info.release}`;
        buttonBox.classList.add("preorder");
    } else if(info.price === 0){
        buttonBox.textContent = "KOSTENLOS";
        priceBox.textContent = "Kostenlos";
        buttonBox.classList.remove("preorder");
    } else {
        let priceText = info.price+" €";
        if(info.original_price && info.discount_percent){
            priceText = `${info.price} € (statt ${info.original_price} € – ${info.discount_percent}% Rabatt)`;
        }
        buttonBox.textContent = "KAUFEN";
        priceBox.textContent = priceText;
        buttonBox.classList.remove("preorder");
    }
}

// Slideshow starten – Intervall auf 20 Sekunden
function startSlideshow() {
    if (!slideshowImages.length) return;

    // Erste Slide anzeigen
    showSlide(0);

    // Fortschrittsbalken initial starten
    progressBar.style.transition = "width 20s linear";
    progressBar.style.width = "100%";

    setInterval(() => {
        // Slide wechseln
        slideIndex = (slideIndex + 1) % slideshowImages.length;
        showSlide(slideIndex);

        // Fortschrittsbalken zurücksetzen
        progressBar.style.transition = "none";
        progressBar.style.width = "0%";

        // Forced Reflow, damit Transition sauber startet
        progressBar.offsetWidth;

        // Transition starten
        progressBar.style.transition = "width 20s linear";
        progressBar.style.width = "100%";
    }, 20000); // 20 Sekunden Intervall
}


// Bilder holen
fetch("backend/image-list.php")
    .then(r => r.json())
    .then(list => { 
        if(!Array.isArray(list)) return; 
        slideshowImages = list; 
        startSlideshow(); 
    })
    .catch(e => console.error("Slideshow Fehler:", e));

// Bild klickbar zur Link-Seite
slideImg.onclick = async () => {
    const info = await loadGameInfo(slideshowImages[slideIndex]);
    if(info.link) window.open(info.link, "_blank");
};

// =======================================
// LOGIN STATUS CHECK – NAVBAR AKTUALISIEREN
// =======================================
async function updateUserUI() {
    const userArea = document.getElementById("userArea");
    if (!userArea) return;

    // Cookie + Login prüfen
    const res = await fetch("Backend/getUser.php");
    const data = await res.json();

    if (!data.logged) {
        // Nicht eingeloggt → ANMELDEN Button anzeigen
        userArea.innerHTML = `
            <button class="glow-btn" onclick="window.open('php/Anmelden.php', '_self')">
                ANMELDEN
            </button>
        `;
        return;
    }

    // Eingeloggt → Profil anzeigen
    const name = data.anzeigename;
    const letter = name.charAt(0).toUpperCase();

    userArea.innerHTML = `
        <div class="user-profile" id="profileBtn">
            <div class="user-circle">${letter}</div>
            <span class="user-name">${name}</span>
        </div>

        <div class="user-dropdown" id="userMenu">
            <a>Meine Erfolge</a>
            <a>Real-Belohnungen</a>
            <a>Kontoguthaben</a>
            <a>Gutscheine</a>
            <a>Konto</a>
            <a>Code einlösen</a>
            <a>REAL-Geschenkkarte einlösen</a>
            <a>Wunschliste</a>
            <a class="logout" onclick="logout()">Abmelden</a>
        </div>
    `;

    const btn = document.getElementById("profileBtn");
    const menu = document.getElementById("userMenu");

    // Toggle Dropdown
    btn.onclick = () => {
        menu.style.display = menu.style.display === "flex" ? "none" : "flex";
    };

    // Klick außerhalb → schließen
    document.addEventListener("click", (e) => {
        if (!btn.contains(e.target) && !menu.contains(e.target)) {
            menu.style.display = "none";
        }
    });
}

updateUserUI();

async function logout() {
    await fetch("Backend/logout.php");

    // Cookie löschen
    document.cookie = "real_login=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/";

    window.location.reload();
}
