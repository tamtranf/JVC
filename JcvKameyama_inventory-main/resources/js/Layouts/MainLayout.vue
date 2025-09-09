<template>
  <div class="app-container">
    <!-- Left Sidebar -->
    <div class="sidebar">
      <div class="menu-toggle">
        <Link v-if="$page.url !== '/'" href="/" class="home-button">
          <button class="sidebar-icon">
            <i class="fas fa-home"></i>
          </button>
        </Link>
        <button class="hamburger-button">
          <i class="fas fa-bars"></i>
        </button>
      </div>
      <div class="sidebar-icons">
        <div class="icon-wrapper">
          <button
            v-if="$page.url !== '/'"
            class="sidebar-icon"
            id="user-profile"
            @click="toggleProfileMenu"
          >
            <i class="fas fa-user"></i>
          </button>
        </div>
        <div class="icon-wrapper">
          <button class="sidebar-icon">
            <i class="fas fa-cog"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- User Profile Menu -->
    <UserProfileMenu
      v-if="$page.url !== '/'"
      :show="showProfileMenu"
      :username="username"
      @close="showProfileMenu = false"
    />

    <!-- Main Content -->
    <div class="main-content" @click="showProfileMenu = false">
      <div class="container">
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { ref, onMounted, onUnmounted } from 'vue'
  import { Link, router } from '@inertiajs/vue3'
  import UserProfileMenu from '@/Components/UserProfileMenu.vue'
  import axios from 'axios'
  import { useShireAuth } from '@/Mixins/useShireAuthMixin'

  const props = defineProps({
    redirectOnUnauthorized: {
      type: String,
      required: false,
      default: ''
    }
  })

  const showProfileMenu = ref(false)
  const { username, updateUsername } = useShireAuth()

  const toggleProfileMenu = () => {
    showProfileMenu.value = !showProfileMenu.value
  }

  const fetchUserInfo = async () => {
    try {
      const response = await axios.get('/api/shire/check-auth')

      if (response.data.authenticated && response.data.user) {
        updateUsername(response.data.user.tantosha_mei)
      } else {
        updateUsername('')
        if (props.redirectOnUnauthorized?.length > 0) {
          router.visit(props.redirectOnUnauthorized)
        }
      }
    } catch (error) {
      console.error('Error fetching user info:', error)
      updateUsername('')
      if (error.response.status === 401 && props.redirectOnUnauthorized?.length > 0) {
        router.visit(props.redirectOnUnauthorized)
      }
    }
  }

  // Close menu when clicking outside
  const handleClickOutside = (event) => {
    if (!event.target.closest('#user-profile') && !event.target.closest('.profile-menu')) {
      showProfileMenu.value = false
    }
  }

  onMounted(() => {
    fetchUserInfo()
    document.addEventListener('click', handleClickOutside)
  })

  onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside)
  })
</script>

<style scoped>
  .app-container {
    display: flex;
    min-height: 100vh;
  }

  .sidebar {
    width: 60px;
    background-color: #003366;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 0;
  }

  .menu-toggle {
    margin-bottom: 2rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }

  .sidebar-icons {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-top: auto;
  }

  .hamburger-button,
  .sidebar-icon {
    color: white;
    padding: 0.5rem;
    background: none;
    border: none;
    cursor: pointer;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.2s;
  }

  .hamburger-button:hover,
  .sidebar-icon:hover {
    opacity: 0.8;
  }

  .home-button {
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .main-content {
    flex: 1;
    background-color: white;
  }

  .header {
    display: flex;
    justify-content: flex-end;
    padding: 1rem;
  }

  .close-button {
    color: #676767;
  }

  .container {
    padding: 0 2rem 2rem 2rem;
  }
</style>
