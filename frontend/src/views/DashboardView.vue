<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../services/api';

const router = useRouter();
const user = ref<any>(null);

onMounted(() => {
  const savedUser = localStorage.getItem('user');

  if (savedUser) {
    user.value = JSON.parse(savedUser);
  } else {
    router.push('/login');
  }
});

const goToDashboard = () => {
  if (user.value?.role === 'merchant') {
    router.push('/merchant-dashboard');
  } else {
    router.push('/customer-dashboard');
  }
};

const logout = async () => {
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
    alert('Logout gagal.');
  }
};
</script>

<template>
  <div class="dashboard-page">
    <nav class="navbar">
      <div class="brand">
        <span class="brand-icon">🍱</span>
        <strong>Marketplace Katering</strong>
      </div>
      <div class="nav-actions">
        <button class="btn-outline" @click="goToDashboard">Buka Dashboard</button>
        <button class="btn-danger" @click="logout">Keluar</button>
      </div>
    </nav>

    <main class="hero">
      <div class="hero-content">
        <div class="hero-badge">Selamat Datang</div>
        <h1>Kelola Bisnis Kateringmu dengan Mudah</h1>
        <p class="hero-sub">
          Platform marketplace katering yang membantu kamu mengelola menu,
          pesanan, dan invoice dalam satu tempat.
        </p>

        <div class="hero-actions">
          <button class="btn-primary" @click="goToDashboard">
            {{
              user.value?.role === 'merchant'
                ? 'Buka Dashboard Merchant'
                : 'Buka Dashboard Pelanggan'
            }}
          </button>
        </div>

        <div v-if="user" class="user-info">
          <span class="user-avatar">{{ user.name?.charAt(0) || '?' }}</span>
          <div>
            <div class="user-name">{{ user.name }}</div>
            <div class="user-role">{{ user.role === 'merchant' ? 'Merchant' : 'Customer' }}</div>
          </div>
        </div>
      </div>

      <div class="hero-visual">
        <div class="visual-card">
          <div class="visual-icon">🍱</div>
          <h3>Kelola Menu</h3>
          <p>Tambah, edit, dan hapus makanan kateringmu.</p>
        </div>
        <div class="visual-card">
          <div class="visual-icon">📦</div>
          <h3>Pesanan Masuk</h3>
          <p>Terima dan kelola pesanan pelanggan.</p>
        </div>
        <div class="visual-card">
          <div class="visual-icon">🧾</div>
          <h3>Invoice</h3>
          <p>Buat dan lihat tagihan pesanan.</p>
        </div>
      </div>
    </main>
  </div>
</template>

<style scoped>
.dashboard-page {
  min-height: 100vh;
  font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
  background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
  color: #0f172a;
}

.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 40px;
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid rgba(226, 232, 240, 0.6);
  position: sticky;
  top: 0;
  z-index: 10;
}

.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 20px;
  font-weight: 800;
  color: #2563eb;
}

.brand-icon {
  font-size: 26px;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
}

.nav-actions {
  display: flex;
  gap: 10px;
}

.btn-outline {
  padding: 10px 20px;
  border: 2px solid #2563eb;
  border-radius: 10px;
  background: transparent;
  color: #2563eb;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-outline:hover {
  background: #2563eb;
  color: white;
}

.btn-danger {
  padding: 10px 20px;
  border: none;
  border-radius: 10px;
  background: #ef4444;
  color: white;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-danger:hover {
  background: #dc2626;
  transform: translateY(-2px);
}

main {
  max-width: 1100px;
  margin: 0 auto;
  padding: 60px 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.hero {
  width: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 40px;
}

.hero-content {
  max-width: 700px;
}

.hero-badge {
  display: inline-block;
  padding: 8px 20px;
  background: #dbeafe;
  color: #1e40af;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 16px;
}

.hero h1 {
  font-size: 42px;
  font-weight: 900;
  color: #0f172a;
  line-height: 1.1;
  margin: 0 0 16px;
  letter-spacing: -1px;
}

.hero-sub {
  font-size: 18px;
  color: #475569;
  line-height: 1.7;
  margin: 0 0 32px;
}

.hero-actions {
  margin-bottom: 16px;
}

.btn-primary {
  padding: 16px 36px;
  border: none;
  border-radius: 14px;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  color: white;
  font-size: 17px;
  font-weight: 800;
  cursor: pointer;
  transition: all 0.3s;
  box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.35);
}

.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 35px -6px rgba(37, 99, 235, 0.45);
}

.user-info {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 16px 28px;
  background: rgba(255, 255, 255, 0.6);
  border-radius: 16px;
  border: 1px solid rgba(226, 232, 240, 0.8);
  margin-top: 8px;
}

.user-avatar {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  font-weight: 800;
}

.user-name {
  font-weight: 700;
  color: #0f172a;
}

.user-role {
  font-size: 13px;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.hero-visual {
  width: 100%;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  max-width: 900px;
}

.visual-card {
  background: white;
  border-radius: 20px;
  padding: 32px 24px;
  box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.06);
  border: 1px solid rgba(226, 232, 240, 0.4);
  transition: all 0.3s;
  text-align: center;
}

.visual-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 40px -6px rgba(37, 99, 235, 0.15);
  border-color: rgba(37, 99, 235, 0.2);
}

.visual-icon {
  font-size: 44px;
  margin-bottom: 14px;
  filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.1));
}

.visual-card h3 {
  margin: 0 0 8px;
  font-size: 18px;
  color: #0f172a;
}

.visual-card p {
  margin: 0;
  font-size: 14px;
  color: #64748b;
  line-height: 1.5;
}

@media (max-width: 768px) {
  .hero-visual {
    grid-template-columns: 1fr;
  }

  .hero h1 {
    font-size: 32px;
  }

  .navbar {
    padding: 16px 20px;
    flex-direction: column;
    gap: 12px;
    align-items: flex-start;
  }

  .nav-actions {
    width: 100%;
    justify-content: space-between;
  }
}
</style>
