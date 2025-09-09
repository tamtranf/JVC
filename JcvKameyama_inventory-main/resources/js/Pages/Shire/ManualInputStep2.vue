<template>
  <MainLayout redirectOnUnauthorized="/shire">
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
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[2].to">{{ breadcrumbs[2].text }}</Link>
          </li>
          <li class="breadcrumb-item active">
            {{ breadcrumbs[3].text }}
          </li>
        </ol>
      </nav>

      <!-- Main Content -->
      <div class="content-wrapper">
        <div class="form-container">
          <!-- Supplier Info -->
          <div class="header-subtitle mb-4">
            <label>
              商品コード・数量を入力してください。製造番号は入力・参照ボタンより入力してください。
            </label>
          </div>
          <div class="header-subtitle-blue mt-4">
            <label>仕入先：{{ supplierName }}</label>
          </div>

          <!-- Products Table -->
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>商品コード</th>
                  <th>商品名</th>
                  <th>仕入単価</th>
                  <th>数量</th>
                  <th>仕入金額</th>
                  <th>製造番号</th>
                  <th>入力済</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="(row, index) in productSession.productList"
                  :key="index"
                  :class="{ 'error-row': row.error }"
                >
                  <td>
                    <div>
                      <input
                        type="text"
                        :data-cy="`product-code-input-${index}`"
                        class="form-control"
                        v-model="row.productCode"
                        @keydown="handleProductCodeInput(index)"
                        @keyup.enter="handleProductCodeSubmit(index)"
                        @blur="handleProductCodeSubmit(index)"
                        :ref="
                          (el) => {
                            if (el) productCodeRefs[index] = el
                          }
                        "
                      />
                    </div>
                  </td>
                  <td>
                    {{ row.productName }}
                    <span v-if="row.errorMessage" class="error-message">
                      {{ row.errorMessage }}
                    </span>
                  </td>
                  <td>{{ formatPrice(row.unitPrice) }}</td>
                  <td>
                    <input
                      type="text"
                      :data-cy="`product-quantity-input-${index}`"
                      class="form-control quantity-input"
                      v-model="row.quantity"
                      readonly
                      @click="openNumericKeyboard(index)"
                    />
                  </td>
                  <td>{{ calculateAmount(row) }}</td>
                  <td>
                    <button
                      class="btn serial-btn"
                      :data-cy="`product-serial-input-${index}`"
                      :disabled="
                        row.tanmatsu_handan === ManualInputConstants.DEVICE_CLASSIFICATION_OTHER ||
                        typeof row.tanmatsu_handan !== 'number'
                      "
                      @click="openSerialInput(index)"
                    >
                      入力・参照
                    </button>
                  </td>
                  <td>
                    <input
                      type="text"
                      :data-cy="`product-input-count-input-${index}`"
                      :value="getInputCount(row)"
                      class="form-control quantity-input"
                      readonly
                    />
                  </td>
                  <td>
                    <button
                      class="btn delete-btn"
                      :data-cy="`product-delete-btn-${index}`"
                      @click="confirmDelete(index)"
                    >
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Next Button -->
          <div class="text-end mt-4">
            <Link
              href="/shire/manual_s4"
              class="btn"
              data-cy="manual-input-step2-next-btn"
              :class="{ disabled: !canProceed }"
              :style="{
                backgroundColor: canProceed ? '#39c6da' : '#e7e6e6',
                color: 'white',
                width: '120px'
              }"
            >
              次へ
            </Link>
          </div>
        </div>
      </div>
    </div>

    <!-- Numeric Keyboard -->
    <NumericKeyboard
      v-model:show="showKeyboard"
      :initial-value="selectedRow?.quantity || 0"
      @submit="handleQuantitySubmit"
      @cancel="showKeyboard = false"
    />

    <!-- Alert Modal -->
    <AlertModal
      v-model:show="showAlert"
      :message="alertMessage"
      :subMessage="alertSubMessage"
      :isError="true"
      @close="handleAlertClose"
    />

    <!-- Delete Confirmation Modal -->
    <AlertModal
      v-model:show="showDeleteConfirm"
      :message="deleteConfirmMessage"
      :sub-message="deleteConfirmSubMessage"
      :show-cancel="true"
      @confirm="deleteRow"
    />
  </MainLayout>
</template>

