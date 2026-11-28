import Alpine from 'alpinejs';
import { initSite, track } from './site';
import recipePage from './recipe';

window.Alpine = Alpine;
window.gdTrack = track;
Alpine.data('recipePage', recipePage);
initSite();
Alpine.start();
