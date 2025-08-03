<template>
  <v-list-item :prepend-avatar="item.product.image_url">
    <v-list-item-title>{{ item.product.name }}</v-list-item-title>
    <v-list-item-subtitle>{{ item.product.price }} x {{ item.quantity }}</v-list-item-subtitle>

    <template v-slot:append>
      <v-btn icon @click="removeFromCart">
        <v-icon>mdi-delete</v-icon>
      </v-btn>
    </template>
  </v-list-item>
</template>

<script>
export default {
  name: 'CartItem',
  props: {
    item: {
      type: Object,
      required: true,
    },
  },
  methods: {
    removeFromCart() {
      this.$emit('remove-from-cart', this.item);
    },
  },
};
</script>