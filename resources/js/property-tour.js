class PropertyTour extends HTMLElement {
    connectedCallback() {
        this.lifecycle = new AbortController();
        const observer = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                observer.disconnect();
                this.load(this.lifecycle.signal).catch(() => {
                    if (this.lifecycle.signal.aborted) return;
                    this.querySelector('[data-tour-loading]').hidden = true;
                    this.querySelector('[data-tour-error]').hidden = false;
                });
            }
        }, { rootMargin: '250px' });
        observer.observe(this);
        this.lifecycle.signal.addEventListener('abort', () => observer.disconnect(), { once: true });
    }

    disconnectedCallback() {
        this.lifecycle.abort();
    }

    async load(signal) {
        const [response, {
            AmbientLight, BoxGeometry, Color, DirectionalLight, Mesh, MeshStandardMaterial,
            PCFShadowMap, PerspectiveCamera, Scene, WebGLRenderer,
        }] = await Promise.all([
            fetch(this.dataset.src, { signal }),
            import('three'),
        ]);
        if (!response.ok) throw new Error('Tour file unavailable');
        const data = await response.json();
        if (signal.aborted) return;

        const canvas = this.querySelector('canvas');
        const viewport = this.querySelector('[data-tour-viewport]');
        const controls = this.querySelector('[data-tour-controls]');
        const spots = this.querySelector('[data-tour-spots]');
        const renderer = new WebGLRenderer({ canvas, antialias: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.75));
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = PCFShadowMap;

        const scene = new Scene();
        scene.background = new Color(data.sky);
        const camera = new PerspectiveCamera(66, 1, 0.05, 100);
        camera.rotation.order = 'YXZ';
        scene.add(new AmbientLight(0xfff5e8, 1.6));
        const sun = new DirectionalLight(0xffefd7, 2);
        sun.position.set(-5, 10, 4);
        sun.castShadow = true;
        Object.assign(sun.shadow.camera, { left: -12, right: 12, top: 12, bottom: -12, far: 40 });
        sun.shadow.mapSize.set(1024, 1024);
        sun.shadow.normalBias = 0.02;
        scene.add(sun);

        const geometry = new BoxGeometry();
        const materials = new Map();
        for (const [x, y, z, width, height, depth, color, castsShadow = true] of data.boxes) {
            if (!materials.has(color)) materials.set(color, new MeshStandardMaterial({ color, roughness: 0.85 }));
            const box = new Mesh(geometry, materials.get(color));
            box.position.set(x, y, z);
            box.scale.set(width, height, depth);
            box.castShadow = castsShadow;
            box.receiveShadow = true;
            scene.add(box);
        }

        const render = () => renderer.render(scene, camera);
        const resize = () => {
            camera.aspect = viewport.clientWidth / Math.max(viewport.clientHeight, 1);
            camera.updateProjectionMatrix();
            renderer.setSize(viewport.clientWidth, viewport.clientHeight, false);
            render();
        };

        const resizeObserver = new ResizeObserver(resize);
        signal.addEventListener('abort', () => {
            resizeObserver.disconnect();
            geometry.dispose();
            materials.forEach((material) => material.dispose());
            sun.shadow.dispose();
            renderer.dispose();
            spots.replaceChildren();
        }, { once: true });

        let selected = 0;
        const buttons = [];
        const changeView = (index) => {
            selected = index;
            const { position, yaw } = data.views[index];
            camera.position.fromArray(position);
            camera.rotation.set(0, yaw, 0);
            camera.fov = 66;
            camera.updateProjectionMatrix();
            buttons.forEach((button, i) => button.setAttribute('aria-pressed', String(i === index)));
            render();
        };

        for (const [index, view] of data.views.entries()) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'min-h-10 rounded-lg bg-white/10 px-3 text-xs font-bold hover:bg-white/20 aria-pressed:bg-violet-600';
            button.textContent = document.documentElement.lang === 'ar' ? view.ar : view.en;
            button.addEventListener('click', () => changeView(index), { signal });
            spots.append(button);
            buttons.push(button);
        }

        const zoom = (amount) => {
            camera.fov = Math.max(35, Math.min(85, camera.fov + amount));
            camera.updateProjectionMatrix();
            render();
        };

        controls.addEventListener('click', ({ target }) => {
            switch (target.closest('[data-tour-action]')?.dataset.tourAction) {
                case 'in': zoom(-8); break;
                case 'out': zoom(8); break;
                case 'reset': changeView(selected); break;
            }
        }, { signal });

        const look = (x, y) => {
            camera.rotation.y += x;
            camera.rotation.x = Math.max(-Math.PI / 2, Math.min(Math.PI / 2, camera.rotation.x + y));
            render();
        };

        canvas.addEventListener('keydown', (event) => {
            const directions = { ArrowLeft: [0.12, 0], ArrowRight: [-0.12, 0], ArrowUp: [0, 0.12], ArrowDown: [0, -0.12] };
            if (!Object.hasOwn(directions, event.key)) return;
            event.preventDefault();
            look(...directions[event.key]);
        }, { signal });

        let pointer;
        canvas.addEventListener('pointerdown', (event) => {
            if (!event.isPrimary || event.button !== 0) return;
            pointer = { id: event.pointerId, x: event.clientX, y: event.clientY };
            canvas.setPointerCapture(event.pointerId);
        }, { signal });
        canvas.addEventListener('pointermove', (event) => {
            if (pointer?.id !== event.pointerId) return;
            look((event.clientX - pointer.x) * 0.005, (event.clientY - pointer.y) * 0.005);
            pointer.x = event.clientX;
            pointer.y = event.clientY;
        }, { signal });
        canvas.addEventListener('lostpointercapture', () => { pointer = undefined; }, { signal });

        changeView(0);
        canvas.hidden = false;
        controls.hidden = false;
        this.querySelector('[data-tour-poster]').hidden = true;
        this.querySelector('[data-tour-status]').hidden = true;
        resize();
        resizeObserver.observe(viewport);
    }
}

customElements.define('property-tour', PropertyTour);
