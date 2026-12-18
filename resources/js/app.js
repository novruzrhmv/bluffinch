import { play } from './sounds';

window.sounds = { play };

navigator.serviceWorker?.register('/sw.js');
