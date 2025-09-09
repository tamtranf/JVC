<template>
  <MainLayout redirectOnUnauthorized="/shire">
    <div class="container-fluid">
      <!-- Close Button -->
      <div class="close-button">
        <button class="btn" @click="handleClose">
          <i class="fas fa-times" style="color: #999999; font-size: 24px"></i>
        </button>
      </div>

      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mt-3" v-if="props.mode === 'edit'">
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
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[3].to">{{ breadcrumbs[3].text }}</Link>
          </li>
          <li class="breadcrumb-item active">
            {{ breadcrumbs[4].text }}
          </li>
        </ol>
      </nav>
      <nav aria-label="breadcrumb" class="mt-3" v-if="props.mode === 'review'">
        <h3 style="color: #1c55cc">参照画面</h3>
      </nav>

      <h5 class="product-info mb-4" v-if="props.mode === 'review'" style="color: #f73802">
        ※修正はこの画面を閉じて、｢修正(ひとつ戻る)｣ボタンから行って下さい。
      </h5>
      <!-- Main Content -->
      <div class="content-wrapper">
        <div class="form-container">
          <!-- Product Info -->
          <div class="product-info mb-4">
            <div class="d-flex align-items-center">
              <i
                class="fas fa-camera me-3"
                style="
                  font-size: 30px;
                  color: #fff;
                  background-color: #39c6da;
                  padding: 8px;
                  border-radius: 10%;
                "
                v-if="props.mode === 'edit'"
              ></i>

              <br />
              <h5 class="mb-0">商品名：{{ productName }}</h5>
            </div>
          </div>

          <!-- Serial Numbers Input -->
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>No</th>
                  <th>製造番号・ICCID</th>
                  <th>入力桁数/マスタ</th>
                  <th></th>
                  <th>No</th>
                  <th>製造番号・ICCID</th>
                  <th>入力桁数/マスタ</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(_, rowIndex) in Math.ceil(serialNumbers.length / 2)" :key="rowIndex">
                  <td>
                    <span>
                      {{ rowIndex * 2 + 1 }}
                    </span>
                  </td>
                  <td>
                    <input
                      :data-cy="`step3-product-serial-input-${rowIndex * 2}`"
                      type="text"
                      class="form-control"
                      :class="{
                        'duplicate-value': serialNumbers[rowIndex * 2].isDuplicate,
                        'invalid-field': serialNumbers[rowIndex * 2].isInvalidField
                      }"
                      :readonly="props.mode === 'review'"
                      v-model="serialNumbers[rowIndex * 2].number"
                      @input="handleSerialInput(rowIndex * 2)"
                      @keydown.enter.prevent="focusNextInput(rowIndex * 2)"
                      :ref="
                        (el) => {
                          if (el) inputRefs[rowIndex * 2] = el
                        }
                      "
                    />
                    <div v-if="serialNumbers[rowIndex * 2].errorMessage" class="error-message">
                      {{ serialNumbers[rowIndex * 2].errorMessage }}
                    </div>
                  </td>
                  <td>
                    <input
                      type="text"
                      class="form-control text-center form-control-digits"
                      :value="`${serialNumbers[rowIndex * 2].currentLength}/${expectedLength}`"
                      readonly
                      :class="{
                        'invalid-length': serialNumbers[rowIndex * 2].isInvalidLength
                      }"
                    />
                  </td>
                  <td>
                    <button
                      class="btn delete-btn"
                      v-if="props.mode === 'edit'"
                      @click="clearSerialNumber(rowIndex * 2)"
                    >
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </td>
                  <td>
                    <span v-if="serialNumbers[rowIndex * 2 + 1]">{{ rowIndex * 2 + 2 }}</span>
                  </td>
                  <td>
                    <input
                      v-if="serialNumbers[rowIndex * 2 + 1]"
                      type="text"
                      :class="{
                        'duplicate-value': serialNumbers[rowIndex * 2 + 1]?.isDuplicate,
                        'invalid-field': serialNumbers[rowIndex * 2 + 1].isInvalidField
                      }"
                      :readonly="props.mode === 'review'"
                      :data-cy="`step3-product-serial-input-${rowIndex * 2 + 1}`"
                      class="form-control"
                      v-model="serialNumbers[rowIndex * 2 + 1].number"
                      @input="handleSerialInput(rowIndex * 2 + 1)"
                      @keydown.enter.prevent="focusNextInput(rowIndex * 2 + 1)"
                      :ref="
                        (el) => {
                          if (el) inputRefs[rowIndex * 2 + 1] = el
                        }
                      "
                    />
                    <div v-if="serialNumbers[rowIndex * 2 + 1]?.errorMessage" class="error-message">
                      {{ serialNumbers[rowIndex * 2 + 1].errorMessage }}
                    </div>
                  </td>
                  <td>
                    <input
                      v-if="serialNumbers[rowIndex * 2 + 1]"
                      type="text"
                      class="form-control text-center form-control-digits"
                      :value="`${serialNumbers[rowIndex * 2 + 1]?.currentLength || 0}/${expectedLength}`"
                      readonly
                      :class="{
                        'invalid-length': serialNumbers[rowIndex * 2 + 1]?.isInvalidLength
                      }"
                    />
                  </td>
                  <td>
                    <button
                      v-if="serialNumbers[rowIndex * 2 + 1] && props.mode === 'edit'"
                      class="btn delete-btn"
                      @click="clearSerialNumber(rowIndex * 2 + 1)"
                    >
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Action Buttons -->
          <div class="action-buttons d-flex justify-content-between">
            <div>
              <button
                v-if="isSIMProduct && props.mode === 'edit'"
                class="btn"
                style="
                  background-color: #289e58;
                  color: white;
                  padding-left: 30px;
                  padding-right: 30px;
                "
                @click="openSerialRangeModal"
              >
                連続製番作成(SIM)
              </button>
              <button
                v-if="props.mode === 'edit'"
                class="btn ms-3"
                style="
                  background-color: #289e58;
                  color: white;
                  padding-left: 30px;
                  padding-right: 30px;
                "
                @click="navigateToCamera"
              >
                端末製造番号入力-写真読込
              </button>
            </div>
            <div class="d-flex gap-3">
              <button
                v-if="props.mode === 'edit'"
                class="btn"
                style="background-color: #999999; color: white; width: 120px"
                @click="confirmClearAll"
              >
                クリア
              </button>
              <button
                v-if="props.mode === 'edit'"
                class="btn"
                :style="{
                  backgroundColor: canSave ? '#2a89e6' : '#e7e6e6',
                  color: 'white',
                  width: '120px'
                }"
                :disabled="!canSave"
                @click="checkSerialNumbers"
                :data-cy="`step3-save-btn`"
              >
                保存
              </button>
              <button
                :data-cy="`step3-close-btn`"
                v-if="props.mode === 'review'"
                class="btn btn-lg"
                :style="{
                  backgroundColor: '#2a89e6',
                  color: 'white',
                  width: '180px'
                }"
                @click="handleBackNavigation"
              >
                閉じる
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Serial Range Modal -->
      <SerialRangeModal
        v-model:show="showSerialRangeModal"
        :quantity="productQuantity"
        :expected-length="expectedLength"
        @create="generateSerialRange"
      />

      <!-- Alert Modal -->
      <AlertModal
        v-model:show="showAlert"
        :title="alertTitle"
        :message="alertMessage"
        :subMessage="alertSubMessage"
        :isError="alertIsError"
        @close="handleAlertClose"
      />

      <!-- Close Confirmation Modal -->
      <AlertModal
        v-model:show="showCloseConfirm"
        title="確認"
        message="入力された製造番号が保存されません。本当に閉じますか？"
        :isError="false"
        @close="handleCloseConfirm"
      />
    </div>
  </MainLayout>
