import React from 'react';
import { createRoot } from 'react-dom/client';
import { BloomingCanvas } from './BloomingCanvas';
import { DEFAULT_FLOWERS, preloadFlowerImages } from './flowers';

const transitions = {
    opening: { mode: 'video' },
    appreciation: { mode: 'video' },
    memories: { mode: 'bomb' },
    gift: { mode: 'video', flower: 'lily-cream' },
    'thank-you': { mode: 'bomb', flower: 'sunflower-warm' },
};

function assetsFor(transition) {
    return transition.flower
        ? DEFAULT_FLOWERS.filter(asset => asset.id === transition.flower)
        : DEFAULT_FLOWERS;
}

export function prepare(destination) {
    return preloadFlowerImages(assetsFor(transitions[destination] ?? transitions.opening));
}

export function play(layer, destination, signal) {
    const transition = transitions[destination] ?? transitions.opening;
    const assets = assetsFor(transition);
    const root = createRoot(layer);
    let finishFade;
    const faded = new Promise(resolve => { finishFade = resolve; });
    return new Promise((resolve) => {
        const skip = () => {
            clearTimeout(timeout);
            signal.removeEventListener('abort', skip);
            root.unmount();
            resolve(null);
        };
        const timeout = setTimeout(skip, 10000);
        signal.addEventListener('abort', skip, { once: true });
        root.render(React.createElement(BloomingCanvas, {
            mode: transition.mode,
            assets,
            fadeOutOnClick: false,
            onError: skip,
            onComplete: fade => {
                clearTimeout(timeout);
                resolve(async () => {
                    fade();
                    await faded;
                    signal.removeEventListener('abort', skip);
                    root.unmount();
                });
            },
            onFadeOutComplete: finishFade,
        }));
    });
}
