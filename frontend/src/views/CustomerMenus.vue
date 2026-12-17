
<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../services/api';

const router = useRouter();

const menus = ref<any[]>([]);
const loading = ref(false);
const errorMessage = ref('');
const search = ref('');

const orderModal = ref(false);
const selectedMenu = ref<any>(null);
const orderQuantity = ref(1);
const orderDeliveryDate = ref('');
const orderDeliveryAddress = ref('');
const orderNotes = ref('');
const orderLoading = ref(false);
const orderError = ref('');
const orderSuccess = ref('');

const getToken = () => localStorage.getItem('token');

const loadMenus = async () => {
  loading.value = true;
  errorMessage.value = '';

  try {
    const response = await api.get('/menus', {
      headers: {
        Authorization: `Bearer ${getToken()}`,
      },
    });

    menus.value = response.data.data;
  } catch (error: any) {
    errorMessage.value =
      error.response?.data?.message || 'Gagal memuat daftar menu.';
  } finally {
    loading.value = false;
  }
};

const filteredMenus = () => {
  if (!search.value) return menus.value;
  const term = search.value.toLowerCase();
  return menus.value.filter(
    (m) =>
      m.name?.toLowerCase().includes(term) ||
      m.merchant?.company_name?.toLowerCase().includes(term)
  );
};

const openOrder = (menu: any) => {
  selectedMenu.value = menu;
  orderQuantity.value = 1;
  orderDeliveryDate.value = '';
  orderDeliveryAddress.value = '';
  orderNotes.value = '';
  orderError.value = '';
  orderSuccess.value = '';
  orderModal.value = true;
};

const closeOrder = () => {
  orderModal.value = false;
  selectedMenu.value = null;
};

const submitOrder = async () => {
  orderError.value = '';
  orderSuccess.value = '';

  if (!orderDeliveryDate || !orderDeliveryAddress) {
    orderError.value = 'Tanggal pengiriman dan alamat wajib diisi.';
    return;
  }

  orderLoading.value = true;

  try {
    await api.post(
      '/customer/orders',
      {
        merchant_id: selectedMenu.value.merchant.id,
        delivery_date: orderDeliveryDate.value,
        delivery_address: orderDeliveryAddress.value,
        notes: orderNotes.value || null,
        items: [
          {
            menu_id: selectedMenu.value.id,
            quantity: orderQuantity.value,
          },
        ],
      },
      {
        headers: {
          Authorization: `Bearer ${getToken()}`,
        },
      }
    );

    orderSuccess.value = 'Pesanan berhasil dibuat.';
    orderModal.value = false;
    selectedMenu.value = null;
    loadMenus();
  } catch (error: any) {
    orderError.value =
      error.response?.data?.message || 'Gagal membuat pesanan.';
  } finally {
    orderLoading.value = false;
  }
};

const photoUrl = (photo: string | null) => {
  if (!photo) return '';
  return `http://127.0.0.1:8000/storage/${photo}`;
};

const formatRupiah = (value: number) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(value);
};

onMounted(() => {
  if (!getToken()) {
    router.push('/login');
    return;
  }
  loadMenus();
});
</script>

<template>
  <div class="page">
    <header class="header">
      <div>
        <div class="brand">
          <span class="brand-icon">🍱</span>
          <div>
            <h1>Cari Katering</h1>
            <p>Telusuri menu dari para mitra katering kami.</p>
          </div>
        </div>
      </div>

      <div class="header-actions">
        <button class="btn-back" @click="router.push('/customer-dashboard')">
          Dashboard
        </button>
        <button class="btn-danger" @click="router.push('/login')">Logout</button>
      </div>
    </header>

    <div class="search-bar">
      <input
        v-model="search"
        type="text"
        placeholder="Cari menu atau katering..."
        class="search-input"
      />
    </div>

    <p v-if="loading" class="message">Memuat menu...</p>
    <p v-else-if="errorMessage" class="error">{{ errorMessage }}</p>

    <div v-else-if="filteredMenus().length === 0" class="empty">
      Tidak ada menu yang ditemukan.
    </div>

    <div v-else class="menu-grid">
      <article
        v-for="menu in filteredMenus()"
        :key="menu.id"
        class="menu-card"
      >
        <div class="menu-photo-wrap">
          <img
            v-if="menu.photo"
            :src="photoUrl(menu.photo)"
            :alt="menu.name"
            class="menu-photo"
          />
          <div v-else class="no-photo">Tidak ada foto</div>
        </div>

        <div class="menu-body">
          <div class="merchant">
            <span class="merchant-icon">🏢</span>
            <span class="merchant-name">{{ menu.merchant?.company_name }}</span>
          </div>

          <h3>{{ menu.name }}</h3>
          <p class="description">{{ menu.description || 'Tidak ada deskripsi.' }}</p>

          <div class="price-row">
            <strong class="price">{{ formatRupiah(Number(menu.price)) }}</strong>
          </div>

          <button
            class="order-button"
            @click="openOrder(menu)"
          >
            Pesan Sekarang
          </button>
        </div>
      </article>
    </div>
  </div>

  <!-- Order Modal -->
  <div v-if="orderModal" class="modal-overlay" @click="closeOrder">
    <div class="modal" @click.stop>
      <div class="modal-header">
        <h2>Pesan {{ selectedMenu?.name }}</h2>
        <button class="close-button" @click="closeOrder">&times;</button>
      </div>

      <div class="modal-body">
        <div v-if="selectedMenu" class="modal-menu-info">
          <img
            v-if="selectedMenu.photo"
            :src="photoUrl(selectedMenu.photo)"
            :alt="selectedMenu.name"
            class="modal-menu-photo"
          />
          <div class="modal-menu-detail">
            <strong>{{ selectedMenu.name }}</strong>
            <p>{{ selectedMenu.description || '-' }}</p>
            <p class="modal-price">{{ formatRupiah(Number(selectedMenu.price)) }}</p>
          </div>
        </div>

        <form @submit.prevent="submitOrder">
          <label>Jumlah</label>
          <input
            v-model="orderQuantity"
            type="number"
            min="1"
            class="form-input"
            required
          />

          <label>Tanggal Pengiriman</label>
          <input
            v-model="orderDeliveryDate"
            type="date"
            class="form-input"
            required
          />

          <label>Alamat Pengiriman</label>
          <textarea
            v-model="orderDeliveryAddress"
            class="form-input"
            rows="3"
            required
          ></textarea>

          <label>Catatan (opsional)</label>
          <textarea
            v-model="orderNotes"
            class="form-input"
            rows="2"
          ></textarea>

          <p v-if="orderError" class="error">{{ orderError }}</p>
          <p v-if="orderSuccess" class="success">{{ orderSuccess }}</p>

          <div class="modal-actions">
            <button type="button" class="btn-cancel" @click="closeOrder">
              Batal
            </button>
            <button
              type="submit"
              class="btn-submit"
              :disabled="orderLoading"
            >
              {{ orderLoading ? 'Memproses...' : 'Buat Pesanan' }}
            </button>
          </div>
        </form>
      </div>
    </div>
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
  margin-bottom: 24px;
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
.price-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.search-bar {
  margin-bottom: 24px;
}

