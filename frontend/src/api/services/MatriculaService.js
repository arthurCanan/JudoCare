import api from "@/api/axios";

export function getMatriculasRecentes() {
    return api.get('crianca/matricula/recentes');
}

export function getTotalMatriculas(){
    return api.get('crianca/matricula/total');
}

export function getMatriculas(){
    return api.get('crianca/matricula');
}

export function getMatriculaById(id){
    return api.get(`crianca/matricula/${id}`);
}

export function getMatriculaByIdCrianca(id){
    return api.get(`/crianca/${id}/matricula`);
}