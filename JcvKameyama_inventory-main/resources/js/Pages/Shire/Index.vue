<template>
  <MainLayout>
    <div class="container-fluid">
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[0].to">{{ breadcrumbs[0].text }}</Link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            {{ breadcrumbs[1].text }}
          </li>
        </ol>
      </nav>

      <!-- Title -->
      <div class="mb-3 ps-3">
        <h2 class="section-title">仕入処理方法を選択してください。</h2>
      </div>

      <!-- Main Content -->
      <div v-if="isAuthenticated">
        <div class="row g-4 align-items-start mt-0">
          <div
            v-for="method in shireMethods"
            :key="method.id"
            :data-cy="`shire-method-card-${method.id}`"
            class="col-12 col-sm-6 col-lg-4"
            style="margin-top: 20px"
          >
            <Link
              :href="method.to"
              class="text-decoration-none"
              @click="(event) => handleClick(method, event)"
              :class="{ 'pointer-events-none': method.disabled }"
            >
              <div class="card h-100 shire-method-card" :class="{ disabled: method.disabled }">
                <div class="card-body text-center py-4">
                  <span class="h4">{{ method.text }}</span>
                </div>
              </div>
            </Link>
          </div>
        </div>

        <!-- Bottom spacing -->
        <div class="mb-4"></div>
      </div>

      <!-- Login Modal -->
      <LoginModal
        v-if="showLoginModal"
        v-model:show="showLoginModal"
        :loading="loading"
        :login-error="loginError"
        @auth-success="handleLoginSuccess"
        @loading="handleLoading"
        @error="handleError"
      />
    </div>
  </MainLayout>
</template>

<script setup>
  import { ref, onMounted } from 'vue'
  import MainLayout from '@/Layouts/MainLayout.vue'
  import LoginModal from '@/Components/Shire/LoginModal.vue'
  import { Link } from '@inertiajs/vue3'
  import { useShireAuth } from '@/Mixins/useShireAuthMixin'
  import { resetSession } from '@/Mixins/shireManualInputMixin'

  const {
    isAuthenticated,
    showLoginModal,
    loading,
    loginError,
    checkAuth,
    handleAuthSuccess,
    handleLoading,
    handleError,
    updateUsername
  } = useShireAuth()

  const breadcrumbs = ref([
    { text: 'ホーム', to: '/' },
    { text: '仕入処理', active: true }
  ])

  const shireMethods = [
    { id: 'manual', text: '手入力', to: '/shire/manual', disabled: false },
    { id: 'photo', text: '写真読込', to: '/shire/photo', disabled: true },
    { id: 'rfid', text: 'RFID', to: '/shire/rfid', disabled: true },
    { id: 'csv', text: 'データ取込(CSV)', to: '/shire/csv', disabled: true },
    { id: 'handy', text: 'ハンディ', to: '/shire/handy', disabled: true },
    { id: 'list', text: '仕入一覧', to: '/shire/list', disabled: false }
  ]

  // Function to handle click on disabled links
  const handleClick = (method, event) => {
    if (method.disabled) {
      event.preventDefault()
    } else {
      // Clear session storage before navigating to any method
      resetSession()
    }
  }

  // Update the handler to pass username
  const handleLoginSuccess = (username) => {
    handleAuthSuccess()
    updateUsername(username)
    // Clear session storage on login success
    resetSession()
  }

  onMounted(() => {
    checkAuth()
    // Clear session storage on mount
    resetSession()
  })
</script>

<style scoped>
  .shire-method-card {
    transition: transform 0.2s;
    background-color: #39c6da;
    border: none;
    min-height: 100px;
  }

  .shire-method-card:hover {
    transform: translateY(-5px);
  }

  .shire-method-card .card-body {
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .breadcrumb-item {
    font-size: 1rem;
    margin-bottom: 5px;
  }

  .breadcrumb-item a {
    color: #2a89e6;
    text-decoration: none;
  }

  .breadcrumb-item.active {
    color: #665;
  }

  .section-title {
    color: #665;
    font-size: 1.2rem;
  }

  /* Adjusted spacing between cards */
  .row.g-4 {
    --bs-gutter-x: 1.5rem;
    --bs-gutter-y: 1.5rem;
    margin-left: 0;
    padding-left: 20px;
  }

  /* Ensure proper vertical spacing on mobile */
  @media (max-width: 768px) {
    .card {
      margin-bottom: 2rem;
    }
  }

  .disabled {
    background-color: #e7e6e6 !important;
    cursor: not-allowed;
  }

  .pointer-events-none {
    pointer-events: none;
  }

  /* Optional: Add some visual indication that the button is disabled */
  .disabled .card-body {
    color: #fff !important;
  }

  .modal {
    background-color: rgba(0, 0, 0, 0.5);
  }

  .form-control {
    border-color: #d9d9d9;
    height: 40px;
  }

  .form-control::placeholder {
    color: #999999;
  }

  select.form-control {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23999' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    padding-right: 30px;
  }

  .modal-body {
    padding: 30px;
  }

  label {
    color: #665665;
    margin-bottom: 8px;
    display: block;
  }
</style>
