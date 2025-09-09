import { ref } from 'vue'
import axios from 'axios'

// Create singleton state outside the function
const state = {
  isAuthenticated: ref(false),
  showLoginModal: ref(false),
  loading: ref(false),
  loginError: ref(''),
  username: ref('')
}

export function useShireAuth() {
  const checkAuth = async () => {
    try {
      const response = await axios.get('/api/shire/check-auth')
      state.isAuthenticated.value = response.data.authenticated
      if (response.data.authenticated) {
        state.username.value = response.data.user.tantosha_mei
      }
    } catch (error) {
      console.log('Error checking auth:', error)
      state.showLoginModal.value = true
    }
  }

  const handleAuthSuccess = () => {
    state.isAuthenticated.value = true
  }

  const updateUsername = (newUsername) => {
    console.log('TEST DEBUG 250202 (28 at useShireAuth.js)[20:52]: ', { newUsername })
    state.username.value = newUsername
  }

  const handleLoading = (value) => {
    state.loading.value = value
  }

  const handleError = (message) => {
    state.loginError.value = message
  }

  return {
    isAuthenticated: state.isAuthenticated,
    showLoginModal: state.showLoginModal,
    loading: state.loading,
    loginError: state.loginError,
    username: state.username,
    checkAuth,
    handleAuthSuccess,
    handleLoading,
    handleError,
    updateUsername
  }
}
