gsap.registerPlugin(Draggable, InertiaPlugin);

// Declare variables in global scope
const carousels = new Map(); // Map<containerElement, {carousel, container, wheelHandler, resizeHandler, wheelAccumulator, scrollTicking}>
let hasInitialized = false;
let mediaQuery = null;
let mediaQueryListener = null;
const WHEEL_THRESHOLD = 120; // higher = less sensitive to tiny wheel moves
const ROTATION_DURATION = 3.6; // seconds for each transition
const BASE_RADIUS_Y = 485; // fallback value if container height not available

function computeRadiusX(container) {
    if (!container) return 950;
    const width = container.clientWidth || container.offsetWidth || 950;
    return Math.max(400, width * 0.45);
}

function computeRadiusY(container) {
    if (!container) return BASE_RADIUS_Y;
    const height = container.clientHeight || container.offsetHeight || 0;
    if (height === 0) return BASE_RADIUS_Y;
    // Clamp to max 45% of container height to prevent items from going out/overlap
    const maxRadiusY = height * 1;
    return Math.min(BASE_RADIUS_Y, Math.max(200, maxRadiusY));
}

function handleResize(container) {
    const instance = carousels.get(container);
    if (instance && instance.carousel) {
        instance.carousel.resize(computeRadiusX(container), computeRadiusY(container));
    }
}

// Function to destroy mobile slick slider for a container
function destroyMobileSlick(container) {
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.slick !== 'undefined') {
        const $container = jQuery(container);
        const $galleryInner = $container.find(".pxl-gallery-inner");
        if ($galleryInner.length > 0 && $galleryInner.hasClass('slick-initialized')) {
            $galleryInner.slick('unslick');
        }
    }
}

// Function to initialize mobile slick slider
function initMobileSlick() {
    // Wait for jQuery and Slick to be available
    function waitForSlick(callback, maxAttempts = 50) {
        let attempts = 0;
        const checkSlick = setInterval(function () {
            attempts++;
            if (typeof jQuery !== 'undefined' && typeof jQuery.fn.slick !== 'undefined') {
                clearInterval(checkSlick);
                callback();
            } else if (attempts >= maxAttempts) {
                clearInterval(checkSlick);
                console.warn("Circular carousel: jQuery or Slick slider not available after waiting.");
            }
        }, 100);
    }

    waitForSlick(function () {
        // Initialize slick on each .pxl-gallery-inner (so each .pxl-item--inner becomes a slide)
        const containers = document.querySelectorAll(".pxl-image-carousel6");
        containers.forEach(function (container) {
            const $carousel = jQuery(container);
            const $galleryInner = $carousel.find(".pxl-gallery-inner");

            if ($galleryInner.length > 0 && !$galleryInner.hasClass('slick-initialized')) {
                $galleryInner.slick({
                    dots: false,
                    infinite: true,
                    arrows: false,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 1000,
                    cssEase: 'linear',
                    responsive: [
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 1,
                            }
                        }
                    ]
                });
            }
        });
    });
}

// Function to destroy circular carousel for a container
function destroyCircularCarousel(container) {
    const instance = carousels.get(container);
    if (instance) {
        if (instance.carousel && typeof instance.carousel.kill === 'function') {
            instance.carousel.kill();
        }
        if (instance.wheelHandler) {
            window.removeEventListener("wheel", instance.wheelHandler);
        }
        if (instance.resizeHandler) {
            window.removeEventListener("resize", instance.resizeHandler);
        }
        carousels.delete(container);
    }
}

// Function to initialize circular carousel for a single container
function initCircularCarouselForContainer(container) {
    // Skip if already initialized
    if (carousels.has(container)) {
        return;
    }

    const items = gsap.utils.toArray(container.querySelectorAll(".pxl-item--inner"));

    if (items && items.length > 0) {
        const carousel = buildCarousel(items, {
            radiusX: computeRadiusX(container),
            radiusY: computeRadiusY(container),
            activeAngle: -90,
            draggable: true,
            // autoAdvance: 2, // seconds between next() calls
            onClick(element, self) {
                self.to(element, { duration: 3, ease: "linear" }, "short");
            },
            onActivate(element, self) {
                element.classList.add("active");
            },
            onDeactivate(element, self) {
                element.classList.remove("active");
            },
        });

        // Create per-container wheel handler with per-carousel accumulator
        const wheelHandler = (event) => {
            handleWheel(event, carousel, container);
        };

        // Create per-container resize handler
        const resizeHandler = () => {
            handleResize(container);
        };

        // Store instance with per-carousel wheel accumulator
        carousels.set(container, {
            carousel: carousel,
            container: container,
            wheelHandler: wheelHandler,
            resizeHandler: resizeHandler,
            wheelAccumulator: 0,
            scrollTicking: false
        });

        // Add event listeners
        window.addEventListener("wheel", wheelHandler, { passive: true });
        window.addEventListener("resize", resizeHandler);
    }
}

