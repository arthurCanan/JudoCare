import api from "@/api/axios";

/**
 * =========================
 * AGENDA DO PSICÓLOGO
 * =========================
 */

/**
 * LISTAR TODA A AGENDA
 */
export function getAgenda() {
    return api.get('/psicologo/agenda');
}

export async function createAgenda(
    id_acompanhamento,
    data_hora,
    observacao
){
    return await api.post(
        '/psicologo/agenda',
        {
            id_acompanhamento,
            data_hora,
            observacao
        }
    );
}

/**
 * BUSCAR SESSÃO ESPECÍFICA
 */
export function getAgendaById(id_agenda) {
    return api.get(`/psicologo/agenda/${id_agenda}`);
}

/**
 * PRÓXIMAS SESSÕES (dashboard)
 */
export function getProximasAgenda() {
    return api.get('/psicologo/agenda/proximas');
}

/**
 * TOTAL (dashboard KPI)
 */
export function getTotalAgenda() {
    return api.get('/psicologo/agenda/total');
}

/**
 * ATUALIZAR STATUS DA SESSÃO
 * (PATCH /status)
 */
export function updateAgendaStatus(id_agenda, status) {
    return api.patch(`/psicologo/agenda/${id_agenda}/status`, {
        status
    });
}

/**
 * ATUALIZAR DATA DA SESSÃO
 * (PUT completo ou parcial dependendo do backend)
 */
export function updateAgendaData(id_agenda, data_inicio, data_fim) {
    return api.put(`/psicologo/agenda/${id_agenda}`, {
        data_inicio,
        data_fim
    });
}

/**
 * DELETAR SESSÃO
 */
export function deleteAgenda(id_agenda) {
    return api.delete(`/psicologo/agenda/${id_agenda}`);
}