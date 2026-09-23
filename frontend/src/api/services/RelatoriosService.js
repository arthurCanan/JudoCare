// src/api/services/RelatorioService.js
import api from '../axios';

export async function getRelatorios() {
    return await api.get('/relatorios');
}

export async function getRelatorio(idRelatorio) {
    return await api.get(`/relatorio/${idRelatorio}`);
}

export async function createRelatorio(idAcompanhamento, data) {
    return await api.post(`/acompanhamento/${idAcompanhamento}/relatorio`, data);
}

export async function updateRelatorio(idRelatorio, data) {
    return await api.put(`/relatorio/${idRelatorio}`, data);
}

export async function deleteRelatorio(idRelatorio) {
    return await api.delete(`/relatorio/${idRelatorio}`);
}