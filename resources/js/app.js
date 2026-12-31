import Alpine from 'alpinejs';
import { tracker } from './components/tracker';
import "../css/app.css";

window.Alpine = Alpine;
window.tracker = tracker;

Alpine.start();
