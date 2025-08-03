<template>
  <v-container class="mt-5">
    <v-row>
      <v-col cols="12" md="6">
        <v-img :src="product.image" height="500px"></v-img>
      </v-col>
      <v-col cols="12" md="6">
        <h1 class="text-h4">{{ product.name }}</h1>
        <p class="text-h6">{{ product.price }}</p>
        <p class="mt-4">{{ product.description }}</p>
        <v-btn color="primary" class="mt-4" @click="addToCart">Add to Cart</v-btn>
      </v-col>
    </v-row>
  </v-container>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const productId = route.params.id;

const product = ref({
  id: productId,
  name: `Product ${productId}`,
  price: 1500000,
  image: `https://picsum.photos/seed/product${productId}/800/500`,
  description: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam. Maecenas ligula massa, varius a, semper congue, euismod non, mi. Proin porttitor, orci nec nonummy molestie, enim est eleifend mi, non fermentum diam nisl sit amet erat. Duis semper. Duis arcu massa, scelerisque vitae, consequat in, pretium a, enim. Pellentesque congue. Ut in risus volutpat libero pharetra tempor. Cras vestibulum bibendum augue. Praesent egestas leo in pede. Praesent blandit odio eu enim. Pellentesque sed dui ut augue blandit sodales. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Aliquam nibh. Mauris ac mauris sed pede pellentesque fermentum. Maecenas adipiscing ante non diam. Proin sed enim sed '
});

const addToCart = () => {
  // Logic to add to cart
  console.log('Added to cart:', product.value);
};
</script>
