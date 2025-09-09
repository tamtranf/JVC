<template>
  <MainLayout redirectOnUnauthorized="/shire">
    <!-- Overlay when showing completion modal -->
    <div v-if="showCompletionModal" class="modal-overlay"></div>

    <div class="container-fluid">
      <!-- Close Button -->
      <div class="close-button">
        <button class="btn" @click="handleClose">
          <i class="fas fa-times" style="color: #999999; font-size: 24px"></i>
        </button>
      </div>

      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb" v-if="mode === 'detail'">
          <li class="breadcrumb-item">
            <Link :href="detailBreadcrumbs[0].to">{{ detailBreadcrumbs[0].text }}</Link>
          </li>
          <li class="breadcrumb-item">
            <Link :href="detailBreadcrumbs[1].to">{{ detailBreadcrumbs[1].text }}</Link>
          </li>
          <li class="breadcrumb-item">
            <Link :href="detailBreadcrumbs[2].to">{{ detailBreadcrumbs[2].text }}</Link>
          </li>
          <li class="breadcrumb-item active">{{ detailBreadcrumbs[3].text }}</li>
        </ol>
        <ol class="breadcrumb" v-else>
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[0].to">{{ breadcrumbs[0].text }}</Link>
          </li>
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[1].to">{{ breadcrumbs[1].text }}</Link>
          </li>
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[2].to">{{ breadcrumbs[2].text }}</Link>
          </li>
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[3].to">{{ breadcrumbs[3].text }}</Link>
          </li>
          <li class="breadcrumb-item active">確認</li>
        </ol>
      </nav>

      <!-- Main Content -->
      <div class="content-wrapper">
        <div class="form-container">
          <!-- Add overlay when editing -->
          <div v-if="isEditing" class="overlay"></div>

          <!-- Header Info -->
          <div class="header-info" :class="{ editing: isEditing }">
            <!-- Edit Button (show only when not editing and not in detail mode) -->
            <div v-if="!isEditing && mode !== 'detail'" class="edit-button">
              <button class="btn" @click="handleEdit">
                <i class="fas fa-edit" style="color: #999999; font-size: 18px"></i>
              </button>
            </div>

            <!-- Form Fields -->
            <div class="info-grid">
              <div class="row mb-3">
                <div class="col-2">
                  <label>仕入先</label>
                </div>
                <div class="col-4">
                  <select
                    v-if="isEditing"
                    class="form-control"
                    :data-cy="`step4-supplier-select`"
                    v-model="editData.supplierName"
                  >
                    <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.name">
                      {{ supplier.name }}
                    </option>
                  </select>
                  <input
                    v-else
                    type="text"
                    :data-cy="`step4-supplier-input`"
                    class="form-control"
                    :value="orderDetail.supplierName"
                    disabled
                    :class="{ 'modified-text': isModified.supplier }"
                  />
                </div>
                <div class="col-2">
                  <label>納品書番号</label>
                </div>
                <div class="col-4">
                  <template v-if="isEditing">
                    <input
                      type="text"
                      :data-cy="`step4-delivery-number-input`"
                      class="form-control"
                      v-model="editData.deliveryNumber"
                      :class="{ 'modified-text': isModified.deliveryNumber }"
                    />
                  </template>
                  <template v-else>
                    <input
                      type="text"
                      :data-cy="`step4-delivery-number-input`"
                      class="form-control"
                      :value="orderDetail.deliveryNumber"
                      disabled
                      :class="{ 'modified-text': isModified.deliveryNumber }"
                    />
                  </template>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-2">
                  <label>仕入日</label>
                </div>
                <div class="col-4">
                  <template v-if="isEditing">
                    <input
                      type="date"
                      :data-cy="`step4-purchase-date-input`"
                      class="form-control"
                      v-model="editData.purchaseDate"
                      :class="{ 'modified-text': isModified.purchaseDate }"
                    />
                  </template>
                  <template v-else>
                    <input
                      type="text"
                      :data-cy="`step4-purchase-date-input`"
                      class="form-control"
                      :value="formatDate(orderDetail.purchaseDate)"
                      disabled
                      :class="{ 'modified-text': isModified.purchaseDate }"
                    />
                  </template>
                </div>
                <div class="col-2">
                  <label>店舗名</label>
                </div>
                <div class="col-4">
                  <input
                    type="text"
                    class="form-control"
                    :data-cy="`step4-store-name-input`"
                    :value="orderDetail.storeName"
                    disabled
                  />
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-2">
                  <label>相手先処理日</label>
                </div>
                <div class="col-4">
                  <template v-if="isEditing">
                    <input
                      type="date"
                      :data-cy="`step4-processing-date-input`"
                      class="form-control"
                      v-model="editData.processingDate"
                      :class="{ 'modified-text': isModified.processingDate }"
                    />
                  </template>
                  <template v-else>
                    <input
                      type="text"
                      :data-cy="`step4-processing-date-input`"
                      class="form-control"
                      :value="formatDate(orderDetail.processingDate)"
                      disabled
                      :class="{ 'modified-text': isModified.processingDate }"
                    />
                  </template>
                </div>
                <div class="col-2">
                  <label>登録担当者</label>
                </div>
                <div class="col-4">
                  <input
                    type="text"
                    :data-cy="`step4-tantosha-name-input`"
                    class="form-control"
                    :value="mode === 'detail' ? orderDetail.tantoshaMei : userName"
                    disabled
                  />
                </div>
              </div>

              <!-- Add Edit Buttons when editing -->
              <div v-if="isEditing" class="edit-actions">
                <button class="btn cancel-edit-btn" @click="cancelEdit">キャンセル</button>
                <button class="btn save-edit-btn" @click="saveEdit">保存</button>
              </div>
            </div>
          </div>

          <!-- Products Table -->
          <div class="table-responsive mt-4 table-container">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>物品コード</th>
                  <th>商品名</th>
                  <th>個数</th>
                  <th>仕入金額</th>
                  <th>製造番号</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(product, index) in productList" :key="index" style="height: 53px">
                  <td style="width: 50px" :data-cy="`step4-product-no-${index}`" class="text-end">
                    {{ index + 1 }}
                  </td>
                  <td :data-cy="`step4-product-code-${index}`">{{ product.productCode }}</td>
                  <td :data-cy="`step4-product-name-${index}`">{{ product.productName }}</td>
                  <td :data-cy="`step4-product-quantity-${index}`" class="text-end">
                    {{ product.quantity }}
                  </td>
                  <td :data-cy="`step4-product-unit-price-${index}`" class="text-end">
                    {{ formatPrice(product.unitPrice * product.quantity) }}
                  </td>
                  <td
                    :data-cy="`step4-product-serial-numbers-${index}`"
                    style="padding: 7px 10px; width: 105px"
                  >
                    <button
                      :data-cy="`step4-product-serial-numbers-btn-${index}`"
                      v-if="product.serialNumbers?.length"
                      class="btn view-btn"
                      @click="viewSerialNumbers(product)"
                    >
                      参照
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Action Buttons -->
          <div v-if="mode !== 'detail'" class="action-buttons d-flex justify-content-between mt-4">
            <button class="btn cancel-btn" :data-cy="`step4-cancel-btn`" @click="handleCancel">
              保存をやめる
            </button>
            <div class="d-flex gap-3">
              <button class="btn back-btn" :data-cy="`step4-back-btn`" @click="handleBack">
                修正（ひとつ戻る）
              </button>
              <button
                class="btn save-btn"
                :data-cy="`step4-save-btn`"
                :disabled="isSaving"
                @click="handleSave"
              >
                保存
              </button>
            </div>
          </div>

          <!-- Back Button for Detail Mode -->
          <div v-if="mode === 'detail'" class="action-buttons d-flex justify-content-end mt-4">
            <button
              class="btn back-btn"
              :data-cy="`step4-back-to-list-btn`"
              @click="handleBackToList"
            >
              戻る
            </button>
          </div>
        </div>
      </div>

      <!-- Confirmation Modal -->
      <AlertModal
        v-model:show="showConfirmModal"
        :message="confirmTitle"
        :sub-message="confirmMessage"
        :show-cancel="true"
        @confirm="handleConfirm"
      />

      <!-- Completion Modal -->
      <AlertModal
        v-model:show="showCompletionModal"
        message=""
        sub-message="登録が完了しました。"
        :show-cancel="false"
        :show-close="true"
        @confirm="handleCompletionClose"
        @close="handleCompletionClose"
      ></AlertModal>
    </div>
  </MainLayout>
