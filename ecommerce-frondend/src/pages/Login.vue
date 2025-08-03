<template>
  <v-container class="fill-height" fluid>
    <v-row align="center" justify="center">
      <v-col cols="12" sm="8" md="4">
        <v-card class="elevation-12">
          <v-toolbar color="primary" dark flat>
            <v-toolbar-title>Login</v-toolbar-title>
          </v-toolbar>
          <v-card-text>
            <v-form @submit.prevent="handleLogin">
              <v-text-field
                v-model="email"
                label="Email"
                name="email"
                prepend-icon="mdi-account"
                type="text"
                :error-messages="errors.email"
              ></v-text-field>
              <v-text-field
                v-model="password"
                id="password"
                label="Password"
                name="password"
                prepend-icon="mdi-lock"
                type="password"
                :error-messages="errors.password"
              ></v-text-field>
              <v-btn type="submit" color="primary">Login</v-btn>
              <div v-if="errors.general" class="text-red mt-2">{{ errors.general[0] }}</div>
            </v-form>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { authStore } from '@/store/auth';
import apiClient from '@/services/api';

const email = ref('');
const password = ref('');
const errors = ref({});
const router = useRouter();

const handleLogin = async () => {
  console.log('handleLogin function called.');
  errors.value = {}; // Clear previous errors
  try {
    console.log('Attempting API login...');
    const response = await apiClient.post('/api/login', {
      email: email.value,
      password: password.value,
    });
    console.log('API Login Response (full object):', response);
    console.log('API Login Response Data:', response.data);
    const { user, access_token } = response.data; // Changed 'token' to 'access_token'
    console.log('Token received from API:', access_token);
    authStore.setUser(user);
    authStore.setToken(access_token); // Changed 'token' to 'access_token'
    router.push('/');
  } catch (error) {
    console.error('Full Login Error Object:', error);
    if (error.response && error.response.status === 422) {
      errors.value = error.response.data.errors || {};
    } else if (error.response && error.response.status === 401) {
      errors.value.general = ['Invalid credentials.'];
    } else {
      console.error('Login failed:', error);
      errors.value.general = ['An unexpected error occurred. Please try again.'];
    }
  }
};
</script>

