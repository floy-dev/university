import {animate} from './lib/anime.esm.js'

addEventListener('DOMContentLoaded', ev => {
    // анимация карточек
    animate('.card', {
        opacity: [0, 1],
        delay: 200,
        duration: 2000
    })
})
