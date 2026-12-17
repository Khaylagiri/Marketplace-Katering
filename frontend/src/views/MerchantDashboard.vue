<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../services/api';

const router = useRouter();
const user = ref<any>(null);
const loading = ref(false);

onMounted(() => {
  const savedUser = localStorage.getItem('user');

  if (savedUser) {
    user.value = JSON.parse(savedUser);
  } else {
    router.push('/login');
  }
});

// Navigasi ke kelola menu
const goToMenus = () => {
  router.push('/merchant-menus');
};

// Navigasi ke pesanan masuk
const goToOrders = () => {
  router.push('/merchant-orders');
};

// Navigasi ke invoice
const goToInvoices = () => {
  router.push('/merchant-invoices');
};

// Logout melalui API Laravel
const logout = async () => {
  loading.value = true;

  try {
    const token = localStorage.getItem('token');

    await api.post('/logout', {}, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    localStorage.removeItem('token');
    localStorage.removeItem('user');

    router.push('/login');
  } catch (error) {
    alert('Logout gagal. Silakan coba lagi.');
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <div class="dashboard">
    <header class="header">
      <div>
        <h1>Marketplace Katering</h1>
        <p>Merchant Dashboard</p>
      </div>

      <button
        class="logout-button"
        @click="logout"
        :disabled="loading"
      >
        {{ loading ? 'Keluar...' : 'Logout' }}
      </button>
    </header>

    <main class="content">
      <section class="welcome">
        <h2>Selamat Datang!</h2>

        <p v-if="user">
          Halo, {{ user.name }}. Selamat mengelola bisnis katering kamu.
        </p>
      </section>

      <section class="menu-section">
        <h2>Menu Pengelolaan</h2>

        <div class="menu">
          <button class="menu-card" @click="goToMenus">
            <span class="menu-icon">🍱</span>
            <strong>Kelola Menu</strong>
            <small>Tambah, edit, dan hapus menu makanan.</small>
          </button>

          <button class="menu-card" @click="goToOrders">
            <span class="menu-icon">📦</span>
            <strong>Pesanan Masuk</strong>
            <small>Lihat dan kelola pesanan pelanggan.</small>
          </button>

          <button class="menu-card" @click="goToInvoices">
            <span class="menu-icon">🧾</span>
            <strong>Invoice</strong>
            <small>Lihat tagihan dari pesanan pelanggan.</small>
          </button>
        </div>
      </section>
    </main>
  </div>
</template>

<style scoped>
.dashboard {
  min-height: 100vh;
  background: linear-gradient(135deg, #fff7ed 0%, #fef3c7 50%, #fef9c3 100%);
  color: #78350f;
}

.header {
  background: rgba(255, 255, 255, 0.85);
  backdrop-filter: blur(14px);
  padding: 24px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 2px solid rgba(245, 158, 11, 0.35);
  box-shadow: 0 8px 24px -4px rgba(245, 158, 11, 0.18);
}

.header h1 {
  font-size: 30px;
  font-weight: 900;
  color: #d97706;
  letter-spacing: -0.5px;
  text-shadow: 0 1px 2px rgba(255, 255, 255, 0.7);
}

.header p {
  color: #92400e;
  font-size: 15px;
  font-weight: 600;
}

.logout-button {
  background: #ef4444;
  color: white;
  border: none;
  border-radius: 12px;
  padding: 12px 26px;
  font-weight: 800;
  cursor: pointer;
  transition: all 0.25s;
  box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
}

.logout-button:hover:not(:disabled) {
  background: #dc2626;
  transform: translateY(-2px);
  box-shadow: 0 8px 16px rgba(239, 68, 68, 0.5);
}

.logout-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.content {
  max-width: 1100px;
  margin: 44px auto;
  padding: 0 20px;
}

.welcome {
  background: linear-gradient(135deg, #ffffff 0%, #fef3c7 60%, #fef9c3 100%);
  padding: 44px;
  border-radius: 28px;
  margin-bottom: 44px;
  border: 2px solid rgba(245, 158, 11, 0.3);
  box-shadow: 0 14px 38px -6px rgba(245, 158, 11, 0.22), 0 6px 12px rgba(0, 0, 0, 0.05);
}

.welcome h2 {
  margin-bottom: 14px;
  font-size: 34px;
  color: #d97706;
}

.welcome p {
  color: #78350f;
  font-size: 19px;
  font-weight: 600;
}

.menu-section h2 {
  margin-bottom: 32px;
  font-size: 26px;
  color: #d97706;
}

.menu {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 32px;
}

.menu-card {
  background: white;
  border: 1.5px solid rgba(245, 158, 11, 0.2);
  border-radius: 24px;
  padding: 36px;
  text-align: left;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  gap: 16px;
  color: #78350f;
  transition: all 0.4s;
  box-shadow: 0 6px 16px -2px rgba(0, 0, 0, 0.05);
}

.menu-card:hover {
  border-color: #f59e0b;
  transform: translateY(-8px);
  box-shadow: 0 20px 50px -8px rgba(245, 158, 11, 0.25);
}

.menu-icon {
  font-size: 48px;
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.12));
}

.menu-card strong {
  font-size: 20px;
  font-weight: 900;
  color: #d97706;
}

.menu-card small {
  color: #a16207;
  font-size: 15px;
  line-height: 1.7;
}

@media (max-width: 640px) {
  .header {
    padding: 20px;
  }

  .menu {
    grid-template-columns: 1fr;
  }

  .content {
    margin: 24px auto;
    padding: 0 16px;
  }
}
</style>
