import './bootstrap';
import '../css/app.css';

import { createApp } from 'vue';
import axios from 'axios';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Make Vue available globally for inline scripts
window.Vue = { createApp };

// Register global components with kebab-case names
const components = import.meta.glob('./components/**/*.vue', { eager: true });
Object.keys(components).forEach((path) => {
    const component = components[path];
    const name = path.split('/').pop().replace('.vue', '');
    const kebabName = name.replace(/([A-Z])/g, '-$1').toLowerCase().replace(/^-/, '');
    window[name] = component.default;
    window[kebabName] = component.default;
});

// Auto-mount Vue apps if elements exist
document.addEventListener('DOMContentLoaded', () => {
    const aiAssistantApp = document.getElementById('ai-assistant-app');
    const waecAppElement = document.getElementById('waec-app');
    const appResourcesElement = document.getElementById('app-resources');
    
    if (aiAssistantApp) {
        const app = createApp({});
        if (window.AiAssistant) {
            app.component('AiAssistant', window.AiAssistant);
            app.component('ai-assistant', window.AiAssistant);
        }
        app.mount('#ai-assistant-app');
    }
    
    if (waecAppElement) {
        const app = createApp({});
        if (window.WaecPractice) {
            app.component('WaecPractice', window.WaecPractice);
            app.component('waec-practice', window.WaecPractice);
        }
        app.mount('#waec-app');
    }
    
    if (appResourcesElement) {
        const app = createApp({});
        if (window.ResourceGrid) {
            app.component('ResourceGrid', window.ResourceGrid);
            app.component('resource-grid', window.ResourceGrid);
        }
        app.mount('#app-resources');
    }
});

