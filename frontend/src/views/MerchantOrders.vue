<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../services/api';

const router = useRouter();

const orders = ref<any[]>([]);
const loading = ref(false);
const errorMessage = ref('');

const getToken = () => localStorage.getItem('token');

const loadOrders = async () => {
  loading.value = true;
  errorMessage.value = '';

  try {
    const response = await api.get('/merchant/orders', {
      headers: {
        Authorization: `Bearer ${getToken()}`,
      },
    });

    orders.value = response.data.data;
  } catch (error: any) {
    errorMessage.value =
      error.response?.data?.message || 'Gagal mengambil data pesanan.';
  } finally {
    loading.value = false;
  }
};

const updateStatus = async (order: any, status: string) => {
  if (!confirm(`Ubah status pesanan menjadi ${status}?`)) return;

  try {
    await api.put(
      `/merchant/orders/${order.id}/status`,
      { status },
      {
        headers: {
          Authorization: `Bearer ${getToken()}`,
        },
      }
    );

    alert('Status pesanan berhasil diperbarui.');
    loadOrders();
  } catch (error: any) {
    alert(error.response?.data?.message || 'Gagal memperbarui status.');
  }
};

const formatRupiah = (value: number) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(value);
};

const formatDate = (value: string) => {
  return new Date(value).toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
  });
};

const logout = async () => {
  try {
    await api.post('/logout', {}, {
      headers: {
        Authorization: `Bearer ${getToken()}`,
      },
    });
  } catch (error) {
    console.error(error);
  }

  localStorage.removeItem('token');
  localStorage.removeItem('user');
  router.push('/login');
};

onMounted(loadOrders);
</script>

<template>
  <div class="page">
    <header class="header">
      <div>
        <div class="brand">
          <span class="brand-icon">📦</span>
          <div>
            <h1>Pesanan Masuk</h1>
            <p>Kelola pesanan katering dari pelanggan.</p>
          </div>
        </div>
      </div>

      <div class="header-actions">
        <button class="btn-back" @click="router.push('/merchant-dashboard')">
          Dashboard
        </button>
        <button class="btn-danger" @click="logout">Logout</button>
      </div>
    </header>

    <main>
      <div class="section-heading">
        <h2>Daftar Pesanan</h2>
        <button class="btn-refresh" @click="loadOrders">Muat Ulang</button>
      </div>

      <p v-if="loading" class="message">Memuat data pesanan...</p>
      <p v-else-if="errorMessage" class="error">{{ errorMessage }}</p>

      <div v-else-if="orders.length === 0" class="empty">
        Belum ada pesanan masuk.
      </div>

      <div v-else class="order-list">
        <article v-for="order in orders" :key="order.id" class="order-card">
          <div class="order-top">
            <div>
              <h3>{{ order.order_number }}</h3>
              <p class="muted">
                {{ order.customer?.name || 'Pelanggan' }}
              </p>
            </div>

            <span class="status" :class="order.status">
              {{ order.status }}
            </span>
          </div>

          <div class="order-info">
            <p><strong>Tanggal Pengiriman:</strong> {{ formatDate(order.delivery_date) }}</p>
            <p><strong>Alamat:</strong> {{ order.delivery_address }}</p>
            <p><strong>Total:</strong> {{ formatRupiah(Number(order.total_price)) }}</p>
          </div>

          <div class="items">
            <strong>Detail Menu</strong>
            <div v-for="item in order.items" :key="item.id" class="item-row">
              <span>{{ item.menu_name }} × {{ item.quantity }}</span>
              <span>{{ formatRupiah(Number(item.subtotal)) }}</span>
            </div>
          </div>

          <div class="order-actions">
            <template v-if="order.status === 'pending'">
              <button class="btn-primary" @click="updateStatus(order, 'confirmed')">
                Terima Pesanan
              </button>
              <button class="btn-danger" @click="updateStatus(order, 'cancelled')">
                Tolak Pesanan
              </button>
            </template>

            <button
              v-else-if="order.status === 'confirmed'"
              class="btn-primary"
              @click="updateStatus(order, 'processing')"
            >
              Mulai Diproses
            </button>

            <button
              v-else-if="order.status === 'processing'"
              class="btn-primary"
              @click="updateStatus(order, 'completed')"
            >
              Selesaikan Pesanan
            </button>

            <span v-else class="muted">Tidak ada tindakan lanjutan.</span>
          </div>
        </article>
      </div>
    </main>
  </div>
</template>

<style scoped>
.page {
  min-height: 100vh;
  padding: 40px;
  background: linear-gradient(135deg, #fff7ed 0%, #fef3c7 100%);
  color: #78350f;
  font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  margin-bottom: 32px;
}

.brand {
  display: flex;
  align-items: center;
  gap: 12px;
}

.brand-icon {
  font-size: 34px;
  filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.1));
}

h1, h2, h3, p {
  margin-top: 0;
}

.header h1 {
  font-size: 26px;
  font-weight: 900;
  color: #d97706;
  margin: 0;
}

.header p,
.muted {
  color: #92400e;
  font-weight: 500;
}

.header-actions,
.section-heading,
.order-top,
.order-actions {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.section-heading {
  margin-bottom: 18px;
}

.order-list {
  display: grid;
  gap: 20px;
}

.order-card {
  padding: 26px;
  background: white;
  border: 1.5px solid rgba(245, 158, 11, 0.12);
  border-radius: 20px;
  box-shadow: 0 6px 18px -3px rgba(0, 0, 0, 0.05);
  transition: all 0.3s;
}

.order-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 28px -4px rgba(245, 158, 11, 0.18);
  border-color: #f59e0b;
}

.order-info {
  line-height: 1.8;
  margin: 20px 0;
}

.items {
  padding: 16px 0;
  border-top: 1px solid #fde68a;
  border-bottom: 1px solid #fde68a;
}

.item-row {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-top: 10px;
  font-size: 14px;
}

.status {
  padding: 8px 16px;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 700;
  text-transform: capitalize;
  letter-spacing: 0.3px;
}

.status.pending { background: #fef3c7; color: #92400e; }
.status.confirmed { background: #dbeafe; color: #1e40af; }
.status.processing { background: #ede9fe; color: #6b21a8; }
.status.completed { background: #dcfce7; color: #166534; }
.status.cancelled { background: #fee2e2; color: #dc2626; }

button {
  padding: 10px 18px;
  border: 0;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 700;
  font-size: 14px;
}

.btn-back {
  background: #c2410c;
  color: white;
}

.btn-danger {
  background: #ef4444;
  color: white;
}

.btn-refresh {
  background: #d97706;
  color: white;
}

.btn-primary {
  background: #2563eb;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background: #1d4ed8;
}

.btn-danger:hover:not(:disabled) {
  background: #dc2626;
}

.empty,
.message {
  padding: 32px;
  text-align: center;
  background: white;
  border-radius: 16px;
  border: 1px solid rgba(245, 158, 11, 0.15);
}

.error {
  color: #dc2626;
  font-weight: 600;
}

@media (max-width: 768px) {
  .page {
    padding: 20px 16px;
  }

  .header,
  .order-top {
    align-items: flex-start;
    flex-direction: column;
  }

  .header-actions,
  .order-actions {
    flex-wrap: wrap;
    width: 100%;
    justify-content: space-between;
  }
}
</style>
