import Alpine from 'alpinejs';
import L from 'leaflet';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

window.Alpine = Alpine;
window.L = L;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

/**
 * Interactive Web Audio API Synthesizer, SpeechSynthesis Voice Guide,
 * Scroll Tick Feedback, and Editorial Visual Effects.
 */
const PortalAudio = (() => {
    let AC = null;
    let MG = null;
    let SG = null;
    let mOn = true;
    let mStarted = false;
    let schedTimer = null;
    let nextT = 0;
    let stp = 0;

    try {
        if (localStorage.getItem('np_music') === '0') {
            mOn = false;
        }
    } catch {
        // Ignore storage restrictions
    }

    const MEL = [69, 65, 67, 62, 65, 67, 69, 0, 72, 69, 67, 65, 67, 65, 62, 0];
    const CH = [
        [50, 57, 62],
        [46, 53, 62],
        [53, 57, 65],
        [48, 55, 64],
    ];

    function hz(m) {
        return 440 * Math.pow(2, (m - 69) / 12);
    }

    function ensureContext() {
        if (!AC) {
            const C = window.AudioContext || window.webkitAudioContext;
            if (!C) {
                return null;
            }
            AC = new C();
            MG = AC.createGain();
            MG.gain.value = 0;
            MG.connect(AC.destination);
            SG = AC.createGain();
            SG.gain.value = 0.58;
            SG.connect(AC.destination);
        }
        if (AC.state === 'suspended') {
            AC.resume().catch(() => {});
        }
        return AC;
    }

    function tone(f, t0, d, type, v, dest) {
        if (!AC || !dest) return;
        const o = AC.createOscillator();
        const g = AC.createGain();
        o.type = type || 'sine';
        o.frequency.value = f;
        g.gain.setValueAtTime(0, t0);
        g.gain.linearRampToValueAtTime(v, t0 + 0.05);
        g.gain.exponentialRampToValueAtTime(0.0001, t0 + d);
        o.connect(g);
        g.connect(dest);
        o.start(t0);
        o.stop(t0 + d + 0.05);
    }

    function sched() {
        if (!AC || !mOn) return;
        while (nextT < AC.currentTime + 0.6) {
            const b = stp % 16;
            const n = MEL[b];
            if (n) {
                tone(hz(n), nextT, 1.5, 'triangle', 0.45, MG);
            }
            if (b % 4 === 0) {
                CH[b / 4].forEach((m) => tone(hz(m), nextT, 3.4, 'sine', 0.2, MG));
            }
            nextT += 0.85;
            stp++;
        }
    }

    function setMuButton() {
        const b = document.getElementById('mu');
        if (!b) return;
        b.className = mOn ? (mStarted ? 'on' : '') : 'off';
        b.setAttribute('aria-pressed', mOn ? 'true' : 'false');
    }

    function level(v) {
        if (AC && MG) {
            MG.gain.cancelScheduledValues(AC.currentTime);
            MG.gain.linearRampToValueAtTime(v, AC.currentTime + 0.55);
        }
    }

    function musicStart() {
        if (!mOn || !ensureContext()) return;
        if (!mStarted) {
            mStarted = true;
            nextT = AC.currentTime + 0.2;
            schedTimer = window.setInterval(sched, 200);
        }
        level(0.14);
        setMuButton();
    }

    function duck(on) {
        if (mOn && mStarted) {
            level(on ? 0.04 : 0.14);
        }
    }

    function sfx(k, x = 0) {
        if (!mOn || !AC || AC.state !== 'running') return;
        const t = AC.currentTime;
        if (k === 'tick') {
            tone(480 + (x % 8) * 52, t, 0.11, 'sine', 0.2, SG);
        } else if (k === 'open') {
            tone(hz(74), t, 0.45, 'triangle', 0.28, SG);
            tone(hz(81), t + 0.12, 0.75, 'triangle', 0.28, SG);
        } else if (k === 'ok') {
            [72, 76, 79].forEach((m, i) => tone(hz(m), t + i * 0.09, 0.4, 'triangle', 0.34, SG));
        } else if (k === 'no') {
            tone(150, t, 0.32, 'sawtooth', 0.16, SG);
            tone(115, t + 0.12, 0.42, 'sawtooth', 0.16, SG);
        }
    }

    function toggle() {
        mOn = !mOn;
        try {
            localStorage.setItem('np_music', mOn ? '1' : '0');
        } catch {
            // Ignore
        }
        if (mOn) {
            musicStart();
            sfx('open');
        } else {
            level(0);
            if (window.speechSynthesis) {
                window.speechSynthesis.cancel();
            }
        }
        setMuButton();
    }

    function say(text, { onStart, onEnd, force = false } = {}) {
        const ss = window.speechSynthesis;
        if (!ss || !window.SpeechSynthesisUtterance) {
            onEnd && onEnd();
            return false;
        }
        if (!mOn && !force) {
            onEnd && onEnd();
            return false;
        }

        ss.cancel();
        const u = new SpeechSynthesisUtterance(String(text).replace(/\*/g, ''));
        u.lang = 'id-ID';
        u.rate = 0.95;

        const idVoice = ss.getVoices().find((v) => /^id/i.test(v.lang));
        if (idVoice) {
            u.voice = idVoice;
        }

        let finished = false;
        const done = () => {
            if (finished) return;
            finished = true;
            duck(false);
            onEnd && onEnd();
        };

        u.onstart = () => {
            duck(true);
            onStart && onStart();
        };
        u.onend = done;
        u.onerror = done;
        ss.speak(u);
        return true;
    }

    function stopSpeech() {
        if (window.speechSynthesis) {
            window.speechSynthesis.cancel();
        }
        duck(false);
    }

    function init() {
        const muBtn = document.getElementById('mu');
        if (muBtn) {
            muBtn.addEventListener('click', toggle);
        }
        const firstGesture = () => {
            document.removeEventListener('pointerdown', firstGesture);
            document.removeEventListener('keydown', firstGesture);
            musicStart();
        };
        document.addEventListener('pointerdown', firstGesture);
        document.addEventListener('keydown', firstGesture);
        setMuButton();
    }

    return {
        init,
        musicStart,
        sfx,
        say,
        stopSpeech,
        isOn: () => mOn,
    };
})();

