
"use strict";

/* ==========================================
   MISI SATWA BANUA - BAKAWAN
   GAME FOOD DROP
========================================== */

document.addEventListener("DOMContentLoaded", function () {

    /* ==========================================
       01. KONFIGURASI DASAR
    ========================================== */

    const config = window.FOOD_DROP_CONFIG || {};

    const ASSET_BASE =
        config.assetBase || "/assets/food-drop";

    const VIDEOS = config.videos || {};

    const STORAGE_KEY = "bakawan-misi-satwa-banua-v1";

    const $ = (id) => document.getElementById(id);

    const asset = (path) =>
        `${ASSET_BASE.replace(/\/$/, "")}/${path}`;

    const app = $("foodDropApp");

    if (!app) return;


    /* ==========================================
       02. DATA OBJEK PERMAINAN
    ========================================== */

    const OBJECTS = {

        "ikan-kecil": {
            name: "Ikan Kecil",
            image: "ikan-kecil.png"
        },

        "udang": {
            name: "Udang",
            image: "udang.png"
        },

        "katak-kecil": {
            name: "Katak Kecil",
            image: "katak-kecil.png"
        },

        "nyamuk": {
            name: "Nyamuk",
            image: "nyamuk.png"
        },

        "lalat": {
            name: "Lalat",
            image: "lalat.png"
        },

        "jangkrik": {
            name: "Jangkrik",
            image: "jangkrik.png"
        },

        "capung": {
            name: "Capung",
            image: "capung.png"
        },

        "larva": {
            name: "Larva",
            image: "larva.png"
        },

        "plankton": {
            name: "Plankton",
            image: "plankton.png"
        },

        "biji-bijian": {
            name: "Biji-bijian",
            image: "biji-bijian.png"
        },

        "tumbuhan-air": {
            name: "Tumbuhan Air",
            image: "tumbuhan-air.png"
        },

        "batu": {
            name: "Batu",
            image: "batu.png"
        },

        "botol-plastik": {
            name: "Botol Plastik",
            image: "botol-plastik.png"
        },

        "kantong-plastik": {
            name: "Kantong Plastik",
            image: "kantong-plastik.png"
        },

        "kaleng": {
            name: "Kaleng",
            image: "kaleng.png"
        },

        "pecahan-kaca": {
            name: "Pecahan Kaca",
            image: "pecahan-kaca.png"
        },

        "sampah": {
            name: "Sampah",
            image: "sampah.png"
        }

    };


    /* ==========================================
       03. OBJEK BERBAHAYA
    ========================================== */

    const HAZARDS = [

        "batu",
        "botol-plastik",
        "kantong-plastik",
        "kaleng",
        "pecahan-kaca",
        "sampah"

    ];


    /* ==========================================
       04. DATA KARAKTER
    ========================================== */

    const CHARACTERS = {

        bangau: {

            id: "bangau",

            name: "Bangau",

            price: 0,

            image: "bangau.png",

            eating: "bangau-makan.png",

            habitat:
                "Sungai, rawa, sawah, dan perairan dangkal.",

            description:
                "Bangau merupakan burung berkaki panjang yang mencari makanan di sekitar perairan. Bangau membantu menjaga keseimbangan ekosistem dengan memangsa hewan-hewan kecil.",

            food: [
                "ikan-kecil",
                "udang",
                "katak-kecil"
            ],

            danger: [...HAZARDS],

            role: "Konsumen pemakan hewan"

        },

        katak: {

            id: "katak",

            name: "Katak",

            price: 150,

            image: "katak.png",

            eating: "katak-makan.png",

            habitat:
                "Rawa, kolam, sawah, dan tepian sungai.",

            description:
                "Katak merupakan hewan amfibi yang dapat hidup di lingkungan darat dan perairan. Katak membantu mengendalikan populasi serangga di lingkungan sekitarnya.",

            food: [
                "nyamuk",
                "lalat",
                "jangkrik",
                "capung"
            ],

            danger: [...HAZARDS],

            role: "Konsumen pemakan serangga"

        },

        ikan: {

            id: "ikan",

            name: "Ikan",

            price: 300,

            image: "ikan.png",

            eating: "ikan-makan.png",

            habitat:
                "Sungai, rawa, kolam, dan perairan tawar.",

            description:
                "Ikan hidup di dalam air dan bernapas menggunakan insang. Dalam permainan ini, karakter ikan memakan organisme kecil yang hidup di perairan.",

            food: [
                "plankton",
                "larva"
            ],

            danger: [...HAZARDS],

            role: "Konsumen dalam ekosistem air"

        },

        bebek: {

            id: "bebek",

            name: "Bebek",

            price: 500,

            image: "bebek.png",

            eating: "bebek-makan.png",

            habitat:
                "Rawa, sawah, kolam, dan tepian sungai.",

            description:
                "Bebek merupakan unggas yang dapat mencari makanan di darat maupun di air. Bebek dapat memakan tumbuhan dan hewan kecil.",

            food: [
                "biji-bijian",
                "tumbuhan-air",
                "larva"
            ],

            danger: [...HAZARDS],

            role: "Konsumen omnivora"

        },

        biawak: {

            id: "biawak",

            name: "Biawak",

            price: 750,

            image: "biawak.png",

            eating: "biawak-makan.png",

            habitat:
                "Tepian sungai, rawa, dan kawasan lahan basah.",

            description:
                "Biawak merupakan reptil yang dapat hidup di sekitar perairan. Biawak berperan sebagai predator yang memangsa berbagai hewan kecil.",

            food: [
                "ikan-kecil",
                "katak-kecil",
                "udang"
            ],

            danger: [...HAZARDS],

            role: "Predator dalam ekosistem"

        }

    };


    /* ==========================================
       05. DATA MISI
    ========================================== */

    const MISSIONS = [

        {

            id: 1,

            title: "Kenali Lingkungan",

            description:
                "Kenali makanan yang sesuai dengan karaktermu. Tangkap makanan yang benar, kumpulkan koin, dan hindari benda berbahaya.",

            foodTarget: 10,

            quizTarget: 2,

            speed: 115,

            spawnInterval: 1250,

            fact:
                "Komponen biotik merupakan makhluk hidup, sedangkan komponen abiotik merupakan unsur tak hidup dalam ekosistem.",

            video: "misi-1"

        },

        {

            id: 2,

            title: "Hubungan dalam Ekosistem",

            description:
                "Pelajari hubungan antara makhluk hidup melalui makanan yang ditangkap. Objek akan jatuh lebih cepat daripada misi sebelumnya.",

            foodTarget: 15,

            quizTarget: 3,

            speed: 155,

            spawnInterval: 1000,

            fact:
                "Rantai makanan menunjukkan perpindahan energi dari satu organisme ke organisme lainnya.",

            video: "misi-2"

        },

        {

            id: 3,

            title: "Jaga Keseimbangan Alam",

            description:
                "Tangkap lebih banyak makanan dan hindari sampah yang mencemari lingkungan. Buktikan bahwa kamu mampu menjaga keseimbangan ekosistem lahan basah.",

            foodTarget: 20,

            quizTarget: 4,

            speed: 195,

            spawnInterval: 800,

            fact:
                "Menjaga kebersihan sungai dan rawa membantu melindungi habitat serta kelangsungan hidup berbagai satwa.",

            video: "misi-3"

        }

    ];


    /* ==========================================
       06. DATA PERTANYAAN EDUKASI
    ========================================== */

    const QUESTIONS = {

        1: [

            {
                question:
                    "Manakah yang termasuk komponen biotik?",

                options: [
                    "Batu",
                    "Air",
                    "Ikan",
                    "Cahaya matahari"
                ],

                answer: 2,

                explanation:
                    "Ikan merupakan makhluk hidup sehingga termasuk komponen biotik."
            },

            {
                question:
                    "Air sungai termasuk komponen apa?",

                options: [
                    "Biotik",
                    "Abiotik",
                    "Produsen",
                    "Konsumen"
                ],

                answer: 1,

                explanation:
                    "Air merupakan komponen abiotik karena bukan makhluk hidup."
            },

            {
                question:
                    "Mengapa tumbuhan termasuk komponen biotik?",

                options: [
                    "Karena dapat tumbuh",
                    "Karena tidak hidup",
                    "Karena terbuat dari batu",
                    "Karena tidak membutuhkan air"
                ],

                answer: 0,

                explanation:
                    "Tumbuhan merupakan makhluk hidup yang dapat tumbuh dan berkembang."
            },

            {
                question:
                    "Manakah contoh komponen abiotik?",

                options: [
                    "Katak",
                    "Bangau",
                    "Bebek",
                    "Tanah"
                ],

                answer: 3,

                explanation:
                    "Tanah merupakan komponen tak hidup dalam ekosistem."
            }

        ],

        2: [

            {
                question:
                    "Apa peran tumbuhan dalam rantai makanan?",

                options: [
                    "Produsen",
                    "Konsumen",
                    "Predator",
                    "Sampah"
                ],

                answer: 0,

                explanation:
                    "Tumbuhan merupakan produsen karena dapat membuat makanannya sendiri melalui fotosintesis."
            },

            {
                question:
                    "Bangau yang memakan ikan berperan sebagai apa?",

                options: [
                    "Produsen",
                    "Konsumen",
                    "Komponen abiotik",
                    "Cahaya matahari"
                ],

                answer: 1,

                explanation:
                    "Bangau merupakan konsumen karena memperoleh energi dengan memakan organisme lain."
            },

            {
                question:
                    "Manakah urutan rantai makanan yang tepat?",

                options: [
                    "Bangau → tumbuhan → serangga",
                    "Katak → tumbuhan → serangga",
                    "Tumbuhan → serangga → katak → bangau",
                    "Batu → bangau → air"
                ],

                answer: 2,

                explanation:
                    "Energi berpindah dari tumbuhan kepada serangga, kemudian katak dan bangau."
            },

            {
                question:
                    "Apa yang dapat terjadi jika populasi serangga berkurang drastis?",

                options: [
                    "Katak memperoleh lebih banyak makanan",
                    "Semua tumbuhan mati",
                    "Air berubah menjadi batu",
                    "Katak dapat kekurangan makanan"
                ],

                answer: 3,

                explanation:
                    "Katak yang memakan serangga dapat mengalami kekurangan makanan."
            }

        ],

        3: [

            {
                question:
                    "Mengapa sampah plastik berbahaya bagi hewan air?",

                options: [
                    "Karena dapat tertelan oleh hewan",
                    "Karena menjadi makanan sehat",
                    "Karena membuat air bersih",
                    "Karena menghasilkan oksigen"
                ],

                answer: 0,

                explanation:
                    "Sampah plastik dapat tertelan oleh hewan dan mencemari habitatnya."
            },

            {
                question:
                    "Bagaimana cara menjaga kebersihan sungai?",

                options: [
                    "Membuang sampah ke sungai",
                    "Membuang sampah pada tempatnya",
                    "Membuang minyak ke air",
                    "Menebang semua pohon"
                ],

                answer: 1,

                explanation:
                    "Membuang sampah pada tempatnya membantu mencegah pencemaran sungai."
            },

            {
                question:
                    "Mengapa habitat lahan basah perlu dilestarikan?",

                options: [
                    "Agar semua hewan pergi",
                    "Agar sungai dipenuhi sampah",
                    "Karena menjadi tempat hidup berbagai organisme",
                    "Karena tidak memiliki manfaat"
                ],

                answer: 2,

                explanation:
                    "Lahan basah menyediakan tempat hidup dan sumber makanan bagi berbagai organisme."
            },

            {
                question:
                    "Apa tindakan yang membantu menjaga keseimbangan ekosistem?",

                options: [
                    "Menangkap semua ikan",
                    "Membuang plastik ke rawa",
                    "Merusak habitat hewan",
                    "Melindungi habitat dan menjaga kebersihan"
                ],

                answer: 3,

                explanation:
                    "Melindungi habitat dan menjaga kebersihan membantu mempertahankan keseimbangan ekosistem."
            },

            {
                question:
                    "Apa manfaat tumbuhan air bagi ekosistem?",

                options: [
                    "Menyediakan habitat bagi organisme tertentu",
                    "Menghasilkan sampah plastik",
                    "Menghilangkan semua hewan",
                    "Mengubah air menjadi tanah"
                ],

                answer: 0,

                explanation:
                    "Tumbuhan air dapat menyediakan tempat berlindung dan sumber makanan bagi organisme tertentu."
            }

        ]

    };


    /* ==========================================
       07. PENYIMPANAN DATA PEMAIN
    ========================================== */

    function defaultProfile() {

        return {

            name: "",

            className: "",

            coins: 0,

            bestScore: 0,

            owned: ["bangau"],

            selected: "bangau",

            completedMissions: 0,

            tutorialSeen: false,

            history: []

        };

    }


    function loadStorage() {

        try {

            const raw = localStorage.getItem(STORAGE_KEY);

            const saved = raw ? JSON.parse(raw) : {};

            return {

                activePlayer:
                    saved.activePlayer || "",

                players:
                    saved.players || {},

                music:
                    saved.music === true,

                volume:
                    typeof saved.volume === "number"
                        ? Math.max(0, Math.min(1, saved.volume))
                        : 0.4

            };

        } catch (error) {

            console.warn(
                "Penyimpanan tidak dapat dibaca.",
                error
            );

            return {

                activePlayer: "",

                players: {},

                music: false,

                volume: 0.4

            };

        }

    }


    let storage = loadStorage();

    let profile = defaultProfile();


    function restoreProfile() {

        const saved =
            storage.players[storage.activePlayer];

        if (saved) {

            profile = {

                ...defaultProfile(),

                ...saved

            };

            if (!Array.isArray(profile.owned)) {

                profile.owned = ["bangau"];

            }

            profile.owned = profile.owned.filter(
                (id) => Boolean(CHARACTERS[id])
            );

            if (!profile.owned.includes("bangau")) {

                profile.owned.unshift("bangau");

            }

            if (
                !CHARACTERS[profile.selected] ||
                !profile.owned.includes(profile.selected)
            ) {

                profile.selected = "bangau";

            }

            profile.coins = Math.max(
                0,
                Number(profile.coins) || 0
            );

            if (!Array.isArray(profile.history)) {

                profile.history = [];

            }

        }

    }


    restoreProfile();


    function saveStorage() {

        if (storage.activePlayer) {

            storage.players[storage.activePlayer] =
                profile;

        }

        try {

            localStorage.setItem(
                STORAGE_KEY,
                JSON.stringify(storage)
            );

        } catch (error) {

            console.warn(
                "Data permainan gagal disimpan.",
                error
            );

        }

    }


    /* ==========================================
       08. STATE PERMAINAN
    ========================================== */

    let currentScreen = "home";

    let characterMode = "collection";

    let detailCharacter = "bangau";

    let detailOrigin = "collection";

    let tutorialMode = "start";

    let pendingIdentityAction = null;

    let missionIndex = 0;

    let missionScore = 0;

    let totalScore = 0;

    let missionCoins = 0;

    let totalCoins = 0;

    let lives = 3;

    let foodCaught = 0;

    let quizAnswered = 0;

    let quizCorrect = 0;

    let totalQuizCorrect = 0;

    let totalQuizAnswered = 0;

    let totalFoodCaught = 0;

    let nextQuizAt = 0;

    let questionQueue = [];

    let fallingItems = [];

    let running = false;

    let paused = false;

    let missionSettled = false;
    let missionAttemptId = null;
    let missionSaving = false;

    let animationId = null;

    let lastTime = 0;

    let spawnTimer = 0;

    let playerX = 0;

    let movementDirection = 0;

    let messageTimer = null;

    let eatingTimer = null;

    let pointerActive = false;


    /* ==========================================
       09. AUDIO DAN MUSIK
    ========================================== */

    const audio = {

        background: new Audio(
            asset("sound/background-music.wav")
        ),

        catch: new Audio(
            asset("sound/catch.wav")
        ),

        click: new Audio(
            asset("sound/click.wav")
        ),

        coin: new Audio(
            asset("sound/coin.wav")
        ),

        wrong: new Audio(
            asset("sound/wrong.wav")
        ),

        unlock: new Audio(
            asset("sound/unlock.wav")
        ),

        gameOver: new Audio(
            asset("sound/game-over.wav")
        )

    };


    audio.background.loop = true;


    function applyVolume() {

        Object.values(audio).forEach((sound) => {

            sound.volume = storage.volume;

        });

        audio.background.volume =
            storage.volume * 0.65;

    }


    applyVolume();


    function playSound(name) {

        if (!audio[name]) return;

        try {

            audio[name].currentTime = 0;

            audio[name].play().catch(() => { });

        } catch (error) {

            console.warn("Audio tidak tersedia.");

        }

    }


    function syncMusic() {

        if (storage.music) {

            audio.background.play().catch(() => { });

        } else {

            audio.background.pause();

        }

        $("musicIcon").src = asset(

            storage.music

                ? "ui/musik-on.png"

                : "ui/musik-off.png"

        );

        $("musicToggle").setAttribute(

            "aria-pressed",

            String(storage.music)

        );

    }


    function toggleMusic() {

        storage.music = !storage.music;

        syncMusic();

        saveStorage();

    }


    $("musicToggle").addEventListener(
        "click",
        toggleMusic
    );


    document.addEventListener("pointerdown", () => {

        if (
            storage.music &&
            audio.background.paused
        ) {

            syncMusic();

        }

    });


    app.addEventListener("click", (event) => {

        if (event.target.closest("button")) {

            playSound("click");

        }

    });


    /* ==========================================
       10. BACKGROUND OTOMATIS BERDASARKAN JAM
    ========================================== */

    function updateTimeBackground() {

        const now = new Date();

        const hour = now.getHours();

        const minute = String(
            now.getMinutes()
        ).padStart(2, "0");

        const hourText = String(
            hour
        ).padStart(2, "0");

        let period;

        let label;


        if (hour >= 5 && hour < 15) {

            period = "siang";

            label = hour < 11

                ? "Pagi"

                : "Siang";

        } else {

            period = "sore";

            label = hour >= 15 && hour < 18

                ? "Sore"

                : "Malam";

        }


        app.dataset.time = period;

        app.dataset.period = period;


        $("timeLabel").textContent =
            `${label} • ${hourText}.${minute}`;


        app.style.setProperty(

            "--fd-background",

            `url("${asset(
                `bg/background-${period}.png`
            )}")`

        );

    }


    updateTimeBackground();

    setInterval(updateTimeBackground, 30000);


    /* ==========================================
       11. NAVIGASI SCREEN
    ========================================== */

    function showScreen(id) {

        app.querySelectorAll(".fd-screen")
            .forEach((screen) => {

                screen.hidden = screen.id !== id;

            });


        app.querySelectorAll("video")
            .forEach((video) => {

                if (
                    !video.closest(".fd-screen") ||
                    video.closest(".fd-screen").id !== id
                ) {

                    video.pause();

                }

            });


        currentScreen = id;

        updateWallet();

        window.scrollTo({

            top: 0,

            behavior: "auto"

        });

    }


    function updateWallet() {

        $("wallet").textContent =
            profile.coins;

    }


    function updateHome() {

        const character =
            CHARACTERS[profile.selected] ||
            CHARACTERS.bangau;


        $("homeCharacter").src = asset(
            `characters/${character.image}`
        );

        $("homeCharacter").alt =
            character.name;


        $("bestScore").textContent =
            profile.bestScore;


        $("playerInfo").textContent =
            profile.name

                ? `${profile.name} | Kelas ${profile.className}`

                : "Belum ada pemain";


        updateWallet();

    }


    function goHome() {

        stopGame();

        closeModal();

        updateHome();

        showScreen("home");

    }


    app.querySelectorAll("[data-home]")
        .forEach((button) => {

            button.addEventListener(
                "click",
                goHome
            );

        });


    /* ==========================================
       12. IDENTITAS PEMAIN
    ========================================== */

    function openIdentity(action = "start") {

        pendingIdentityAction = action;

        $("playerName").value =
            profile.name || "";

        $("playerClass").value =
            profile.className || "";

        showScreen("identity");

    }


    $("identityForm").addEventListener(

        "submit",

        function (event) {

            event.preventDefault();


            const name =
                $("playerName").value.trim();

            const className =
                $("playerClass").value.trim();


            if (!name || !className) {

                notify(

                    "Identitas Belum Lengkap",

                    "Silakan isi nama lengkap dan kelas terlebih dahulu."

                );

                return;

            }


            const key = JSON.stringify([

                name.toLowerCase(),

                className.toLowerCase()

            ]);


            storage.activePlayer = key;


            profile = {

                ...defaultProfile(),

                ...(storage.players[key] || {}),

                name,

                className

            };


            restoreProfile();

            profile.name = name;

            profile.className = className;


            saveStorage();

            updateHome();


            const action = pendingIdentityAction;

            pendingIdentityAction = null;


            if (action === "start") {

                beginStartFlow();

            } else if (action === "shop") {

                openCharacters("shop");

            } else if (action === "collection") {

                openCharacters("collection");

            } else {

                goHome();

            }

        }

    );


    $("changePlayerButton").addEventListener(

        "click",

        () => openIdentity("home")

    );


    /* ==========================================
       13. VIDEO TUTORIAL
    ========================================== */

    function getVideoUrl(key) {

        const aliases = {

            tutorial: [
                "tutorial",
                "tutorial-bangau",
                "tutorial_umum",
                "general"
            ],

            "misi-1": [
                "misi-1",
                "misi1",
                "mission1",
                "mission_1"
            ],

            "misi-2": [
                "misi-2",
                "misi2",
                "mission2",
                "mission_2"
            ],

            "misi-3": [
                "misi-3",
                "misi3",
                "mission3",
                "mission_3"
            ]

        };


        const keys = aliases[key] || [key];


        for (const item of keys) {

            const value = VIDEOS[item];

            if (typeof value === "string" && value) {

                return value;

            }

            if (
                value &&
                typeof value.url === "string"
            ) {

                return value.url;

            }

        }


        return null;

    }


    function renderVideo(containerId, key) {

        const container = $(containerId);

        container.replaceChildren();


        function showPlaceholder() {

            container.replaceChildren();


            const placeholder =
                document.createElement("div");

            placeholder.className =
                "fd-video-placeholder";


            const icon =
                document.createElement("i");

            icon.className =
                "bi bi-play-circle-fill";


            const title =
                document.createElement("strong");

            title.textContent =
                "Video Tutorial";


            const text =
                document.createElement("p");

            text.textContent =
                "Video belum tersedia. Kamu tetap dapat mempelajari petunjuk permainan yang ada di bawah ini.";


            placeholder.append(
                icon,
                title,
                text
            );

            container.appendChild(placeholder);

        }


        const url = getVideoUrl(key);


        if (!url) {

            showPlaceholder();

            return;

        }


        const video =
            document.createElement("video");


        video.src = url;

        video.controls = true;

        video.preload = "metadata";

        video.playsInline = true;


        video.addEventListener(
            "error",
            showPlaceholder,
            { once: true }
        );


        video.addEventListener("play", () => {

            audio.background.pause();

        });


        video.addEventListener("pause", () => {

            if (storage.music) syncMusic();

        });


        video.addEventListener("ended", () => {

            if (storage.music) syncMusic();

        });


        container.appendChild(video);

    }


    function openTutorial(mode = "start") {

        tutorialMode = mode;

        renderVideo(
            "tutorialVideo",
            "tutorial"
        );

        showScreen("tutorial");

    }


    $("tutorialButton").addEventListener(

        "click",

        () => openTutorial("help")

    );


    $("tutorialBack").addEventListener(

        "click",

        goHome

    );


    $("tutorialContinue").addEventListener(

        "click",

        function () {

            profile.tutorialSeen = true;

            saveStorage();


            if (tutorialMode === "help") {

                goHome();

            } else {

                openCharacters("select");

            }

        }

    );


    function beginStartFlow() {

        if (!profile.name) {

            openIdentity("start");

            return;

        }

        openTutorial("start");

    }


    $("startButton").addEventListener(

        "click",

        beginStartFlow

    );


    /* ==========================================
       14. HALAMAN KOLEKSI DAN TOKO KARAKTER
    ========================================== */

    function openCharacters(mode = "collection") {

        characterMode = mode;


        const titles = {

            collection: "Koleksi Karakter",

            shop: "Toko Karakter",

            select: "Pilih Karaktermu"

        };


        $("characterTitle").textContent =
            titles[mode];


        $("characterSubtitle").textContent =

            `${profile.owned.length} dari ` +

            `${Object.keys(CHARACTERS).length} ` +

            "karakter telah dimiliki.";


        renderCharacters();

        showScreen("characters");

    }


    $("collectionButton").addEventListener(

        "click",

        () => openCharacters("collection")

    );


    $("shopButton").addEventListener(

        "click",

        () => openCharacters("shop")

    );


    $("openShop").addEventListener(

        "click",

        () => openCharacters("shop")

    );


    function createButton(
        text,
        className,
        action
    ) {

        const button =
            document.createElement("button");


        button.type = "button";

        button.className =
            `fd-btn ${className}`;

        button.textContent = text;


        button.addEventListener(
            "click",
            action
        );


        return button;

    }


    function renderCharacters() {

        const grid = $("characterGrid");

        grid.replaceChildren();


        Object.values(CHARACTERS)
            .forEach((character) => {


                const owned =
                    profile.owned.includes(
                        character.id
                    );


                const selected =
                    profile.selected === character.id;


                const card =
                    document.createElement("article");


                card.className =
                    "fd-character-card";


                if (selected) {

                    card.classList.add("selected");

                }


                if (!owned) {

                    card.classList.add("locked");


                    const lock =
                        document.createElement("img");


                    lock.className = "fd-lock";

                    lock.src = asset(
                        "ui/gembok.png"
                    );

                    lock.alt = "Terkunci";


                    card.appendChild(lock);

                }


                const image =
                    document.createElement("img");


                image.className =
                    "fd-character-image";


                image.src = asset(

                    `characters/${character.image}`

                );


                image.alt = character.name;


                const title =
                    document.createElement("h3");

                title.textContent =
                    character.name;


                const status =
                    document.createElement("p");


                status.textContent =

                    selected

                        ? "Sedang Digunakan"

                        : owned

                            ? "Sudah Dimiliki"

                            : "Terkunci";


                const price =
                    document.createElement("div");

                price.className = "fd-price";


                const coin =
                    document.createElement("img");

                coin.src = asset("ui/koin.png");

                coin.alt = "Koin";


                const amount =
                    document.createElement("span");


                amount.textContent =

                    character.price === 0

                        ? "Gratis"

                        : String(character.price);


                price.append(coin, amount);


                const actions =
                    document.createElement("div");


                actions.className =
                    "fd-character-actions";


                const detailButton = createButton(

                    "Lihat Detail",

                    "fd-secondary fd-detail-btn",

                    () => openCharacterDetail(
                        character.id
                    )

                );


                const mainButton = createButton(

                    owned

                        ? characterMode === "select"

                            ? "Pilih Karakter"

                            : selected

                                ? "Digunakan"

                                : "Gunakan"

                        : "Buka Karakter",


                    "fd-primary",


                    () => {

                        if (owned) {

                            if (
                                characterMode === "select"
                            ) {

                                openCharacterDetail(
                                    character.id
                                );

                            } else {

                                selectCharacter(
                                    character.id
                                );

                                renderCharacters();

                            }

                        } else {

                            openCharacterDetail(
                                character.id
                            );

                        }

                    }

                );


                actions.append(
                    detailButton,
                    mainButton
                );


                card.append(

                    image,

                    title,

                    status,

                    price,

                    actions

                );


                grid.appendChild(card);

            });

    }


    /* ==========================================
       15. DETAIL KARAKTER
    ========================================== */

    function renderObjectGrid(
        containerId,
        objectIds
    ) {

        const container = $(containerId);

        container.replaceChildren();


        objectIds.forEach((id) => {

            const object = OBJECTS[id];

            if (!object) return;


            const card =
                document.createElement("div");

            card.className =
                "fd-object-card";


            const image =
                document.createElement("img");


            image.src = asset(

                `obstacles/${object.image}`

            );

            image.alt = object.name;


            const label =
                document.createElement("span");

            label.textContent =
                object.name;


            card.append(image, label);

            container.appendChild(card);

        });

    }


    function openCharacterDetail(id) {

        if (!CHARACTERS[id]) return;


        detailCharacter = id;

        detailOrigin = characterMode;


        renderCharacterDetail();

        showScreen("detail");

    }


    function renderCharacterDetail() {

        const character =
            CHARACTERS[detailCharacter];


        const owned =
            profile.owned.includes(
                character.id
            );


        $("detailImage").src = asset(

            `characters/${character.image}`

        );


        $("detailImage").alt =
            character.name;


        $("detailName").textContent =
            character.name;


        $("detailDescription").textContent =

            character.description +

            ` Peran dalam ekosistem: ${character.role}.`;


        $("detailHabitat").textContent =
            character.habitat;


        $("detailStatus").textContent =

            owned

                ? profile.selected === character.id

                    ? "Karakter ini sedang digunakan."

                    : "Karakter sudah dimiliki."

                : "Karakter masih terkunci.";


        const price = $("detailPrice");

        price.replaceChildren();


        const coin =
            document.createElement("img");

        coin.src = asset("ui/koin.png");

        coin.alt = "Koin";


        const priceText =
            document.createElement("span");


        priceText.textContent =

            character.price === 0

                ? "Gratis"

                : `${character.price} Koin`;


        price.append(
            coin,
            priceText
        );


        renderObjectGrid(

            "detailFood",

            character.food

        );


        const unsuitableFoods =
            Object.keys(OBJECTS).filter(

                (id) =>

                    !character.food.includes(id) &&

                    !HAZARDS.includes(id)

            );


        renderObjectGrid(

            "detailDanger",

            [

                ...character.danger,

                ...unsuitableFoods

            ]

        );


        $("detailPlay").textContent =

            owned

                ? detailOrigin === "select"

                    ? "Lanjutkan"

                    : "Gunakan Karakter"

                : `Buka Karakter (${character.price} Koin)`;

    }


    $("detailBack").addEventListener(

        "click",

        () => openCharacters(detailOrigin)

    );


    $("detailPlay").addEventListener(

        "click",

        function () {

            const character =
                CHARACTERS[detailCharacter];


            if (
                !profile.owned.includes(character.id)
            ) {

                purchaseCharacter(character.id);

                return;

            }


            selectCharacter(character.id);


            if (detailOrigin === "select") {

                startAdventure();

            } else {

                renderCharacterDetail();

                notify(

                    "Karakter Dipilih",

                    `${character.name} sekarang menjadi karakter yang kamu gunakan.`

                );

            }

        }

    );


    function selectCharacter(id) {

        if (!profile.owned.includes(id)) {

            return false;

        }


        profile.selected = id;

        saveStorage();

        updateHome();


        return true;

    }


    /* ==========================================
       16. PEMBELIAN KARAKTER
    ========================================== */

    function purchaseCharacter(id) {

        const character = CHARACTERS[id];

        if (!character) return;


        if (!profile.name) {

            notify(

                "Isi Identitas Pemain",

                "Isi nama dan kelas sebelum membeli karakter.",

                () => openIdentity("shop")

            );

            return;

        }


        if (profile.owned.includes(id)) {

            notify(

                "Sudah Dimiliki",

                "Karakter ini sudah menjadi milikmu."

            );

            return;

        }


        if (profile.coins < character.price) {

            playSound("wrong");


            const shortage =
                character.price - profile.coins;


            notify(

                "Koin Belum Cukup",

                `Kamu masih membutuhkan ${shortage} koin untuk membuka karakter ${character.name}. Yuk, bermain dan kumpulkan lebih banyak koin!`

            );

            return;

        }


        const content =
            document.createElement("div");


        const image =
            document.createElement("img");

        image.className =
            "fd-purchase-image";

        image.src = asset(

            `characters/${character.image}`

        );

        image.alt = character.name;


        const text =
            document.createElement("p");


        text.textContent =

            `Buka karakter ${character.name} ` +

            `dengan ${character.price} koin?`;


        const price =
            document.createElement("div");


        price.className =
            "fd-purchase-price";


        price.textContent =
            `${character.price} Koin`;


        const balance =
            document.createElement("p");


        balance.textContent =

            `Sisa koin setelah pembelian: ` +

            `${profile.coins - character.price}`;


        content.append(

            image,

            text,

            price,

            balance

        );


        showModal(

            "Konfirmasi Pembelian",

            content,

            [

                {

                    label: "Batal",

                    secondary: true,

                    action: closeModal

                },

                {

                    label: "Beli Karakter",

                    action: function () {


                        if (
                            profile.owned.includes(id)
                        ) {

                            closeModal();

                            return;

                        }


                        if (
                            profile.coins < character.price
                        ) {

                            closeModal();

                            notify(

                                "Koin Belum Cukup",

                                "Kumpulkan lebih banyak koin."

                            );

                            return;

                        }


                        profile.coins -=
                            character.price;


                        profile.owned.push(id);


                        saveStorage();

                        updateWallet();

                        playSound("unlock");

                        closeModal();


                        renderCharacterDetail();


                        notify(

                            "Karakter Berhasil Dibuka!",

                            `Selamat! ${character.name} sekarang sudah menjadi milikmu.`

                        );

                    }

                }

            ]

        );

    }


    /* ==========================================
       17. MEMULAI PETUALANGAN
    ========================================== */

    function startAdventure() {

        stopGame();


        missionIndex = 0;

        totalScore = 0;

        totalCoins = 0;

        totalFoodCaught = 0;

        totalQuizCorrect = 0;

        totalQuizAnswered = 0;


        openMission();

    }


    /* ==========================================
       18. PENGARAHAN MISI
    ========================================== */

    function openMission() {

        stopGame();


        const mission =
            MISSIONS[missionIndex];


        const character =
            CHARACTERS[profile.selected];


        $("missionLabel").textContent =
            `MISI ${mission.id}`;


        $("missionTitle").textContent =
            mission.title;


        $("missionDescription").textContent =
            mission.description;


        $("targetFood").textContent =
            mission.foodTarget;


        $("targetQuiz").textContent =
            mission.quizTarget;


        renderObjectGrid(

            "missionFood",

            character.food

        );


        renderVideo(

            "missionVideo",

            mission.video

        );


        showScreen("mission");

    }


    $("missionBack").addEventListener(

        "click",

        () => openCharacters("select")

    );


    $("playMission").addEventListener(

        "click",

        startMission

    );


    /* ==========================================
       19. PERSIAPAN GAMEPLAY
    ========================================== */

    function shuffle(array) {

        const result = [...array];


        for (
            let i = result.length - 1;
            i > 0;
            i--
        ) {

            const j = Math.floor(

                Math.random() * (i + 1)

            );


            [result[i], result[j]] =

                [result[j], result[i]];

        }


        return result;

    }


    function calculateNextQuiz() {

        const mission =
            MISSIONS[missionIndex];


        return Math.ceil(

            mission.foodTarget *

            (quizAnswered + 1) /

            mission.quizTarget

        );

    }


    function startMission() {
        missionAttemptId = crypto.randomUUID();
        missionSaving = false;

        stopGame();

        closeModal();


        const mission =
            MISSIONS[missionIndex];


        const character =
            CHARACTERS[profile.selected];


        missionScore = 0;

        missionCoins = 0;

        lives = 3;

        foodCaught = 0;

        quizAnswered = 0;

        quizCorrect = 0;

        missionSettled = false;


        questionQueue = shuffle(

            QUESTIONS[mission.id]

        );


        nextQuizAt =
            calculateNextQuiz();


        spawnTimer = 0;

        movementDirection = 0;

        lastTime = 0;


        $("gameCharacter").src = asset(

            `characters/${character.image}`

        );


        $("gameCharacter").alt =
            character.name;


        $("gameCharacter").classList.remove(
            "hurt",
            "eating"
        );


        $("gameMessage").textContent = "";


        showScreen("game");


        playerX =
            $("gameArea").clientWidth / 2;


        updatePlayerPosition();

        updateHUD();


        running = true;

        paused = false;


        showGameMessage(

            `Misi ${mission.id} dimulai!`,

            "good"

        );


        animationId =
            requestAnimationFrame(gameLoop);

    }


    /* ==========================================
       20. HUD SKOR, NYAWA, DAN PROGRES
    ========================================== */

    function updateHUD() {

        const mission =
            MISSIONS[missionIndex];


        $("hudMission").textContent =
            mission.id;


        $("hudScore").textContent =
            totalScore + missionScore;


        $("hudCoins").textContent =
            missionCoins;


        const livesContainer =
            $("hudLives");


        livesContainer.replaceChildren();


        for (let i = 0; i < 3; i++) {

            const heart =
                document.createElement("img");


            heart.src = asset("ui/hati.png");

            heart.alt =

                i < lives

                    ? "Nyawa tersedia"

                    : "Nyawa hilang";


            if (i >= lives) {

                heart.classList.add("lost");

            }


            livesContainer.appendChild(heart);

        }
        const lifeCount = document.createElement("span");

        lifeCount.className = "fd-life-count";

        lifeCount.textContent = `${lives}/3`;

        livesContainer.appendChild(lifeCount);


        $("foodProgress").textContent =

            `Makanan: ${Math.min(

                foodCaught,

                mission.foodTarget

            )}/${mission.foodTarget}`;


        $("quizProgress").textContent =

            `Pertanyaan: ${quizAnswered}/${mission.quizTarget}`;


        const progress =

            (

                Math.min(

                    foodCaught /

                    mission.foodTarget,

                    1

                ) +

                Math.min(

                    quizAnswered /

                    mission.quizTarget,

                    1

                )

            ) / 2 * 100;


        $("progressFill").style.width =
            `${progress}%`;

    }


    /* ==========================================
       21. KONTROL KARAKTER
    ========================================== */

    function clamp(value, min, max) {

        return Math.min(

            Math.max(value, min),

            max

        );

    }


    function updatePlayerPosition() {

        const area = $("gameArea");

        const character = $("gameCharacter");


        const halfWidth =
            character.offsetWidth / 2;


        const maxX =
            Math.max(

                halfWidth,

                area.clientWidth - halfWidth

            );


        playerX = clamp(

            playerX,

            halfWidth,

            maxX

        );


        character.style.left =
            `${playerX}px`;

    }


    function moveToPointer(event) {

        if (!running || paused) return;


        const rect =
            $("gameArea").getBoundingClientRect();


        playerX = event.clientX - rect.left;


        updatePlayerPosition();

    }


    $("gameArea").addEventListener(

        "pointerdown",

        function (event) {

            if (!running || paused) return;


            pointerActive = true;


            if (
                event.pointerType !== "mouse"
            ) {

                event.preventDefault();

                this.setPointerCapture(
                    event.pointerId
                );

            }


            moveToPointer(event);

        }

    );


    $("gameArea").addEventListener(

        "pointermove",

        function (event) {

            if (

                event.pointerType === "mouse" ||

                pointerActive

            ) {

                moveToPointer(event);

            }

        }

    );


    [

        "pointerup",

        "pointercancel",

        "lostpointercapture"

    ].forEach((eventName) => {


        $("gameArea").addEventListener(

            eventName,

            () => {

                pointerActive = false;

            }

        );

    });


    function bindDirectionButton(id, direction) {

        const button = $(id);


        button.addEventListener(

            "pointerdown",

            function (event) {

                if (!running || paused) return;


                event.preventDefault();


                movementDirection = direction;


                button.classList.add("pressed");


                button.setPointerCapture(
                    event.pointerId
                );

            }

        );


        [

            "pointerup",

            "pointercancel",

            "lostpointercapture"

        ].forEach((eventName) => {


            button.addEventListener(

                eventName,

                () => {

                    movementDirection = 0;

                    button.classList.remove(
                        "pressed"
                    );

                }

            );

        });

    }


    bindDirectionButton("moveLeft", -1);

    bindDirectionButton("moveRight", 1);


    document.addEventListener(

        "keydown",

        function (event) {

            if (
                currentScreen !== "game" ||
                !running
            ) return;


            if (event.key === "Escape") {

                if (!paused) pauseGame();

                return;

            }


            if (paused) return;


            if (

                event.key === "ArrowLeft" ||

                event.key.toLowerCase() === "a"

            ) {

                event.preventDefault();

                movementDirection = -1;

            }


            if (

                event.key === "ArrowRight" ||

                event.key.toLowerCase() === "d"

            ) {

                event.preventDefault();

                movementDirection = 1;

            }

        }

    );


    document.addEventListener(

        "keyup",

        function (event) {

            if (

                [

                    "ArrowLeft",

                    "ArrowRight",

                    "a",

                    "d"

                ].includes(event.key)

            ) {

                movementDirection = 0;

            }

        }

    );


    window.addEventListener(

        "resize",

        function () {

            if (currentScreen === "game") {

                updatePlayerPosition();

            }

        }

    );


    /* ==========================================
       22. MEMBUAT OBJEK JATUH
    ========================================== */

    function randomItem(array) {

        return array[

            Math.floor(

                Math.random() * array.length

            )

        ];

    }


    function spawnObject() {

        const character =
            CHARACTERS[profile.selected];


        const mission =
            MISSIONS[missionIndex];


        const random = Math.random();


        let type;

        let objectId;


        const foodProbability =

            mission.id === 1

                ? 0.72

                : mission.id === 2

                    ? 0.65

                    : 0.60;


        if (random < foodProbability) {

            type = "food";

            objectId =
                randomItem(character.food);

        } else if (random < 0.85) {

            type = "danger";


            const wrongFoods =
                Object.keys(OBJECTS).filter(

                    (id) =>

                        !character.food.includes(id) &&

                        !HAZARDS.includes(id)

                );


            objectId = randomItem(

                [

                    ...HAZARDS,

                    ...wrongFoods

                ]

            );

        } else {

            type = "coin";

            objectId = "coin";

        }


        const element =
            document.createElement("img");


        element.className =
            `fd-falling-object ${type}`;


        element.draggable = false;


        element.src =

            type === "coin"

                ? asset("ui/koin.png")

                : asset(

                    `obstacles/${OBJECTS[objectId].image}`

                );


        element.alt =

            type === "coin"

                ? "Koin"

                : OBJECTS[objectId].name;


        $("fallingObjects").appendChild(element);


        const size =
            element.offsetWidth || 55;


        const areaWidth =
            $("gameArea").clientWidth;


        const x = Math.random() *

            Math.max(

                0,

                areaWidth - size

            );


        const item = {

            id: objectId,

            type,

            element,

            x,

            y: -size,

            size,

            speed:

                mission.speed *

                (0.9 + Math.random() * 0.2)

        };


        element.style.left =
            `${item.x}px`;


        element.style.top =
            `${item.y}px`;


        fallingItems.push(item);

    }


    /* ==========================================
       23. GAME LOOP
    ========================================== */

    function gameLoop(timestamp) {

        if (!running) return;


        if (paused) {

            lastTime = 0;

            animationId =
                requestAnimationFrame(gameLoop);

            return;

        }


        if (!lastTime) {

            lastTime = timestamp;

        }


        const delta = Math.min(

            (timestamp - lastTime) / 1000,

            0.05

        );


        lastTime = timestamp;


        const mission =
            MISSIONS[missionIndex];


        if (movementDirection !== 0) {

            playerX +=

                movementDirection *

                400 *

                delta;


            updatePlayerPosition();

        }


        spawnTimer += delta * 1000;


        if (
            spawnTimer >= mission.spawnInterval
        ) {

            spawnTimer = 0;

            spawnObject();

        }


        updateFallingObjects(delta);


        if (running) {

            animationId =
                requestAnimationFrame(gameLoop);

        }

    }


    /* ==========================================
       24. DETEKSI TABRAKAN
    ========================================== */

    function updateFallingObjects(delta) {

        const area = $("gameArea");

        const player = $("gameCharacter");


        const playerRect =
            player.getBoundingClientRect();


        for (

            let i = fallingItems.length - 1;

            i >= 0;

            i--

        ) {

            if (!running || paused) break;


            const item = fallingItems[i];


            item.y += item.speed * delta;


            item.element.style.top =
                `${item.y}px`;


            const itemRect =
                item.element.getBoundingClientRect();


            const hit =

                itemRect.right - 6 >

                playerRect.left + 12 &&

                itemRect.left + 6 <

                playerRect.right - 12 &&

                itemRect.bottom - 6 >

                playerRect.top + 12 &&

                itemRect.top + 6 <

                playerRect.bottom - 10;


            if (hit) {

                item.element.remove();

                fallingItems.splice(i, 1);


                handleCatch(item);


                if (!running || paused) {

                    break;

                }


                continue;

            }


            if (
                item.y > area.clientHeight + 30
            ) {

                item.element.remove();

                fallingItems.splice(i, 1);

            }

        }

    }


    /* ==========================================
       25. LOGIKA MENANGKAP OBJEK
    ========================================== */

    function handleCatch(item) {

        if (!running || paused) return;


        if (item.type === "food") {

            missionScore += 10;

            foodCaught++;


            playSound("catch");

            animateEating();


            showGameMessage(

                `Benar! ${OBJECTS[item.id].name} +10 Skor`,

                "good"

            );


            floatingScore("+10");

        } else if (item.type === "coin") {

            missionCoins += 5;


            playSound("coin");


            showGameMessage(

                "+5 Koin!",

                "good"

            );


            floatingScore("+5 Koin");

        } else {

            lives = Math.max(

                0,

                lives - 1

            );


            playSound("wrong");

            animateHurt();


            const name =
                OBJECTS[item.id].name;


            showGameMessage(

                `${name} bukan makanan yang tepat! -1 Nyawa`,

                "wrong"

            );

        }


        updateHUD();


        if (lives <= 0) {

            gameOver();

            return;

        }


        checkMissionProgress();

    }


    /* ==========================================
       26. ANIMASI KARAKTER
    ========================================== */

    function animateEating() {

        const character =
            CHARACTERS[profile.selected];


        const image =
            $("gameCharacter");


        clearTimeout(eatingTimer);


        image.src = asset(

            `characters/${character.eating}`

        );


        image.classList.remove("eating");

        void image.offsetWidth;

        image.classList.add("eating");


        eatingTimer = setTimeout(

            function () {

                image.src = asset(

                    `characters/${character.image}`

                );


                image.classList.remove(
                    "eating"
                );

            },

            300

        );

    }


    function animateHurt() {

        const image =
            $("gameCharacter");


        image.classList.remove("hurt");

        void image.offsetWidth;

        image.classList.add("hurt");

    }


    function showGameMessage(text, type) {

        const message = $("gameMessage");


        clearTimeout(messageTimer);


        message.textContent = text;


        message.className =
            `fd-game-message ${type}`;


        messageTimer = setTimeout(

            function () {

                message.textContent = "";

            },

            1500

        );

    }


    function floatingScore(text) {

        const element =
            document.createElement("div");


        element.className =
            "fd-floating-score";


        element.textContent = text;


        element.style.left =
            `${Math.max(5, playerX - 30)}px`;


        element.style.bottom =
            "125px";


        $("gameArea").appendChild(element);


        setTimeout(

            () => element.remove(),

            700

        );

    }


    /* ==========================================
       27. PROGRES MISI DAN PERTANYAAN
    ========================================== */

    function checkMissionProgress() {

        const mission =
            MISSIONS[missionIndex];


        if (

            quizAnswered < mission.quizTarget &&

            foodCaught >= nextQuizAt

        ) {

            openQuestion();

            return;

        }


        if (

            foodCaught >= mission.foodTarget &&

            quizAnswered >= mission.quizTarget

        ) {

            completeMission();

        }

    }


    function openQuestion() {

        paused = true;

        movementDirection = 0;


        const question =
            questionQueue[quizAnswered];


        if (!question) {

            quizAnswered =
                MISSIONS[missionIndex].quizTarget;

            paused = false;

            checkMissionProgress();

            return;

        }


        const content =
            document.createElement("div");


        const title =
            document.createElement("p");


        title.className = "fd-question";

        title.textContent =
            question.question;


        const options =
            document.createElement("div");


        options.className =
            "fd-answer-list";


        let answered = false;


        question.options.forEach(

            (option, index) => {


                const button =
                    document.createElement("button");


                button.type = "button";

                button.className = "fd-answer";


                button.textContent =

                    `${String.fromCharCode(65 + index)}. ${option}`;


                button.addEventListener(

                    "click",

                    function () {

                        if (answered) return;

                        answered = true;


                        quizAnswered++;


                        const correct =

                            index === question.answer;


                        options.querySelectorAll(
                            "button"
                        ).forEach((item, i) => {


                            item.disabled = true;


                            if (
                                i === question.answer
                            ) {

                                item.classList.add(
                                    "correct"
                                );

                            }

                        });


                        if (correct) {

                            missionScore += 20;

                            quizCorrect++;

                            playSound("catch");

                        } else {

                            button.classList.add(
                                "wrong"
                            );

                            playSound("wrong");

                        }


                        const feedback =
                            document.createElement("div");


                        feedback.className =

                            correct

                                ? "fd-feedback"

                                : "fd-feedback wrong";


                        feedback.textContent =

                            (

                                correct

                                    ? "Jawaban benar! +20 Skor. "

                                    : "Jawaban belum tepat. "

                            ) +

                            question.explanation;


                        content.appendChild(
                            feedback
                        );


                        $("modalActions")
                            .replaceChildren();


                        $("modalActions")
                            .appendChild(

                                createButton(

                                    "Lanjutkan",

                                    "fd-primary",

                                    function () {

                                        closeModal();


                                        nextQuizAt =
                                            calculateNextQuiz();


                                        paused = false;

                                        lastTime = 0;


                                        updateHUD();

                                        checkMissionProgress();

                                    }

                                )

                            );


                        updateHUD();

                    }

                );


                options.appendChild(button);

            }

        );


        content.append(title, options);


        showModal(

            `Tantangan ${quizAnswered + 1}`,

            content,

            []

        );

    }


    /* ==========================================
       28. JEDA PERMAINAN
    ========================================== */

    function pauseGame() {

        if (!running || paused) return;


        paused = true;

        movementDirection = 0;


        showModal(

            "Permainan Dijeda",

            "Kamu dapat melanjutkan permainan, mengulang misi, atau kembali ke menu utama.",

            [

                {

                    label: "Menu Utama",

                    secondary: true,

                    action: confirmExitGame

                },

                {

                    label: "Ulangi Misi",

                    secondary: true,

                    action: confirmRestartMission

                },

                {

                    label: "Lanjutkan",

                    action: resumeGame

                }

            ]

        );

    }


    function resumeGame() {

        closeModal();

        paused = false;

        lastTime = 0;

    }


    $("pauseButton").addEventListener(

        "click",

        pauseGame

    );


    function confirmExitGame() {

        showModal(

            "Keluar dari Misi?",

            "Skor dan koin pada misi yang sedang berlangsung belum disimpan. Hasil misi yang sudah selesai tetap tersimpan.",

            [

                {

                    label: "Batal",

                    secondary: true,

                    action: resumeGame

                },

                {

                    label: "Keluar",

                    action: goHome

                }

            ]

        );

    }


    function confirmRestartMission() {

        showModal(

            "Ulangi Misi?",

            "Skor dan koin pada misi yang sedang berlangsung akan diulang dari awal.",

            [

                {

                    label: "Batal",

                    secondary: true,

                    action: resumeGame

                },

                {

                    label: "Ulangi",

                    action: startMission

                }

            ]

        );

    }


    /* ==========================================
       29. GAME OVER
    ========================================== */

    function gameOver() {

        stopGame();

        playSound("gameOver");


        const content =
            document.createElement("div");


        const text =
            document.createElement("p");


        text.textContent =

            "Nyawamu habis. Pelajari kembali makanan yang sesuai dengan karaktermu, lalu coba lagi.";


        const score =
            document.createElement("p");


        score.textContent =
            `Skor misi: ${missionScore}`;


        const note =
            document.createElement("p");


        note.textContent =

            "Koin pada misi yang gagal belum ditambahkan ke saldo.";


        content.append(

            text,

            score,

            note

        );


        showModal(

            "Yuk, Coba Lagi!",

            content,

            [

                {

                    label: "Menu Utama",

                    secondary: true,

                    action: goHome

                },

                {

                    label: "Ulangi Misi",

                    action: startMission

                }

            ]

        );

    }


    /* ==========================================
       30. MENYELESAIKAN MISI
    ========================================== */

    function completeMission() {

        if (missionSettled) return;

        missionSettled = true;


        stopGame();


        const mission =
            MISSIONS[missionIndex];


        const completionBonus =

            mission.id === 1

                ? 20

                : mission.id === 2

                    ? 30

                    : 50;


        missionCoins += completionBonus;


        totalScore += missionScore;

        totalCoins += missionCoins;

        totalFoodCaught += foodCaught;

        totalQuizCorrect += quizCorrect;

        totalQuizAnswered += quizAnswered;


        profile.coins += missionCoins;


        profile.bestScore = Math.max(

            profile.bestScore,

            totalScore

        );


        profile.completedMissions = Math.max(

            profile.completedMissions,

            mission.id

        );


        profile.history.push({

            type: "mission",

            mission: mission.id,

            character: profile.selected,

            score: missionScore,

            coins: missionCoins,

            food: foodCaught,

            quizCorrect,

            quizAnswered,

            date: new Date().toISOString()

        });


        profile.history =
            profile.history.slice(-100);


        saveStorage();

        updateWallet();

        playSound("unlock");


        if (
            missionIndex === MISSIONS.length - 1
        ) {

            showFinalResult();

        } else {

            showMissionResult();

        }

    }


    /* ==========================================
       31. MEDALI DAN BINTANG
    ========================================== */

    function calculateStars(correct, answered) {

        const accuracy =

            answered > 0

                ? correct / answered

                : 0;


        if (accuracy >= 0.8) return 3;

        if (accuracy >= 0.5) return 2;

        return 1;

    }


    function renderMedal(stars) {

        const medals = {

            1: "medali-perunggu.png",

            2: "medali-perak.png",

            3: "medali-emas.png"

        };


        $("resultMedal").src = asset(

            `ui/${medals[stars]}`

        );


        $("resultMedal").alt =

            stars === 3

                ? "Medali Emas"

                : stars === 2

                    ? "Medali Perak"

                    : "Medali Perunggu";


        const container =
            $("resultStars");


        container.replaceChildren();


        for (let i = 0; i < 3; i++) {

            const star =
                document.createElement("img");


            star.src = asset("ui/bintang.png");

            star.alt =

                i < stars

                    ? "Bintang diperoleh"

                    : "Bintang belum diperoleh";


            if (i >= stars) {

                star.classList.add("inactive");

            }


            container.appendChild(star);

        }

    }


    function renderResultStats(stats) {

        const container =
            $("resultStats");


        container.replaceChildren();


        stats.forEach((stat) => {

            const card =
                document.createElement("div");


            card.className =
                "fd-result-stat";


            const label =
                document.createElement("small");


            label.textContent =
                stat.label;


            const value =
                document.createElement("strong");


            value.textContent =
                stat.value;


            card.append(label, value);

            container.appendChild(card);

        });

    }


    /* ==========================================
       32. HASIL SETIAP MISI
    ========================================== */

    function showMissionResult() {

        const mission =
            MISSIONS[missionIndex];


        $("resultLabel").textContent =
            `MISI ${mission.id} SELESAI`;


        $("resultTitle").textContent =
            "Kerja Bagus, Sahabat Satwa!";


        renderMedal(

            calculateStars(

                quizCorrect,

                quizAnswered

            )

        );


        renderResultStats([

            {

                label: "Skor Misi",

                value: missionScore

            },

            {

                label: "Koin Diperoleh",

                value: `+${missionCoins}`

            },

            {

                label: "Makanan Ditangkap",

                value: foodCaught

            },

            {

                label: "Jawaban Benar",

                value: `${quizCorrect}/${quizAnswered}`

            }

        ]);


        $("resultFact").textContent =

            `Tahukah Kamu? ${mission.fact}`;


        $("resultNext").textContent =
            `Lanjut ke Misi ${mission.id + 1}`;


        $("resultNext").onclick =

            function () {

                missionIndex++;

                openMission();

            };


        showScreen("result");

    }


    /* ==========================================
       33. HASIL AKHIR PETUALANGAN
    ========================================== */

    function showFinalResult() {

        $("resultLabel").textContent =
            "SELURUH MISI SELESAI";


        $("resultTitle").textContent =
            "Pahlawan Satwa Banua!";


        const stars = calculateStars(

            totalQuizCorrect,

            totalQuizAnswered

        );


        renderMedal(stars);


        renderResultStats([

            {

                label: "Total Skor",

                value: totalScore

            },

            {

                label: "Total Koin",

                value: `+${totalCoins}`

            },

            {

                label: "Makanan Ditangkap",

                value: totalFoodCaught

            },

            {

                label: "Jawaban Benar",

                value:

                    `${totalQuizCorrect}/${totalQuizAnswered}`

            },

            {

                label: "Misi Selesai",

                value: "3/3"

            },

            {

                label: "Rekor Tertinggi",

                value: profile.bestScore

            }

        ]);


        $("resultFact").textContent =

            "Selamat! Kamu telah menyelesaikan seluruh misi dan mempelajari komponen ekosistem, rantai makanan, serta pentingnya menjaga kelestarian lahan basah Banua.";


        profile.history.push({

            type: "final",

            name: profile.name,

            className: profile.className,

            character: profile.selected,

            score: totalScore,

            coins: totalCoins,

            stars,

            missions: 3,

            food: totalFoodCaught,

            quizCorrect: totalQuizCorrect,

            quizAnswered: totalQuizAnswered,

            date: new Date().toISOString()

        });


        profile.history =
            profile.history.slice(-100);


        saveStorage();


        $("resultNext").textContent =
            "Toko Karakter";


        $("resultNext").onclick =

            () => openCharacters("shop");


        showScreen("result");

    }


    /* ==========================================
       34. MENGHENTIKAN GAME
    ========================================== */

    function stopGame() {

        running = false;

        paused = false;

        pointerActive = false;

        movementDirection = 0;

        lastTime = 0;


        if (animationId !== null) {

            cancelAnimationFrame(animationId);

            animationId = null;

        }


        fallingItems.forEach((item) => {

            item.element.remove();

        });


        fallingItems = [];


        $("fallingObjects").replaceChildren();


        clearTimeout(messageTimer);

        clearTimeout(eatingTimer);


        $("gameMessage").textContent = "";


        app.querySelectorAll(".fd-floating-score")
            .forEach((element) => {

                element.remove();

            });


        app.querySelectorAll(".fd-control-btn")
            .forEach((button) => {

                button.classList.remove("pressed");

            });

    }


    /* ==========================================
       35. MODAL UNIVERSAL
    ========================================== */

    function showModal(
        title,
        content,
        actions = []
    ) {

        $("modalTitle").textContent = title;


        const contentContainer =
            $("modalContent");


        contentContainer.replaceChildren();


        if (typeof content === "string") {

            const paragraph =
                document.createElement("p");


            paragraph.textContent = content;


            contentContainer.appendChild(
                paragraph
            );

        } else if (content instanceof Node) {

            contentContainer.appendChild(
                content
            );

        }


        const actionContainer =
            $("modalActions");


        actionContainer.replaceChildren();


        actions.forEach((item) => {


            const button = createButton(

                item.label,

                item.secondary

                    ? "fd-secondary"

                    : "fd-primary",

                item.action

            );


            actionContainer.appendChild(
                button
            );

        });


        $("gameModal").hidden = false;


        document.body.style.overflow =
            "hidden";


        const firstButton =

            $("gameModal").querySelector(
                "button:not(:disabled)"
            );


        if (firstButton) {

            firstButton.focus();

        }

    }


    function closeModal() {

        $("gameModal").hidden = true;


        document.body.style.overflow = "";

    }


    function notify(
        title,
        message,
        callback = null
    ) {

        showModal(

            title,

            message,

            [

                {

                    label: "Mengerti",

                    action: function () {

                        closeModal();


                        if (callback) {

                            callback();

                        }

                    }

                }

            ]

        );

    }


    /* ==========================================
       36. PENGATURAN GAME
    ========================================== */

    $("settingsButton").addEventListener(

        "click",

        function () {

            if (
                currentScreen === "game" &&
                running &&
                paused
            ) return;


            const wasPlaying =

                currentScreen === "game" &&

                running &&

                !paused;


            if (wasPlaying) {

                paused = true;

                movementDirection = 0;

            }


            const content =
                document.createElement("div");


            const musicRow =
                document.createElement("div");


            musicRow.className =
                "fd-setting-row";


            const musicLabel =
                document.createElement("label");


            musicLabel.textContent =
                "Musik Latar";

            musicLabel.htmlFor =
                "settingMusic";


            const musicInput =
                document.createElement("input");


            musicInput.type = "checkbox";

            musicInput.id = "settingMusic";

            musicInput.checked =
                storage.music;


            musicInput.addEventListener(

                "change",

                function () {

                    storage.music = this.checked;

                    syncMusic();

                    saveStorage();

                }

            );


            musicRow.append(

                musicLabel,

                musicInput

            );


            const volumeRow =
                document.createElement("div");


            volumeRow.className =
                "fd-setting-row";


            const volumeLabel =
                document.createElement("label");


            volumeLabel.textContent =
                "Volume Suara";

            volumeLabel.htmlFor =
                "settingVolume";


            const volumeInput =
                document.createElement("input");


            volumeInput.type = "range";

            volumeInput.id = "settingVolume";

            volumeInput.min = "0";

            volumeInput.max = "100";

            volumeInput.value =
                storage.volume * 100;


            volumeInput.addEventListener(

                "input",

                function () {

                    storage.volume =
                        Number(this.value) / 100;


                    applyVolume();

                    saveStorage();

                }

            );


            volumeRow.append(

                volumeLabel,

                volumeInput

            );


            const info =
                document.createElement("p");


            info.className = "fd-muted";


            info.textContent =

                "Background permainan menyesuaikan waktu perangkat secara otomatis.";


            content.append(

                musicRow,

                volumeRow,

                info

            );


            showModal(

                "Pengaturan",

                content,

                [

                    {

                        label: "Selesai",

                        action: function () {

                            closeModal();


                            if (wasPlaying) {

                                paused = false;

                                lastTime = 0;

                            }

                        }

                    }

                ]

            );

        }

    );


    /* ==========================================
       37. KONFIRMASI KELUAR HALAMAN
    ========================================== */

    $("exitActivity").addEventListener(

        "click",

        function (event) {

            if (!running) return;


            event.preventDefault();


            paused = true;

            movementDirection = 0;


            const destination = this.href;


            showModal(

                "Kembali ke Aktivitas?",

                "Misi yang sedang berlangsung belum selesai. Apakah kamu yakin ingin keluar?",

                [

                    {

                        label: "Batal",

                        secondary: true,

                        action: resumeGame

                    },

                    {

                        label: "Keluar",

                        action: function () {

                            stopGame();

                            saveStorage();

                            window.location.href =
                                destination;

                        }

                    }

                ]

            );

        }

    );


    /* ==========================================
       38. JEDA OTOMATIS SAAT PINDAH TAB
    ========================================== */

    document.addEventListener(

        "visibilitychange",

        function () {

            if (document.hidden) {

                audio.background.pause();


                if (running && !paused) {

                    pauseGame();

                }

            } else {

                syncMusic();

            }

        }

    );


    window.addEventListener(

        "blur",

        function () {

            movementDirection = 0;

            pointerActive = false;

        }

    );


    window.addEventListener(

        "beforeunload",

        saveStorage

    );


    /* ==========================================
       39. PRELOAD ASSET KARAKTER
    ========================================== */

    function preloadAssets() {

        Object.values(CHARACTERS)
            .forEach((character) => {


                const normal = new Image();

                normal.src = asset(

                    `characters/${character.image}`

                );


                const eating = new Image();

                eating.src = asset(

                    `characters/${character.eating}`

                );

            });


        Object.values(OBJECTS)
            .forEach((object) => {


                const image = new Image();

                image.src = asset(

                    `obstacles/${object.image}`

                );

            });

    }


    /* ==========================================
       40. INISIALISASI GAME
    ========================================== */

    preloadAssets();

    updateHome();

    updateTimeBackground();

    syncMusic();

    showScreen("home");

    /* ==================================================
   INTEGRASI AKUN DAN MIDTRANS SANDBOX
================================================== */

    const paymentConfig = window.FOOD_DROP_CONFIG || {};
    const endpoints = paymentConfig.endpoints || {};

    let serverPlayer = null;
    let coinPackages = [];
    let selectedPackage = null;
    let activeTransaction = null;
    let historyPage = 1;
    let historyLastPage = 1;
    let historyTransactions = [];
    let paymentBusy = false;
    let paymentTimer = null;
    let toastTimer = null;
    let topUpOrigin = "home";

    const failedStatuses = [
        "deny",
        "cancel",
        "expire",
        "failure",
        "failed",
        "checkout_error",
        "refund"
    ];

    function rupiah(value) {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0
        }).format(Number(value) || 0);
    }

    function formatCoins(value) {
        return Number(value || 0)
            .toLocaleString("id-ID");
    }

    function setText(id, value) {
        const element = $(id);

        if (element) {
            element.textContent = value;
        }
    }

    function setHidden(id, hidden) {
        const element = $(id);

        if (element) {
            element.hidden = hidden;
        }
    }

    function setDisabled(id, disabled) {
        const element = $(id);

        if (element) {
            element.disabled = disabled;
        }
    }

    function bind(id, event, callback) {
        const element = $(id);

        if (element) {
            element.addEventListener(event, callback);
        }
    }

    function showError(id, message = "") {
        setText(id, message);
        setHidden(id, !message);
    }

    function showToast(message, error = false) {
        clearTimeout(toastTimer);

        const toast = $("foodDropToast");

        if (!toast) return;

        toast.classList.toggle("error", error);

        $("foodDropToastIcon").className = error
            ? "bi bi-exclamation-circle-fill"
            : "bi bi-check-circle-fill";

        setText("foodDropToastMessage", message);

        toast.hidden = false;

        toastTimer = setTimeout(() => {
            toast.hidden = true;
        }, 4000);
    }

    bind("closeFoodDropToast", "click", () => {
        setHidden("foodDropToast", true);
    });

    function showLoading(
        title = "Mohon Tunggu",
        message = "Sedang memproses permintaan..."
    ) {
        setText("foodDropLoadingTitle", title);
        setText("foodDropLoadingText", message);
        setHidden("foodDropLoading", false);
    }

    function hideLoading() {
        setHidden("foodDropLoading", true);
    }


    /* ==================================================
       API LARAVEL
    ================================================== */

    async function gameApi(url, method = "GET", data = null) {

        if (!url) {
            throw new Error("Alamat API belum tersedia.");
        }

        const csrfToken =
            document.querySelector('meta[name="csrf-token"]')
                ?.content || paymentConfig.csrfToken;

        const options = {
            method,
            credentials: "same-origin",
            cache: "no-store",

            headers: {
                "Accept": "application/json",
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "X-Requested-With": "XMLHttpRequest"
            }
        };

        if (data !== null) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {

            const validationError = result.errors
                ? Object.values(result.errors).flat()[0]
                : null;

            const error = new Error(
                validationError ||
                result.message ||
                `Permintaan gagal (${response.status}).`
            );

            error.status = response.status;

            throw error;
        }

        return result;
    }


    /* ==================================================
       SINKRONISASI PROFIL DATABASE
    ================================================== */

    function applyServerPlayer(result) {

        const player = result.player || result;

        if (!player || !player.playerCode) {
            throw new Error("Data akun pemain tidak valid.");
        }

        serverPlayer = player;

        profile = {
            ...defaultProfile(),

            playerCode: player.playerCode,

            name: player.name || "",

            className: player.className || "",

            coins: Number(player.coins) || 0,

            bestScore: Number(player.bestScore) || 0,

            owned: Array.isArray(player.owned)
                ? player.owned
                : ["bangau"],

            selected: player.selected || "bangau",

            completedMissions:
                Number(player.completedMissions) || 0,

            tutorialSeen: Boolean(player.tutorialSeen),

            history: []
        };

        if (!profile.owned.includes("bangau")) {
            profile.owned.unshift("bangau");
        }

        if (
            !CHARACTERS[profile.selected] ||
            !profile.owned.includes(profile.selected)
        ) {
            profile.selected = "bangau";
        }

        // Jangan mencampur akun database
        // dengan akun localStorage lama.

        storage.activePlayer = "";

        updateHome();

        refreshAccountDisplay();

        refreshPaymentBalance();
    }

    function refreshAccountDisplay() {

        const loggedIn = Boolean(serverPlayer);

        setHidden("playerAccountInfo", !loggedIn);

        setText(
            "activePlayerCode",
            serverPlayer?.playerCode || ""
        );

        // Tombol top up selalu bisa ditekan.
        setDisabled("topUpButton", false);
        setDisabled("homeTopUpButton", false);
        setDisabled("characterTopUpButton", false);
        setDisabled("detailTopUpButton", false);

        const changeButton = $("changePlayerButton");

        if (changeButton) {

            changeButton.textContent = loggedIn
                ? "Ganti Akun"
                : "Masuk / Daftar";
        }
    }

    function refreshPaymentBalance() {

        const balance = Number(serverPlayer?.coins) || 0;

        setText("wallet", formatCoins(balance));

        setText(
            "topUpBalance",
            `${formatCoins(balance)} Koin`
        );

        setText(
            "paymentNewBalance",
            `${formatCoins(balance)} Koin`
        );
    }

    async function refreshServerPlayer() {

        const result = await gameApi(endpoints.me);

        applyServerPlayer(result);

        return serverPlayer;
    }

    function clearServerPlayer() {

        serverPlayer = null;

        storage.activePlayer = "";

        profile = defaultProfile();

        updateHome();

        refreshAccountDisplay();

        refreshPaymentBalance();
    }


    /* ==================================================
       TAB DAFTAR DAN LOGIN
    ================================================== */

    function openAuthTab(tab) {

        const isRegister = tab === "register";

        setHidden("identityForm", !isRegister);
        setHidden("playerLoginForm", isRegister);

        $("registerTab").classList.toggle(
            "active",
            isRegister
        );

        $("loginTab").classList.toggle(
            "active",
            !isRegister
        );

        showError("registerError");
        showError("loginError");
    }

    bind("registerTab", "click", () => {
        openAuthTab("register");
    });

    bind("loginTab", "click", () => {
        openAuthTab("login");
    });

    function togglePin(inputId, buttonId) {

        const input = $(inputId);
        const button = $(buttonId);

        if (!input || !button) return;

        const visible = input.type === "password";

        input.type = visible ? "text" : "password";

        button.innerHTML = visible
            ? '<i class="bi bi-eye-slash"></i>'
            : '<i class="bi bi-eye"></i>';

        button.setAttribute(
            "aria-label",
            visible ? "Sembunyikan PIN" : "Tampilkan PIN"
        );
    }

    bind("toggleRegisterPin", "click", () => {
        togglePin("playerPin", "toggleRegisterPin");
    });

    bind("toggleLoginPin", "click", () => {
        togglePin("loginPlayerPin", "toggleLoginPin");
    });


    /* ==================================================
       PENDAFTARAN AKUN
    ================================================== */

    $("identityForm").addEventListener(
        "submit",
        async function (event) {

            event.preventDefault();

            // Mencegah handler localStorage lama dijalankan.
            event.stopImmediatePropagation();

            if (paymentBusy) return;

            showError("registerError");

            const name = $("playerName").value.trim();

            const className =
                $("playerClass").value.trim();

            const schoolCode =
                $("playerSchoolCode").value.trim();

            const pin = $("playerPin").value;

            const confirmation =
                $("playerPinConfirmation").value;

            if (!name || !className || !schoolCode) {

                showError(
                    "registerError",
                    "Lengkapi nama, kelas, dan kode sekolah."
                );

                return;
            }

            if (!/^\d{6}$/.test(pin)) {

                showError(
                    "registerError",
                    "PIN harus terdiri dari 6 angka."
                );

                return;
            }

            if (pin !== confirmation) {

                showError(
                    "registerError",
                    "Konfirmasi PIN tidak sama."
                );

                return;
            }

            paymentBusy = true;

            setDisabled("registerSubmit", true);

            showLoading(
                "Membuat Akun",
                "Sedang menyimpan akun pemain."
            );

            try {

                const result = await gameApi(
                    endpoints.register,
                    "POST",
                    {
                        name,
                        className,
                        schoolCode,
                        pin
                    }
                );

                // Laravel mengganti session saat login/register.
                // Muat ulang halaman untuk memperoleh CSRF baru.

                sessionStorage.setItem(
                    "msb-new-account",
                    "1"
                );

                window.location.reload();

            } catch (error) {

                showError(
                    "registerError",
                    error.message
                );

            } finally {

                paymentBusy = false;

                setDisabled("registerSubmit", false);

                hideLoading();
            }
        },

        true
    );


    /* ==================================================
    LOGIN AKUN
 ================================================== */

    bind(
        "playerLoginForm",
        "submit",
        async function (event) {

            event.preventDefault();

            if (paymentBusy) return;

            showError("loginError");

            const playerCode =
                $("loginPlayerCode").value.trim();

            const pin =
                $("loginPlayerPin").value.trim();

            if (!playerCode) {

                showError(
                    "loginError",
                    "Masukkan nama lengkap atau kode pemain."
                );

                return;
            }

            if (!/^\d{6}$/.test(pin)) {

                showError(
                    "loginError",
                    "PIN pemain harus terdiri dari 6 angka."
                );

                return;
            }

            paymentBusy = true;

            setDisabled("loginSubmit", true);

            showLoading(
                "Masuk Akun",
                "Memeriksa akun pemain."
            );

            try {

                await gameApi(
                    endpoints.login,
                    "POST",
                    {
                        playerCode: playerCode,
                        pin: pin
                    }
                );

                window.location.reload();

            } catch (error) {

                showError(
                    "loginError",
                    error.message ||
                    "Nama, kode pemain, atau PIN tidak sesuai."
                );

            } finally {

                paymentBusy = false;

                setDisabled("loginSubmit", false);

                hideLoading();
            }
        }
    );

    /* ==================================================
       GANTI AKUN DAN LOGOUT
    ================================================== */

    $("changePlayerButton").addEventListener(
        "click",
        async function (event) {

            event.stopImmediatePropagation();

            if (!serverPlayer) {

                openIdentity("home");

                openAuthTab("login");

                return;
            }

            showModal(
                "Ganti Akun Pemain?",
                "Progres akun database tetap tersimpan.",
                [
                    {
                        label: "Batal",
                        secondary: true,
                        action: closeModal
                    },

                    {
                        label: "Keluar Akun",

                        action: async function () {

                            closeModal();

                            showLoading();

                            try {

                                await gameApi(
                                    endpoints.logout,
                                    "POST",
                                    {}
                                );

                                window.location.reload();

                            } catch (error) {

                                showToast(
                                    error.message,
                                    true
                                );

                                hideLoading();
                            }
                        }
                    }
                ]
            );
        },

        true
    );


    /* ==================================================
       SALIN KODE PEMAIN
    ================================================== */

    async function copyPlayerCode() {

        if (!serverPlayer) return;

        try {

            await navigator.clipboard.writeText(
                serverPlayer.playerCode
            );

            showToast("Kode pemain berhasil disalin.");

        } catch (error) {

            showToast(
                "Silakan salin kode pemain secara manual.",
                true
            );
        }
    }

    bind("copyPlayerCode", "click", copyPlayerCode);

    bind("copyNewPlayerCode", "click", copyPlayerCode);

    bind("accountContinue", "click", goHome);

    bind("forgotPlayerPin", "click", () => {

        notify(
            "Lupa Kode Pemain atau PIN?",
            "Mintalah bantuan guru untuk menghubungi pengembang."
        );
    });


    /* ==================================================
       HALAMAN TOP UP
    ================================================== */

    async function openTopUp() {

        if (!serverPlayer) {

            openIdentity("home");

            openAuthTab("login");

            return;
        }

        if (currentScreen === "game") {

            showToast(
                "Selesaikan atau keluar dari misi terlebih dahulu.",
                true
            );

            return;
        }

        topUpOrigin = currentScreen;

        selectedPackage = null;

        $("paymentConsent").checked = false;

        showError("checkoutError");

        showError("coinPackageError");

        showScreen("topup");

        refreshPaymentBalance();

        updateCheckoutSummary();

        await loadCoinPackages();
    }

    [
        "topUpButton",
        "homeTopUpButton",
        "characterTopUpButton",
        "detailTopUpButton",
        "historyTopUpButton",
        "retryPaymentButton"
    ].forEach(id => {

        bind(id, "click", openTopUp);
    });

    bind("topUpBack", "click", () => {

        if (topUpOrigin === "characters") {

            openCharacters(characterMode);

        } else if (topUpOrigin === "detail") {

            renderCharacterDetail();

            showScreen("detail");

        } else {

            goHome();
        }
    });


    /* ==================================================
       MENGAMBIL PAKET KOIN DARI DATABASE
    ================================================== */

    async function loadCoinPackages() {

        setHidden("coinPackageLoading", false);

        $("coinPackageGrid").replaceChildren();

        showError("coinPackageError");

        try {

            const result = await gameApi(
                endpoints.packages
            );

            coinPackages = Array.isArray(result)
                ? result
                : result.packages || result.data || [];

            if (!coinPackages.length) {

                throw new Error(
                    "Paket koin belum tersedia."
                );
            }

            renderCoinPackages();

        } catch (error) {

            showError(
                "coinPackageError",
                error.message
            );

        } finally {

            setHidden("coinPackageLoading", true);
        }
    }

    function renderCoinPackages() {

        const grid = $("coinPackageGrid");

        grid.replaceChildren();

        coinPackages.forEach(item => {

            const card =
                document.createElement("button");

            card.type = "button";

            card.className = "fd-coin-package-card";

            const selected =
                selectedPackage?.id === item.id;

            card.classList.toggle(
                "selected",
                selected
            );

            card.setAttribute(
                "aria-pressed",
                String(selected)
            );

            const image =
                document.createElement("img");

            image.src = asset("ui/koin.png");

            image.alt = "Koin";

            const amount =
                document.createElement("strong");

            amount.className = "fd-package-coins";

            amount.textContent =
                `${formatCoins(item.coins)} Koin`;

            const name =
                document.createElement("span");

            name.className = "fd-package-name";

            name.textContent = item.name || "Paket Koin";

            const price =
                document.createElement("strong");

            price.className = "fd-package-price";

            price.textContent = rupiah(item.price);

            card.append(image, amount, name, price);

            if (Number(item.bonus_coins) > 0) {

                const bonus =
                    document.createElement("span");

                bonus.className = "fd-package-bonus";

                bonus.textContent =
                    `Bonus +${formatCoins(item.bonus_coins)}`;

                card.appendChild(bonus);
            }

            card.addEventListener("click", () => {

                if (paymentBusy) return;

                selectedPackage = item;

                renderCoinPackages();

                updateCheckoutSummary();

                playSound("click");
            });

            grid.appendChild(card);
        });
    }


    /* ==================================================
   RINGKASAN PEMBELIAN DAN METODE PEMBAYARAN
================================================== */

    let selectedPaymentMethod = "";

    const paymentMethodLabels = {
        qris: "QRIS",
        ewallet: "E-Wallet",
        bank_transfer: "Transfer Bank"
    };


    /* ==================================================
       MEMILIH METODE PEMBAYARAN
    ================================================== */

    function selectPaymentMethod(method) {

        if (paymentBusy) return;

        if (!Object.hasOwn(paymentMethodLabels, method)) {
            return;
        }

        selectedPaymentMethod = method;

        const methodInput = $("paymentMethodValue");

        if (methodInput) {
            methodInput.value = method;
        }

        document.querySelectorAll(
            "#paymentMethodGrid [data-payment-method]"
        ).forEach(button => {

            const active =
                button.dataset.paymentMethod === method;

            button.classList.toggle(
                "selected",
                active
            );

            button.classList.toggle(
                "active",
                active
            );

            button.setAttribute(
                "aria-pressed",
                String(active)
            );
        });

        setText(
            "selectedPaymentMethod",
            paymentMethodLabels[method]
        );

        showError("checkoutError");

        updateCheckoutSummary();

        playSound("click");
    }


    /* ==================================================
       EVENT KLIK METODE PEMBAYARAN
    ================================================== */

    document.querySelectorAll(
        "#paymentMethodGrid [data-payment-method]"
    ).forEach(button => {

        button.addEventListener("click", function () {

            selectPaymentMethod(
                this.dataset.paymentMethod
            );

        });

    });


    /* ==================================================
       MEMPERBARUI RINGKASAN PEMBELIAN
    ================================================== */

    function updateCheckoutSummary() {

        setText(
            "selectedPackageName",
            selectedPackage?.name || "Belum dipilih"
        );

        setText(
            "selectedPackageCoins",
            `${formatCoins(selectedPackage?.coins)} Koin`
        );

        setText(
            "selectedPackageBonus",
            `${formatCoins(selectedPackage?.bonus_coins)} Koin`
        );

        setText(
            "selectedPackagePrice",
            rupiah(selectedPackage?.price)
        );

        setText(
            "selectedPaymentMethod",
            paymentMethodLabels[selectedPaymentMethod]
            || "Belum dipilih"
        );

        const consent =
            $("paymentConsent")?.checked === true;

        const allowed =
            Boolean(serverPlayer) &&
            Boolean(selectedPackage) &&
            Boolean(selectedPaymentMethod) &&
            consent &&
            Boolean(paymentConfig.midtrans?.ready) &&
            !paymentBusy;

        setDisabled(
            "checkoutButton",
            !allowed
        );
    }


    /* ==================================================
       PERSETUJUAN PEMBAYARAN
    ================================================== */

    bind(
        "paymentConsent",
        "change",
        updateCheckoutSummary
    );
    /* ==================================================
   CHECKOUT MIDTRANS
================================================== */

    bind("checkoutButton", "click", async () => {

        if (paymentBusy) return;

        showError("checkoutError");


        /* ==========================================
           VALIDASI AKUN PEMAIN
        ========================================== */

        if (!serverPlayer) {

            showError(
                "checkoutError",
                "Silakan masuk ke akun pemain terlebih dahulu."
            );

            return;
        }


        /* ==========================================
           VALIDASI PAKET KOIN
        ========================================== */

        if (!selectedPackage) {

            showError(
                "checkoutError",
                "Silakan pilih paket koin terlebih dahulu."
            );

            return;
        }


        /* ==========================================
           VALIDASI METODE PEMBAYARAN
        ========================================== */

        if (
            !selectedPaymentMethod ||
            !Object.hasOwn(
                paymentMethodLabels,
                selectedPaymentMethod
            )
        ) {

            showError(
                "checkoutError",
                "Silakan pilih metode pembayaran."
            );

            return;
        }


        /* ==========================================
           VALIDASI PERSETUJUAN
        ========================================== */

        if (!$("paymentConsent")?.checked) {

            showError(
                "checkoutError",
                "Silakan centang persetujuan pembayaran."
            );

            return;
        }


        /* ==========================================
           VALIDASI MIDTRANS
        ========================================== */

        if (
            !paymentConfig.midtrans?.ready ||
            !window.snap
        ) {

            showError(
                "checkoutError",
                "Layanan pembayaran belum tersedia. Periksa koneksi internet."
            );

            return;
        }


        /* ==========================================
           MENYIAPKAN TRANSAKSI
        ========================================== */

        paymentBusy = true;

        updateCheckoutSummary();

        showLoading(
            "Menyiapkan Pembayaran",
            "Mohon tunggu sebentar..."
        );

        const checkoutPackage = {
            ...selectedPackage
        };

        const checkoutMethod =
            selectedPaymentMethod;

        try {

            /* ======================================
               MENGIRIM DATA KE CONTROLLER
            ====================================== */

            const result = await gameApi(

                endpoints.checkout,

                "POST",

                {
                    package_id: checkoutPackage.id,

                    payment_method: checkoutMethod
                }

            );


            /* ======================================
               VALIDASI HASIL TRANSAKSI
            ====================================== */

            if (
                !result.order_id ||
                !result.snap_token
            ) {

                throw new Error(
                    "Data pembayaran belum lengkap."
                );
            }


            /* ======================================
               MENYIMPAN TRANSAKSI AKTIF
            ====================================== */

            activeTransaction = {

                order_id: result.order_id,

                snap_token: result.snap_token,

                redirect_url: result.redirect_url,

                amount:
                    result.amount ??
                    checkoutPackage.price,

                coins:
                    result.coins ??
                    checkoutPackage.coins,

                bonus_coins:
                    result.bonus_coins ??
                    checkoutPackage.bonus_coins ??
                    0,

                package_name:
                    checkoutPackage.name,

                payment_method:
                    checkoutMethod,

                payment_method_label:
                    paymentMethodLabels[
                    checkoutMethod
                    ],

                status: "pending",

                coins_added: false

            };


            /* ======================================
               MENAMPILKAN STATUS PEMBAYARAN
            ====================================== */

            showPaymentStatus();

            hideLoading();

            paymentBusy = false;


            /* ======================================
               MEMBUKA MIDTRANS SNAP
            ====================================== */

            openMidtransPayment();

        } catch (error) {

            console.error(
                "Checkout error:",
                error
            );

            showError(
                "checkoutError",
                error.message ||
                "Pembayaran belum dapat diproses. Silakan coba kembali."
            );

        } finally {

            paymentBusy = false;

            updateCheckoutSummary();

            hideLoading();
        }

    });


    /* ==================================================
       MENAMPILKAN MIDTRANS SNAP
    ================================================== */

    function openMidtransPayment() {

        if (!activeTransaction?.snap_token) {

            showToast(
                "Token pembayaran tidak tersedia.",
                true
            );

            return;
        }

        if (!window.snap) {

            showToast(
                "Midtrans belum dapat dimuat.",
                true
            );

            return;
        }

        const orderId = activeTransaction.order_id;

        window.snap.pay(
            activeTransaction.snap_token,

            {
                onSuccess: function () {

                    verifyPayment(orderId);
                },

                onPending: function () {

                    verifyPayment(orderId);

                    startPaymentPolling();
                },

                onError: function () {

                    verifyPayment(orderId);
                },

                onClose: function () {

                    verifyPayment(orderId);
                }
            }
        );
    }

    bind(
        "resumePaymentButton",
        "click",
        openMidtransPayment
    );


    /* ==================================================
       VERIFIKASI PEMBAYARAN MELALUI SERVER
    ================================================== */

    async function verifyPayment(orderId) {

        if (!orderId || paymentBusy) return;

        paymentBusy = true;

        setDisabled("checkPaymentButton", true);

        showError("paymentStatusError");

        try {

            const result = await gameApi(
                `${endpoints.paymentBase}/${encodeURIComponent(orderId)}/status`,
                "POST",
                {}
            );

            if (
                !activeTransaction ||
                activeTransaction.order_id !== orderId
            ) return;

            activeTransaction.status = result.status;

            activeTransaction.coins_added =
                Boolean(result.coins_added);

            activeTransaction.receipt_url =
                result.receipt_url;

            if (result.coins_added === true ||
                result.coins_added === 1) {

                stopPaymentPolling();

                // Saldo diperoleh dari database.
                // Tidak menambah koin secara manual.

                if (serverPlayer) {

                    serverPlayer.coins =
                        Number(result.balance) || 0;

                    profile.coins = serverPlayer.coins;
                }

                refreshPaymentBalance();

                await refreshServerPlayer();

                showToast(
                    "Pembayaran berhasil. Saldo koin diperbarui."
                );

                playSound("unlock");

            } else if (
                failedStatuses.includes(result.status)
            ) {

                stopPaymentPolling();
            }

            if (currentScreen === "paymentStatus") {

                renderPaymentStatus();
            }

        } catch (error) {

            showError(
                "paymentStatusError",
                error.message
            );

        } finally {

            paymentBusy = false;

            setDisabled("checkPaymentButton", false);
        }
    }

    bind("checkPaymentButton", "click", () => {

        verifyPayment(activeTransaction?.order_id);
    });

    function startPaymentPolling() {

        stopPaymentPolling();

        paymentTimer = setInterval(() => {

            if (
                currentScreen !== "paymentStatus" ||
                !activeTransaction
            ) {

                stopPaymentPolling();

                return;
            }

            verifyPayment(activeTransaction.order_id);

        }, 10000);
    }

    function stopPaymentPolling() {

        if (paymentTimer) {

            clearInterval(paymentTimer);

            paymentTimer = null;
        }
    }


    /* ==================================================
       HALAMAN STATUS TRANSAKSI
    ================================================== */

    function showPaymentStatus() {

        showScreen("paymentStatus");

        renderPaymentStatus();
    }

    function renderPaymentStatus() {

        if (!activeTransaction) return;

        const transaction = activeTransaction;

        const paid = Boolean(transaction.coins_added);

        const failed = !paid &&
            failedStatuses.includes(transaction.status);

        const pending = !paid && !failed;

        setText(
            "paymentOrderId",
            transaction.order_id
        );

        setText(
            "paymentPackage",
            transaction.package_name ||
            `${formatCoins(transaction.coins)} Koin`
        );

        setText(
            "paymentAmount",
            rupiah(transaction.amount)
        );

        setHidden("paymentPendingNotice", !pending);

        setHidden("paymentSuccessNotice", !paid);

        setHidden("paymentFailedNotice", !failed);

        setHidden("checkPaymentButton", !pending);

        setHidden(
            "resumePaymentButton",
            !pending || !transaction.snap_token
        );

        setHidden("downloadReceiptButton", !paid);

        setHidden("retryPaymentButton", !failed);

        const icon = $("paymentStatusIcon");

        const badge = $("paymentStatusText");

        if (paid) {

            icon.className =
                "fd-payment-status-icon success";

            icon.innerHTML =
                '<i class="bi bi-check-circle-fill"></i>';

            badge.className =
                "fd-status-badge paid";

            badge.textContent = "Berhasil";

            setText(
                "paymentStatusTitle",
                "Pembayaran Berhasil!"
            );

            setText(
                "paymentStatusDescription",
                "Koin sudah ditambahkan ke akunmu."
            );

            $("downloadReceiptButton").href =
                `${endpoints.paymentBase}/${encodeURIComponent(transaction.order_id)}/receipt`;

        } else if (failed) {

            icon.className =
                "fd-payment-status-icon failed";

            icon.innerHTML =
                '<i class="bi bi-x-circle-fill"></i>';

            badge.className =
                "fd-status-badge failed";

            badge.textContent = "Gagal";

            setText(
                "paymentStatusTitle",
                "Pembayaran Belum Berhasil"
            );

            setText(
                "paymentStatusDescription",
                "Silakan buat transaksi baru atau hubungi pengembang."
            );

        } else {

            icon.className =
                "fd-payment-status-icon pending";

            icon.innerHTML =
                '<i class="bi bi-hourglass-split"></i>';

            badge.className =
                "fd-status-badge pending";

            badge.textContent = "Menunggu";

            setText(
                "paymentStatusTitle",
                "Menunggu Pembayaran"
            );

            setText(
                "paymentStatusDescription",
                "Selesaikan pembayaran dan periksa kembali statusnya."
            );
        }

        refreshPaymentBalance();
    }


    /* ==================================================
       RIWAYAT TRANSAKSI
    ================================================== */

    async function openPaymentHistory() {

        if (!serverPlayer) return;

        stopPaymentPolling();

        historyPage = 1;

        $("transactionFilter").value = "all";

        showScreen("paymentHistory");

        await loadPaymentHistory();
    }

    bind(
        "openPaymentHistory",
        "click",
        openPaymentHistory
    );

    bind(
        "paymentHistoryButton",
        "click",
        openPaymentHistory
    );

    bind(
        "refreshHistory",
        "click",
        loadPaymentHistory
    );

    bind(
        "transactionFilter",
        "change",
        renderPaymentHistory
    );

    bind("historyBack", "click", openTopUp);

    bind("historyPrevious", "click", () => {

        if (historyPage > 1) {

            historyPage--;

            loadPaymentHistory();
        }
    });

    bind("historyNext", "click", () => {

        if (historyPage < historyLastPage) {

            historyPage++;

            loadPaymentHistory();
        }
    });

    async function loadPaymentHistory() {

        setHidden("historyLoading", false);

        setHidden("historyEmpty", true);

        showError("historyError");

        try {

            const result = await gameApi(
                `${endpoints.history}?page=${historyPage}`
            );

            historyTransactions = Array.isArray(result)
                ? result
                : result.data || [];

            historyLastPage =
                Number(result.last_page) || 1;

            renderPaymentHistory();

        } catch (error) {

            showError(
                "historyError",
                error.message
            );

        } finally {

            setHidden("historyLoading", true);
        }
    }

    function transactionCategory(transaction) {

        if (transaction.coins_added) {
            return "paid";
        }

        if (
            failedStatuses.includes(transaction.status)
        ) {
            return "failed";
        }

        return "pending";
    }

    function renderPaymentHistory() {

        const list = $("transactionHistoryList");

        list.replaceChildren();

        const filter = $("transactionFilter").value;

        const transactions =
            historyTransactions.filter(transaction => {

                return filter === "all" ||
                    transactionCategory(transaction) === filter;
            });

        setHidden(
            "historyEmpty",
            transactions.length > 0
        );

        transactions.forEach(transaction => {

            const category =
                transactionCategory(transaction);

            const card =
                document.createElement("article");

            card.className = "fd-transaction-card";

            const header =
                document.createElement("div");

            header.className = "fd-transaction-header";

            const name =
                document.createElement("strong");

            name.className = "fd-transaction-name";

            name.textContent =
                `${formatCoins(transaction.coins)} Koin`;

            const status =
                document.createElement("span");

            status.className =
                `fd-status-badge ${category}`;

            status.textContent =
                category === "paid"
                    ? "Berhasil"
                    : category === "failed"
                        ? "Gagal"
                        : "Menunggu";

            header.append(name, status);

            const order =
                document.createElement("p");

            order.className = "fd-transaction-order";

            order.textContent = transaction.order_id;

            const amount =
                document.createElement("strong");

            amount.className = "fd-transaction-amount";

            amount.textContent =
                rupiah(transaction.amount);

            const date =
                document.createElement("p");

            date.className = "fd-transaction-date";

            date.textContent = transaction.created_at
                ? new Date(
                    transaction.created_at
                ).toLocaleString("id-ID", {
                    timeZone: "Asia/Makassar"
                })
                : "-";

            const actions =
                document.createElement("div");

            actions.className = "fd-transaction-actions";

            const detail =
                document.createElement("button");

            detail.type = "button";

            detail.className = "fd-btn fd-secondary";

            detail.textContent = "Lihat Detail";

            detail.addEventListener("click", () => {

                activeTransaction = {
                    ...transaction
                };

                showPaymentStatus();

                if (category === "pending") {

                    verifyPayment(transaction.order_id);
                }
            });

            actions.appendChild(detail);

            if (category === "paid") {

                const receipt =
                    document.createElement("a");

                receipt.className =
                    "fd-btn fd-primary";

                receipt.textContent = "Unduh Slip PDF";

                receipt.href =
                    `${endpoints.paymentBase}/${encodeURIComponent(transaction.order_id)}/receipt`;

                actions.appendChild(receipt);
            }

            card.append(
                header,
                order,
                amount,
                date,
                actions
            );

            list.appendChild(card);
        });

        setText(
            "historyPageLabel",
            `Halaman ${historyPage} dari ${historyLastPage}`
        );

        setHidden(
            "historyPagination",
            historyLastPage <= 1
        );

        setDisabled(
            "historyPrevious",
            historyPage <= 1
        );

        setDisabled(
            "historyNext",
            historyPage >= historyLastPage
        );
    }


    /* ==================================================
       WHATSAPP PENGEMBANG
    ================================================== */

    function openDeveloperSupport() {

        const number =
            paymentConfig.support?.whatsapp || "";

        if (!/^628\d{7,12}$/.test(number)) {

            showToast(
                "Nomor bantuan belum dikonfigurasi.",
                true
            );

            return;
        }

        const message = [
            "Halo, Pengembang BAKAWAN.",
            "",
            "Saya membutuhkan bantuan terkait Misi Satwa Banua.",
            "Mohon bantuannya. Terima kasih."
        ].join("\n");

        window.open(
            `https://wa.me/${number}?text=${encodeURIComponent(message)}`,
            "_blank",
            "noopener,noreferrer"
        );
    }

    bind(
        "topUpSupport",
        "click",
        openDeveloperSupport
    );

    bind("paymentSupportButton", "click", () => {

        if (!activeTransaction?.order_id) {

            openDeveloperSupport();

            return;
        }

        window.open(
            `${endpoints.paymentBase}/${encodeURIComponent(activeTransaction.order_id)}/support`,
            "_blank",
            "noopener,noreferrer"
        );
    });


    /* ==================================================
       PEMBELIAN KARAKTER MELALUI DATABASE
    ================================================== */

    purchaseCharacter = async function (id) {

        const character = CHARACTERS[id];

        if (!character) return;

        if (!serverPlayer) {

            openIdentity("shop");

            openAuthTab("login");

            return;
        }

        try {

            await refreshServerPlayer();

        } catch (error) {

            showToast(error.message, true);

            return;
        }

        if (profile.owned.includes(id)) {

            showToast("Karakter sudah dimiliki.");

            return;
        }

        if (profile.coins < character.price) {

            showModal(
                "Koin Belum Cukup",
                `Kamu membutuhkan ${character.price - profile.coins} koin tambahan.`,
                [
                    {
                        label: "Kembali",
                        secondary: true,
                        action: closeModal
                    },

                    {
                        label: "Top Up Koin",
                        action: function () {

                            closeModal();

                            openTopUp();
                        }
                    }
                ]
            );

            return;
        }

        showModal(
            "Konfirmasi Pembelian",
            `Buka karakter ${character.name} dengan ${character.price} koin?`,
            [
                {
                    label: "Batal",
                    secondary: true,
                    action: closeModal
                },

                {
                    label: "Beli Karakter",

                    action: async function () {

                        if (paymentBusy) return;

                        paymentBusy = true;

                        closeModal();

                        showLoading();

                        try {

                            await gameApi(
                                endpoints.buyCharacter,
                                "POST",
                                {
                                    character: id
                                }
                            );

                            await refreshServerPlayer();

                            playSound("unlock");

                            renderCharacterDetail();

                            showScreen("detail");

                            showToast(
                                `${character.name} berhasil dibuka!`
                            );

                        } catch (error) {

                            showToast(
                                error.message,
                                true
                            );

                        } finally {

                            paymentBusy = false;

                            hideLoading();
                        }
                    }
                }
            ]
        );
    };


    /* ==================================================
       PILIH KARAKTER DATABASE
    ================================================== */

    selectCharacter = async function (id) {

        if (!serverPlayer) {

            openIdentity("start");

            openAuthTab("login");

            return;
        }

        if (!profile.owned.includes(id)) {

            showToast(
                "Karakter belum dimiliki.",
                true
            );

            return;
        }

        try {

            await gameApi(
                endpoints.selectCharacter,
                "POST",
                {
                    character: id
                }
            );

            await refreshServerPlayer();

            showToast(
                `${CHARACTERS[id].name} berhasil dipilih.`
            );

            if (characterMode === "select") {

                startAdventure();

            } else {

                openCharacters(characterMode);
            }

        } catch (error) {

            showToast(error.message, true);
        }
    };


    /* ==================================================
       MENCEGAH SALDO LOKAL MENIMPA SALDO DATABASE
    ================================================== */

    updateWallet = function () {

        refreshPaymentBalance();
    };

    const originalCompleteMission = completeMission;

    completeMission = async function () {

        if (missionSettled || missionSaving) return;

        if (!serverPlayer) {

            stopGame();

            openIdentity("start");

            return;
        }

        missionSaving = true;

        stopGame();

        if (!missionAttemptId) {

            missionAttemptId = crypto.randomUUID();
        }

        const mission = MISSIONS[missionIndex];

        const payload = {
            attempt_id: missionAttemptId,
            mission: mission.id,
            character: profile.selected,
            score: missionScore,
            coins: missionCoins,
            food: foodCaught,
            quiz_correct: quizCorrect,
            quiz_answered: quizAnswered,
            remaining_lives: lives
        };

        showLoading(
            "Menyimpan Hasil Misi",
            "Sedang menambahkan hadiah koin."
        );

        try {

            const result = await gameApi(
                "/misi-satwa-banua/api/mission/save",
                "POST",
                payload
            );

            originalCompleteMission();

            applyServerPlayer(result);

            refreshPaymentBalance();

            showToast(
                `Berhasil mendapatkan ${result.coins_earned} koin!`
            );

        } catch (error) {

            showModal(
                "Hasil Belum Tersimpan",

                "Hasil misi belum dapat disimpan. " +
                "Silakan coba simpan kembali.",

                [
                    {
                        label: "Coba Simpan Lagi",

                        action: function () {

                            closeModal();

                            completeMission();
                        }
                    }
                ]
            );

            showToast(error.message, true);

        } finally {

            missionSaving = false;

            hideLoading();
        }
    };


    /* ==================================================
       INISIALISASI AKUN
    ================================================== */

    async function initializeServerAccount() {

        clearServerPlayer();

        setDisabled("startButton", true);

        setDisabled("registerSubmit", true);

        setDisabled("loginSubmit", true);

        try {

            await refreshServerPlayer();

            if (
                sessionStorage.getItem("msb-new-account")
                === "1"
            ) {

                sessionStorage.removeItem(
                    "msb-new-account"
                );

                setText(
                    "newPlayerCode",
                    serverPlayer.playerCode
                );

                showScreen("accountSuccess");

            } else {

                goHome();
            }

        } catch (error) {

            clearServerPlayer();

            if (error.status !== 401) {

                showToast(
                    "Akun belum dapat dimuat: " +
                    error.message,
                    true
                );
            }

        } finally {

            setDisabled("startButton", false);

            setDisabled("loginTab", false);

            setDisabled("registerSubmit", false);

            setDisabled("loginSubmit", false);

            refreshAccountDisplay();
        }
    }

    window.addEventListener(
        "beforeunload",
        stopPaymentPolling
    );

    initializeServerAccount();

});
