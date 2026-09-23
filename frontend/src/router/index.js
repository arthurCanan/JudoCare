import { createRouter, createWebHistory, useRoute } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';
import Register from '@/views/Register.vue'; 
import DashboardLayout from '@/components/layout/DashboardLayout.vue';
import DashboardHome from '@/views/DashboardHome.vue';
import Login from '@/views/Login.vue';
import Index from '@/views/Index.vue';
import RegisterTipo from '@/views/RegisterTipo.vue';
import RegisterDependente from '@/views/RegisterDependente.vue';
import RegisterSolicitacao from '@/components/register/dependentes/RegisterSolicitacao.vue';
import Details from '@/views/Details.vue';
import List from '@/views/List.vue';
import ProfileEdit from '@/views/profileEdit.vue';

const routes = [
  {path: '/', redirect:'/JudoCare'},
  {path: '/JudoCare', component: Index},
  {path: '/login', component: Login},
  {path: '/register', component: Register, meta: {showBack: true}},
  {path: '/register/info', component: RegisterTipo, meta: {showBack: false}},
  {
    path: '/dashboard', 
    component: DashboardLayout, 
    meta: { 
      requiresAuth: true,
      roles: ['PSICOLOGO', 'FAMILIA', 'ACADEMIA'],
      breadcrumb: 'Dashboard',
      showBack: false
    }, 
    children: [
      {path: '', component: DashboardHome},
      {path: ':typeList', component: List, meta: { showBack: false, breadcrumb: `List` }},
      {path: 'matricula/solicitacao/', component: RegisterSolicitacao, meta: {showBack: false, breadcrumb: `Solicitacao de Matricula`}}
    ]
  },
  {path: '/register/:typeDependente', component: RegisterDependente, meta: {showBack: true}},
  {path: '/register/:typeDependente/:id', component: RegisterDependente, meta: {showBack: true}},
  {path: '/details/:typeDetail/:id', component: Details, meta: { showBack: true }},
  {path: '/profile/:typeProfile/:id', component: ProfileEdit, meta:{showBack: true}},
]

const router = createRouter({
  history: createWebHistory(),
  routes
});

router.beforeEach(to => {
  const auth = useAuthStore();

  if(to.meta?.requiresAuth && !auth.isAuthenticated){
    return '/login';
  }

  if(to.meta?.roles && !to.meta.roles.includes(auth.tipoUsuario)){
    return '/dashboard';
  }
  
  return true;
});

export default router
