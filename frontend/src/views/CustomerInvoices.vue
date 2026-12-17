<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../services/api';

const router = useRouter();

const invoices = ref<any[]>([]);
const loading = ref(false);
const errorMessage = ref('');

const getToken = () => localStorage.getItem('token');

const loadInvoices = async () => {
  loading.value = true;
  errorMessage.value = '';

  try {
    const response = await api.get('/customer/invoices', {
      headers: {
        Authorization: `Bearer ${getToken()}`,
      },
    });

    invoices.value = response.data.data;
  } catch (error: any) {
    errorMessage.value =
      error.response?.data?.message || 'Gagal mengambil data invoice.';
  } finally {
    loading.value = false;
  }
};

const formatRupiah = (value: number) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(value);
};

const formatDate = (value: string | null) => {
  if (!value) return '-';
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

onMounted(loadInvoices);
</script>

<template>
  <div class="page">
    <header class="header">
      <div>
        <div class="brand">
          <span class="brand-icon">🧾</span>
          <div>
            <h1>Invoice Saya</h1>
            <p>Lihat tagihan dari pesanan Anda.</p>
          </div>
        </div>
      </div>

      <div class="header-actions">
        <button class="btn-back" @click="router.push('/customer-dashboard')">
          Dashboard
        </button>
        <button class="btn-danger" @click="logout">Logout</button>
      </div>
    </header>

    <main>
      <div class="section-heading">
        <h2>Daftar Invoice</h2>
        <button class="btn-refresh" @click="loadInvoices">Muat Ulang</button>
      </div>

      <p v-if="loading" class="message">Memuat data invoice...</p>
      <p v-else-if="errorMessage" class="error">{{ errorMessage }}</p>

      <div v-else-if="invoices.length === 0" class="empty">
        Belum ada invoice.
      </div>

      <div v-else class="invoice-list">
        <article v-for="invoice in invoices" :key="invoice.id" class="invoice-card">
          <div class="invoice-top">
            <div>
              <h3>{{ invoice.invoice_number }}</h3>
              <p class="muted">{{ invoice.order?.merchant?.company_name || 'Katering' }}</p>
            </div>

            <span class="status" :class="invoice.status">
              {{ invoice.status }}
            </span>
          </div>

          <div class="invoice-info">
            <p><strong>Pesanan:</strong> {{ invoice.order?.order_number }}</p>
            <p><strong>Tanggal Terbit:</strong> {{ formatDate(invoice.issued_at) }}</p>
            <p><strong>Jatuh Tempo:</strong> {{ formatDate(invoice.due_date) }}</p>
            <p><strong>Total:</strong> {{ formatRupiah(Number(invoice.total_amount)) }}</p>
          </div>

          <div class="invoice-actions">
            <button
              class="btn-detail"
              @click="router.push(`/customer/invoices/${invoice.id}`)"
            >
              Lihat Detail
            </button>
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
  background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 60%, #bfdbfe 100%);
  color: #1e293b;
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
  color: #1d4ed8;
  margin: 0;
}

.header p,
.muted {
  color: #475569;
  font-weight: 500;
}

.header-actions,
.section-heading,
.invoice-top,
.invoice-actions {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.section-heading {
  margin-bottom: 18px;
}

.invoice-list {
  display: grid;
  gap: 20px;
}

.invoice-card {
  padding: 26px;
  background: white;
  border: 1.5px solid rgba(59, 130, 246, 0.12);
  border-radius: 20px;
  box-shadow: 0 6px 18px -3px rgba(0, 0, 0, 0.05);
  transition: all 0.3s;
}

.invoice-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 28px -4px rgba(37, 99, 235, 0.15);
  border-color: #2563eb;
}

.invoice-info {
  line-height: 1.8;
  margin: 20px 0;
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
.status.paid { background: #dcfce7; color: #166534; }
.status.unpaid { background: #fee2e2; color: #dc2626; }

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
  background: #2563eb;
  color: white;
}

.btn-detail {
  background: #2563eb;
  color: white;
}

.btn-detail:hover:not(:disabled) {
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
  border: 1px solid rgba(59, 130, 246, 0.15);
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
  .invoice-top {
    align-items: flex-start;
    flex-direction: column;
  }

  .header-actions,
  .invoice-actions {
    flex-wrap: wrap;
    width: 100%;
    justify-content: space-between;
  }
}
</style>
