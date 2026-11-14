import {animate, splitText, stagger} from './lib/anime.esm.js'

addEventListener('DOMContentLoaded', ev => {
    // анимация лого
    const { chars } = splitText('#logo', { words: false, chars: true });
    animate(chars, {
        y: [
            { to: '-1.25rem', ease: 'outExpo', duration: 600 },
            { to: 0, ease: 'outBounce', duration: 800, delay: 100 }
        ],
        rotate: {
            from: '-1turn',
            delay: 0
        },
        delay: stagger(50),
        ease: 'inOutCirc',
    });
})
