<template>
  <div v-if="show" class="profile-menu">
    <div class="profile-header">
      <div class="user-info">
        <i class="fas fa-user-circle user-icon"></i>
        <span class="username">{{ username }}</span>
      </div>
    </div>
    <div class="menu-items">
      <button @click="handleLogout" class="logout-button">
        <i class="fas fa-sign-out-alt"></i>
        ログアウト
      </button>
    </div>
  </div>
</template>

<script setup>
  import { router } from '@inertiajs/vue3'
  import axios from 'axios'

  // eslint-disable-next-line no-unused-vars
  const props = defineProps({
    show: {
      type: Boolean,
      required: true
    },
    username: {
      type: String,
      required: true
    }
  })

  // eslint-disable-next-line no-unused-vars
  const emit = defineEmits(['close'])

  const handleLogout = async () => {
    try {
      await axios.post('/api/shire/logout')
      router.visit('/')
    } catch (error) {
      console.error('Logout failed:', error)
    }
  }
</script>

<style scoped>
  .profile-menu {
    position: fixed;
    left: 60px;
    bottom: 80px;
    width: 200px;
    background-color: white;
    border: 1px solid #d9d9d9;
    border-radius: 4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    z-index: 1000;
  }

  .profile-header {
    padding: 1rem;
    border-bottom: 1px solid #d9d9d9;
  }

  .user-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .user-icon {
    font-size: 1.5rem;
    color: #665665;
  }

  .username {
    color: #665665;
    font-size: 0.9rem;
  }

  .menu-items {
    padding: 0.5rem;
  }

  .logout-button {
    width: 100%;
    padding: 0.5rem;
    text-align: left;
    background: none;
    border: none;
    color: #665665;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: background-color 0.2s;
  }

  .logout-button:hover {
    background-color: #f5f5f5;
  }
</style>
