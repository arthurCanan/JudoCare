import api from "@/api/axios";

export function getAcompanhamentosRecentes(){
    return api.get('/crianca/acompanhamento/recentes');
}

export function getAcompanhamentos(){
    return api.get('/crianca/acompanhamento');
}

export function getTotalAcompanhamentos(){
    return api.get('/crianca/acompanhamento/total');
}

export function getAcompanhamentoByIdCrianca(id){
    return api.get(`/crianca/${id}/acompanhamento`);
}

export async function createAcompanhamento(
    idCrianca,
    descricao,
    observacoes,
    dataInicio
){
    return api.post(
        `/crianca/${idCrianca}/acompanhamento`,
        {
            descricao,
            observacoes,
            data_inicio: dataInicio
        }
    );
}

/**
 * BUSCAR ACOMPANHAMENTO ESPECÍFICO
 */
export function getAcompanhamentoById(idAcompanhamento){
    return api.get(
        `/acompanhamento/${idAcompanhamento}`
    );
}

/**
 * FINALIZAR ACOMPANHAMENTO
 */
export function finalizarAcompanhamento(idAcompanhamento){
    return api.patch(
        `/acompanhamento/${idAcompanhamento}/status`,
        {
            status: 'CONCLUIDO'
        }
    );
}

/**
 * REABRIR ACOMPANHAMENTO
 */
export function reabrirAcompanhamento(idAcompanhamento){
    return api.patch(
        `/crianca/acompanhamento/${idAcompanhamento}/status`,
        {
            status: 'EM_ANDAMENTO'
        }
    );
}

/**
 * ATUALIZAR ACOMPANHAMENTO
 */
export function updateAcompanhamento(
    id,
    dados
){
    return api.put(
        `/crianca/acompanhamento/${id}`,
        dados
    );
}

/**
 * DELETAR ACOMPANHAMENTO
 */
export function deleteAcompanhamento(idAcompanhamento){
    return api.delete(
        `/acompanhamento/${idAcompanhamento}`
    );
}