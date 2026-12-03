import * as THREE from 'three';

// ==========================================
// 1. ELEMEN HTML
// ==========================================

const container = document.getElementById('game-world');
const joystick = document.getElementById('joystick');
const knob = document.getElementById('joystick-knob');

const hint = document.getElementById('game-hint');
const scoreElement = document.getElementById('score');
const missionText = document.getElementById('mission-text');

// ==========================================
// 2. SCENE
// ==========================================

const scene = new THREE.Scene();

scene.background = new THREE.Color(0xb7e3f4);
scene.fog = new THREE.Fog(0xb7e3f4, 55, 110);

// ==========================================
// 3. CAMERA
// ==========================================

const camera = new THREE.PerspectiveCamera(
    55,
    container.clientWidth / container.clientHeight,
    0.1,
    200
);

camera.position.set(8, 7, 12);

// ==========================================
// 4. RENDERER
// ==========================================

const renderer = new THREE.WebGLRenderer({
    antialias: true
});

renderer.setSize(
    container.clientWidth,
    container.clientHeight
);

renderer.setPixelRatio(
    Math.min(window.devicePixelRatio, 1.5)
);

renderer.shadowMap.enabled = true;

renderer.shadowMap.type = THREE.PCFSoftShadowMap;

container.appendChild(renderer.domElement);

// ==========================================
// 5. PENCAHAYAAN
// ==========================================

const ambientLight = new THREE.HemisphereLight(
    0xffffff,
    0x77935a,
    2
);

scene.add(ambientLight);

const sunlight = new THREE.DirectionalLight(
    0xfff3d8,
    2.5
);

sunlight.position.set(15, 25, 10);
sunlight.castShadow = true;

sunlight.shadow.mapSize.set(1024, 1024);

sunlight.shadow.camera.left = -30;
sunlight.shadow.camera.right = 30;
sunlight.shadow.camera.top = 30;
sunlight.shadow.camera.bottom = -30;

scene.add(sunlight);

// ==========================================
// 6. MATERIAL
// ==========================================

function material(color) {
    return new THREE.MeshStandardMaterial({
        color: color,
        roughness: 0.8,
        flatShading: true
    });
}

const grassMaterial = material(0x8eb96a);
const waterMaterial = material(0x64b6ca);
const woodMaterial = material(0x936747);
const leafMaterial = material(0x4d9458);

const whiteMaterial = material(0xfffaf0);
const grayMaterial = material(0xd5d9dc);
const orangeMaterial = material(0xe9a04c);
const blackMaterial = material(0x222222);

// ==========================================
// 7. FUNGSI MEMBUAT OBJEK
// ==========================================

function createMesh(geometry, mat, x, y, z, parent) {

    const mesh = new THREE.Mesh(geometry, mat);

    mesh.position.set(x, y, z);

    mesh.castShadow = true;
    mesh.receiveShadow = true;

    parent.add(mesh);

    return mesh;
}

// ==========================================
// 8. TANAH
// ==========================================

const ground = createMesh(
    new THREE.PlaneGeometry(100, 100),
    grassMaterial,
    0, 0, 0,
    scene
);

ground.rotation.x = -Math.PI / 2;

// ==========================================
// 9. SUNGAI
// ==========================================

const river = createMesh(
    new THREE.PlaneGeometry(12, 100),
    waterMaterial,
    0, 0.025, 0,
    scene
);

river.rotation.x = -Math.PI / 2;

river.material.roughness = 0.35;

// ==========================================
// 10. PEPOHONAN
// ==========================================

function createTree(x, z) {

    const tree = new THREE.Group();

    createMesh(
        new THREE.CylinderGeometry(0.16, 0.28, 2.5, 7),
        woodMaterial,
        0, 1.25, 0,
        tree
    );

    createMesh(
        new THREE.IcosahedronGeometry(1.3, 0),
        leafMaterial,
        0, 3, 0,
        tree
    );

    createMesh(
        new THREE.IcosahedronGeometry(0.85, 0),
        material(0x72ad62),
        0.6, 2.7, 0,
        tree
    );

    tree.position.set(x, 0, z);

    scene.add(tree);
}

