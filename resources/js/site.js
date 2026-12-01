import '@fontsource/instrument-serif/latin-400.css';
import '@fontsource/instrument-serif/latin-400-italic.css';
import '@fontsource-variable/manrope/wght.css';

import Alpine from 'alpinejs';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

const motion = window.matchMedia('(prefers-reduced-motion: no-preference)');

Alpine.data('carousel', (count) => {
    let timer;
    let transition;
    let observer;
    let motionChanged;
    let gesture;
    let root;

    return {
        active: 0,
        previous: -1,
        announcement: '',
        canAnimate: motion.matches,
        playing: motion.matches && count > 1,
        onScreen: false,
        hovered: false,

        init() {
            root = this.$el;
            observer = new IntersectionObserver(([entry]) => {
                this.onScreen = entry.isIntersecting;
                this.syncPlayback();
            }, { threshold: 0.2 });
            observer.observe(root);

            motionChanged = ({ matches }) => {
                this.canAnimate = matches;
                if (!matches) {
                    transition?.progress(1);
                    this.pause();
                }
            };
            motion.addEventListener('change', motionChanged);
            this.$nextTick(() => {
                if (this.canAnimate && window.scrollY < 80 && !window.location.hash) {
                    const copy = root.querySelector('[data-story="0"]');
                    gsap.from(copy.children, {
                        y: 20,
                        opacity: 0.55,
                        duration: 0.85,
                        stagger: 0.09,
                        ease: 'power3.out',
                        clearProps: 'opacity,transform',
                    });
                }
                this.arm();
            });
        },

        destroy() {
            timer?.kill();
            transition?.kill();
            observer.disconnect();
            motion.removeEventListener('change', motionChanged);
        },

        arm() {
            timer?.kill();
            gsap.set(root.querySelectorAll('[data-progress]'), { clearProps: 'transform' });

            if (!this.playing) return;

            const progress = root.querySelector(`[data-progress="${this.active}"]`);
            timer = gsap.fromTo(progress, { scaleX: 0 }, {
                scaleX: 1,
                duration: 6.5,
                ease: 'none',
                paused: true,
                onComplete: () => this.select((this.active + 1) % count),
            });
            this.syncPlayback();
        },

        syncPlayback() {
            timer?.paused(!this.playing || !this.onScreen || this.hovered || document.hidden);
        },

        hover(event, value) {
            if (event.pointerType === 'mouse') {
                this.hovered = value;
                this.syncPlayback();
            }
        },

        play() {
            if (this.canAnimate && count > 1) {
                this.playing = true;
                this.arm();
            }
        },

        pause() {
            if (this.playing) {
                this.playing = false;
                this.arm();
            }
        },

        choose(index) {
            this.pause();
            if (this.select(index)) {
                this.announcement = `Diapositiva ${index + 1} de ${count}`;
            }
        },

        step(direction) {
            this.choose((this.active + direction + count) % count);
        },

        startSwipe(event) {
            const point = event.touches[0];
            gesture = event.touches.length === 1 && !event.target.closest('a, button')
                ? { x: point.clientX, y: point.clientY }
                : null;
        },

        endSwipe(event) {
            if (!gesture) return;

            const point = event.changedTouches[0];
            const x = point.clientX - gesture.x;
            const y = point.clientY - gesture.y;
            gesture = null;

            if (Math.abs(x) >= 55 && Math.abs(x) > Math.abs(y) * 1.4) {
                this.step(x < 0 ? 1 : -1);
            }
        },

        select(index) {
            if (index === this.active || index < 0 || index >= count) return false;

            transition?.progress(1);
            if (this.canAnimate) {
                const slide = root.querySelector(`[data-slide="${index}"]`);
                const story = root.querySelector(`[data-story="${index}"]`);
                const outgoing = root.querySelector(`[data-story="${this.active}"]`);

                gsap.set([slide, story], { opacity: 0 });
                this.previous = this.active;
                transition = gsap.timeline({
                    onComplete: () => {
                        this.previous = -1;
                        gsap.set([slide, story, outgoing], { clearProps: 'opacity' });
                    },
                })
                    .to(slide, { opacity: 1, duration: 1.25, ease: 'sine.inOut' }, 0)
                    .to(outgoing, { opacity: 0, duration: 0.24, ease: 'sine.in' }, 0)
                    .to(story, { opacity: 1, duration: 0.46, ease: 'sine.out' }, 0.24);
            }
            this.active = index;
            this.$nextTick(() => this.arm());

            return true;
        },
    };
});

Alpine.data('comparison', () => ({ position: 50 }));
Alpine.start();

gsap.registerPlugin(ScrollTrigger);
const animation = gsap.matchMedia();

animation.add('(prefers-reduced-motion: no-preference)', () => {
    const hero = document.querySelector('[data-hero-copy]');

    if (hero && window.scrollY < 80 && !window.location.hash) {
        gsap.from(hero.children, {
            y: 14,
            opacity: 0.65,
            duration: 0.65,
            stagger: 0.07,
            ease: 'power2.out',
            clearProps: 'opacity,transform',
        });
    }

    for (const region of document.querySelectorAll('[data-reveal]')) {
        const stagger = region.dataset.reveal === 'stagger';
        gsap.from(stagger ? region.children : region, {
            y: 24,
            opacity: 0.65,
            duration: 0.74,
            stagger: stagger ? 0.09 : 0,
            ease: 'power2.out',
            clearProps: 'opacity,transform',
            scrollTrigger: {
                trigger: region,
                start: 'top 89%',
                once: true,
            },
        });
    }
});

animation.add('(min-width: 48rem) and (prefers-reduced-motion: no-preference)', () => {
    for (const image of document.querySelectorAll('[data-parallax]')) {
        gsap.fromTo(image, { scale: 1.1, yPercent: -3 }, {
            yPercent: 3,
            ease: 'none',
            scrollTrigger: {
                trigger: image.parentElement,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 0.6,
            },
        });
    }
});