// Function to initialize circular carousel for all containers
function initCircularCarousel() {
    const containers = document.querySelectorAll(".pxl-image-carousel6");
    containers.forEach(function (container) {
        initCircularCarouselForContainer(container);
    });
}

// Function to destroy all carousels
function destroyAllCarousels() {
    // Destroy all circular carousels
    carousels.forEach((instance, container) => {
        destroyCircularCarousel(container);
    });

    // Destroy all slick sliders
    const containers = document.querySelectorAll(".pxl-image-carousel6");
    containers.forEach(function (container) {
        destroyMobileSlick(container);
    });
}

// Main initialization function
function initCarousel() {
    // Prevent double initialization
    if (hasInitialized) {
        return;
    }

    // Check if mobile (max-width: 767px)
    const isMobile = window.matchMedia
        ? window.matchMedia('(max-width: 767px)').matches
        : (window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth) <= 767;

    if (isMobile) {
        // On mobile: use slick slider instead of circular carousel
        initMobileSlick();
    } else {
        // On desktop: use circular carousel
        initCircularCarousel();
    }

    hasInitialized = true;
}

// Function to handle responsive mode switching
function handleModeSwitch() {
    const isMobile = mediaQuery ? mediaQuery.matches :
        (window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth) <= 767;

    // Destroy existing carousels before switching
    destroyAllCarousels();
    hasInitialized = false;

    // Reinitialize with new mode
    initCarousel();
}

// Setup matchMedia listener for responsive switching
function setupMediaQueryListener() {
    if (window.matchMedia) {
        mediaQuery = window.matchMedia('(max-width: 767px)');
        mediaQueryListener = (e) => {
            handleModeSwitch();
        };
        mediaQuery.addEventListener('change', mediaQueryListener);
    }
}

// Wait for DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
        initCarousel();
        setupMediaQueryListener();
    });
} else {
    // DOM is already ready
    initCarousel();
    setupMediaQueryListener();
}

// Also try on window load as fallback (in case slick loads late)
// But only if not already initialized
window.addEventListener('load', function () {
    if (!hasInitialized) {
        const isMobile = window.matchMedia
            ? window.matchMedia('(max-width: 767px)').matches
            : (window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth) <= 767;

        if (isMobile) {
            initMobileSlick();
            hasInitialized = true;
        }
    }
});

