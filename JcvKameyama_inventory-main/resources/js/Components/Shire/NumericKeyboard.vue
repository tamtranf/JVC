<template>
  <div>
    <div v-if="show" class="modal" style="display: block" @click="handleBackdropClick">
      <div class="modal-dialog modal-dialog-bottom">
        <div class="modal-content" @click.stop>
          <div class="modal-header">
            <div class="w-100 text-end">
              <button type="button" class="close" @click="cancel">
                <span style="color: #999999; font-size: 2rem">&times;</span>
              </button>
            </div>
          </div>
          <div class="modal-body p-3">
            <!-- Display -->
            <div class="display mb-3">
              <input
                type="text"
                class="form-control text-end"
                :value="displayValue"
                readonly
                style="font-size: 1.2rem"
              />
            </div>

            <!-- Keyboard Grid -->
            <div class="keyboard-grid">
              <!-- Left side: Numbers -->
              <div class="number-grid">
                <button class="key" @click="appendNumber('7')">7</button>
                <button class="key" @click="appendNumber('8')">8</button>
                <button class="key" @click="appendNumber('9')">9</button>
                <button class="key" @click="appendNumber('4')">4</button>
                <button class="key" @click="appendNumber('5')">5</button>
                <button class="key" @click="appendNumber('6')">6</button>
                <button class="key" @click="appendNumber('1')">1</button>
                <button class="key" @click="appendNumber('2')">2</button>
                <button class="key" @click="appendNumber('3')">3</button>
                <button class="key" @click="appendNumber('0')">0</button>
                <button class="key nav down" @click="moveDown">
                  <i class="fas fa-chevron-down"></i>
                </button>
                <button class="key nav up" @click="moveUp">
                  <i class="fas fa-chevron-up"></i>
                </button>
              </div>
              <!-- Right side: Function buttons -->
              <div class="function-grid">
                <button class="key function" @click="backspace">
                  <i class="fas fa-backspace"></i>
                </button>
                <button class="key function" @click="clear">クリア</button>
                <button class="key cancel" @click="cancel">キャンセル</button>
                <button class="key submit" @click="submit">登録</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Move AlertModal outside the keyboard modal -->
    <Teleport to="body">
      <AlertModal
        v-model:show="showAlert"
        message="0個では登録できません。"
        sub-message="数量を入力して下さい。"
        :show-cancel="false"
        :is-error="true"
        @confirm="handleAlertConfirm"
      />
    </Teleport>
  </div>
</template>

<script setup>
  import { ref, watch } from 'vue'
  import AlertModal from './AlertModal.vue'

  const props = defineProps({
    show: {
      type: Boolean,
      required: true
    },
    initialValue: {
      type: [Number, String],
      default: '0'
    }
  })

  const emit = defineEmits(['update:show', 'submit', 'cancel'])

  const displayValue = ref('0')
  const showAlert = ref(false)

  watch(
    () => props.show,
    (newValue) => {
      if (newValue) {
        displayValue.value = '0'
      }
    }
  )

  const appendNumber = (num) => {
    if (displayValue.value === '0') {
      displayValue.value = num
    } else {
      displayValue.value += num
    }
  }

  const backspace = () => {
    displayValue.value = displayValue.value.slice(0, -1)
    if (displayValue.value === '') {
      displayValue.value = '0'
    }
  }

  const clear = () => {
    displayValue.value = '0'
  }

  const cancel = () => {
    emit('cancel')
    emit('update:show', false)
  }

  const submit = () => {
    const value = parseInt(displayValue.value)
    if (value === 0) {
      showAlert.value = true
      return
    }
    emit('submit', value)
    emit('update:show', false)
  }

  const handleAlertConfirm = () => {
    // Just close the alert, keep the keyboard open
    showAlert.value = false
  }

  const moveUp = () => {
    const value = parseInt(displayValue.value) || 0
    displayValue.value = (value + 1).toString()
  }

  const moveDown = () => {
    const value = parseInt(displayValue.value) || 0
    if (value > 0) {
      displayValue.value = (value - 1).toString()
    }
  }

  const handleBackdropClick = () => {
    cancel()
  }
</script>

<style scoped>
  .modal {
    background-color: transparent;
    z-index: 1050;
  }

  .modal-dialog-bottom {
    position: fixed;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    margin: 0;
    margin-bottom: 20px;
    width: 380px;
  }

  .modal-content {
    border-radius: 10;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
  }

  .modal-header {
    border-bottom: none;
    padding: 0.5rem;
  }

  .close {
    border: none;
    background: none;
    padding: 0;
    margin: 0;
    line-height: 1;
  }

  .display input {
    border-color: #d9d9d9;
    height: 40px;
    border-radius: 0;
  }

  .keyboard-grid {
    display: flex;
    gap: 5px;
  }

  .number-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 5px;
    flex: 2;
  }

  .function-grid {
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex: 1;
  }

  .key {
    height: 60px;
    border: none;
    background-color: #f8f9fa;
    font-size: 1.2rem;
    cursor: pointer;
    transition: background-color 0.2s;
    border-radius: 5px;
    border: 1px solid #d9d9d9;
  }

  .key:hover {
    background-color: #e9ecef;
  }

  .key.function {
    background-color: #999999;
    color: white;
    font-size: 1rem;
    height: 60px;
  }

  .key.cancel {
    background-color: #f84a6c;
    color: white;
    font-size: 1rem;
    height: 60px;
  }

  .key.submit {
    background-color: #2a89e6;
    color: white;
    font-size: 1rem;
    height: 60px;
  }

  .key:disabled {
    cursor: default;
  }

  .key.nav {
    background-color: #f0f2f4;
    color: #999999;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .key.nav i {
    font-size: 2rem;
  }

  .key.up {
    background-color: #ffebee;
    color: #999999;
  }

  .key.down {
    background-color: #e3f2fd;
    color: #999999;
  }
</style>
