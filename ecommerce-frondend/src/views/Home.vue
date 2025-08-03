<template>
  <div>
    <v-container class="mt-5">
      <h2 class="text-center mb-5">Featured Products</h2>
      <v-row>
        <v-col
          v-for="product in featuredProducts"
          :key="product.id"
          cols="12"
          sm="6"
          md="4"
          lg="3"
        >
          <ProductCard :product="product" @add-to-cart="addToCart" />
        </v-col>
      </v-row>
    </v-container>

    <v-navigation-drawer v-model="cartDrawer" app temporary right width="400">
      <v-list>
        <v-list-item>
          <v-list-item-content>
            <v-list-item-title class="text-h6">Cart</v-list-item-title>
          </v-list-item-content>
        </v-list-item>

        <v-divider></v-divider>

        <div v-if="cart.length === 0" class="text-center pa-4">
          Your cart is empty.
        </div>

        <CartItem
          v-for="item in cart"
          :key="item.product.id"
          :item="item"
          @remove-from-cart="removeFromCart"
        />
      </v-list>

      <template v-slot:append>
        <div class="pa-2">
          <v-btn block color="primary">Checkout</v-btn>
        </div>
      </template>
    </v-navigation-drawer>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import ProductCard from '../components/ProductCard.vue';
import CartItem from '../components/CartItem.vue';

const featuredProducts = ref([
  { id: 1, name: 'Modern Watch', price: 1500000, image: 'https://picsum.photos/seed/product1/400/200' },
  { id: 2, name: 'Leather Bag', price: 2500000, image: 'https://picsum.photos/seed/product2/400/200' },
  { id: 3, name: 'Stylish Shoes', price: 1800000, image: 'https://picsum.photos/seed/product3/400/200' },
  { id: 4, name: 'Classic Hat', price: 500000, image: 'https://picsum.photos/seed/product4/400/200' },
]);

const cart = ref([]);
const cartDrawer = ref(false);

const addToCart = (product) => {
  const existingItem = cart.value.find((item) => item.product.id === product.id);
  if (existingItem) {
    existingItem.quantity++;
  } else {
    cart.value.push({ product, quantity: 1 });
  }
  cartDrawer.value = true;
};

const removeFromCart = (itemToRemove) => {
  cart.value = cart.value.filter((item) => item.product.id !== itemToRemove.product.id);
};
</script>