import axios from 'axios';

const api = axios.create({
    baseURL: 'http://127.0.0.1:8000/api', 
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    }
});

// INTERCEPTOR: Se ejecuta antes de enviar cualquier petición
api.interceptors.request.use((config) => {
    // 1. Buscamos el token en la memoria del navegador
    const token = localStorage.getItem('token');
    
    // 2. Si el token existe, se lo pegamos a la cabecera (Header)
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    
    return config;
}, (error) => {
    return Promise.reject(error);
});

export default api;