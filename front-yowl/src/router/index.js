import { createRouter, createWebHistory } from 'vue-router';
import SignIn from '../components/SignIn.vue';
import SignUp from '../components/SignUp.vue';
// import ProfilVue from '@/components/profilVue.vue';
import MyProfile from '@/components/MyProfile.vue';


const routes = [
  {
    path: '/',
    name: 'SignIn',
    component: SignIn,
  },
  {
    path: '/signup',
    name: 'SignUp',
    component: SignUp,
  },
  {
    path: '/profil',
    name: 'Profil',
    // component: ProfilVue,
    component: MyProfile,
  },
];

export default createRouter({
  history: createWebHistory(),
  routes,
});
