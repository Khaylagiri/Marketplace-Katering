<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const user = ref<any>(null);

onMounted(() => {
  const savedUser = localStorage.getItem('user');

  if (savedUser) {
    user.value = JSON.parse(savedUser);
  }
});

const logout = () => {
  localStorage.removeItem('token');
  localStorage.removeItem('user');
  router.push('/login');
};
</script>

<template>
  <div class="dashboard">
    <h1>Dashboard Customer</h1>

    <p v-if="user">Selamat datang, {{ user.name }}!</p>

    <div class="menu">
      <button>Cari Katering</button>
      <button>Pesanan Saya</button>
      <button>Invoice</button>
    </div>

    <button @click="logout">Logout</button>
  </div>
</template>

<style scoped>
.dashboard {
  max-width: 700px;
  margin: 50px auto;
  text-align: center;
}

.menu {
  display: grid;
  gap: 15px;
  margin: 30px 0;
}

button {
  padding: 12px;
  cursor: pointer;
}
</style>
