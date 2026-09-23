import api from "@/api/axios";

export function getCriancas(){
    return api.get('/crianca');
}

export function getCriancaById(id){
    return api.get(`/crianca/${id}`);
}

// CRIAR CRIANÇA
export function createCrianca(
    nome,
    data_nascimento,
    diagnostico = null
){
    return api.post('/crianca', {
        nome,
        data_nascimento,
        diagnostico
    });
}

// ATUALIZAR CRIANÇA
export function updateCrianca(
    id_crianca,
    nome,
    data_nascimento,
    diagnostico = null
){
    return api.put(`/crianca/${id_crianca}`, {
        nome,
        data_nascimento,
        diagnostico
    });
}

// DELETAR CRIANÇA
export function deleteCrianca(id_crianca){
    return api.delete(`/crianca/${id_crianca}`);
}