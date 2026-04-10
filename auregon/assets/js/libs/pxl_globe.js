document.addEventListener("DOMContentLoaded", () => {
    const initGlobe = () => {
        // Check if mobile (max-width: 767px) - disable on mobile
        const isMobile = window.matchMedia
            ? window.matchMedia('(max-width: 767px)').matches
            : (window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth) <= 767;
        if (isMobile) {
            console.log("Globe is disabled on mobile devices.");
            return;
        }

        const e = document.querySelector(".BlogGlobe")
            , u = document.getElementById("myCanvas");
        if (!e) {
            console.log("Class .BlogGlobe does not exist on this page.");
            return
        }
        if (!u) {
            console.error("Canvas #myCanvas does not exist!");
            return
        }
        let t, n, s, a, o, d, c, h = [], b = [];
        const settings = {
            rotateSpeed: parseFloat(e.dataset.rotateSpeed) || 1.2,
            globeColor: e.dataset.globeColor || "",
            arcColor: e.dataset.arcColor || "",
            cloudColor: e.dataset.cloudColor || "",
            dotColor: e.dataset.dotColor || ""
        };
        const i = getComputedStyle(document.documentElement).getPropertyValue("--primary-color").trim()
            , colorHex = (value, fallback) => {
                try {
                    const col = new THREE.Color(value || fallback);
                    return col.getHex();
                } catch (err) {
                    const col = new THREE.Color(fallback);
                    return col.getHex();
                }
            }
            , colorObj = (value, fallback) => {
                try {
                    return new THREE.Color(value || fallback);
                } catch (err) {
                    return new THREE.Color(fallback);
                }
            }
            , l = [{
                name: "USA",
                lat: 37.7749,
                lon: -122.4194,
                color: colorHex(settings.dotColor || i, i || "#ff5722")
            }, {
                name: "UK",
                lat: 51.5074,
                lon: -.1278,
                color: colorHex(settings.dotColor || i, i || "#ff5722")
            }, {
                name: "India",
                lat: 20.5937,
                lon: 78.9629,
                color: colorHex(settings.dotColor || i, i || "#ff5722")
            }, {
                name: "Japan",
                lat: 35.6895,
                lon: 139.6917,
                color: colorHex(settings.dotColor || i, i || "#ff5722")
            }, {
                name: "Brazil",
                lat: -14.235,
                lon: -51.9253,
                color: colorHex(settings.dotColor || i, i || "#ff5722")
            }]
            , C = [{
                from: "USA",
                to: "UK"
            }, {
                from: "UK",
                to: "India"
            }, {
                from: "India",
                to: "Japan"
            }, {
                from: "Japan",
                to: "Brazil"
            }, {
                from: "Brazil",
                to: "USA"
            }]
            , r = (e, t, n) => {
                const s = (90 - t) * (Math.PI / 180)
                    , o = (180 - e) * (Math.PI / 180)
                    , i = n * Math.sin(s) * Math.cos(o)
                    , a = n * Math.cos(s)
                    , r = n * Math.sin(s) * Math.sin(o);
                return new THREE.Vector3(i, a, r)
            }
            , p = () => {
                const e = new THREE.SphereGeometry(15, 35, 35)
                    , t = new THREE.MeshStandardMaterial({
                        color: colorHex(settings.globeColor, 10066329),
                        transparent: !0,
                        opacity: .48
                    })
                    , s = new THREE.Mesh(e, t);
                n.add(s)
            }
            , g = (e, t) => {
                const s = new THREE.MeshBasicMaterial({
                    color: t,
                    transparent: !0,
                    opacity: 1
                })
                    , o = new THREE.SphereGeometry(e.geometry.parameters.radius * 1, 10, 10)
                    , n = new THREE.Mesh(o, s);
                return n.position.copy(e.position),
                    n
            }
            , v = () => {
                l.forEach(e => {
                    const i = r(e.lon, e.lat, 15)
                        , s = i.clone().normalize().multiplyScalar(15)
                        , a = new THREE.SphereGeometry(.1, 10, 10)
                        // Use StandardMaterial so emissive properties are valid.
                        , c = new THREE.MeshStandardMaterial({
                            color: e.color,
                            emissive: e.color,
                            emissiveIntensity: 0,
                            visible: !1,
                            transparent: !0
                        })
                        , t = new THREE.Mesh(a, c);
                    t.position.copy(s);
                    const o = g(t, e.color);
                    n.add(t),
                        n.add(o),
                        b.push({
                            country: e.name,
                            dotMesh: t,
                            glowSphere: o,
                            position: s,
                            isActive: !1,
                            dotScale: 1,
                            dotOpacity: 1,
                            animationProgress: 0
                        })
                }
                )
            }
            , f = () => {
                C.forEach(e => {
                    const t = l.find(t => t.name === e.from)
                        , s = l.find(t => t.name === e.to);
                    if (t && s) {
                        const i = 15
                            , m = .5
                            , f = r(t.lon, t.lat, i)
                            , p = r(s.lon, s.lat, i)
                            , a = []
                            , c = 200;
                        for (let e = 0; e <= c; e++) {
                            const t = e / c
                                , n = (new THREE.Vector3).lerpVectors(f, p, t);
                            n.normalize().multiplyScalar(i + m * Math.sin(Math.PI * t)),
                                a.push(n)
                        }
                        const e = new THREE.BufferGeometry
                            , l = []
                            , d = []
                            , oColor = colorObj(settings.arcColor, "#b8b8b8")
                            , o = {
                                r: oColor.r,
                                g: oColor.g,
                                b: oColor.b
                            };
                        a.forEach(e => {
                            l.push(e.x, e.y, e.z),
                                d.push(o.r, o.g, o.b)
                        }
                        ),
                            e.setAttribute("position", new THREE.Float32BufferAttribute(l, 3)),
                            e.setAttribute("color", new THREE.Float32BufferAttribute(d, 3));
                        const u = new THREE.LineBasicMaterial({
                            vertexColors: !0,
                            linewidth: 2
                        })
                            , g = new THREE.Line(e, u);
                        n.add(g),
                            h.push({
                                curvePoints: a,
                                curveGeometry: e,
                                curveMaterial: u,
                                progress: 0,
                                direction: 1,
                                speed: Math.random() * (.005 - .002) + .002,
                                color: o
                            })
                    }
                }
                )
            }
            , E = e => {
                const t = 2 * Math.PI / 3;
                return e === 0 ? 0 : e === 1 ? 1 : Math.pow(2, -10 * e) * Math.sin((e * 10 - .75) * t) + 1
            }
            , j = () => {
                h.forEach(e => {
                    const n = e.curvePoints.length - 1
                        , i = e => e * e * e * (e * (6 * e - 15) + 10);
                    e.progress += e.speed * e.direction,
                        e.progress >= 1 && (e.progress = 1,
                            e.direction = -1),
                        e.progress <= 0 && (e.progress = 0,
                            e.direction = 1);
                    const s = i(e.progress)
                        , o = Math.min(Math.max(Math.floor(s * n), 0), e.curvePoints.length - 1);
                    if (!e.curvePoints[o]) {
                        console.error(`curvePoints[${o}] is undefined.`);
                        return
                    }
                    const t = e.curveGeometry.attributes.color.array;
                    for (let s = 0; s < e.curvePoints.length; s++) {
                        const o = s * 3
                            , i = Math.max(0, 0 - Math.abs(e.progress - s / n) * .5);
                        t[o] = e.color.r * i,
                            t[o + 1] = e.color.g * i,
                            t[o + 2] = e.color.b * i
                    }
                    if (e.direction === 1) {
                        const o = Math.floor(s * n);
                        if (o > 0) {
                            for (let n = 0; n <= o; n++) {
                                const s = n * 3
                                    , i = Math.sin(n / o * Math.PI / 2);
                                t[s] = e.color.r,
                                    t[s + 1] = e.color.g,
                                    t[s + 2] = e.color.b
                            }
                        } else if (e.curvePoints.length > 0) {
                            t[0] = e.color.r,
                                t[1] = e.color.g,
                                t[2] = e.color.b
                        }
                    } else {
                        const o = Math.floor((1 - s) * n)
                            , l = n - o;
                        if (l > 0) {
                            for (let s = n; s >= o; s--) {
                                const i = s * 3
                                    , a = Math.sin((n - s) / l * Math.PI / 2);
                                t[i] = e.color.r,
                                    t[i + 1] = e.color.g,
                                    t[i + 2] = e.color.b
                            }
                        }
                    }
                    e.curveGeometry.attributes.color.needsUpdate = !0
                }
                )
            }
            , y = (e, t) => {
                const s = e.width
                    , o = e.height
                    , i = 1
                    , a = [];
                for (let n = 0; n < o; n += i)
                    for (let c = 0; c < s; c += i) {
                        const l = (n * s + c) * 4
                            , u = e.data[l] / 255
                            , h = e.data[l + 1] / 255
                            , m = e.data[l + 2] / 255;
                        if (u > .8 && h > .8 && m > .8)
                            continue;
                        const f = c / s * 360 - 180
                            , p = 90 - n / o * 180
                            , d = r(f, p, t);
                        a.push(d.x, d.y, d.z)
                    }
                const c = new THREE.BufferGeometry;
                c.setAttribute("position", new THREE.Float32BufferAttribute(a, 3));
                const l = new THREE.PointsMaterial({
                    size: .1,
                    color: colorHex(settings.cloudColor, 8947848)
                })
                    , d = new THREE.Points(c, l);
                n.add(d)
            }
            , _ = () => {
                t = {
                    width: e.offsetWidth,
                    height: e.offsetHeight
                },
                    n = new THREE.Scene,
                    s = new THREE.PerspectiveCamera(30, t.width / t.height, 1, 1e3),
                    s.position.z = 60,
                    a = new THREE.WebGLRenderer({
                        canvas: u,
                        antialias: !1,
                        alpha: !0
                    }),
                    a.setPixelRatio(Math.min(window.devicePixelRatio, 2)),
                    O(),
                    p();
                const i = e.getAttribute("data-map-img")
                    , o = new Image;
                o.crossOrigin = "anonymous",
                    o.onload = () => {
                        const e = document.createElement("canvas");
                        e.width = o.width,
                            e.height = o.height;
                        const t = e.getContext("2d");
                        t.drawImage(o, 0, 0);
                        const n = t.getImageData(0, 0, e.width, e.height);
                        y(n, 15)
                    }
                    ,
                    o.src = i,
                    f(),
                    v(),
                    x(),
                    m()
            }
            ;
        d = new THREE.Raycaster,
            c = new THREE.Vector2,
            e.addEventListener("mousemove", t => {
                const n = e.getBoundingClientRect();
                c.x = (t.clientX - n.left) / n.width * 2 - 1,
                    c.y = -((t.clientY - n.top) / n.height) * 2 + 1
            }
            );
        const w = () => {
            d.setFromCamera(c, s);
            const t = d.intersectObjects(n.children, !0);
            if (t.length > 0) {
                const n = t[0].object;
                n.geometry instanceof THREE.SphereGeometry ? e.style.cursor = "pointer" : e.style.cursor = "default"
            } else
                e.style.cursor = "default"
        }
            , O = () => {
                const Controls = THREE.OrbitControls || window.OrbitControls;
                if (!Controls)
                    throw new Error("OrbitControls is not available.");
                o = new Controls(s, a.domElement),
                    o.autoRotate = !0,
                    o.autoRotateSpeed = settings.rotateSpeed,
                    o.enableDamping = !0,
                    o.enablePan = !1,
                    o.enableZoom = !1
            }
            , x = () => {
                t = {
                    width: e.offsetWidth,
                    height: e.offsetHeight
                },
                    s.aspect = t.width / t.height,
                    s.updateProjectionMatrix(),
                    a.setSize(t.width, t.height)
            }
            , m = () => {
                o.update(),
                    j(),
                    w(),
                    a.render(n, s),
                    window.requestAnimationFrame(m)
            }
            ;
        window.addEventListener("resize", x),
            _()
    };

    // If THREE is missing, attempt to load it dynamically before running.
    const ensureThree = () => new Promise((resolve, reject) => {
        if (typeof THREE !== "undefined") {
            resolve();
            return;
        }
        const script = document.createElement("script");
        // CDN version to guarantee a global THREE build
        script.src = "https://cdn.jsdelivr.net/npm/three@0.152.2/build/three.min.js";
        script.onload = () => {
            if (typeof THREE !== "undefined") {
                resolve();
            } else {
                reject(new Error("THREE failed to initialize after loading."));
            }
        };
        script.onerror = () => reject(new Error("Failed to load three.min.js"));
        document.head.appendChild(script);
    });

    // Ensure OrbitControls is available; load if missing.
    const ensureOrbitControls = () => new Promise((resolve, reject) => {
        if (typeof THREE !== "undefined" && THREE.OrbitControls) {
            resolve();
            return;
        }
        const script = document.createElement("script");
        // Local UMD build that attaches OrbitControls to THREE.OrbitControls
        script.src = "/wp-content/themes/auregon/assets/js/libs/OrbitControls.umd.js";
        script.onload = () => {
            if (typeof THREE !== "undefined" && THREE.OrbitControls) {
                resolve();
            } else {
                reject(new Error("OrbitControls failed to initialize after loading."));
            }
        };
        script.onerror = () => reject(new Error("Failed to load OrbitControls.umd.js"));
        document.head.appendChild(script);
    });

    // Lazy-load Three.js and OrbitControls when the globe enters the viewport.
    const lazyLoadGlobe = () => {
        const globeContainer = document.querySelector(".BlogGlobe");
        if (!globeContainer) {
            console.log("Class .BlogGlobe does not exist on this page.");
            return;
        }

        let hasLoaded = false;
        const loadGlobe = () => {
            if (hasLoaded) return;
            hasLoaded = true;

            ensureThree()
                .then(ensureOrbitControls)
                .then(initGlobe)
                .catch(err => {
                    console.error("Globe dependencies missing and could not be loaded:", err);
                });
        };

        if ("IntersectionObserver" in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        loadGlobe();
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                threshold: 0.1
            });

            observer.observe(globeContainer);
        } else {
            // Fallback for older browsers: load immediately.
            loadGlobe();
        }
    };

    lazyLoadGlobe();
});