</template>

<script setup>
  import { ref, onMounted } from 'vue'
  import { Link, router } from '@inertiajs/vue3'
  import moment from 'moment'
  import MainLayout from '@/Layouts/MainLayout.vue'
  import AlertModal from '@/Components/Shire/AlertModal.vue'

  import { ManualInputConstants, resetSession } from '@/Mixins/shireManualInputMixin'
  import axios from 'axios'

  // Get the mode from props
  const props = defineProps({
    mode: {
      type: String,
      default: 'edit'
    }
  })

  // Session data
  const productSession = ref(
    JSON.parse(sessionStorage.getItem(ManualInputConstants.SESSION_STORAGE_KEY))
  )

  // Breadcrumbs
  const breadcrumbs = ref([
    { text: 'ホーム', to: '/' },
    { text: '仕入処理', to: '/shire' },
    { text: '手入力', to: '/shire/manual' },
    { text: '商品コード入力', to: '/shire/manual_s2' },
    { text: '確認', active: true }
  ])

  // Detail mode breadcrumbs
  const detailBreadcrumbs = ref([
    { text: 'ホーム', to: '/' },
    { text: '仕入処理', to: '/shire' },
    { text: '仕入処理一覧', to: '/shire/list' },
    { text: '明細', active: true }
  ])

  // Order details
  const orderDetail = ref(productSession.value?.orderDetail || {})
  const productList = ref(productSession.value?.productList || [])

  // UI state
  const showConfirmModal = ref(false)
  const showCompletionModal = ref(false)
  const isSaving = ref(false)
  const selectedProduct = ref({})
  const confirmTitle = ref('')
  const confirmMessage = ref('')
  const confirmAction = ref(null)
  const completionTimer = ref(null)

  // Track modified fields
  const isModified = ref({
    supplier: false,
    deliveryNumber: false,
    purchaseDate: false,
    processingDate: false
  })

  // Get user name from localStorage
  const userName = ref('')

  const isEditing = ref(false)
  const editData = ref({})
  const suppliers = ref([])

  onMounted(() => {
    const user = JSON.parse(localStorage.getItem('user'))
    userName.value = user?.tantosha_mei || ''

    // Initialize orderDetail from session storage
    const sessionData = JSON.parse(sessionStorage.getItem(ManualInputConstants.SESSION_STORAGE_KEY))
    if (sessionData) {
      orderDetail.value = sessionData.orderDetail || {}
      productList.value = sessionData.productList || []
    }
    // Remove empty product rows
    productList.value = productList.value.filter((product) => product.productCode?.length > 0)
  })

  // Methods
  const formatDate = (date) => {
    if (!date) return ''
    return new Date(date).toLocaleDateString('ja-JP')
  }

  const formatPrice = (price) => {
    return price ? price.toLocaleString() : ''
  }

  const handleEdit = () => {
    confirmTitle.value = ''
    confirmMessage.value = '本当に編集しますか？'
    confirmAction.value = 'edit'
    showConfirmModal.value = true
  }

  const startEdit = () => {
    // Initialize edit data with current values
    editData.value = {
      supplierName: orderDetail.value.supplierName || '',
      deliveryNumber: orderDetail.value.deliveryNumber || '',
      purchaseDate: orderDetail.value.purchaseDate || '',
      processingDate: orderDetail.value.processingDate || ''
    }

    // Format dates for date inputs
    if (editData.value.purchaseDate) {
      editData.value.purchaseDate = new Date(editData.value.purchaseDate)
        .toISOString()
        .split('T')[0]
    }
    if (editData.value.processingDate) {
      editData.value.processingDate = new Date(editData.value.processingDate)
        .toISOString()
        .split('T')[0]
    }

    isEditing.value = true

    // Load suppliers if not loaded
    if (suppliers.value.length === 0) {
      loadSuppliers()
    }
  }

  const loadSuppliers = async () => {
    try {
      const response = await axios.get('/api/shire/suppliers-list')
      console.log('Suppliers loaded:', response.data)
      suppliers.value = response.data.data //.filter((supplier) => supplier.name !== 'デフォルト')
      console.log('Filtered suppliers:', suppliers.value)
    } catch (error) {
      console.error('Failed to load suppliers:', error.response?.data || error.message)
      confirmTitle.value = 'エラー'
      confirmMessage.value = '仕入先の読み込みに失敗しました。'
      showConfirmModal.value = true
    }
  }

  const cancelEdit = () => {
    isEditing.value = false
    // Reset edit data
    editData.value = {}
  }

  const saveEdit = () => {
    // Validate
    if (!editData.value.deliveryNumber?.trim()) {
      confirmTitle.value = 'エラー'
      confirmMessage.value = '納品書番号を入力してください。'
      showConfirmModal.value = true
      return
    }

    // Update session storage
    const sessionData = JSON.parse(sessionStorage.getItem(ManualInputConstants.SESSION_STORAGE_KEY))
    sessionData.orderDetail = {
      ...sessionData.orderDetail,
      ...editData.value
    }
    sessionStorage.setItem(ManualInputConstants.SESSION_STORAGE_KEY, JSON.stringify(sessionData))

    // Update local data
    Object.keys(editData.value).forEach((key) => {
      if (editData.value[key] !== orderDetail.value[key]) {
        isModified.value[key] = true
      }
    })
    orderDetail.value = { ...orderDetail.value, ...editData.value }

    isEditing.value = false
  }

  const viewSerialNumbers = (product) => {
    selectedProduct.value = product
    router.visit(`/shire/manual_s3/review/${product.productCode}?backto=${props.mode}`)
  }

  const handleClose = () => {
    if (props.mode === 'detail') {
      router.visit('/shire/list')
    } else {
      confirmTitle.value = '確認'
      confirmMessage.value = '入力された内容が保存されません。本当に閉じますか？'
      confirmAction.value = 'close'
      showConfirmModal.value = true
    }
  }

  const handleCancel = () => {
    confirmTitle.value = '確認'
    confirmMessage.value = '入力された内容が保存されません。本当にキャンセルしますか？'
    confirmAction.value = 'cancel'
    showConfirmModal.value = true
  }

  const handleBack = () => {
    router.visit('/shire/manual_s2')
  }

  const handleBackToList = () => {
    router.visit('/shire/list')
  }

  const handleSave = async () => {
    try {
      isSaving.value = true
      const user = JSON.parse(localStorage.getItem('user'))
      const selected_company = JSON.parse(localStorage.getItem('selected_company'))

      const shohin = productList.value.map((product) => ({
        shohin_code: product.productCode,
        suryo: product.quantity,
        shiire_tanka: product.unitPrice,
        kotai_shikibetsu: product.serialNumbers
      }))

      const response = await axios.post('/api/shire/save-shire', {
        page_id: '1',
        process_code: 'MANUAL_INPUT', // FIXME: Need to change
        operation_code: 'SAVE_SHIRE',
        send_ymd: moment().format('YYYYMMDD'),
        keiyaku_id: user.keiyaku_id,
        unei_hojin_code: selected_company.company['unei_hojin_code'],
        tenpo_code: selected_company.store['tenpo_code'],
        user_id: user.user_id,
        nohinsho_bango: orderDetail.value.deliveryNumber,
        nyuka_ymd: moment(orderDetail.value.purchaseDate).format('YYYYMMDD'),
        shukka_ymd: moment(orderDetail.value.processingDate).format('YYYYMMDD'),
        shiiresaki_code: '1', // FIXME: 仕入先コードの取得
        shohin: shohin
      })

      if (response.data.status === 'success') {
        showCompletionModal.value = true
        // Auto redirect after 5 seconds
        setTimeout(() => {
          handleCompletionClose()
        }, 5000)
      }
    } catch (error) {
      console.error('Save failed:', error)
      confirmTitle.value = 'エラー'
      confirmMessage.value = '保存に失敗しました。もう一度お試しください。'
      showConfirmModal.value = true
    } finally {
      isSaving.value = false
    }
  }

  const handleConfirm = () => {
    showConfirmModal.value = false

    switch (confirmAction.value) {
      case 'edit':
        startEdit()
        break
      case 'close':
      case 'cancel':
        resetSession()
        router.visit('/shire')
        break
    }
  }

  const handleCompletionClose = () => {
    if (completionTimer.value) {
      clearTimeout(completionTimer.value)
      completionTimer.value = null
    }
    showCompletionModal.value = false
    resetSession()
    router.visit('/shire')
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

  .close-button {
    position: absolute;
    top: 20px;
    right: 20px;
    z-index: 100;
  }

  .header-info {
    position: relative;
    border: 1px solid #d9d9d9;
    padding: 30px 80px 20px;
    margin-bottom: 30px;
    background-color: #fff;
  }

  .edit-button {
    position: absolute;
    top: 10px;
    right: 10px;
  }

  .edit-button .btn {
    padding: 0;
    background: none;
    border: none;
  }

  .form-control:disabled {
    background-color: #f0f2f4;
    color: #665665;
    border-color: #d9d9d9;
  }

  .modified-text:disabled {
    color: #2a89e6;
  }

  .header-info label {
    color: #665665;
    font-weight: normal;
  }

  .modified-text {
    color: #2a89e6;
  }

  .table-container {
    border: 1px solid #d9d9d9;
  }

  .table {
    border-color: #d9d9d9;
    margin-bottom: 0;
  }

  .table th {
    color: #665665;
    font-weight: normal;
    border-bottom: 2px solid #d9d9d9;
    border-right: none;
    background-color: #fff;
    padding: 12px 8px;
  }

  .table td {
    vertical-align: middle;
    border-color: #d9d9d9;
    color: #665665;
    border-right: 1px solid #d9d9d9;
    padding: 12px 8px;
  }

  .table tbody tr:nth-child(odd) {
    background-color: #fff;
  }

  .table tbody tr:nth-child(even) {
    background-color: #f8f9fa;
  }

  .table tbody tr:last-child td {
    border-bottom: none;
  }

  .table td:last-child {
    border-right: none;
  }

  .edit-btn {
    background-color: #289e58;
    color: white;
    padding: 8px 16px;
  }

  .view-btn {
    background-color: #289e58;
    color: white;
    min-width: 80px;
  }

  .cancel-btn {
    background-color: #f84a6c;
    color: white;
    min-width: 120px;
  }

  .back-btn {
    background-color: #999999;
    color: white;
    min-width: 120px;
  }

  .save-btn {
    background-color: #2a89e6;
    color: white;
    min-width: 120px;
  }

  .save-btn:disabled {
    background-color: #e7e6e6;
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

  .overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
  }

  .header-info.editing {
    z-index: 1001;
    position: relative;
  }

  .edit-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
  }

  .cancel-edit-btn {
    background-color: #999999;
    color: white;
    min-width: 100px;
  }

  .save-edit-btn {
    background-color: #2a89e6;
    color: white;
    min-width: 100px;
  }

  .form-control:not(:disabled) {
    background-color: white;
  }

  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1050;
  }
</style>
