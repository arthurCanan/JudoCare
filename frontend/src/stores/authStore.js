import { defineStore } from "pinia";
import { login as loginApi } from "@/api/services/AuthService.js";
import { register as registerApi } from "@/api/services/AuthService.js";

function jsonParse(key){
    try {
        const value = localStorage.getItem(key);
        return value? JSON.parse(value) : null;
    } catch{
        return null;
    }
}

export const useAuthStore = defineStore("auth", {
    state: () => ({
        token: localStorage.getItem('token'),
        usuario: jsonParse('usuario')
    }),

    getters: {
        isAuthenticated: state => !!state.token,
        tipoUsuario: state => state.usuario?.tipo_usuario
    },

    actions: {
        async login(email, senha) {
            const data = await loginApi(email, senha)

            this.token = data.token;
            this.usuario = data.usuario;

            localStorage.setItem('token', data.token);
            localStorage.setItem('usuario', JSON.stringify(data.usuario));
            return data;
        },

        async register(nome, email, senha, tipo_usuario){
            const data = await registerApi(nome, email, senha, tipo_usuario);

            return data;
        },

        logout(){
            this.token = null;
            this.usuario = null;
            localStorage.clear();
        }
    }
});