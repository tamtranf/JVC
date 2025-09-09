<template>
  <div v-if="show" class="modal fade show" style="display: block">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <div class="header-container">
            <i
              class="fas fa-camera me-3"
              style="
                font-size: 20px;
                color: #fff;
                background-color: #39c6da;
                padding: 8px;
                border-radius: 10%;
              "
            ></i>
            <h5 class="modal-title mb-0">連続製番作成(SIM)</h5>
            <button class="btn-close" @click="handleCancel"></button>
          </div>
        </div>
        <div class="modal-body">
          <div class="mb-4">
            <div class="input-group">
              <label class="input-group-text">ICCID 最初</label>
              <input
                type="text"
                class="form-control"
                v-model="startCode"
                @blur="handleStartCodeBlur"
              />
              <span v-if="startCode.length !== props.expectedLength" class="digit-count">
                {{ startCode.length }}/{{ props.expectedLength }}
              </span>
            </div>
          </div>
          <div class="d-flex justify-content-center mb-4">
            <span>/</span>
          </div>
          <div class="mb-4">
            <div class="input-group">
              <label class="input-group-text">ICCID 最後</label>
              <input type="text" class="form-control" v-model="endCode" />
              <span v-if="endCode.length !== props.expectedLength" class="digit-count">
                {{ endCode.length }}/{{ props.expectedLength }}
              </span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn" style="background-color: #999999; color: white" @click="handleCancel">
            クリア
          </button>
          <button
            class="btn"
            style="background-color: #2a89e6; color: white"
            :disabled="startCode === '' || endCode === ''"
            @click="handleCreate"
          >
            作成
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Alert Modal -->
  <AlertModal
    v-model:show="showAlert"
    :message="alertTitle"
    :sub-message="alertMessage"
    :is-error="true"
    @close="handleAlertClose"
  />
</template>

<script setup>
  import { ref, watch } from 'vue'
  import AlertModal from '@/Components/Shire/AlertModal.vue'

  const props = defineProps({
    show: {
      type: Boolean,
      required: true
    },
    quantity: {
      type: Number,
      required: true
    },
    expectedLength: {
      type: Number,
      required: true
    }
  })

  const emit = defineEmits(['update:show', 'create'])

  const startCode = ref('')
  const endCode = ref('')

  // Alert modal state
  const showAlert = ref(false)
  const alertTitle = ref('')
  const alertMessage = ref('')

  const handleCancel = () => {
    startCode.value = ''
    endCode.value = ''
    emit('update:show', false)
  }

  const handleCreate = () => {
    // Validate input
    if (startCode.value === '' || endCode.value === '') {
      alertTitle.value = 'エラー'
      alertMessage.value = '開始番号と終了番号を入力してください。'
      showAlert.value = true
      return
    }

    try {
      // test with 123123123123123123123123123120
      // Extract the last 10 digits and everything before as prefix
      const startMatch = startCode.value.match(/^(.*)(\d{1,10})$/)
      const endMatch = endCode.value.match(/^(.*)(\d{1,10})$/)

      if (!startMatch || !endMatch) {
        alertTitle.value = 'エラー'
        alertMessage.value = '開始番号と終了番号には少なくとも1桁の数字が必要です。'
        showAlert.value = true
        return
      }

      const [, startPrefix, startLastDigits] = startMatch
      const [, endPrefix, endLastDigits] = endMatch

      // Compare prefixes (everything except last 10 digits)
      if (startPrefix !== endPrefix) {
        alertTitle.value = 'エラー'
        alertMessage.value = '開始番号と終了番号の文字列部分は同じである必要があります。'
        showAlert.value = true
        return
      }

      // Convert last digits to numbers for comparison
      const startNum = BigInt(startLastDigits)
      const endNum = BigInt(endLastDigits)

      // Validate that end number is greater than start number
      if (endNum <= startNum) {
        alertTitle.value = 'エラー'
        alertMessage.value = '終了番号は開始番号より大きい必要があります。'
        showAlert.value = true
        return
      }

      // Validate quantity matches the range
      const rangeSize = Number(endNum - startNum + BigInt(1))

      if (rangeSize !== props.quantity) {
        alertTitle.value = '製造番号枠が不足しています。'
        alertMessage.value = '修正後、再度作成して下さい。'
        showAlert.value = true
        return
      }

      emit('create', {
        start: startCode.value,
        end: endCode.value
      })
      handleCancel()
    } catch (error) {
      console.error('Serial range creation error:', error)
      alertTitle.value = 'エラー'
      alertMessage.value = '無効な数値が入力されました。'
      showAlert.value = true
    }
  }

  const handleAlertClose = () => {
    showAlert.value = false
  }

  const handleStartCodeBlur = () => {
    // Only proceed if startCode has value and endCode is empty
    if (startCode.value && !endCode.value) {
      try {
        // Extract the last 10 digits and everything before as prefix
        const startMatch = startCode.value.match(/^(.*)(\d{1,10})$/)
        if (!startMatch) return

        const [, startPrefix, startLastDigits] = startMatch

        // Convert last digits to number and add quantity
        const startNum = BigInt(startLastDigits)
        const endNum = startNum + BigInt(props.quantity - 1)

        // Create the end code by padding the number to match start number length
        const endNumStr = endNum.toString().padStart(startLastDigits.length, '0')

        // Set the end code with same prefix and calculated number
        endCode.value = startPrefix + endNumStr
      } catch (error) {
        console.error('Start code blur error:', error)
        alertTitle.value = 'エラー'
        alertMessage.value = '無効な数値が入力されました。'
        showAlert.value = true
      }
    }
  }

  // Reset values when modal is opened
  watch(
    () => props.show,
    (newValue) => {
      if (newValue) {
        startCode.value = ''
        endCode.value = ''
      }
    }
  )
