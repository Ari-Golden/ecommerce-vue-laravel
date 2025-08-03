<template>
  <v-app-bar app color="primary">
    <v-toolbar-title>
      <router-link to="/" class="white--text text-decoration-none">My Store</router-link>
    </v-toolbar-title>
    <v-spacer></v-spacer>
    <v-btn to="/cart" icon>
      <v-icon>mdi-cart</v-icon>
    </v-btn>
    <template v-if="!isLoggedIn">
      <v-btn to="/login" text>
        Login
      </v-btn>
      <v-btn to="/register" text>
        Register
      </v-btn>
    </template>
    <template v-else>
      <v-btn @click="handleLogout" text>
        Logout
      </v-btn>
    </template>
  </v-app-bar>
</template>

<script setup>
import { computed } from 'vue';
import { useRouter } from 'vue-router';
import { authStore } from '@/store/auth';
import apiClient from '@/services/api';

const router = useRouter();

const isLoggedIn = computed(() => !!authStore.state.token);

const handleLogout = async () => {
  try {
    await apiClient.post('/api/logout');
  } catch (error) {
    console.error('Logout failed:', error);
  } finally {
    authStore.clearAuth();
    router.push('/login');
  }
};
</script>

<style scoped>
.white--text {
  color: white !important;
}
</style>
