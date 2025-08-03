import { reactive, readonly } from 'vue';

const state = reactive({
  user: null,
  token: localStorage.getItem('token') || null,
});

const setUser = (user) => {
  state.user = user;
};

const setToken = (token) => {
  state.token = token;
  localStorage.setItem('token', token);
};

const clearAuth = () => {
  state.user = null;
  state.token = null;
  localStorage.removeItem('token');
};

export const authStore = readonly({
  state,
  setUser,
  setToken,
  clearAuth,
});