window.PortalAudio = PortalAudio;

function initLenisAndProgress() {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const progressEl = document.getElementById('scroll-progress');

    if (progressEl) {
        gsap.to(progressEl, {
            scaleX: 1,
            ease: 'none',
            scrollTrigger: {
                trigger: document.documentElement,
                start: 'top top',
                end: 'bottom bottom',
                scrub: 0.2,
            },
        });
    }

    if (prefersReduced) {
        return;
    }

    const lenis = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        orientation: 'vertical',
        gestureOrientation: 'vertical',
        smoothWheel: true,
        touchMultiplier: 1.8,
        infinite: false,
    });

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    window.PortalLenis = lenis;

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            if (!targetId || targetId === '#') return;
            const targetEl = document.querySelector(targetId);
            if (targetEl) {
                e.preventDefault();
                lenis.scrollTo(targetEl, { offset: -72, duration: 1.2 });
            }
        });
    });
}

function initReveals() {
    const items = gsap.utils.toArray('.rv');
    if (!items.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        items.forEach((el) => el.classList.add('on'));
        return;
    }

    ScrollTrigger.batch(items, {
        start: 'top 88%',
        once: true,
        onEnter: (batch) => {
            gsap.to(batch, {
                autoAlpha: 1,
                y: 0,
                duration: 0.65,
                stagger: 0.08,
                ease: 'power3.out',
                onStart: () => batch.forEach((el) => el.classList.add('on')),
            });
        },
    });
}