</template>

<script setup>
  import { ref, computed, nextTick, watch } from 'vue'
  import moment from 'moment'
  import { Link, router, usePage } from '@inertiajs/vue3'
  import MainLayout from '@/Layouts/MainLayout.vue'
  import AlertModal from '@/Components/Shire/AlertModal.vue'
  import { ManualInputConstants } from '@/Mixins/shireManualInputMixin'
  import axios from 'axios'
  import SerialRangeModal from '@/Components/Shire/SerialRangeModal.vue'

  const productSession = ref(
    JSON.parse(sessionStorage.getItem(ManualInputConstants.SESSION_STORAGE_KEY))
  )

  const saveSession = () => {
    sessionStorage.setItem(
      ManualInputConstants.SESSION_STORAGE_KEY,
      JSON.stringify(productSession.value)
    )
  }

  const props = defineProps({
    shohinCd: {
      type: String,
      required: true
    },
    mode: {
      type: String,
      required: true
    }
  })

  let breadcrumbs = ref([
    { text: 'ホーム', to: '/' },
    { text: '仕入処理', to: '/shire' },
    { text: '手入力', to: '/shire/manual' },
    { text: '商品コード入力', to: '/shire/manual_s2' },
    { text: '製造番号入力', active: true }
  ])

  const productName = ref('---')
  const productQuantity = ref(0)
  const productCode = ref('---')
  const productTanmatsuHandan = ref('---')
  const expectedLength = ref(10)
  const serialNumbers = ref([
    {
      number: '',
      currentLength: 0,
      isInvalidLength: false
    }
  ])
  const isSIMProduct = ref(true)

  const showSerialRangeModal = ref(false)

  const showAlert = ref(false)
  const alertTitle = ref('')
  const alertMessage = ref('')
  const alertSubMessage = ref('')
  const alertIsError = ref(false)

  const showCloseConfirm = ref(false)

  const inputRefs = ref({})

  const focusNextInput = (currentIndex) => {
    const nextIndex = currentIndex + 1

    // Use nextTick to ensure the DOM is updated
    nextTick(() => {
      if (inputRefs.value[nextIndex]) {
        inputRefs.value[nextIndex].focus()
      }
    })
  }

  const loadSerialNumbersFromSession = () => {
    // Get product details from session storage
    const sessionData = JSON.parse(sessionStorage.getItem(ManualInputConstants.SESSION_STORAGE_KEY))

    if (sessionData?.productList) {
      const product = sessionData.productList.find((item) => item.productCode === props.shohinCd)

      if (product) {
        productName.value = product.productName
        productTanmatsuHandan.value = product.tanmatsu_handan
        productCode.value = product.productCode
        productQuantity.value = product.quantity

        const SIM = ManualInputConstants.DEVICE_CLASSIFICATION_SIM
        isSIMProduct.value = product.tanmatsu_handan === SIM

        if (isSIMProduct.value) {
          expectedLength.value = 30
        } else {
          expectedLength.value = 20
        }

        // Initialize serialNumbers with productQuantity empty entries
        if (product.serialNumbers && product.serialNumbers.length > 0) {
          // If there are saved serial numbers, load them
          serialNumbers.value = product.serialNumbers.map((number) => ({
            number,
            currentLength: number.length,
            isInvalidLength: number.length !== expectedLength.value
          }))

          // If saved numbers are less than quantity, add empty entries
          while (serialNumbers.value.length < productQuantity.value) {
            serialNumbers.value.push({
              number: '',
              currentLength: 0,
              isInvalidLength: false
            })
          }
        } else {
          // Initialize with empty entries based on quantity
          serialNumbers.value = Array(productQuantity.value)
            .fill()
            .map(() => ({
              number: '',
              currentLength: 0,
              isInvalidLength: false
            }))
        }
      } else {
        console.error('Product not found in session storage')
        showErrorAlert('商品が見つかりませんでした')
      }
    } else {
      console.error('No product list found in session storage')
      showErrorAlert('セッションデータが見つかりませんでした')
    }
  }

  // Watch for route changes and props
  const page = usePage()
  watch(
    [() => page.url, () => props.shohinCd],
    () => {
      nextTick(() => {
        // Log URL parameters for debugging
        const urlParams = new URLSearchParams(window.location.search)
        console.log('URL parameters:', {
          backto: urlParams.get('backto'),
          mode: props.mode,
          shohinCd: props.shohinCd,
          url: page.url
        })

        loadSerialNumbersFromSession()
      })
    },
    { immediate: true }
  )

  const handleSerialInput = (index) => {
    const serial = serialNumbers.value[index]
    serial.currentLength = serial.number.length
    serial.isInvalidLength = serial.number && serial.currentLength !== expectedLength.value

    // Check for duplicates
    if (serial.number) {
      const duplicateIndexes = serialNumbers.value
        .map((s, i) => (s.number === serial.number && i !== index ? i : -1))
        .filter((i) => i !== -1)

      // Reset duplicate status for all fields
      serialNumbers.value.forEach((s) => (s.isDuplicate = false))

      // Mark duplicates if found
      if (duplicateIndexes.length > 0) {
        serial.isDuplicate = true
        duplicateIndexes.forEach((i) => {
          serialNumbers.value[i].isDuplicate = true
        })
      }
    }
  }

  const clearSerialNumber = (index) => {
    serialNumbers.value[index].number = ''
    serialNumbers.value[index].currentLength = 0
    serialNumbers.value[index].isInvalidLength = false
    serialNumbers.value[index].isDuplicate = false

    // Recheck remaining values for duplicates
    const remainingNumbers = serialNumbers.value.filter(
      (_, i) => i !== index && serialNumbers.value[i].number
    )
    remainingNumbers.forEach((_, i) => handleSerialInput(i))
  }

  const confirmClearAll = () => {
    showAlert.value = true
    alertTitle.value = '確認'
    alertMessage.value = '製造番号の入力をクリアしますか？'
    alertIsError.value = false
  }

  const clearAll = () => {
    serialNumbers.value = Array(productQuantity.value)
      .fill()
      .map(() => ({
        number: '',
        currentLength: 0,
        isInvalidLength: false,
        isDuplicate: false
      }))
  }

  const openSerialRangeModal = () => {
    showSerialRangeModal.value = true
  }

  const generateSerialRange = ({ start, end }) => {
    // 123123123123123123123123123120
    try {
      // Extract the last 10 digits and everything before as prefix
      const startMatch = start.match(/^(.*)(\d{1,10})$/)
      const endMatch = end.match(/^(.*)(\d{1,10})$/)

      if (!startMatch || !endMatch) {
        console.error('Invalid serial number format')
        return
      }

      const [, startPrefix, startLastDigits] = startMatch
      const [, , endLastDigits] = endMatch

      // Convert last digits to BigInt for safe arithmetic
      const startNum = BigInt(startLastDigits)
      const endNum = BigInt(endLastDigits)

      // Get the length of the number part for padding
      const numLength = startLastDigits.length

      // Generate the sequence
      const sequence = []
      let currentNum = startNum
      while (currentNum <= endNum) {
        const paddedNum = currentNum.toString().padStart(numLength, '0')
        sequence.push(startPrefix + paddedNum)
        currentNum = currentNum + BigInt(1)
      }

      // Initialize serialNumbers with the generated sequence
      serialNumbers.value = sequence.map((number) => ({
        number,
        currentLength: number.length,
        isInvalidLength: number.length !== expectedLength.value,
        isDuplicate: false
      }))

      // Add empty entries if needed to match productQuantity
      while (serialNumbers.value.length < productQuantity.value) {
        serialNumbers.value.push({
          number: '',
          currentLength: 0,
          isInvalidLength: false,
          isDuplicate: false
        })
      }
    } catch (error) {
      console.error('Error generating serial range:', error)
    }
  }

  const canSave = computed(() => {
    // Check if we have at least one serial number
    const hasSerialNumber = serialNumbers.value.some((serial) => serial.number !== '')

    // Check if all filled serial numbers have valid length
    const allValidLengths = serialNumbers.value.every((serial) => {
      // Skip empty serial numbers
      if (!serial.number) return true

      // Check if length matches expected length
      return serial.currentLength === expectedLength.value
    })

    return hasSerialNumber && allValidLengths
  })

  const checkSerialNumbers = async () => {
    try {
      // if (productQuantity.value !== serialNumbers.value.length) {
      //   showErrorAlert('入力済の製造番号の数が、商品の数量と一致していません。')
      //   return
      // }

      // Clear any existing errors from serial numbers
      serialNumbers.value.forEach((serial) => {
        serial.isInvalidField = false
        serial.errorMessage = ''
      })

      const user = JSON.parse(localStorage.getItem('user'))
      const selected_company = JSON.parse(localStorage.getItem('selected_company'))

      const response = await axios.post(`/api/shire/check-serial-numbers/`, {
        page_id: 'SHIIRE_TENYURYOKU_SHOHIN',
        process_code: 'SHIIRE',
        operation_code: 'REQUEST_KOTAI_SHIKIBETSU_ID',
        send_ymd: moment().format('YYYYMMDD'),
        keiyaku_id: user.keiyaku_id,
        unei_hojin_code: selected_company.company['unei_hojin_code'],
        tenpo_code: selected_company.store['tenpo_code'],
        user_id: user.user_id,
        shohin_cd: productCode.value,
        kotai_shikibetsu_id: serialNumbers.value.map((s) => s.number).filter((n) => n),
        tanmatsu_handan: productTanmatsuHandan.value
      })

      if (response?.data?.data?.error_kotai_shikibetsu_id?.length === 0) {
        // Get the product list from session storage

        // Find the matching product and update its serial numbers
        const productIndex = productSession.value.productList.findIndex(
          (p) => p.productCode === productCode.value
        )
        console.log('TEST DEBUG 250209 (445 at ManualInputStep3.vue)[18:26]: ', {
          productIndex,
          productList: productSession.value.productList,
          productCode: productCode.value
        })
        if (productIndex !== -1) {
          productSession.value.productList[productIndex].serialNumbers = serialNumbers.value
            .map((s) => s.number)
            .filter((n) => n)
          saveSession()
        }

        router.visit('/shire/manual_s2')
      } else {
        showErrorAlert('登録不可能')
        // Mark invalid serial numbers in red and show error
        response.data.data.error_kotai_shikibetsu_id.forEach((errorSerial) => {
          const index = serialNumbers.value.findIndex((s) => s.number === errorSerial)
          if (index !== -1) {
            serialNumbers.value[index].isInvalidField = true
            serialNumbers.value[index].errorMessage = '登録不可能な製造番号です'
          }
        })
      }
    } catch (error) {
      console.error('Error saving serial numbers:', error)
      showErrorAlert('保存に失敗しました')
    }
  }

  const showErrorAlert = (message, subMessage = '') => {
    alertTitle.value = 'エラー'
    alertMessage.value = message
    alertSubMessage.value = subMessage
    alertIsError.value = true
    showAlert.value = true
  }

  const handleAlertClose = () => {
    if (alertTitle.value === '確認') {
      clearAll()
    }
    showAlert.value = false
  }

  const handleClose = () => {
    if (serialNumbers.value.some((serial) => serial.number)) {
      showCloseConfirm.value = true
    } else {
      router.visit('/shire/manual_s2')
    }
  }

  const handleCloseConfirm = (confirmed) => {
    showCloseConfirm.value = false
    if (confirmed) {
      router.visit('/shire/manual_s2')
    }
  }

  const navigateToCamera = () => {
    const queryParams = new URLSearchParams({
      expectedLength: expectedLength.value,
      productQuantity: productQuantity.value
    }).toString()

    router.visit(`/shire/manual_s3b/${props.shohinCd}?${queryParams}`)
  }

  // Add this method to handle back navigation based on the query parameter
  const handleBackNavigation = () => {
    // Get the backto parameter from the URL
    const urlParams = new URLSearchParams(window.location.search)
    const backto = urlParams.get('backto')

    console.log('Back navigation - backto parameter:', backto)

    if (backto === 'detail') {
      // Navigate back to the detail page
      console.log('Navigating to detail page: /shire/list/detail')
      router.visit('/shire/list/detail')
    } else {
      // Default to the edit page
      console.log('Navigating to edit page: /shire/manual_s4')
      router.visit('/shire/manual_s4')
    }
  }
