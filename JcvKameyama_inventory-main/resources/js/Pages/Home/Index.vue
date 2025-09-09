<template>
  <MainLayout>
    <div class="container-fluid d-flex flex-column vh-100">
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[0].to">{{ breadcrumbs[0].text }}</Link>
          </li>
          <li v-if="breadcrumbs[1]" class="breadcrumb-item active" aria-current="page">
            {{ breadcrumbs[1].text }}
          </li>
        </ol>
      </nav>

      <!-- Title -->
      <div class="mb-3">
        <h2 class="section-title"></h2>
      </div>

      <!-- Company Selection -->
      <div class="row mt-3 mb-3">
        <div class="col-12">
          <div class="d-flex justify-content-start gap-3 pe-3">
            <div style="width: 300px">
              <label class="form-label">運営法人</label>
              <select
                class="form-select"
                v-model="selectedCompany"
                data-cy="company-select"
                @change="handleCompanyChange"
              >
                <option value="">法人を選択してください</option>
                <option
                  v-for="company in companies"
                  :key="company.unei_hojin_code"
                  :value="company"
                >
                  {{ company.hojin_mei }}
                </option>
              </select>
            </div>
            <div style="width: 300px">
              <label class="form-label">店舗名</label>
              <select
                class="form-select"
                v-model="selectedStore"
                :disabled="!selectedCompany"
                data-cy="store-select"
              >
                <option value="">店舗を選択してください</option>
                <option v-for="store in stores" :key="store.tenpo_code" :value="store">
                  {{ store.tenpo_meisho }}
                </option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- Shire Methods Grid -->
      <div class="row g-4 align-items-center mt-0">
        <div
          v-for="method in shireMethods"
          :key="method.id"
          class="col-12 col-sm-6 col-lg-4"
          style="margin-top: 100px"
        >
          <Link
            :href="method.to"
            class="text-decoration-none"
            @click="(event) => handleClick(method, event)"
            :class="{ 'pointer-events-none': method.disabled || !isSelectionComplete }"
          >
            <div
              class="card h-100 shire-method-card"
              :class="{ disabled: method.disabled || !isSelectionComplete }"
            >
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
  </MainLayout>
</template>

<script setup>
  import { ref, onMounted, computed, watch } from 'vue'
  import MainLayout from '@/Layouts/MainLayout.vue'
  import { Link } from '@inertiajs/vue3'
  import axios from 'axios'
  import moment from 'moment'
  import { resetSession } from '@/Mixins/shireManualInputMixin'

  const breadcrumbs = ref([{ text: 'ホーム', active: true }])

  const companies = ref([])
  const selectedCompany = ref('')
  const selectedStore = ref('')
  const stores = ref([])

  // Compute whether both selections are made
  const isSelectionComplete = computed(() => {
    return selectedCompany.value && selectedStore.value
  })

  const loadCompanies = async () => {
    try {
      const response = await axios.post('/api/company-name-list', {
        page_id: 'SHIIRE_TENYURYOKU_SHOHIN',
        process_code: 'SHIRE',
        operation_code: 'REQUEST_UNEI_HOJIN_CODE',
        send_ymd: moment().format('YYYYMMDD')
      })

      if (response.data.status === 'success') {
        companies.value = response.data.data.unei_hojin

        // After loading companies, try to restore saved selection
        const savedSelection = JSON.parse(localStorage.getItem('selected_company') || 'null')
        if (savedSelection) {
          const foundCompany = companies.value.find(
            (company) => company.unei_hojin_code === savedSelection.company.unei_hojin_code
          )
          if (foundCompany) {
            selectedCompany.value = foundCompany
            await loadStores(foundCompany.unei_hojin_code)

            // Restore store selection
            const foundStore = stores.value.find(
              (store) => store.tenpo_code === savedSelection.store.tenpo_code
            )
            if (foundStore) {
              selectedStore.value = foundStore
            }
          }
        }
      }
    } catch (error) {
      console.error('Failed to load companies:', error)
    }
  }

  const loadStores = async (uneiHojinCode) => {
    try {
      const response = await axios.post('/api/store-name-list', {
        page_id: 'SHIIRE_TENYURYOKU_SHOHIN',
        process_code: 'SHIIRE',
        operation_code: 'REQUEST_TENPO_CODE',
        send_ymd: moment().format('YYYYMMDD'),
        keiyaku_id: selectedCompany.value.keiyaku_id,
        unei_hojin_code: uneiHojinCode
      })
      if (response.data.status === 'success') {
        stores.value = response.data.data.tenpo
      }
    } catch (error) {
      console.error('Failed to load stores:', error)
      stores.value = []
    }
  }

  const handleCompanyChange = async () => {
    selectedStore.value = ''
    if (selectedCompany.value) {
      await loadStores(selectedCompany.value.unei_hojin_code)
    } else {
      stores.value = []
      localStorage.removeItem('selected_company')
    }
  }

  // Watch for changes in selections and save to localStorage
  watch([selectedCompany, selectedStore], ([company, store]) => {
    if (company && store) {
      localStorage.setItem(
        'selected_company',
        JSON.stringify({
          company: {
            unei_hojin_code: company.unei_hojin_code,
            hojin_mei: company.hojin_mei,
            keiyaku_id: company.keiyaku_id
          },
          store: {
            tenpo_code: store.tenpo_code,
            tenpo_meisho: store.tenpo_meisho
          }
        })
      )
    }
  })

  const handleShireClick = () => {
    if (!selectedCompany.value || !selectedStore.value) {
      return false
    }

    resetSession()

    return true
  }

  const handleUriageClick = () => {
    // Store additional data or perform actions before navigating to uriage page
    console.log('Preparing to navigate to uriage page...')
    return true // Return true to allow navigation
  }

  const shireMethods = [
    {
      id: 'shire',
      text: '仕入',
      to: '/shire',
      disabled: false,
      beforeNavigate: handleShireClick
    },
    {
      id: 'uriage',
      text: '売上',
      to: '/uriage',
      disabled: true,
      beforeNavigate: handleUriageClick
    }
  ]

  // Function to handle click on disabled links
  const handleClick = async (method, event) => {
    if (method.disabled || !isSelectionComplete.value) {
      event.preventDefault()
      return
    }

    // If there's a beforeNavigate method, execute it
    if (method.beforeNavigate) {
      event.preventDefault() // Prevent default navigation
      const shouldNavigate = await method.beforeNavigate()

      // Only navigate if the method returns true
      if (shouldNavigate) {
        window.location = method.to
      }
    }
  }

  onMounted(async () => {
    await loadCompanies()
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
    margin-right: 0;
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
    color: #999999 !important;
  }

  .form-select {
    border-color: #d9d9d9;
    height: 40px;
    color: #665665;
    background-color: #fff;
  }

  .form-select:disabled {
    background-color: #f0f2f4;
    border-color: #d9d9d9;
  }

  .form-select:focus {
    border-color: #39c6da;
    box-shadow: none;
  }

  .form-label {
    color: #665665;
    font-size: 12pt;
    margin-bottom: 8px;
    display: block;
  }
</style>
