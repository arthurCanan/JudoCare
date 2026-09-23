import api from "@/api/axios";

export function getSolicitacoes() {
    return api.get('/matricula/solicitacao');
}


export function getSolicitacoesForFamilia() {
    return api.get('/matricula/solicitacao/familia');
}

export function getSolicitacaoById(id_solicitacao) {
    return api.get(`/matricula/solicitacao/${id_solicitacao}`);
}

export function createSolicitacao(data) {
    return api.post('/matricula/solicitacao', data);
}

export function updateStatusSolicitacao(id_solicitacao, status_solicitacao, motivo_recusa = null) {
    return api.put(`/matricula/solicitacao/${id_solicitacao}`, {
        status_solicitacao,
        motivo_recusa
    });
}