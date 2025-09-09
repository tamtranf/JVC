<template>
  <MainLayout redirect-on-unauthorized="/shire">
    <div class="container-fluid">
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[0].to">{{ breadcrumbs[0].text }}</Link>
          </li>
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[1].to">{{ breadcrumbs[1].text }}</Link>
          </li>
          <li class="breadcrumb-item active">
            {{ breadcrumbs[2].text }}
          </li>
        </ol>
      </nav>

      <!-- Main Content -->
      <div class="content-wrapper">
        <div class="form-container">
          <!-- Store Name -->
          <div class="form-group row align-items-center">
            <label class="col-2">店舗名</label>
            <div class="col-9">
              <input
                type="text"
                data-cy="store-name-input"
                class="form-control"
                v-model="formData.storeName"
                disabled
              />
            </div>
          </div>

          <!-- Delivery Note Number -->
          <div class="form-group row align-items-center">
            <label class="col-2">納品書番号</label>
            <div class="col-9">
              <input
                type="text"
                data-cy="delivery-note-number-input"
                class="form-control"
                v-model="formData.deliveryNumber"
                placeholder=""
              />
            </div>
          </div>

          <!-- Purchase Date -->
          <div class="form-group row align-items-center">
            <label class="col-2">仕入日</label>
            <div class="col-9">
              <input
                type="date"
                data-cy="purchase-date-input"
                class="form-control"
                v-model="formData.purchaseDate"
              />
            </div>
          </div>

          <!-- Processing Date -->
          <div class="form-group row align-items-center">
            <label class="col-2">相手先処理日</label>
            <div class="col-9">
              <input
                type="date"
                data-cy="processing-date-input"
                class="form-control"
                v-model="formData.processingDate"
              />
            </div>
          </div>

          <!-- Supplier -->
          <div class="form-group row align-items-center">
            <label class="col-2">仕入先</label>
            <div class="col-9 position-relative">
              <select
                data-cy="supplier-select"
                class="form-control"
                v-model="formData.supplier"
                :disabled="!formData.supplierOverride"
                :style="!formData.supplierOverride ? { backgroundColor: '#f0f2f4' } : {}"
              >
                <option value="default">デフォルト</option>
                <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                  {{ supplier.name }}
                </option>
              </select>
              <div class="toggle-switch">
                <div class="form-check form-switch">
                  <input
                    data-cy="supplier-override-checkbox"
                    class="form-check-input"
                    type="checkbox"
                    v-model="formData.supplierOverride"
                  />
                </div>
              </div>
            </div>
          </div>

          <!-- Next Button -->
          <div class="text-end mt-4">
            <Link
              href="/shire/manual_s2"
              class="btn"
              :style="{
                backgroundColor: '#39c6da',
                color: 'white',
                width: '120px',
                'border-radius': ' 5px'
              }"
            >
              次へ
            </Link>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
  import { ref, onMounted, watch } from 'vue'
  import MainLayout from '@/Layouts/MainLayout.vue'
  import { Link, router } from '@inertiajs/vue3'
  import { ManualInputConstants, ManualInputSession } from '@/Mixins/shireManualInputMixin'
  import axios from 'axios'

  const productSession = ref(
    JSON.parse(sessionStorage.getItem(ManualInputConstants.SESSION_STORAGE_KEY)) ||
      ManualInputSession
  )

  const saveSession = () => {
    sessionStorage.setItem(
      ManualInputConstants.SESSION_STORAGE_KEY,
      JSON.stringify(productSession.value)
    )
  }

  // Add this before formData initialization
  const loadSuppliers = async () => {
    try {
      const response = await axios.get('/api/shire/suppliers-list')
      if (response.data.status === 'success') {
        suppliers.value = response.data.data
      }
    } catch (error) {
      console.error('Failed to load suppliers:', error)
    }
  }

  // Form data with default values
  const formData = ref({
    storeName: productSession.value.orderDetail?.storeName || '---',
    deliveryNumber: productSession.value.orderDetail?.deliveryNumber || '',
    purchaseDate:
      productSession.value.orderDetail?.purchaseDate || new Date().toISOString().split('T')[0],
    processingDate:
      productSession.value.orderDetail?.processingDate ||
      new Date(Date.now() - 86400000).toISOString().split('T')[0],
    supplier: productSession.value.orderDetail?.supplier || 'default',
    supplierName: productSession.value.orderDetail?.supplierName || 'デフォルト',
    supplierOverride: productSession.value.orderDetail?.supplierOverride || false
  })

  // Watch for changes in form data
  watch(
    formData,
    (newValue) => {
      // Find supplier name when supplier changes
      let currentSupplierName = 'デフォルト'
      if (newValue.supplier !== 'default') {
        const selectedSupplier = suppliers.value.find((s) => s.id === newValue.supplier)
        if (selectedSupplier) {
          currentSupplierName = selectedSupplier.name
        }
      }

      // productSession.value.orderDetail.storeName = newValue.storeName
      productSession.value.orderDetail.deliveryNumber = newValue.deliveryNumber
      productSession.value.orderDetail.purchaseDate = newValue.purchaseDate
      productSession.value.orderDetail.processingDate = newValue.processingDate
      productSession.value.orderDetail.supplier = newValue.supplier
      productSession.value.orderDetail.supplierName = currentSupplierName
      productSession.value.orderDetail.supplierOverride = newValue.supplierOverride
      saveSession()
    },
    { deep: true }
  )

  // Modify the onMounted hook
  onMounted(async () => {
    // Load suppliers first if there's a saved supplier
    const savedSupplier = productSession.value.orderDetail?.supplier
    if (savedSupplier && savedSupplier !== 'default') {
      await loadSuppliers()
    }

    // If the keiyakuId is empty, redirect to the home page
    if ((productSession?.value?.orderDetail?.keiyakuId || '') === '') {
      router.visit('/')
    }

    if (!productSession.value.orderDetail) {
      console.log('productSession.value.orderDetail is null')
    }
    formData.value.storeName = productSession?.value?.orderDetail?.storeName || ''
    formData.value.deliveryNumber = productSession?.value?.orderDetail?.deliveryNumber || ''
    formData.value.purchaseDate = productSession?.value?.orderDetail?.purchaseDate || ''
    formData.value.processingDate = productSession?.value?.orderDetail?.processingDate || ''
    formData.value.supplier = productSession?.value?.orderDetail?.supplier || 'default'
    formData.value.supplierName = productSession?.value?.orderDetail?.supplierName || 'デフォルト'
    formData.value.supplierOverride = productSession?.value?.orderDetail?.supplierOverride || false
  })

  const breadcrumbs = ref([
    { text: 'ホーム', to: '/' },
    { text: '仕入処理', to: '/shire' },
    { text: '手入力', active: true }
  ])

  // Dummy data

  const suppliers = ref([])

  // Modify the watch for supplierOverride
  watch(
    () => formData.value.supplierOverride,
    async (newValue) => {
      if (newValue && suppliers.value.length === 0) {
        await loadSuppliers()
      }
    }
  )
</script>

<style scoped>
  .content-wrapper {
    padding: 20px 0;
  }

  .form-container {
    max-width: 800px;
    margin-left: 0;
    padding-left: 20px;
  }

  .form-group {
    margin-bottom: 20px;
  }

  label {
    color: #665665;
    margin-bottom: 0;
    padding-right: 20px;
    text-align: left;
  }

  .form-control {
    border-color: #d9d9d9;
    height: 40px;
    border-radius: 0;
  }

  .form-control:disabled {
    background-color: #f0f2f4;
    color: #665665;
  }

  .toggle-switch {
    position: absolute;
    right: -50px;
    top: 50%;
    transform: translateY(-50%);
  }

  .form-check-input {
    background-color: #999999;
    border-color: #999999;
    width: 40px;
    height: 20px;
    cursor: pointer;
  }

  .form-check-input:checked {
    background-color: #999999;
    border-color: #999999;
  }

  .btn {
    height: 40px;
    border-radius: 0;
  }

  /* Breadcrumb styles */
  .breadcrumb-item {
    font-size: 1rem;
  }

  .breadcrumb-item a {
    color: #2a89e6;
    text-decoration: none;
  }

  .breadcrumb-item.active {
    color: #665665;
  }
</style>
