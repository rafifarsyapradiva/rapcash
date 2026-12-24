import {
    ACESFilmicToneMapping,
    CanvasTexture,
    Clock,
    CylinderGeometry,
    DirectionalLight,
    ExtrudeGeometry,
    Group,
    HemisphereLight,
    MathUtils,
    Mesh,
    MeshBasicMaterial,
    MeshPhysicalMaterial,
    MeshStandardMaterial,
    PerspectiveCamera,
    PlaneGeometry,
    SRGBColorSpace,
    Scene,
    Shape,
    TorusGeometry,
    WebGLRenderer,
} from 'three';

function createRoundedRectShape(width, height, radius) {
    const shape = new Shape();
    const x = -width / 2;
    const y = -height / 2;

    shape.moveTo(x + radius, y);
    shape.lineTo(x + width - radius, y);
    shape.quadraticCurveTo(x + width, y, x + width, y + radius);
    shape.lineTo(x + width, y + height - radius);
    shape.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
    shape.lineTo(x + radius, y + height);
    shape.quadraticCurveTo(x, y + height, x, y + height - radius);
    shape.lineTo(x, y + radius);
    shape.quadraticCurveTo(x, y, x + radius, y);

    return shape;
}

function createCardFaceTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 768;
    canvas.height = 480;
    const ctx = canvas.getContext('2d');

    if (!ctx) {
        return null;
    }

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // Subtle frosted sheen
    const bgGrad = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
    bgGrad.addColorStop(0, 'rgba(255, 255, 255, 0.22)');
    bgGrad.addColorStop(0.5, 'rgba(209, 250, 229, 0.14)');
    bgGrad.addColorStop(1, 'rgba(16, 185, 129, 0.24)');
    ctx.fillStyle = bgGrad;
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Top-left brand mark
    ctx.fillStyle = 'rgba(6, 78, 59, 0.92)';
    ctx.font = '700 32px "Plus Jakarta Sans", sans-serif';
    ctx.fillText('RapCash', 54, 78);

    // Top-right pill badge
    ctx.fillStyle = 'rgba(16, 185, 129, 0.18)';
    ctx.beginPath();
    ctx.roundRect(558, 44, 156, 42, 21);
    ctx.fill();
    ctx.strokeStyle = 'rgba(16, 185, 129, 0.45)';
    ctx.lineWidth = 2;
    ctx.stroke();

    ctx.fillStyle = 'rgba(5, 150, 105, 0.98)';
    ctx.font = '600 20px "Plus Jakarta Sans", sans-serif';
    ctx.fillText('Dompet Aktif', 578, 72);

    // Metallic chip accent
    const chipGrad = ctx.createLinearGradient(54, 130, 132, 188);
    chipGrad.addColorStop(0, '#D1FAE5');
    chipGrad.addColorStop(1, '#34D399');
    ctx.fillStyle = chipGrad;
    ctx.beginPath();
    ctx.roundRect(54, 128, 78, 56, 12);
    ctx.fill();

    ctx.strokeStyle = 'rgba(6, 95, 70, 0.35)';
    ctx.lineWidth = 2;
    ctx.strokeRect(66, 140, 54, 32);

    // Balance caption
    ctx.fillStyle = 'rgba(6, 78, 59, 0.72)';
    ctx.font = '500 22px "Plus Jakarta Sans", sans-serif';
    ctx.fillText('Total Saldo Gabungan', 54, 260);

    // Balance amount
    ctx.fillStyle = 'rgba(6, 46, 36, 0.96)';
    ctx.font = '700 56px "JetBrains Mono", monospace';
    ctx.fillText('Rp 4.850.000', 54, 326);

    // Bottom wallet tags
    const pills = [
        { label: 'Tunai', x: 54, w: 108 },
        { label: 'Bank BCA', x: 176, w: 146 },
        { label: 'GoPay', x: 336, w: 118 },
    ];

    pills.forEach((pill) => {
        ctx.fillStyle = 'rgba(255, 255, 255, 0.56)';
        ctx.beginPath();
        ctx.roundRect(pill.x, 386, pill.w, 42, 21);
        ctx.fill();

        ctx.strokeStyle = 'rgba(255, 255, 255, 0.8)';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        ctx.fillStyle = 'rgba(6, 78, 59, 0.9)';
        ctx.font = '600 19px "Plus Jakarta Sans", sans-serif';
        ctx.fillText(pill.label, pill.x + 22, 414);
    });

    const texture = new CanvasTexture(canvas);
    texture.colorSpace = SRGBColorSpace;
    texture.anisotropy = 4;

    return texture;
}