</script>

<style scoped>
  .content-wrapper {
    padding: 20px 0;
    margin-bottom: 10px; /* Increased space for fixed buttons */
    margin-left: 0;
    margin-right: 0;
  }

  .form-container {
    margin-left: 0;
    padding-left: 40px;
    padding-right: 40px;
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
    vertical-align: top;
    border-color: #d9d9d9;
    padding: 0.5rem;
  }

  .form-control {
    border-color: #d9d9d9;
    height: 40px;
    border-radius: 0;
  }

  .table td input.form-control {
    width: 100%;
    min-width: 300px;
  }

  .table td input.form-control[readonly] {
    background-color: #f0f2f4;
  }
  .table td input.form-control-digits[readonly] {
    background-color: #f0f2f4;
    width: 80px;
    min-width: 80px;
  }

  .delete-btn {
    color: #c02901;
    background: none;
    border: none;
    padding: 0;
  }

  .modal {
    background-color: rgba(0, 0, 0, 0.5);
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

  .product-info {
    color: #665665;
  }

  .close-button {
    position: absolute;
    top: 20px;
    right: 20px;
    z-index: 100;
  }

  .close-button .btn {
    padding: 0;
    background: none;
    border: none;
  }

  .action-buttons {
    margin-top: 2rem;
    margin-bottom: 1rem;
    position: fixed;
    bottom: 0;
    left: 50px; /* Width of the blue sidebar */
    right: 0;
    _background-color: white;
    padding: 20px 40px 20px 80px;
    margin-left: 30px;

    z-index: 100;
  }

  .invalid-length {
    background-color: #ffebee !important;
    color: #f84a6c;
  }

  .duplicate-value {
    background-color: #ffebee !important;
    color: #f84a6c;
  }
  .invalid-field {
    background-color: #ffebee !important;
    color: #f84a6c;
  }

  .error-message {
    color: #f84a6c;
    font-size: 12pt;
    margin-top: 4px;
    min-height: 20px;
  }
</style>
