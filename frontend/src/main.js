import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';

// 1. Importaciones de componentes de PrimeVue
import Card from 'primevue/card';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import DataTable from 'primevue/datatable'; 
import Column from 'primevue/column';       
import Dialog from 'primevue/dialog'; // <-- NUEVO: Agregado para la ventana flotante

import 'primeicons/primeicons.css';

const app = createApp(App);

app.use(router); 
app.use(PrimeVue, {
    theme: {
        preset: Aura
    }
});

// 2. Registro global de los componentes
app.component('Card', Card);
app.component('Button', Button);
app.component('InputText', InputText);
app.component('Password', Password);
app.component('DataTable', DataTable); 
app.component('Column', Column);       
app.component('Dialog', Dialog); // <-- NUEVO: Registrado

app.mount('#app');