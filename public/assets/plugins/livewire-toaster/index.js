import { Hub } from './hub.js';
import * as Toaster from './toaster.js';

window.Toaster = Toaster;

document.addEventListener('alpine:init', () => {
    window.Alpine.plugin(Hub);
});
