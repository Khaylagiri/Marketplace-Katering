<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../services/api';

const router = useRouter();

const menus = ref<any[]>([]);
const loading = ref(false);
const saving = ref(false);
const message = ref('');
const error = ref('');

const editingId = ref<number | null>(null);
const photoFile = ref<File | null>(null);
const photoInput = ref<HTMLInputElement | null>(null);

const form = ref({
  name: '',
  description: '',
  price: '',
  is_available: true,
});

const token = localStorage.getItem('token');

const getHeaders = () => ({
  Authorization: `Bearer ${token}`,
  Accept: 'application/json',
});

const getErrorMessage = (err: any) => {
  const errors = err.response?.data?.errors;

  if (errors) {
    return Object.values(errors).flat().join('\n');
  }

  return err.response?.data?.message || 'Terjadi kesalahan.';
};

const fetchMenus = async () => {
  loading.value = true;
  error.value = '';

  try {
    const response = await api.get('/merchant/menus', {
      headers: getHeaders(),
    });

    menus.value = response.data.data;
  } catch (err: any) {
    error.value = getErrorMessage(err);
  } finally {
    loading.value = false;
  }
};

const handlePhoto = (event: Event) => {
  const target = event.target as HTMLInputElement;
  const file = target.files?.[0] || null;

  photoFile.value = file;

  if (file) {
    const allowedTypes = [
      'image/jpeg',
      'image/png',
      'image/webp',
    ];

    if (!allowedTypes.includes(file.type)) {
      error.value = 'Format foto harus JPG, PNG, atau WEBP.';
      photoFile.value = null;
      target.value = '';
      return;
    }

    if (file.size > 2 * 1024 * 1024) {
      error.value = 'Ukuran foto maksimal 2 MB.';
      photoFile.value = null;
      target.value = '';
      return;
    }
  }

  error.value = '';
};

const resetForm = () => {
  editingId.value = null;
  photoFile.value = null;

  form.value = {
    name: '',
    description: '',
    price: '',
    is_available: true,
  };

  if (photoInput.value) {
    photoInput.value.value = '';
  }
};

const saveMenu = async () => {
  message.value = '';
  error.value = '';

  if (!form.value.name.trim() || !form.value.price) {
    error.value = 'Nama dan harga menu wajib diisi.';
    return;
  }

  saving.value = true;

  try {
    const formData = new FormData();

    formData.append('name', form.value.name);
    formData.append('description', form.value.description);
    formData.append('price', form.value.price);
    formData.append(
      'is_available',
      form.value.is_available ? '1' : '0'
    );

    if (photoFile.value) {
      formData.append('photo', photoFile.value);
    }

    const config = {
      headers: getHeaders(),
    };

    if (editingId.value !== null) {
      await api.post(
        `/merchant/menus/${editingId.value}`,
        formData,
        config
      );

      message.value = 'Menu berhasil diperbarui.';
    } else {
      await api.post(
        '/merchant/menus',
        formData,
        config
      );

      message.value = 'Menu berhasil ditambahkan.';
    }

    resetForm();
    await fetchMenus();

  } catch (err: any) {
    error.value = getErrorMessage(err);
  } finally {
    saving.value = false;
  }
};

const editMenu = (menu: any) => {
  editingId.value = menu.id;

  form.value = {
    name: menu.name,
    description: menu.description || '',
    price: String(menu.price),
    is_available: Boolean(menu.is_available),
  };

  photoFile.value = null;

  if (photoInput.value) {
    photoInput.value.value = '';
  }

  message.value = '';
  error.value = '';
};

const deleteMenu = async (id: number) => {
  const confirmed = confirm('Yakin ingin menghapus menu ini?');

  if (!confirmed) return;

  message.value = '';
  error.value = '';

  try {
    await api.delete(`/merchant/menus/${id}`, {
      headers: getHeaders(),
    });

    message.value = 'Menu berhasil dihapus.';

    if (editingId.value === id) {
      resetForm();
    }

    await fetchMenus();
  } catch (err: any) {
    error.value = getErrorMessage(err);
  }
};

const photoUrl = (photo: string | null) => {
  if (!photo) return '';

  return `http://127.0.0.1:8000/storage/${photo}`;
};

