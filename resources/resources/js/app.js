import './bootstrap';
import 'intro.js/introjs.css';
import introJs from 'intro.js';
import Alpine from 'alpinejs';

window.introJs = introJs; // Ajouter cette ligne
window.Alpine = Alpine;

Alpine.start();
