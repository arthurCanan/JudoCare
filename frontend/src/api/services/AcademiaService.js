import api from '../axios';

export async function store(id_usuario, nome_fantasia, telefone, endereco, cidade){
    const response = await api.post('/academia', {
        id_usuario,
        nome_fantasia,
        telefone,
        endereco,
        cidade
    });
    return response.data;
}

export async function getAcademias() {
    return api.get('/academia/');
}

export async function getAcademiaById(id){
    return api.get(`/academia/${id}`);
}

export async function getLoggedAcademia(){
    return api.get('/academia/me');
}