onMounted(() => {
  if (!token) {
    router.push('/login');
    return;
  }

  fetchMenus();
});
</script>

<template>
  <div class="page">
    <header class="header">
      <div>
        <div class="brand">
          <span class="brand-icon">🍱</span>
          <div>
            <h1>Kelola Menu Makanan</h1>
            <p>Tambahkan dan atur menu katering perusahaan Anda.</p>
          </div>
        </div>
      </div>

      <button
        class="btn-back"
        @click="router.push('/merchant-dashboard')"
      >
        Kembali ke Dashboard
      </button>
    </header>

    <div v-if="message" class="alert success">
      {{ message }}
    </div>

    <div v-if="error" class="alert error">
      {{ error }}
    </div>

    <section class="form-card">
      <h2>{{ editingId !== null ? 'Edit Menu' : 'Tambah Menu Baru' }}</h2>

      <form @submit.prevent="saveMenu">
        <label>Nama Menu</label>
        <input
          v-model="form.name"
          type="text"
          placeholder="Contoh: Nasi Ayam Bakar"
          required
        >

        <label>Deskripsi</label>
        <textarea
          v-model="form.description"
          placeholder="Deskripsi menu"
        ></textarea>

        <label>Harga (Rp)</label>
        <input
          v-model="form.price"
          type="number"
          min="0"
          placeholder="25000"
          required
        >

        <label>Foto Menu</label>
        <input
          ref="photoInput"
          type="file"
          accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
          @change="handlePhoto"
        >

        <small>Format JPG, PNG, WEBP. Maksimal 2 MB.</small>

        <label class="checkbox">
          <input
            v-model="form.is_available"
            type="checkbox"
          >
          Menu tersedia
        </label>

        <div class="actions">
          <button type="submit" :disabled="saving" class="btn-save">
            {{
              saving
                ? 'Menyimpan...'
                : editingId !== null
                  ? 'Simpan Perubahan'
                  : 'Tambah Menu'
            }}
          </button>

          <button
            v-if="editingId !== null"
            type="button"
            class="btn-cancel"
            @click="resetForm"
          >
            Batal
          </button>
        </div>
      </form>
    </section>

    <section class="list-section">
      <h2>Daftar Menu Saya</h2>

      <p v-if="loading" class="message">Memuat menu...</p>

      <div v-else-if="menus.length === 0" class="empty">
        Belum ada menu. Silakan tambahkan menu pertama Anda.
      </div>

      <div v-else class="menu-grid">
        <article
          v-for="menu in menus"
          :key="menu.id"
          class="menu-card"
        >
          <div class="menu-media">
            <img
              v-if="menu.photo"
              :src="photoUrl(menu.photo)"
              :alt="menu.name"
              class="menu-photo"
            >

            <div v-else class="no-photo">
              Tidak ada foto
            </div>
          </div>

          <div class="menu-content">
            <h3>{{ menu.name }}</h3>

            <p>
              {{ menu.description || 'Tidak ada deskripsi.' }}
            </p>

            <strong class="price">
              Rp {{ Number(menu.price).toLocaleString('id-ID') }}
            </strong>

            <span
              :class="menu.is_available ? 'status-available' : 'status-unavailable'"
            >
              {{ menu.is_available ? 'Tersedia' : 'Tidak tersedia' }}
            </span>

            <div class="card-actions">
              <button @click="editMenu(menu)" class="btn-edit">
                Edit
              </button>

              <button
                class="btn-delete"
                @click="deleteMenu(menu.id)"
              >
                Hapus
              </button>
            </div>
          </div>
        </article>
      </div>
    </section>
  </div>
</template>