for (let i = 0; i < 35; i++) {

    const side = i % 2 === 0 ? 1 : -1;

    const x = side * (10 + Math.random() * 28);
    const z = -42 + Math.random() * 84;

    createTree(x, z);
}

// ==========================================
// 11. RUMAH PANGGUNG
// ==========================================

function createHouse(x, z) {

    const house = new THREE.Group();

    createMesh(
        new THREE.BoxGeometry(4, 2.4, 3),
        material(0xd4aa78),
        0, 2.3, 0,
        house
    );

    const roof = createMesh(
        new THREE.ConeGeometry(3, 1.8, 4),
        material(0x995c4b),
        0, 4.4, 0,
        house
    );

    roof.rotation.y = Math.PI / 4;

    createMesh(
        new THREE.BoxGeometry(0.9, 1.7, 0.1),
        woodMaterial,
        0, 1.9, 1.55,
        house
    );

    for (const px of [-1.5, 1.5]) {

        for (const pz of [-1, 1]) {

            createMesh(
                new THREE.BoxGeometry(0.25, 1.5, 0.25),
                woodMaterial,
                px, 0.75, pz,
                house
            );
        }
    }

    house.position.set(x, 0, z);

    scene.add(house);
}

createHouse(11, -10);
createHouse(-12, -20);
createHouse(14, 17);

// ==========================================
// 12. OBJEK PEMBELAJARAN
// ==========================================

const learningObjects = [];

function createLotus(x, z) {

    const lotus = new THREE.Group();

    createMesh(
        new THREE.CylinderGeometry(0.8, 0.8, 0.07, 12),
        material(0x438c50),
        0, 0.06, 0,
        lotus
    );

    for (let i = 0; i < 7; i++) {

        const angle = i / 7 * Math.PI * 2;

        const petal = createMesh(
            new THREE.SphereGeometry(0.23, 8, 6),
            material(0xf2a4c4),
            Math.cos(angle) * 0.24,
            0.28,
            Math.sin(angle) * 0.24,
            lotus
        );

        petal.scale.set(0.8, 1.5, 0.8);
    }

    createMesh(
        new THREE.SphereGeometry(0.15, 8, 6),
        material(0xffd76a),
        0, 0.35, 0,
        lotus
    );

    lotus.position.set(x, 0, z);

    scene.add(lotus);

    learningObjects.push({
        mesh: lotus,
        name: 'Teratai',
        description: 'Teratai merupakan komponen biotik.',
        collected: false
    });
}

createLotus(-3, 2);
createLotus(3, -5);
createLotus(-2, -12);
createLotus(2, 12);

// ==========================================
// 13. KARAKTER BANGAU
// ==========================================

const bird = new THREE.Group();

const body = createMesh(
    new THREE.SphereGeometry(0.65, 12, 8),
    whiteMaterial,
    0, 1.25, 0,
    bird
);

body.scale.set(0.8, 0.85, 1.4);

// Leher

const neck = createMesh(
    new THREE.CylinderGeometry(0.13, 0.18, 0.95, 8),
    whiteMaterial,
    0, 1.95, 0.45,
    bird
);

neck.rotation.x = 0.25;

// Kepala

createMesh(
    new THREE.SphereGeometry(0.27, 12, 8),
    whiteMaterial,
    0, 2.45, 0.57,
    bird
);

// Paruh

const beak = createMesh(
    new THREE.ConeGeometry(0.12, 0.65, 8),
    orangeMaterial,
    0, 2.4, 0.98,
    bird
);

beak.rotation.x = Math.PI / 2;

// Mata

createMesh(
    new THREE.SphereGeometry(0.055, 8, 6),
    blackMaterial,
    -0.23, 2.5, 0.65,
    bird
);

