<template>
  <v-card>
    <v-img
      :src="currentImage"
      height="200px"
      cover
      @error="onImageError"
    ></v-img>
    <v-card-title>{{ product.name }}</v-card-title>
    <v-card-subtitle>{{ formattedPrice }}</v-card-subtitle>
    <v-card-actions>
      <v-btn color="primary" @click="addToCart">Add to Cart</v-btn>
    </v-card-actions>
  </v-card>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
});

const defaultImage = 'https://placehold.it/150/CCCCCC/FFFFFF?text=No+Image';
const currentImage = ref(props.product.image_url);

// Replace via.placeholder.com with placehold.it if present
if (currentImage.value && currentImage.value.includes('via.placeholder.com')) {
  currentImage.value = currentImage.value.replace('via.placeholder.com', 'placehold.it');
}

const onImageError = () => {
  currentImage.value = defaultImage;
};

const formattedPrice = computed(() => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(props.product.price);
});

const addToCart = () => {
  // Emit the product to the parent component
  emit('add-to-cart', props.product);
};

const emit = defineEmits(['add-to-cart']);
</script>
