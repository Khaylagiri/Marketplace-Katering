<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import api from '../services/api';

const router = useRouter();

const name = ref('');
const email = ref('');
const password = ref('');
const passwordConfirmation = ref('');
const role = ref('customer');

const message = ref('');
const error = ref('');
const loading = ref(false);

const register = async () => {
  message.value = '';
  error.value = '';
  loading.value = true;

  try {
    const response = await api.post('/register', {
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value,
      role: role.value,
    });

    message.value = response.data.message;
    localStorage.setItem('token', response.data.token);
    localStorage.setItem('user', JSON.stringify(response.data.user));

    if (response.data.user.role === 'merchant') {
      router.push('/merchant-dashboard');
    } else {
      router.push('/customer-dashboard');
    }
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Registrasi gagal.';
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <div class="register-page">
    <div class="register-card">
      <div class="brand">
        <div class="brand-icon">🍱</div>
        <h1>Marketplace Katering</h1>
        <p>Buat akun baru</p>
      </div>

      <form @submit.prevent="register">
        <div class="field">
          <label>Nama Lengkap</label>
          <input v-model="name" type="text" placeholder="Nama kamu" required />
        </div>

        <div class="field">
          <label>Email</label>
          <input v-model="email" type="email" placeholder="email@kamu.com" required />
        </div>

        <div class="field">
          <label>Password</label>
          <input v-model="password" type="password" placeholder="••••••••" required />
        </div>

        <div class="field">
          <label>Konfirmasi Password</label>
          <input v-model="passwordConfirmation" type="password" placeholder="••••••••" required />
        </div>

        <div class="field">
          <label>Daftar Sebagai</label>
          <select v-model="role" class="select">
            <option value="customer">Customer</option>
            <option value="merchant">Merchant (Penjual Katering)</option>
          </select>
        </div>

        <button type="submit" class="btn-primary" :disabled="loading">
          {{ loading ? 'Memproses...' : 'Daftar Akun' }}
        </button>

        <p v-if="message" class="success">{{ message }}</p>
        <p v-if="error" class="error">{{ error }}</p>
      </form>

      <p class="footer">
        Sudah punya akun? <router-link to="/login" class="link">Masuk di sini</router-link>
      </p>
    </div>
  </div>
</template>

<style scoped>
.register-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 50%, #ffadad 100%);
  padding: 20px;
  font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
}

.register-card {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(20px);
  border-radius: 28px;
  padding: 48px 40px;
  width: 100%;
  max-width: 480px;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.brand {
  text-align: center;
  margin-bottom: 32px;
}

.brand-icon {
  font-size: 48px;
  margin-bottom: 12px;
  display: block;
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.15));
}

.brand h1 {
  margin: 0;
  font-size: 28px;
  font-weight: 800;
  color: #1e293b;
  letter-spacing: -0.5px;
}

.brand p {
  margin: 6px 0 0;
  color: #64748b;
  font-size: 15px;
}

form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

label {
  font-size: 14px;
  font-weight: 700;
  color: #374151;
}

input,
.select {
  width: 100%;
  padding: 14px 16px;
  border: 2px solid #e2e8f0;
  border-radius: 12px;
  font-size: 15px;
  font-family: inherit;
  transition: all 0.2s;
  box-sizing: border-box;
  background: white;
}

input:focus,
.select:focus {
  outline: none;
  border-color: #f093fb;
  box-shadow: 0 0 0 4px rgba(240, 147, 251, 0.15);
}

.btn-primary {
  width: 100%;
  padding: 14px;
  border: none;
  border-radius: 12px;
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  color: white;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
  margin-top: 8px;
}

.btn-primary:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(240, 147, 251, 0.35);
}

.btn-primary:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.success {
  margin: 0;
  color: #16a34a;
  font-size: 14px;
  font-weight: 600;
  text-align: center;
  background: #dcfce7;
  padding: 10px;
  border-radius: 8px;
}

.error {
  margin: 0;
  color: #dc2626;
  font-size: 14px;
  font-weight: 600;
  text-align: center;
  background: #fee2e2;
  padding: 10px;
  border-radius: 8px;
}

.footer {
  margin-top: 24px;
  text-align: center;
  color: #64748b;
  font-size: 14px;
}

.link {
  color: #f093fb;
  text-decoration: none;
  font-weight: 700;
}

.link:hover {
  text-decoration: underline;
}
</style>