<script setup>
  import { ref, computed, onBeforeUnmount } from 'vue'
  import moment from 'moment'
  import MainLayout from '@/Layouts/MainLayout.vue'
  import { Link, router } from '@inertiajs/vue3'
  import NumericKeyboard from '@/Components/Shire/NumericKeyboard.vue'
  import AlertModal from '@/Components/Shire/AlertModal.vue'
  import { ManualInputConstants, ManualInputSession } from '@/Mixins/shireManualInputMixin'
  import axios from 'axios'

  const breadcrumbs = ref([
    { text: 'ホーム', to: '/' },
    { text: '仕入処理', to: '/shire' },
    { text: '手入力', to: '/shire/manual' },
    { text: '商品コード入力', active: true }
  ])

  const supplierName = ref(
    JSON.parse(sessionStorage.getItem(ManualInputConstants.SESSION_STORAGE_KEY))?.orderDetail
      ?.supplierName || 'デフォルト'
  )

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

  onBeforeUnmount(() => {})

  const showKeyboard = ref(false)
  const selectedRowIndex = ref(null)
  const selectedRow = computed(() =>
    selectedRowIndex.value !== null
      ? productSession.value.productList[selectedRowIndex.value]
      : null
  )

  const showAlert = ref(false)
  const alertMessage = ref('')
  const alertSubMessage = ref('')
  const shohinProcessed = ref(false)

  const productCodeRefs = ref([])

  const showDeleteConfirm = ref(false)
  const deleteConfirmMessage = ref('')
  const deleteConfirmSubMessage = ref('')
  const pendingDeleteIndex = ref(null)

  const handleProductCodeInput = (index) => {
    const row = productSession.value.productList[index]
    console.log({ row })
    shohinProcessed.value = false
  }

  const handleProductCodeSubmit = async (index) => {
    if (shohinProcessed.value) {
      return
    }
    shohinProcessed.value = true
    const row = productSession.value.productList[index]

    if (!row.productCode) {
      resetRow(row)
      return
    }

    // Check if product code already exists
    const existingRowIndex = productSession.value.productList.findIndex(
      (r, i) => i !== index && r.productCode === row.productCode
    )

    if (existingRowIndex !== -1) {
      // Increment quantity of existing row
      productSession.value.productList[existingRowIndex].quantity++
      // Reset current row
      row.productCode = ''
      return
    }

    try {
      const user = JSON.parse(localStorage.getItem('user'))
      const selected_company = JSON.parse(localStorage.getItem('selected_company'))

      const response = await axios.post('/api/shire/get-shohin-by-code', {
        page_id: 'SHIIRE_TENYURYOKU_SHOHIN',
        process_code: 'SHIIRE',
        operation_code: 'REQUEST_SHOHIN_CODE',
        send_ymd: moment().format('YYYYMMDD'),
        keiyaku_id: user.keiyaku_id,
        unei_hojin_code: selected_company.company['unei_hojin_code'],
        tenpo_code: selected_company.store['tenpo_code'],
        user_id: user.user_id,
        shiiresaki_code: '0', // FIXME: 仕入先コードの取得
        shohin_code: row.productCode
      })

      console.log('TEST DEBUG 250209 (248 at ManualInputStep2.vue)[14:02]: ', {
        response: response.data
      })
      if (response.data.success) {
        const product = response.data.data
        row.productName = product.shohin_name
        row.unitPrice = product.shiire_tanka
        row.tanmatsu_handan = product.tanmatsu_handan
        row.error = false
        row.errorMessage = ''

        saveSession()

        // Add new row if this is the last row
        if (index === productSession.value.productList.length - 1) {
          addNewRow()
        }

        // Focus on the next row's product code input after a short delay
        setTimeout(() => {
          const nextIndex = index + 1
          if (productCodeRefs.value[nextIndex]) {
            productCodeRefs.value[nextIndex].focus()
          }
        }, 100)
      }
    } catch (error) {
      console.error('Error fetching product:', error)
      if (error.response?.status === 401) {
        alertMessage.value = 'ログインの有効期限が切れました'
        alertSubMessage.value = '再度ログインしてください'
        showAlert.value = true
        return
      }
      row.productName = ''
      row.unitPrice = ''
      row.error = true

      if (error.response?.data) {
        const { message, subMessage, rowMessage } = error.response.data
        row.errorMessage = rowMessage || message
        alertMessage.value = message
        alertSubMessage.value = subMessage
        showAlert.value = true
      } else {
        row.errorMessage = 'エラーが発生しました'
        alertMessage.value = 'エラーが発生しました'
        alertSubMessage.value = 'もう一度お試しください'
        showAlert.value = true
      }
    }
  }

  const resetRow = (row) => {
    row.productName = ''
    row.unitPrice = ''
    row.error = false
    row.errorMessage = ''
  }

  const addNewRow = () => {
    productSession.value.productList.push({
      productCode: '',
      productName: '',
      unitPrice: '',
      quantity: 1,
      serialCount: 0,
      error: false,
      errorMessage: ''
    })
  }

  const handleQuantitySubmit = (value) => {
    if (selectedRowIndex.value !== null) {
      const numValue = parseInt(value)
      if (numValue === 0) {
        alert('0個では登録できません。数量を入力してください。')
        return
      }
      productSession.value.productList[selectedRowIndex.value].quantity = numValue
    }
    showKeyboard.value = false
    selectedRowIndex.value = null
    saveSession()
  }

  const calculateAmount = (row) => {
    if (row.unitPrice && row.quantity) {
      return (row.unitPrice * row.quantity).toLocaleString()
    }
    return ''
  }

  const confirmDelete = (index) => {
    const row = productSession.value.productList[index]
    deleteConfirmMessage.value = '本当に削除しますか？'
    deleteConfirmSubMessage.value = `商品コード：${row.productCode}`
    pendingDeleteIndex.value = index
    showDeleteConfirm.value = true
  }

  const deleteRow = () => {
    const index = pendingDeleteIndex.value
    if (index !== null && productSession.value.productList.length > 1) {
      productSession.value.productList.splice(index, 1)
      saveSession()
    }
    pendingDeleteIndex.value = null
  }

  const openSerialInput = (index) => {
    const row = productSession.value.productList[index]
    if (row.productCode) {
      router.visit(`/shire/manual_s3/${row.productCode}`)
    }
  }

  const openNumericKeyboard = (index) => {
    selectedRowIndex.value = index
    showKeyboard.value = true
  }

  const canProceed = computed(() => {
    // Check if there's at least one product row with a product code
    const hasProducts = productSession.value.productList.some((row) => row.productCode)
    if (!hasProducts) return false

    // Check if all rows with product codes have matching quantity and input count
    return productSession.value.productList.every((row) => {
      // Skip empty rows (no product code)
      if (!row.productCode) return true

      // Get the input count for this row
      const inputCount = getInputCount(row)

      // Check if quantity matches input count
      return row.quantity === inputCount
    })
  })

  const formatPrice = (price) => {
    return price ? price.toLocaleString() : ''
  }

  const handleAlertClose = () => {
    showAlert.value = false
    alertMessage.value = ''
    alertSubMessage.value = ''
  }

  /**
   * Calculate the number of inputs completed for a product row
   * @param {Object} row - The product row data
   * @returns {number} - The number of completed inputs
   */
  const getInputCount = (row) => {
    console.log('TEST DEBUG 250211 (248 at ManualInputStep2.vue)[14:02]: ', {
      test: import.meta.env.DEVICE_CLASSIFICATION_OTHER
    })
    // For non-terminal/SIM products (tanmatsu_handan === 0), return quantity
    if (row.tanmatsu_handan === ManualInputConstants.DEVICE_CLASSIFICATION_OTHER) {
      return row.quantity
    }

    // For terminal/SIM products, return the length of serialNumbers array
    return row.serialNumbers?.length || 0
  }
</script>

<style scoped>
  .content-wrapper {
    padding: 20px 0;
  }

  .form-container {
    margin-left: 0;
    padding-left: 20px;
    padding-right: 20px;
  }

  .header-subtitle {
    color: #665665;
  }
  .header-subtitle-blue {
    color: #2a89e6;
  }

  .table {
    border-color: #d9d9d9;
  }

  .table th {
    color: #665665;
    font-weight: normal;
    border-bottom: 2px solid #d9d9d9;
  }

  .table td {
    vertical-align: middle;
    border-color: #d9d9d9;
  }

  .form-control {
    border-color: #d9d9d9;
    height: 40px;
    border-radius: 0;
  }

  .quantity-input {
    width: 80px;
  }

  .serial-btn {
    background-color: #289e58;
    color: white;
    width: 100px;
    height: 35px;
    border-radius: 0;
  }

  .serial-btn:disabled {
    background-color: #e7e6e6;
  }

  .delete-btn {
    color: #c02901;
    background: none;
    border: none;
    padding: 0;
  }

  .error-row td {
    background-color: #ffebee;
  }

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

  .error-message {
    color: #f84a6c;
    font-size: 0.875rem;
    margin-top: 0.25rem;
  }
</style>
