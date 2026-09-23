import api from '../axios';

export async function store(id_usuario, nome_responsavel, telefone, necessidades_especiais, cidade){
    const response = await api.post('/familia', {
        id_usuario,
        nome_responsavel,
        telefone,
        necessidades_especiais,
        cidade
    });
    return response.data;
}

export function getFamiliaForCrianca(id_crianca){
    return api.get(`/crianca/${id_crianca}/familia`);
}