createMesh(
    new THREE.SphereGeometry(0.055, 8, 6),
    blackMaterial,
    0.23, 2.5, 0.65,
    bird
);

// Sayap

const leftWing = new THREE.Group();
const rightWing = new THREE.Group();

leftWing.position.set(-0.4, 1.4, 0);
rightWing.position.set(0.4, 1.4, 0);

const wingL = createMesh(
    new THREE.SphereGeometry(0.5, 10, 6),
    grayMaterial,
    -0.4, 0, -0.1,
    leftWing
);

wingL.scale.set(1.5, 0.25, 1.2);

const wingR = createMesh(
    new THREE.SphereGeometry(0.5, 10, 6),
    grayMaterial,
    0.4, 0, -0.1,
    rightWing
);

wingR.scale.set(1.5, 0.25, 1.2);

bird.add(leftWing, rightWing);

// Kaki

const leftLeg = new THREE.Group();
const rightLeg = new THREE.Group();

leftLeg.position.set(-0.22, 1, 0);
rightLeg.position.set(0.22, 1, 0);

for (const leg of [leftLeg, rightLeg]) {

    createMesh(
        new THREE.CylinderGeometry(0.045, 0.055, 0.95, 6),
        orangeMaterial,
        0, -0.48, 0,
        leg
    );

    createMesh(
        new THREE.BoxGeometry(0.13, 0.06, 0.3),
        orangeMaterial,
        0, -0.94, 0.1,
        leg
    );

    bird.add(leg);
}

bird.position.set(8, 0, 5);

scene.add(bird);

// ==========================================
// 14. STATUS GAME
// ==========================================

let score = 0;
let flying = false;
let targetHeight = 0;

const target = bird.position.clone();

let joystickX = 0;
let joystickY = 0;

let cameraAngle = 0.6;
let cameraDistance = 10;

const keys = {};

const clock = new THREE.Clock();

const raycaster = new THREE.Raycaster();
const pointer = new THREE.Vector2();

const movementPlane = new THREE.Plane(
    new THREE.Vector3(0, 1, 0),
    0
);

// ==========================================
// 15. PENANDA TUJUAN
// ==========================================

const marker = createMesh(
    new THREE.RingGeometry(0.45, 0.65, 24),
    new THREE.MeshBasicMaterial({
        color: 0xfff4cc,
        side: THREE.DoubleSide
    }),
    0, 0.06, 0,
    scene
);

marker.rotation.x = -Math.PI / 2;
marker.visible = false;

// ==========================================
// 16. KONTROL TOUCHPAD DAN TOUCHSCREEN
// ==========================================

const canvas = renderer.domElement;

let pointerStart = null;
let dragging = false;

canvas.addEventListener('pointerdown', (event) => {

    if (event.button !== 0) return;

    pointerStart = {
        x: event.clientX,
        y: event.clientY,
        lastX: event.clientX,
        id: event.pointerId
    };

    dragging = false;

    canvas.setPointerCapture(event.pointerId);
});

canvas.addEventListener('pointermove', (event) => {

    if (!pointerStart) return;

    if (event.pointerId !== pointerStart.id) return;

    const dx = event.clientX - pointerStart.x;
    const dy = event.clientY - pointerStart.y;

    if (Math.hypot(dx, dy) > 7) {
        dragging = true;
    }

    if (dragging) {

        cameraAngle -= (
            event.clientX - pointerStart.lastX
        ) * 0.008;
    }

    pointerStart.lastX = event.clientX;
});

