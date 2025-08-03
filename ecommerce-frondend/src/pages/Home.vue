  <template>
  <v-container class="mt-5">
    <h2 class="text-center mb-5">All Products</h2>
    <div v-if="isLoading" class="text-center">
      <v-progress-circular indeterminate color="primary"></v-progress-circular>
      <p>Loading products...</p>
    </div>
    <div v-else-if="error" class="text-center text-red">
      <p>Error loading products: {{ error }}</p>
      <v-btn @click="fetchProducts" color="primary">Retry</v-btn>
    </div>
    <div v-else-if="products.length === 0" class="text-center">
      <p>No products found.</p>
    </div>
    <v-row v-else>
      <v-col v-for="product in products" :key="product.id" cols="12" sm="6" md="4" lg="3">
        <ProductCard :product="product" @add-to-cart="addToCart" />
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import ProductCard from '../components/ProductCard.vue';
import apiClient from '@/services/api';

const products = ref([]);
const isLoading = ref(true);
const error = ref(null);

const fetchProducts = async () => {
  isLoading.value = true;
  error.value = null;
  try {
    const response = await apiClient.get('/api/products');
    products.value = response.data;
  } catch (err) {
    console.error('Error fetching products:', err);
    error.value = err.message || 'Failed to fetch products.';
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchProducts();
});

const addToCart = async (product) => {
  try {
    await apiClient.post('/api/cart', { product_id: product.id, quantity: 1 });
    console.log('Added to cart:', product);
  } catch (err) {
    if (err.response && err.response.status === 422) {
      console.error('Validation Error adding to cart:', err.response.data.errors);
      // You might want to display these errors to the user, e.g., with a toast notification
    } else {
      console.error('Error adding to cart:', err);
    }
  }
};
</script>