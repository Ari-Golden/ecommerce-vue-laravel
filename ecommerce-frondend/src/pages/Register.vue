<template>
  <v-container class="fill-height" fluid>
    <v-row align="center" justify="center">
      <v-col cols="12" sm="8" md="4">
        <v-card class="elevation-12">
          <v-toolbar color="primary" dark flat>
            <v-toolbar-title>Register</v-toolbar-title>
          </v-toolbar>
          <v-card-text>
            <v-form @submit.prevent="handleRegister">
              <v-text-field
                v-model="name"
                label="Name"
                name="name"
                prepend-icon="mdi-account"
                type="text"
                :error-messages="errors.name"
              ></v-text-field>
              <v-text-field
                v-model="email"
                label="Email"
                name="email"
                prepend-icon="mdi-email"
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
              <v-text-field
                v-model="password_confirmation"
                id="password_confirmation"
                label="Confirm Password"
                name="password_confirmation"
                prepend-icon="mdi-lock"
                type="password"
              ></v-text-field>
              <v-text-field
                v-model="domain"
                label="Domain (e.g., mytenant)"
                name="domain"
                prepend-icon="mdi-web"
                type="text"
                :error-messages="errors.domain"
              ></v-text-field>
              <v-btn type="submit" color="primary">Register</v-btn>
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

const name = ref('');
const email = ref('');
const password = ref('');
const password_confirmation = ref('');
const domain = ref(''); // New ref for domain
const errors = ref({});
const router = useRouter();

const handleRegister = async () => {
  errors.value = {}; // Clear previous errors
  try {
    const response = await apiClient.post('/api/register', {
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
      domain: domain.value, // Include domain in the request
    });
    const { user, token } = response.data;
    authStore.setUser(user);
    authStore.setToken(token);
    router.push('/');
  } catch (error) {
    if (error.response && error.response.status === 422) {
      console.log('Validation Errors from Backend:', error.response.data);
      errors.value = error.response.data.errors || {};
    } else {
      console.error('An unexpected error occurred:', error);
    }
  }
};
</script>



