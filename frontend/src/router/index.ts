
import { createRouter, createWebHistory } from 'vue-router';

import RegisterView from '../views/RegisterView.vue';
import LoginView from '../views/LoginView.vue';
import DashboardView from '../views/DashboardView.vue';
import MerchantDashboard from '../views/MerchantDashboard.vue';
import CustomerDashboard from '../views/CustomerDashboard.vue';
import MerchantMenus from '../views/MerchantMenus.vue';
import MerchantOrders from '../views/MerchantOrders.vue';
import MerchantInvoices from '../views/MerchantInvoices.vue';
import CustomerMenus from '../views/CustomerMenus.vue';
import CustomerInvoices from '../views/CustomerInvoices.vue';
import CustomerOrders from '../views/CustomerOrders.vue';
import CustomerInvoice from '../views/CustomerInvoice.vue';

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/register', name: 'register', component: RegisterView },
  { path: '/login', name: 'login', component: LoginView },
  { path: '/dashboard', name: 'dashboard', component: DashboardView },

  { path: '/merchant-dashboard', name: 'merchant-dashboard', component: MerchantDashboard },
  { path: '/customer-dashboard', name: 'customer-dashboard', component: CustomerDashboard },

  { path: '/merchant-menus', name: 'merchant-menus', component: MerchantMenus },
  { path: '/merchant-orders', name: 'merchant-orders', component: MerchantOrders },
  { path: '/merchant-invoices', name: 'merchant-invoices', component: MerchantInvoices },

  { path: '/customer-menus', name: 'customer-menus', component: CustomerMenus },
  { path: '/customer-orders', name: 'customer-orders', component: CustomerOrders },
  { path: '/customer-invoices', name: 'customer-invoices', component: CustomerInvoices },
  {
    path: '/customer/invoices/:id',
    name: 'customer-invoice',
    component: CustomerInvoice,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