</script>

<style scoped>
  .modal {
    background-color: rgba(0, 0, 0, 0.5);
  }

  .modal-dialog {
    max-width: 600px;
    margin: 1.75rem auto;
  }

  .modal-content {
    border-radius: 8px;
    border: none;
  }

  .modal-header {
    border-bottom: 1px solid #d9d9d9;
    padding: 1rem 1.5rem;
  }

  .header-container {
    display: flex;
    align-items: center;
    width: 100%;
    position: relative;
  }

  .header-container i {
    position: absolute;
    left: 0;
    font-size: 18px;
  }

  .modal-title {
    flex-grow: 1;
    text-align: center;
    font-size: 16px;
    color: #289e58;
    margin: 0 auto;
  }

  .btn-close {
    position: absolute;
    right: 0;
    opacity: 0.5;
  }

  .modal-body {
    padding: 1.5rem;
  }

  .modal-footer {
    border-top: 1px solid #d9d9d9;
    padding: 1rem 1.5rem;
  }

  .input-group-text {
    background-color: white;
    color: #665665;
    font-size: 14px;
    border-color: #d9d9d9;
    border-right: none;
    width: 120px;
    justify-content: flex-start;
  }

  .form-control {
    border-color: #d9d9d9;
    border-radius: 0 4px 4px 0;
    height: 40px;
  }

  .form-control:focus {
    border-color: #39c6da;
    box-shadow: none;
  }

  .input-group .form-control:focus + .input-group-text {
    border-color: #39c6da;
  }

  .btn {
    min-width: 100px;
    padding: 8px 16px;
  }

  .btn-close:hover {
    opacity: 0.75;
  }

  /* Fix for input group border radius */
  .input-group
    > :not(:first-child):not(.dropdown-menu):not(.valid-tooltip):not(.valid-feedback):not(
      .invalid-tooltip
    ):not(.invalid-feedback) {
    margin-left: -1px;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
  }

  .input-group > :first-child {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
  }

  .input-group {
    position: relative;
  }

  .digit-count {
    position: absolute;
    right: 0px;
    bottom: -25px;
    transform: translateY(-50%);
    font-size: 10px;
    color: #f84a6c;
    white-space: nowrap;
  }
</style>