export function mountHeroWalletCard(container) {
    const canvas = container.querySelector('[data-hero-canvas]');
    if (!canvas) {
        return () => {};
    }

    const width = container.clientWidth || 440;
    const height = container.clientHeight || 360;

    const scene = new Scene();
    const camera = new PerspectiveCamera(36, width / height, 0.1, 100);
    camera.position.set(0, 0.1, 6.4);

    const renderer = new WebGLRenderer({
        canvas,
        alpha: true,
        antialias: true,
        powerPreference: 'low-power',
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(width, height, false);
    renderer.toneMapping = ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;

    // Lighting
    const hemiLight = new HemisphereLight(0xecfdf5, 0x064e3b, 1.35);
    scene.add(hemiLight);

    const keyLight = new DirectionalLight(0xffffff, 2.2);
    keyLight.position.set(3.5, 4.5, 5);
    scene.add(keyLight);

    const rimLight = new DirectionalLight(0x34d399, 1.6);
    rimLight.position.set(-4, -2.5, 3);
    scene.add(rimLight);

    const rootGroup = new Group();
    scene.add(rootGroup);

    // Lightweight glass wallet card body
    const cardShape = createRoundedRectShape(3.5, 2.2, 0.24);
    const cardGeometry = new ExtrudeGeometry(cardShape, {
        depth: 0.12,
        bevelEnabled: true,
        bevelSegments: 2,
        steps: 1,
        bevelSize: 0.035,
        bevelThickness: 0.035,
        curveSegments: 8,
    });
    cardGeometry.center();

    const glassMaterial = new MeshPhysicalMaterial({
        color: 0xd1fae5,
        roughness: 0.14,
        metalness: 0.08,
        transmission: 0.55,
        thickness: 0.4,
        transparent: true,
        opacity: 0.88,
        clearcoat: 1.0,
        clearcoatRoughness: 0.1,
        ior: 1.45,
    });

    const cardMesh = new Mesh(cardGeometry, glassMaterial);
    rootGroup.add(cardMesh);

    // Crisp face overlay plane
    const faceTexture = createCardFaceTexture();
    let faceMesh = null;
    let faceGeometry = null;
    let faceMaterial = null;

    if (faceTexture) {
        faceGeometry = new PlaneGeometry(3.4, 2.12);
        faceMaterial = new MeshBasicMaterial({
            map: faceTexture,
            transparent: true,
            depthWrite: false,
        });
        faceMesh = new Mesh(faceGeometry, faceMaterial);
        faceMesh.position.z = 0.098;
        rootGroup.add(faceMesh);
    }

    // Floating emerald accents (low poly)
    const coinGeometry = new CylinderGeometry(0.28, 0.28, 0.06, 24);
    const coinMaterial = new MeshStandardMaterial({
        color: 0x10b981,
        metalness: 0.35,
        roughness: 0.22,
    });
    const coinMesh = new Mesh(coinGeometry, coinMaterial);
    coinMesh.position.set(1.75, 1.05, -0.45);
    coinMesh.rotation.set(Math.PI * 0.38, 0.2, 0.35);
    rootGroup.add(coinMesh);

    const ringGeometry = new TorusGeometry(0.32, 0.055, 10, 28);
    const ringMaterial = new MeshStandardMaterial({
        color: 0x38bdf8,
        metalness: 0.25,
        roughness: 0.25,
    });
    const ringMesh = new Mesh(ringGeometry, ringMaterial);
    ringMesh.position.set(-1.72, -0.92, -0.4);
    ringMesh.rotation.set(0.55, 0.3, 0);
    rootGroup.add(ringMesh);

    // Pointer tracking state
    let targetRotX = -0.06;
    let targetRotY = 0.14;
    let isVisible = true;
    let rafId = 0;

    const handlePointerMove = (event) => {
        const rect = container.getBoundingClientRect();
        if (!rect.width || !rect.height) {
            return;
        }
        const nx = ((event.clientX - rect.left) / rect.width) * 2 - 1;
        const ny = ((event.clientY - rect.top) / rect.height) * 2 - 1;

        targetRotY = MathUtils.clamp(nx * 0.32, -0.35, 0.35);
        targetRotX = MathUtils.clamp(-ny * 0.22, -0.25, 0.25);
    };

    const handlePointerLeave = () => {
        targetRotX = -0.06;
        targetRotY = 0.14;
    };

    container.addEventListener('pointermove', handlePointerMove, { passive: true });
    container.addEventListener('pointerleave', handlePointerLeave, { passive: true });

    const resizeObserver = new ResizeObserver((entries) => {
        const entry = entries[0];
        if (!entry) {
            return;
        }
        const nextWidth = Math.max(240, Math.round(entry.contentRect.width));
        const nextHeight = Math.max(220, Math.round(entry.contentRect.height));

        camera.aspect = nextWidth / nextHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(nextWidth, nextHeight, false);
    });
    resizeObserver.observe(container);

    const handleVisibilityChange = () => {
        isVisible = document.visibilityState === 'visible';
        if (isVisible && !rafId) {
            rafId = window.requestAnimationFrame(animate);
        }
    };
    document.addEventListener('visibilitychange', handleVisibilityChange);

    const clock = new Clock();

    const animate = () => {
        if (!isVisible) {
            rafId = 0;
            return;
        }

        const elapsed = clock.getElapsedTime();

        rootGroup.rotation.x += (targetRotX - rootGroup.rotation.x) * 0.08;
        rootGroup.rotation.y += (targetRotY - rootGroup.rotation.y) * 0.08;
        rootGroup.position.y = Math.sin(elapsed * 1.4) * 0.08;

        coinMesh.position.y = 1.05 + Math.cos(elapsed * 1.7) * 0.09;
        coinMesh.rotation.z = 0.35 + elapsed * 0.45;

        ringMesh.position.y = -0.92 + Math.sin(elapsed * 1.5 + 1.1) * 0.08;
        ringMesh.rotation.y = 0.3 + elapsed * 0.35;

        renderer.render(scene, camera);
        rafId = window.requestAnimationFrame(animate);
    };

    // Render initial frame and reveal canvas smoothly over static fallback
    renderer.render(scene, camera);
    container.dataset.threeState = 'ready';
    rafId = window.requestAnimationFrame(animate);

    return () => {
        if (rafId) {
            window.cancelAnimationFrame(rafId);
        }
        container.removeEventListener('pointermove', handlePointerMove);
        container.removeEventListener('pointerleave', handlePointerLeave);
        document.removeEventListener('visibilitychange', handleVisibilityChange);
        resizeObserver.disconnect();

        cardGeometry.dispose();
        glassMaterial.dispose();
        coinGeometry.dispose();
        coinMaterial.dispose();
        ringGeometry.dispose();
        ringMaterial.dispose();
        faceGeometry?.dispose();
        faceMaterial?.dispose();
        faceTexture?.dispose();
        renderer.dispose();
    };
}