.search-input {
  width: 100%;
  max-width: 480px;
  padding: 14px 20px;
  border: 2px solid #bfdbfe;
  border-radius: 12px;
  font-size: 15px;
  font-family: inherit;
  transition: all 0.2s;
  box-sizing: border-box;
}

.search-input:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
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

.menu-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 24px;
}

.menu-card {
  background: white;
  border: 1.5px solid rgba(59, 130, 246, 0.12);
  border-radius: 20px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: all 0.35s;
}

.menu-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 40px -6px rgba(37, 99, 235, 0.18);
  border-color: #2563eb;
}

.menu-photo-wrap {
  width: 100%;
  height: 210px;
  overflow: hidden;
  background: #dbeafe;
}

.menu-photo {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.no-photo {
  width: 100%;
  height: 100%;
  display: grid;
  place-items: center;
  background: #bfdbfe;
  color: #1e40af;
  font-size: 13px;
  font-weight: 600;
}

.menu-body {
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  flex: 1;
}

.merchant {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: #64748b;
}

.merchant-name {
  font-weight: 700;
  color: #334155;
}

.menu-card h3 {
  font-size: 19px;
  color: #0f172a;
  margin: 0;
}

.description {
  font-size: 14px;
  color: #64748b;
  margin: 0;
  flex: 1;
  line-height: 1.5;
}

.price-row {
  margin-top: 6px;
}

.price {
  font-size: 17px;
  font-weight: 800;
  color: #1d4ed8;
}

.order-button {
  width: 100%;
  padding: 12px;
  border: 0;
  border-radius: 12px;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  color: white;
  font-weight: 800;
  cursor: pointer;
  margin-top: 4px;
}

.order-button:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35);
}

/* Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 50;
  padding: 24px;
}

.modal {
  background: white;
  border-radius: 24px;
  width: 100%;
  max-width: 560px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 24px;
  border-bottom: 1px solid #f1f5f9;
}

.modal-header h2 {
  margin: 0;
  font-size: 22px;
  color: #0f172a;
}

.close-button {
  background: none;
  border: none;
  font-size: 26px;
  color: #94a3b8;
  cursor: pointer;
  line-height: 1;
  border-radius: 8px;
  padding: 4px;
}

.close-button:hover {
  background: #f1f5f9;
  color: #475569;
}

.modal-body {
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.modal-menu-info {
  display: flex;
  gap: 16px;
  background: #eff6ff;
  padding: 18px;
  border-radius: 14px;
  border: 1px solid rgba(59, 130, 246, 0.15);
}

.modal-menu-photo {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 10px;
  flex-shrink: 0;
}

.modal-menu-detail {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.modal-menu-detail strong {
  font-size: 19px;
  color: #0f172a;
}

.modal-menu-detail p {
  font-size: 14px;
  color: #64748b;
  margin: 0;
}

.modal-price {
  font-size: 17px;
  font-weight: 800;
  color: #1d4ed8;
  margin: 0;
}

label {
  display: block;
  font-size: 14px;
  font-weight: 700;
  color: #334155;
  margin-bottom: 6px;
}

.form-input {
  width: 100%;
  padding: 12px;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  font-size: 14px;
  font-family: inherit;
  box-sizing: border-box;
  margin-bottom: 12px;
  background: white;
}

.form-input:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 4px;
}

.btn-cancel {
  padding: 10px 18px;
  border: 0;
  border-radius: 10px;
  background: #94a3b8;
  color: white;
  font-weight: 700;
  cursor: pointer;
}

.btn-submit {
  padding: 10px 22px;
  border: 0;
  border-radius: 10px;
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  color: white;
  font-weight: 800;
  cursor: pointer;
}

.btn-submit:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35);
}

.btn-submit:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.success {
  color: #16a34a;
  font-size: 14px;
  font-weight: 600;
  margin: 0;
  background: #dcfce7;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #86efac;
}

@media (max-width: 768px) {
  .page {
    padding: 20px 16px;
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

  .menu-grid {
    grid-template-columns: 1fr;
  }

  .modal {
    max-width: 100%;
    margin: 16px;
  }
}
</style>
