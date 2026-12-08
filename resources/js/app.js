import Alpine from 'alpinejs';
import { digitalClock } from './clock';
import { timerWorkspace } from './timers/workspace';

window.Alpine = Alpine;

Alpine.data('digitalClock', digitalClock);
Alpine.data('timerWorkspace', timerWorkspace);

Alpine.start();
