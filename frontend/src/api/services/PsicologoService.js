import api from '../axios';

export async function store(id_usuario, nome, crp, especialidade, cidade){
    const response = await api.post('/psicologo', {
        id_usuario,
        nome,
        crp,
        especialidade,
        cidade
    });
    return response.data;
}