function initScrollChoreography() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const mm = gsap.matchMedia();

    // Desktop: Scrubbed parallax & archival tilt straightening
    mm.add('(min-width: 768px)', () => {
        // Home Vertical History Timeline
        gsap.utils.toArray('.timeline-item').forEach((item, idx) => {
            const frame = item.querySelector('.timeline-photo-frame');
            const yearEl = item.querySelector('.timeline-year');
            const copyEl = item.querySelector('.timeline-copy');
            const initialTilt = idx % 2 === 0 ? -3.5 : 3.5;

            if (frame) {
                gsap.fromTo(
                    frame,
                    { y: 42, rotation: initialTilt, scale: 0.94, autoAlpha: 0.75 },
                    {
                        y: -18,
                        rotation: 0,
                        scale: 1,
                        autoAlpha: 1,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: item,
                            start: 'top 88%',
                            end: 'center 42%',
                            scrub: 1,
                        },
                    }
                );
            }

            if (yearEl) {
                gsap.fromTo(
                    yearEl,
                    { y: 50, autoAlpha: 0.2 },
                    {
                        y: -30,
                        autoAlpha: 1,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: item,
                            start: 'top 90%',
                            end: 'bottom 30%',
                            scrub: 1,
                        },
                    }
                );
            }

            if (copyEl) {
                gsap.from(copyEl, {
                    y: 26,
                    autoAlpha: 0,
                    duration: 0.7,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: item,
                        start: 'top 80%',
                        once: true,
                    },
                });
            }
        });

        // Hero Detail Stage Parallax
        const stage = document.querySelector('.stage');
        if (stage) {
            const portrait = stage.querySelector('.hero-portrait');
            const yr = stage.querySelector('.yr');
            if (portrait) {
                gsap.to(portrait, {
                    yPercent: -12,
                    scale: 1.03,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: stage,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 1,
                    },
                });
            }
            if (yr) {
                gsap.to(yr, {
                    yPercent: 18,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: stage,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 1,
                    },
                });
            }
        }
    });

    // Mobile (< 768px): Snappy fade-ins without heavy scrubbing
    mm.add('(max-width: 767px)', () => {
        gsap.utils.toArray('.timeline-item').forEach((item) => {
            gsap.from(item, {
                y: 22,
                autoAlpha: 0,
                duration: 0.55,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: item,
                    start: 'top 88%',
                    once: true,
                },
            });
        });
    });

    // Directory Staggered Batch
    const dirCards = gsap.utils.toArray('.dir-card');
    if (dirCards.length) {
        gsap.set(dirCards, { autoAlpha: 0, y: 24 });
        ScrollTrigger.batch(dirCards, {
            start: 'top 90%',
            once: true,
            onEnter: (batch) => {
                gsap.to(batch, {
                    autoAlpha: 1,
                    y: 0,
                    duration: 0.55,
                    stagger: 0.07,
                    ease: 'power3.out',
                });
            },
        });
    }
}

