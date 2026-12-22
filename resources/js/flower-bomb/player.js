import React from 'react';
import { createRoot } from 'react-dom/client';
import { BloomingCanvas } from './BloomingCanvas';

export function play(layer) {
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
            mode: 'video',
            fadeAfterBloom: true,
            onFadeOutComplete: finish,
        }));
    });
}
