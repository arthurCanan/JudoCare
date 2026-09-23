import api from '../axios';

export async function store(id_professor, id_academia, nome, graduacao, especializacao){
    const response = await api.post('/professor', {
        id_professor,
        id_academia,
        nome,
        graduacao,
        especializacao
    });
    return response.data;
}

export async function getProfessores(){
    return api.get('/professor');
}

export async function getProfessorById(id){
    return api.get(`/professor/${id}`);
}

export async function updateProfessor(id_professor, id_academia, nome, graduacao, especializacao){
    const response = await api.put(`/professor/${id_professor}`, {
        id_professor, 
        id_academia,
        nome,
        graduacao,
        especializacao
    });
    return response.data;
}

export async function deleteProfessor(id){
    return api.delete(`/professor/${id}`);
}