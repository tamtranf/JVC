<template>
  <div
    v-if="show"
    class="modal"
    :class="{ 'modal-dark': isError }"
    style="display: block"
    @click.stop="!isError && handleBackdropClick"
  >
    <div class="modal-dialog">
      <div class="modal-content" @click.stop>
        <div class="modal-header">
          <div class="w-100 text-end">
            <button type="button" class="close" :data-cy="`alert-modal-close-btn`" @click="cancel">
              <span style="color: #999999; font-size: 2rem">&times;</span>
            </button>
          </div>
        </div>
        <div class="modal-body text-center p-5">
          <div class="error-message" :class="{ 'text-danger': true }">
            {{ message }}
          </div>
          <div v-if="subMessage" class="sub-message mt-3">
            {{ subMessage }}
          </div>
          <div class="d-flex justify-content-center gap-3 mt-5">
            <button class="btn confirm-btn" :data-cy="`alert-modal-confirm-btn`" @click="confirm">
              はい
            </button>
            <button
              v-if="showCancel"
              class="btn cancel-btn"
              :data-cy="`alert-modal-cancel-btn`"
              @click="cancel"
            >
              いいえ
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  // eslint-disable-next-line no-unused-vars
  const props = defineProps({
    show: {
      type: Boolean,
      required: true
    },
    message: {
      type: String,
      required: true
    },
    subMessage: {
      type: String,
      default: ''
    },
    showCancel: {
      type: Boolean,
      default: false
    },
    isError: {
      type: Boolean,
      default: false
    }
  })

  const emit = defineEmits(['update:show', 'confirm', 'cancel'])

  const confirm = () => {
    emit('confirm')
    emit('update:show', false)
  }

  const cancel = () => {
    emit('cancel')
    emit('update:show', false)
  }

  const handleBackdropClick = () => {
    cancel()
  }
</script>

<style scoped>
  .modal {
    background-color: rgba(0, 0, 0, 0.1);
    z-index: 1060; /* Higher than NumericKeyboard */
  }

  .modal-dark {
    background-color: rgba(0, 0, 0, 0.7) !important;
  }

  .modal-dialog {
    margin-top: 20vh;
    max-width: 450px;
    width: 90%;
  }

  .modal-content {
    border-radius: 10px;
    border: 1px solid #d9d9d9;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  }

  .modal-header {
    border-bottom: none;
    padding: 1rem;
  }

  .close {
    border: none;
    background: none;
    padding: 0;
    margin: 0;
    line-height: 1;
  }

  .error-message {
    font-size: 1.2rem;
    color: #665665;
  }

  .text-danger {
    color: #f84a6c !important;
  }

  .sub-message {
    font-size: 1.1rem;
    color: #665665;
  }

  .btn {
    min-width: 140px;
    height: 45px;
    border-radius: 5px;
    border: none;
    font-size: 1.1rem;
  }

  .confirm-btn {
    background-color: #2a89e6;
    color: white;
  }

  .cancel-btn {
    background-color: #f84a6c;
    color: white;
  }
</style>
