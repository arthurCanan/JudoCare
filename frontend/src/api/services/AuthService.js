import api from "../axios";

export async function login(email, senha) {
    const response = await api.post('/auth/login', {
        email,
        senha    
    });
    return response.data;
}

export async function register(nome, email, senha, tipo_usuario){
    const response = await api.post('/auth/register', {
        nome,
        email,
        senha,
        tipo_usuario
    });
    return response.data;
}

export async function getLoggedUser() {
    const response = await api.get('/auth/me');
    return response.data;
}