canvas.addEventListener('pointerup', (event) => {

    if (!pointerStart) return;

    if (event.pointerId !== pointerStart.id) return;

    if (!dragging) {

        const rect = canvas.getBoundingClientRect();

        pointer.x =
            ((event.clientX - rect.left) / rect.width) * 2 - 1;

        pointer.y =
            -((event.clientY - rect.top) / rect.height) * 2 + 1;

        raycaster.setFromCamera(pointer, camera);

        const point = new THREE.Vector3();

        if (raycaster.ray.intersectPlane(movementPlane, point)) {

            target.x = THREE.MathUtils.clamp(point.x, -40, 40);
            target.z = THREE.MathUtils.clamp(point.z, -40, 40);

            marker.position.set(target.x, 0.06, target.z);

            marker.visible = true;
        }
    }

    pointerStart = null;
    dragging = false;
});

canvas.addEventListener('pointercancel', () => {
    pointerStart = null;
    dragging = false;
});

// Zoom menggunakan scroll touchpad

canvas.addEventListener('wheel', (event) => {

    event.preventDefault();

    cameraDistance = THREE.MathUtils.clamp(
        cameraDistance + event.deltaY * 0.01,
        5,
        18
    );

}, { passive: false });

// ==========================================
// 17. JOYSTICK HP
// ==========================================

let joystickActive = false;

function updateJoystick(event) {

    const rect = joystick.getBoundingClientRect();

    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;

    let x = event.clientX - centerX;
    let y = event.clientY - centerY;

    const radius = rect.width * 0.3;

    const distance = Math.hypot(x, y);

    if (distance > radius) {

        x = x / distance * radius;
        y = y / distance * radius;
    }

    joystickX = x / radius;
    joystickY = y / radius;

    knob.style.transform =
        `translate(calc(-50% + ${x}px), calc(-50% + ${y}px))`;
}

joystick.addEventListener('pointerdown', (event) => {

    event.preventDefault();

    joystickActive = true;

    joystick.setPointerCapture(event.pointerId);

    updateJoystick(event);
});

joystick.addEventListener('pointermove', (event) => {

    if (!joystickActive) return;

    updateJoystick(event);
});

function resetJoystick() {

    joystickActive = false;

    joystickX = 0;
    joystickY = 0;

    knob.style.transform = 'translate(-50%, -50%)';

    target.copy(bird.position);
}

joystick.addEventListener('pointerup', resetJoystick);
joystick.addEventListener('pointercancel', resetJoystick);
joystick.addEventListener('lostpointercapture', resetJoystick);

// ==========================================
// 18. KEYBOARD OPSIONAL
// ==========================================

window.addEventListener('keydown', (event) => {

    const key = event.key.toLowerCase();

    if (['w', 'a', 's', 'd',
        'arrowup', 'arrowdown',
        'arrowleft', 'arrowright'].includes(key)) {

        event.preventDefault();
    }

    keys[key] = true;
});

window.addEventListener('keyup', (event) => {

    keys[event.key.toLowerCase()] = false;
});

window.addEventListener('blur', () => {

    Object.keys(keys).forEach(key => keys[key] = false);

    resetJoystick();
});

// ==========================================
// 19. TOMBOL TERBANG DAN TURUN
// ==========================================

document.getElementById('btn-fly')
    .addEventListener('click', () => {

        flying = true;
        targetHeight = 4;

        hint.textContent = 'Bangau sedang terbang.';
    });

document.getElementById('btn-land')
    .addEventListener('click', () => {

        flying = false;
        targetHeight = 0;

        hint.textContent = 'Bangau sedang mendarat.';
    });

// ==========================================
// 20. INTERAKSI OBJEK
// ==========================================

document.getElementById('btn-action')
    .addEventListener('click', () => {

        const nearby = learningObjects.find(object => {

            return !object.collected &&
                bird.position.distanceTo(
                    object.mesh.position
                ) < 3;
        });

        if (!nearby) {

            hint.textContent =
                'Dekati objek terlebih dahulu.';

            return;
        }

        nearby.collected = true;

        score += 10;

        scoreElement.textContent = score;

        missionText.textContent = nearby.description;

        hint.textContent =
            `Berhasil menemukan ${nearby.name}!`;

        nearby.mesh.scale.setScalar(0.85);

        if (learningObjects.every(object => object.collected)) {

            missionText.textContent =
                'Semua objek berhasil ditemukan!';
        }
    });