function initHeroStrip() {
    const st = document.getElementById('strip');
    const mk = document.getElementById('mk');
    if (!st) return;

    st.addEventListener(
        'wheel',
        (e) => {
            if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
                st.scrollLeft += e.deltaY * 1.1;
                e.preventDefault();
            }
        },
        { passive: false }
    );

    const its = Array.from(st.querySelectorAll('.it'));
    const hudName = document.getElementById('active-hero-name');
    const hudMeta = document.getElementById('active-hero-meta');
    const hudYear = document.getElementById('active-hero-year');
    const hudLink = document.getElementById('active-hero-link');
    const rangeCurrentYear = document.getElementById('range-current-year');

    let lastCenteredIndex = -1;
    let activeCategory = 'all';

    // Desktop drag-to-scroll
    let isDown = false;
    let startX = 0;
    let scrollLeftStart = 0;
    let hasDragged = false;

    st.addEventListener('pointerdown', (e) => {
        if (e.pointerType !== 'mouse') return;
        isDown = true;
        hasDragged = false;
        startX = e.pageX - st.offsetLeft;
        scrollLeftStart = st.scrollLeft;
        st.classList.add('is-dragging');
    });

    window.addEventListener('pointerup', () => {
        if (!isDown) return;
        isDown = false;
        st.classList.remove('is-dragging');
        window.setTimeout(() => {
            hasDragged = false;
        }, 50);
    });

    st.addEventListener('pointermove', (e) => {
        if (!isDown) return;
        const x = e.pageX - st.offsetLeft;
        const walk = (x - startX) * 1.35;
        if (Math.abs(walk) > 6) {
            hasDragged = true;
        }
        st.scrollLeft = scrollLeftStart - walk;
    });

    its.forEach((card) => {
        card.addEventListener('click', (e) => {
            if (hasDragged) {
                e.preventDefault();
            }
        });
    });

    function updateMarker() {
        if (!mk || !mk.parentNode) return;
        const maxScroll = st.scrollWidth - st.clientWidth;
        const progress = maxScroll > 0 ? st.scrollLeft / maxScroll : 0;
        mk.style.transform = `translateX(${progress * (mk.parentNode.clientWidth - 24)}px)`;
    }

    function updateSpotlight(card) {
        if (!card) return;
        if (hudName) hudName.textContent = card.dataset.name || '';
        if (hudMeta) hudMeta.textContent = `${card.dataset.region || ''} · ${card.dataset.categoryLabel || ''}`;
        if (hudYear) hudYear.textContent = card.dataset.year || '';
        if (rangeCurrentYear) rangeCurrentYear.textContent = card.dataset.year || '';
        if (hudLink) hudLink.setAttribute('href', card.getAttribute('href') || '#');
    }

    function updateStripScales() {
        const center = st.scrollLeft + st.clientWidth / 2;
        let bestIdx = -1;
        let bestDist = Infinity;

        its.forEach((el, idx) => {
            if (el.classList.contains('dim')) {
                el.style.setProperty('--s', '0.88');
                el.style.setProperty('--r', '0deg');
                el.classList.remove('is-centered');
                return;
            }
            const cardCenter = el.offsetLeft + el.offsetWidth / 2;
            const signedDist = cardCenter - center;
            const dist = Math.abs(signedDist);
            if (dist < bestDist) {
                bestDist = dist;
                bestIdx = idx;
            }
            const proximity = Math.max(0, 1 - dist / (st.clientWidth * 0.55));
            const scale = 0.94 + 0.22 * proximity;
            // Subtle organic tilt like archival polaroids, straightening to 0deg at center
            const baseTilt = (idx % 2 === 0 ? -1 : 1) * 2.4;
            const tilt = baseTilt * (1 - proximity);

            el.style.setProperty('--s', scale.toFixed(3));
            el.style.setProperty('--r', `${tilt.toFixed(2)}deg`);
            el.classList.remove('is-centered');
        });

        if (bestIdx > -1 && its[bestIdx]) {
            its[bestIdx].classList.add('is-centered');
            updateSpotlight(its[bestIdx]);
            if (bestIdx !== lastCenteredIndex) {
                if (lastCenteredIndex > -1) {
                    PortalAudio.sfx('tick', bestIdx);
                }
                lastCenteredIndex = bestIdx;
            }
        }
    }

    st.addEventListener('scroll', () => {
        updateMarker();
        updateStripScales();
    });

    window.addEventListener('resize', () => {
        updateMarker();
        updateStripScales();
    });

    const prevBtn = document.getElementById('strip-prev');
    const nextBtn = document.getElementById('strip-next');
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            st.scrollBy({ left: -Math.max(260, st.clientWidth * 0.45), behavior: 'smooth' });
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            st.scrollBy({ left: Math.max(260, st.clientWidth * 0.45), behavior: 'smooth' });
        });
    }

    const searchInput = document.getElementById('q');
    const countLabel = document.getElementById('sn');
    const filterButtons = Array.from(document.querySelectorAll('.strip-filter-pill'));

    function applyFilters() {
        const val = searchInput ? searchInput.value.toLowerCase().trim() : '';
        let visibleCount = 0;
        let firstMatch = null;

        its.forEach((card) => {
            const hay = card.dataset.s || '';
            const cat = card.dataset.category || '';
            const matchSearch = !val || hay.includes(val);
            const matchCategory = activeCategory === 'all' || cat === activeCategory;
            const matched = matchSearch && matchCategory;

            card.classList.toggle('dim', !matched);
            if (matched) {
                visibleCount++;
                if (!firstMatch) firstMatch = card;
            }
        });

        if (countLabel) {
            countLabel.textContent = (val || activeCategory !== 'all')
                ? (visibleCount ? `${visibleCount} tokoh` : 'Tidak ditemukan')
                : '';
        }

        if (firstMatch && (visibleCount === 1 || activeCategory !== 'all')) {
            firstMatch.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' });
        }
        updateStripScales();
    }

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.filter || 'all';
            filterButtons.forEach((b) => b.classList.toggle('active', b === btn));
            PortalAudio.sfx('tick', 2);
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                const visible = st.querySelectorAll('.it:not(.dim)');
                if (visible.length === 1) {
                    window.location.href = visible[0].getAttribute('href');
                }
            }
        });
    }

    updateMarker();
    updateStripScales();
}

function initYearCounter() {
    const ye = document.querySelector('.stage .yr[data-year]');
    if (!ye) return;
    const target = parseInt(ye.dataset.year, 10);
    if (Number.isNaN(target)) return;

    PortalAudio.sfx('open');

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    let t0 = null;
    function step(t) {
        if (t0 === null) t0 = t;
        const p = Math.min(1, (t - t0) / 1100);
        const eased = 1 - Math.pow(1 - p, 3);
        ye.textContent = String(Math.round(target - 70 + 70 * eased));
        if (p < 1) {
            window.requestAnimationFrame(step);
        }
    }
    window.requestAnimationFrame(step);
}

document.addEventListener('DOMContentLoaded', () => {
    PortalAudio.init();
    initLenisAndProgress();
    initReveals();
    initHeroStrip();
    initScrollChoreography();
    initYearCounter();
    window.addEventListener('load', () => ScrollTrigger.refresh());
});

Alpine.start();