function buildCarousel(
    targets,
    {
        radiusX = 200,
        radiusY = 200,
        activeAngle = -90,
        activeElement,
        onClick,
        onActivate,
        onDeactivate,
        onStart,
        onStop,
        draggable,
        autoAdvance
    }
) {
    targets = gsap.utils.toArray(targets);
    gsap.set(targets, { xPercent: -50, x: 0, yPercent: -50, y: 0 });
    let DEG2RAD = Math.PI / 180,
        eventTypes = (
            "ontouchstart" in document.documentElement
                ? "touchstart,touchmove,touchcancel,touchend"
                : !("onpointerdown" in document.documentElement)
                    ? "mousedown,mousemove,mouseup,mouseup"
                    : "pointerdown,pointermove,pointercancel,pointerup"
        ).split(","),
        round = (value) => Math.round(value * 10000) / 10000,
        tempDiv = document.createElement("div"),
        quantity = targets.length,
        angleInc = 360 / quantity,
        wrap = gsap.utils.wrap(0, quantity),
        angleWrap = gsap.utils.wrap(0, 360),
        rotation = 0,
        dragged,
        onPressRotation,
        autoAdvanceCall,
        xSetters = targets.map((el) => gsap.quickSetter(el, "x", "px")),
        ySetters = targets.map((el) => gsap.quickSetter(el, "y", "px")),
        self = {
            rotation(value) {
                if (arguments.length) {
                    let prevActive = activeElement;
                    rotation = angleWrap(value);
                    activeElement = targets[wrap(Math.round(-value / angleInc))];
                    self.render();
                    if (prevActive !== activeElement) {
                        onDeactivate && prevActive && onDeactivate(prevActive, self);
                        onActivate && onActivate(activeElement, self);
                    }
                }
                return rotation;
            },
            resize(rx, ry) {
                radiusX = rx;
                radiusY = ry;
                self.render();
            },
            render() {
                let inc = angleInc * DEG2RAD,
                    a = (rotation + activeAngle) * DEG2RAD,
                    i = 0;
                for (; i < quantity; i++) {
                    xSetters[i](round(Math.cos(a) * radiusX));
                    ySetters[i](round(Math.sin(a) * radiusY));
                    a += inc;
                }
            },
            activeElement(value) {
                if (arguments.length) {
                    self.rotation(self.elementRotation(value));
                }
                return activeElement;
            },
            elementRotation(element) {
                let index = targets.indexOf(gsap.utils.toArray(element)[0]);
                return (quantity - index) * angleInc;
            },
            to(elOrRotation, vars, direction) {
                vars = vars || {};
                vars.rotation =
                    typeof elOrRotation === "number"
                        ? elOrRotation
                        : self.elementRotation(elOrRotation) || parseFloat(elOrRotation);
                vars.overwrite = true;
                let { onUpdate, onComplete } = vars,
                    _onStart = vars.onStart;
                autoAdvanceCall && autoAdvanceCall.pause();
                vars.onStart = function () {
                    onStart && onStart(activeElement, self);
                    _onStart && _onStart.call(this);
                };
                vars.onComplete = function () {
                    onStop && onStop(activeElement, self);
                    onComplete && onComplete.call(this);
                    autoAdvanceCall && autoAdvanceCall.restart(true);
                };
                if (direction) {
                    let getter = gsap.getProperty(tempDiv);
                    vars.onUpdate = function () {
                        self.rotation(getter("rotation"));
                        onUpdate && onUpdate.call(this);
                    };
                    vars.rotation += "_" + direction;
                    return gsap.fromTo(tempDiv, { rotation: rotation }, vars);
                }
                return gsap.to(self, vars);
            },
            next(vars, direction) {
                vars = {
                    duration: ROTATION_DURATION,
                    ease: "power2.out",
                    ...vars
                };
                let element = targets[wrap(targets.indexOf(activeElement) + 1)];
                self.to(element, vars, direction || "ccw");
            },
            previous(vars, direction) {
                vars = {
                    duration: ROTATION_DURATION,
                    ease: "power2.out",
                    ...vars
                };
                let element = targets[wrap(targets.indexOf(activeElement) - 1)];
                self.to(element, vars, direction || "cw");
            },
            kill() {
                targets.forEach((el) => {
                    el.removeEventListener("click", _onClick);
                    el.removeEventListener(eventTypes[0], onPress);
                    el.removeEventListener(eventTypes[2], onRelease);
                    el.removeEventListener(eventTypes[3], onRelease);
                });
                gsap.killTweensOf(self);
                tempDiv.parentNode && tempDiv.parentNode.removeChild(tempDiv);
                autoAdvanceCall && autoAdvanceCall.kill();
                draggable && draggable.kill();
                // Note: wheel and resize listeners are managed externally per-instance
            },
            autoAdvance: autoAdvanceCall
        },
        autoAdvanceDelay = parseFloat(autoAdvance) || 2;

    autoAdvanceCall =
        autoAdvance &&
        gsap.delayedCall(autoAdvanceDelay, () => {
            self.next();
            autoAdvanceCall.restart(true);
        }),
        _onClick = (e) => {
            if (!dragged) {
                autoAdvanceCall && autoAdvanceCall.restart(true);
                onClick && onClick(e.currentTarget, self);
            }
        },
        onPress = (e) => {
            onPressRotation = rotation;
            gsap.set(tempDiv, { rotation: rotation });
            autoAdvanceCall && autoAdvanceCall.pause();
            gsap.killTweensOf(self);
            draggable.startDrag(e);
            dragged = false;
        },
        onRelease = (e) => {
            draggable.endDrag(e);
            if (rotation === onPressRotation) {
                autoAdvanceCall && autoAdvanceCall.restart(true);
                draggable.tween && draggable.tween.kill();
                _onClick(e);
            }
        },
        syncDraggable = () => {
            if (!dragged) {
                onStart && onStart(activeElement, self);
                dragged = true;
            }
            self.rotation(draggable.rotation);
        };
    if (!targets.length || !targets[0] || !targets[0].parentNode) {
        console.warn("Circular carousel: No valid targets found");
        return self;
    }
    targets[0].parentNode.appendChild(tempDiv);
    gsap.set(tempDiv, {
        visibility: "hidden",
        position: "absolute",
        width: 0,
        height: 0,
        top: "50%",
        left: "50%",
        xPercent: -50,
        yPercent: -50
    });
    targets.forEach((el) => {
        if (draggable) {
            el.addEventListener(eventTypes[0], onPress);
            el.addEventListener(eventTypes[2], onRelease);
            el.addEventListener(eventTypes[3], onRelease);
        } else {
            el.addEventListener("click", _onClick);
        }
    });

    self.snap = angleInc;
    draggable &&
        (self.draggable = draggable =
            Draggable.create(tempDiv, {
                type: "rotation",
                snap: gsap.utils.snap(angleInc),
                inertia: true,
                onThrowComplete: () => {
                    autoAdvanceCall && autoAdvanceCall.restart(true);
                    onStop && onStop(activeElement, self);
                },
                onThrowUpdate: syncDraggable,
                onDrag: syncDraggable
            })[0]);
    self.activeElement(gsap.utils.toArray(activeElement)[0] || targets[0]);
    return self;
}

function handleWheel(event, carousel, container) {
    if (!carousel) return;
    const instance = carousels.get(container);
    if (!instance) return;

    instance.wheelAccumulator += event.deltaY;
    if (Math.abs(instance.wheelAccumulator) < WHEEL_THRESHOLD || instance.scrollTicking) return;
    instance.scrollTicking = true;
    const direction = instance.wheelAccumulator > 0 ? "next" : "previous";
    instance.wheelAccumulator = 0;
    requestAnimationFrame(() => {
        carousel[direction]();
        instance.scrollTicking = false;
    });
}