<style scoped>
.page {
  max-width: 1100px;
  margin: 0 auto;
  padding: 40px 20px;
  min-height: 100vh;
  background: linear-gradient(135deg, #fff7ed 0%, #fef3c7 100%);
  color: #78350f;
  font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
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

h1, h2, h3 {
  color: #d97706;
  margin-top: 0;
}

.header h1 {
  font-size: 26px;
  font-weight: 900;
  margin: 0;
}

.header p {
  color: #92400e;
  font-size: 14px;
  margin: 2px 0 0;
  font-weight: 500;
}

button {
  border: none;
  border-radius: 10px;
  padding: 12px 20px;
  background: #d97706;
  color: white;
  cursor: pointer;
  font-weight: 700;
  transition: all 0.2s;
}

button:hover:not(:disabled) {
  background: #b45309;
  transform: translateY(-2px);
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-back {
  background: #c2410c;
  padding: 10px 18px;
  font-size: 14px;
}

.btn-save {
  background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
}

.btn-cancel {
  background: #94a3b8;
}

.btn-edit {
  background: #2563eb;
  padding: 8px 16px;
  font-size: 14px;
}

.btn-delete {
  background: #ef4444;
  padding: 8px 16px;
  font-size: 14px;
}

.form-card {
  background: white;
  padding: 36px;
  border-radius: 24px;
  margin-bottom: 40px;
  box-shadow: 0 10px 30px -6px rgba(245, 158, 11, 0.18);
  border: 1px solid rgba(245, 158, 11, 0.15);
}

form {
  display: grid;
  gap: 14px;
  margin-top: 20px;
}

label {
  display: block;
  font-size: 14px;
  font-weight: 700;
  color: #78350f;
  margin-bottom: 6px;
}

input:not([type="checkbox"]),
textarea,
select {
  width: 100%;
  padding: 12px;
  border: 2px solid #fcd34d;
  border-radius: 10px;
  font-size: 14px;
  font-family: inherit;
  transition: all 0.2s;
  box-sizing: border-box;
}

input:not([type="checkbox"]):focus,
textarea:focus,
select:focus {
  outline: none;
  border-color: #d97706;
  box-shadow: 0 0 0 4px rgba(217, 119, 6, 0.15);
}

textarea {
  min-height: 100px;
  resize: vertical;
}

small {
  color: #a16207;
  font-size: 13px;
  margin-bottom: 8px;
  display: block;
}

.checkbox {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 15px;
  font-weight: 500;
}

.actions,
.card-actions {
  display: flex;
  gap: 12px;
  margin-top: 8px;
}

.alert {
  white-space: pre-line;
  padding: 14px;
  border-radius: 10px;
  margin-bottom: 20px;
  font-weight: 600;
}

.success {
  background: #dcfce7;
  color: #166534;
  border: 1px solid #86efac;
}

.error {
  background: #fee2e2;
  color: #dc2626;
  border: 1px solid #fecaca;
}

.empty {
  padding: 32px;
  margin-top: 16px;
  background: white;
  border-radius: 16px;
  color: #a16207;
  text-align: center;
  font-weight: 600;
  border: 1px solid rgba(245, 158, 11, 0.15);
}

.list-section {
  margin-top: 8px;
}

.list-section h2 {
  font-size: 24px;
  margin-bottom: 20px;
}

.menu-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 24px;
  margin-top: 8px;
}

.menu-card {
  overflow: hidden;
  background: white;
  border-radius: 20px;
  box-shadow: 0 6px 18px -3px rgba(0, 0, 0, 0.06);
  border: 1px solid rgba(245, 158, 11, 0.12);
  transition: all 0.35s;
  display: flex;
  flex-direction: column;
}

.menu-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 40px -6px rgba(245, 158, 11, 0.2);
}

.menu-media {
  width: 100%;
  height: 200px;
  overflow: hidden;
  background: #fef3c7;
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
  background: #fde68a;
  color: #92400e;
  font-size: 13px;
  font-weight: 600;
}

.menu-content {
  display: grid;
  gap: 10px;
  padding: 20px;
}

.menu-content h3 {
  font-size: 19px;
  margin: 0;
  color: #78350f;
}

.menu-content p {
  color: #92400e;
  font-size: 14px;
  line-height: 1.5;
  margin: 0;
}

.price {
  font-size: 17px;
  color: #d97706;
  font-weight: 800;
}

.status-available {
  color: #16a34a;
  font-weight: 700;
  font-size: 13px;
}

.status-unavailable {
  color: #dc2626;
  font-weight: 700;
  font-size: 13px;
}

.card-actions {
  margin-top: 6px;
}

@media (max-width: 768px) {
  .page {
    padding: 20px 16px;
  }

  .header {
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
  }

  .menu-grid {
    grid-template-columns: 1fr;
  }
}
</style>
