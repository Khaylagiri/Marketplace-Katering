<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import api from '../services/api';

const router = useRouter();
const route = useRoute();

const invoice = ref<any>(null);
const loading = ref(false);
const errorMessage = ref('');

const getToken = () => localStorage.getItem('token');

const loadInvoice = async () => {
  loading.value = true;
  errorMessage.value = '';

  try {
    const response = await api.get(`/customer/invoices/${route.params.id}`, {
      headers: {
        Authorization: `Bearer ${getToken()}`,
      },
    });

    invoice.value = response.data.data;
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

onMounted(loadInvoice);
</script>

<template>
  <div class="page">
    <header class="header">
      <div>
        <div class="brand">
          <span class="brand-icon">🧾</span>
          <div>
            <h1>Invoice</h1>
            <p>Detail tagihan pesanan Anda.</p>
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
      <p v-if="loading" class="message">Memuat invoice...</p>
      <p v-else-if="errorMessage" class="error">{{ errorMessage }}</p>

      <div v-else-if="!invoice" class="empty">
        Invoice tidak ditemukan.
      </div>

      <div v-else class="invoice-container">
        <div class="invoice-header">
          <div class="company">
            <h2>{{ invoice.order?.merchant?.company_name }}</h2>
            <p>Marketplace Katering</p>
          </div>

          <div class="invoice-meta">
            <h3>INVOICE</h3>
            <p><strong>Nomor:</strong> {{ invoice.invoice_number }}</p>
            <p><strong>Pesanan:</strong> {{ invoice.order?.order_number }}</p>
            <p><strong>Tanggal Terbit:</strong> {{ formatDate(invoice.issued_at) }}</p>
            <p><strong>Jatuh Tempo:</strong> {{ formatDate(invoice.due_date) }}</p>
          </div>
        </div>

        <div class="invoice-body">
          <div class="customer-info">
            <h4>Pelanggan</h4>
            <p>{{ invoice.order?.customer?.name }}</p>
          </div>

          <table class="invoice-table">
            <thead>
              <tr>
                <th>Menu</th>
                <th class="right">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in invoice.order.items" :key="item.id">
                <td>{{ item.menu_name }}</td>
                <td class="right">{{ item.quantity }}</td>
                <td class="right">{{ formatRupiah(Number(item.price)) }}</td>
                <td class="right">{{ formatRupiah(Number(item.subtotal)) }}</td>
              </tr>
            </tbody>
          </table>

          <div class="invoice-total">
            <span>Total</span>
            <span class="total-amount">{{ formatRupiah(Number(invoice.total_amount)) }}</span>
          </div>

          <div class="invoice-status">
            <span class="status" :class="invoice.status">
              {{ invoice.status }}
            </span>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<style scoped>
.page {
  min-height: 100vh;
  padding: 40px 20px;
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

h1, h2, h3, h4, p {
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
.invoice-header,
.invoice-meta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.message,
.empty {
  padding: 32px;
  text-align: center;
  background: white;
  border-radius: 16px;
  border: 1px solid rgba(59, 130, 246, 0.15);
}

.error {
  color: #dc2626;
  font-weight: 600;
  text-align: center;
}

.invoice-container {
  background: white;
  padding: 40px;
  border-radius: 24px;
  border: 1.5px solid rgba(59, 130, 246, 0.15);
  max-width: 800px;
  margin: 0 auto;
  box-shadow: 0 10px 30px -6px rgba(37, 99, 235, 0.12);
}

.invoice-header {
  margin-bottom: 32px;
  border-bottom: 2px solid #f1f5f9;
  padding-bottom: 24px;
}

.company h2 {
  font-size: 24px;
  color: #1d4ed8;
  margin: 0;
  font-weight: 900;
}

.company p {
  color: #64748b;
  font-size: 14px;
  margin: 4px 0 0;
  font-weight: 500;
}

.invoice-meta h3 {
  font-size: 20px;
  color: #0f172a;
  margin: 0 0 12px 0;
  font-weight: 900;
}

.invoice-meta p {
  font-size: 14px;
  color: #334155;
  margin: 5px 0;
  line-height: 1.6;
}

.invoice-body h4 {
  font-size: 16px;
  color: #334155;
  margin: 0 0 8px 0;
  font-weight: 800;
}

.customer-info {
  margin-bottom: 28px;
  padding: 16px;
  background: #eff6ff;
  border-radius: 12px;
  border: 1px solid rgba(59, 130, 246, 0.15);
}

.customer-info h4 {
  color: #1d4ed8;
}

.invoice-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 28px;
}

.invoice-table th {
  text-align: left;
  padding: 14px;
  font-size: 13px;
  color: #64748b;
  border-bottom: 2px solid #e2e8f0;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.4px;
}

.invoice-table td {
  padding: 14px;
  font-size: 14px;
  color: #334151;
  border-bottom: 1px solid #f1f5f9;
}

.invoice-table .right {
  text-align: right;
}

.invoice-table tr:last-child td {
  border-bottom: none;
}

.invoice-total {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  margin-bottom: 24px;
  padding-top: 18px;
  border-top: 2px solid #e2e8f0;
}

.invoice-total span:first-child {
  font-size: 17px;
  font-weight: 800;
  color: #334151;
}

.total-amount {
  font-size: 22px;
  font-weight: 900;
  color: #1d4ed8;
}

.invoice-status {
  display: flex;
  justify-content: flex-end;
  padding-top: 12px;
}

.status {
  padding: 8px 18px;
  border-radius: 12px;
  font-size: 13px;
  font-weight: 800;
  text-transform: capitalize;
  letter-spacing: 0.4px;
}

.status.pending { background: #fef3c7; color: #92400e; }
.status.paid { background: #dcfce7; color: #166534; }
.status.unpaid { background: #fee2e2; color: #dc2626; }

button {
  padding: 10px 16px;
  border: 0;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
}

.btn-back {
  background: #c2410c;
  color: white;
}

.btn-danger {
  background: #ef4444;
  color: white;
}

.btn-back:hover:not(:disabled) {
  background: #b45309;
}

.btn-danger:hover:not(:disabled) {
  background: #dc2626;
}

@media (max-width: 768px) {
  .page {
    padding: 20px 16px;
  }

  .invoice-container {
    padding: 24px;
  }

  .header {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }

  .header-actions {
    width: 100%;
    justify-content: space-between;
  }

  .invoice-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 16px;
  }
}
</style>
