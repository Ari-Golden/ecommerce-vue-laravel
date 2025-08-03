<template>
  <v-container class="mt-5">
    <h1 class="text-h4 mb-4">Shopping Cart</h1>
    <div v-if="cart.length === 0" class="text-center pa-4">
      Your cart is empty.
    </div>
    <div v-else>
      <v-list>
        <CartItem
          v-for="item in cart"
          :key="item.product.id"
          :item="item"
          @remove-from-cart="removeFromCart"
        />
      </v-list>
      <v-divider class="my-4"></v-divider>
      <div class="text-right">
        <p class="text-h6">Total: {{ cartTotal }}</p>
        <v-btn color="primary" @click="checkout">Checkout</v-btn>
      </div>
    </div>
  </v-container>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import CartItem from '../components/CartItem.vue';
import apiClient from '@/services/api';

const cart = ref([]);

const fetchCart = async () => {
  try {
    const response = await apiClient.get('/api/cart');
    cart.value = response.data;
  } catch (error) {
    console.error('Error fetching cart:', error);
  }
};

onMounted(() => {
  fetchCart();
});

const removeFromCart = async (itemToRemove) => {
  try {
    await apiClient.delete(`/api/cart/${itemToRemove.id}`);
    cart.value = cart.value.filter((item) => item.id !== itemToRemove.id);
  } catch (error) {
    console.error('Error removing from cart:', error);
  }
};

const cartTotal = computed(() => {
  return cart.value.reduce((total, item) => {
    const price = item.product && item.product.price ? item.product.price : 0;
    const quantity = item.quantity ? item.quantity : 0;
    return total + price * quantity;
  }, 0);
});

const checkout = async () => {
  try {
    await apiClient.post('/api/checkout');
    cart.value = []; // Clear the cart after successful checkout
    console.log('Checkout successful!');
    // Optionally, redirect to a success page or home page
    // router.push('/');
  } catch (error) {
    console.error('Checkout failed:', error);
  }
};
</script>
