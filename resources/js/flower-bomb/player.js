import React from 'react';
import { createRoot } from 'react-dom/client';
import { BloomingCanvas } from './BloomingCanvas';
import { DEFAULT_FLOWERS } from './flowers';

const transitions = {
    opening: { mode: 'video' },
    appreciation: { mode: 'video' },
    memories: { mode: 'bomb' },
    gift: { mode: 'video', flower: 'lily-cream' },
    'thank-you': { mode: 'bomb', flower: 'sunflower-warm' },
};

export function play(layer, destination) {
    const transition = transitions[destination] ?? transitions.opening;
    const assets = transition.flower
        ? DEFAULT_FLOWERS.filter(asset => asset.id === transition.flower)
        : DEFAULT_FLOWERS;
    const root = createRoot(layer);
    return new Promise((resolve) => {
        const finish = () => {
            clearTimeout(timeout);
            root.unmount();
            resolve();
        };
        // Keep the journey accessible if a flower image fails to load.
        const timeout = setTimeout(finish, 10000);
        root.render(React.createElement(BloomingCanvas, {
            mode: transition.mode,
            assets,
            fadeAfterBloom: true,
            onFadeOutComplete: finish,
        }));
    });
}