// ==========================================
// 21. ANIMASI GAME
// ==========================================

let animationTime = 0;

function animate() {

    requestAnimationFrame(animate);

    const delta = Math.min(clock.getDelta(), 0.05);

    animationTime += delta;

    const direction = new THREE.Vector3();

    let inputX = joystickX;
    let inputY = joystickY;

    if (keys['w'] || keys['arrowup']) inputY -= 1;
    if (keys['s'] || keys['arrowdown']) inputY += 1;
    if (keys['a'] || keys['arrowleft']) inputX -= 1;
    if (keys['d'] || keys['arrowright']) inputX += 1;

    const manualMovement =
        Math.abs(inputX) > 0.05 ||
        Math.abs(inputY) > 0.05;

    let moving = false;

    const speed = flying ? 7 : 4;

    if (manualMovement) {

        direction.set(
            inputX * Math.cos(cameraAngle) +
            inputY * Math.sin(cameraAngle),

            0,

            -inputX * Math.sin(cameraAngle) +
            inputY * Math.cos(cameraAngle)
        );

        if (direction.length() > 1) {
            direction.normalize();
        }

        bird.position.addScaledVector(
            direction,
            speed * delta
        );

        target.copy(bird.position);

        marker.visible = false;

        moving = true;

    } else {

        direction.set(
            target.x - bird.position.x,
            0,
            target.z - bird.position.z
        );

        const distance = direction.length();

        if (distance > 0.15) {

            direction.normalize();

            bird.position.addScaledVector(
                direction,
                Math.min(speed * delta, distance)
            );

            moving = true;

        } else {

            marker.visible = false;
        }
    }

    bird.position.x = THREE.MathUtils.clamp(
        bird.position.x, -40, 40
    );

    bird.position.z = THREE.MathUtils.clamp(
        bird.position.z, -40, 40
    );

    // Arah karakter

    if (moving) {

        const rotation = Math.atan2(
            direction.x,
            direction.z
        );

        bird.rotation.y = rotation;
    }

    // Ketinggian terbang

    bird.position.y = THREE.MathUtils.lerp(
        bird.position.y,
        targetHeight,
        1 - Math.exp(-4 * delta)
    );

    // Animasi sayap dan kaki

    if (flying) {

        leftWing.rotation.z =
            Math.sin(animationTime * 8) * 0.9;

        rightWing.rotation.z =
            -Math.sin(animationTime * 8) * 0.9;

        leftLeg.rotation.x = -0.5;
        rightLeg.rotation.x = -0.5;

    } else {

        leftWing.rotation.z = 0.4;
        rightWing.rotation.z = -0.4;

        leftLeg.rotation.x = moving
            ? Math.sin(animationTime * 10) * 0.45
            : 0;

        rightLeg.rotation.x = moving
            ? -Math.sin(animationTime * 10) * 0.45
            : 0;
    }

    // Kamera mengikuti karakter

    const cameraTarget = new THREE.Vector3(

        bird.position.x +
        Math.sin(cameraAngle) * cameraDistance,

        bird.position.y +
        cameraDistance * 0.65,

        bird.position.z +
        Math.cos(cameraAngle) * cameraDistance
    );

    camera.position.lerp(
        cameraTarget,
        1 - Math.exp(-5 * delta)
    );

    camera.lookAt(
        bird.position.x,
        bird.position.y + 1.2,
        bird.position.z
    );

    renderer.render(scene, camera);
}

animate();

// ==========================================
// 22. RESPONSIVE
// ==========================================

const resizeObserver = new ResizeObserver(() => {

    const width = container.clientWidth;
    const height = container.clientHeight;

    if (!width || !height) return;

    camera.aspect = width / height;

    camera.updateProjectionMatrix();

    renderer.setSize(width, height);
});

resizeObserver.observe(container);