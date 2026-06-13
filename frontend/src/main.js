import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';

// Importa el archivo principal de estilos, habilitando las utilidades de Tailwind CSS
import './style.css'; 

// 1. Importación de las librerías gráficas de PrimeVue
import Card from 'primevue/card';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import DataTable from 'primevue/datatable'; 
import Column from 'primevue/column';       
import Dialog from 'primevue/dialog'; 

import 'primeicons/primeicons.css';

const app = createApp(App);

app.use(router); 
app.use(PrimeVue, {
    theme: {
        preset: Aura
    }
});

// 2. Inicialización y registro global de los componentes de interfaz
app.component('Card', Card);
app.component('Button', Button);
app.component('InputText', InputText);
app.component('Password', Password);
app.component('DataTable', DataTable); 
app.component('Column', Column);       
app.component('Dialog', Dialog); 

app.mount('#app');