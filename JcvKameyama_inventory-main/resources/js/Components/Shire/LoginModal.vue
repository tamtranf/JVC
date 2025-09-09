<template>
  <div v-if="show" class="modal" style="display: block">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" @click="$emit('close')">
            <span style="color: #999999; font-size: 2rem">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <select
              data-cy="tanto-select"
              v-model="selectedTanto"
              class="form-control"
              :class="{ 'is-invalid': loginError }"
              @change="handleTantoSelect"
              :style="!selectedTanto ? { color: '#999999' } : {}"
            >
              <option :value="null" disabled selected>担当者選択</option>
              <option v-for="tanto in tantos" :key="tanto.user_id" :value="tanto">
                {{ tanto.tantosha_mei }}
              </option>
            </select>
          </div>

          <div class="form-group mt-3">
            <input
              data-cy="tanto-code-input"
              type="text"
              v-model="loginForm.tantosha_code"
              class="form-control"
              :class="{ 'is-invalid': loginError }"
              placeholder="担当者コード"
              @input="handleManualInput"
            />
          </div>

          <div class="form-group mt-3">
            <input
              data-cy="password-input"
              type="password"
              v-model="loginForm.password"
              class="form-control"
              :class="{ 'is-invalid': loginError }"
              placeholder="パスワード"
            />
            <div v-if="loginError" class="invalid-feedback">
              {{ loginError }}
            </div>
          </div>

          <div class="text-end mt-4"></div>
        </div>
        <div class="modal-footer">
          <button
            @click="login"
            class="btn"
            :style="{ backgroundColor: '#2a89e6', color: 'white', width: '120px' }"
            :disabled="loading"
          >
            ログイン
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { ref, onMounted } from 'vue'
  import axios from 'axios'

  // eslint-disable-next-line no-unused-vars
  const props = defineProps({
    show: {
      type: Boolean,
      required: true
    },
    loading: {
      type: Boolean,
      required: true
    },
    loginError: {
      type: String,
      default: ''
    }
  })

  const emit = defineEmits(['update:show', 'auth-success'])

  const selectedTanto = ref(null)
  const loginForm = ref({
    tantosha_code: '',
    password: ''
  })
  const tantos = ref([])

  const fetchTantos = async () => {
    try {
      const response = await axios.get('/api/tanto-list')
      console.log('TEST DEBUG 250202 (106 at LoginModal.vue)[20:09]: ', { response: response.data })
      tantos.value = response.data
    } catch (error) {
      console.error('Error fetching tantos:', error)
    }
  }

  const handleTantoSelect = () => {
    if (selectedTanto.value) {
      console.log('TEST DEBUG 250202 (106 at LoginModal.vue)[20:09]: ', {
        selectedTanto: selectedTanto.value,
        before: loginForm.value.tantosha_code
      })
      loginForm.value.tantosha_code = selectedTanto.value.user_id
      console.log('TEST DEBUG 250202 (109 at LoginModal.vue)[20:09]: ', {
        after: loginForm.value.tantosha_code
      })
    }
  }

  const handleManualInput = () => {
    const matchingTanto = tantos.value.find(
      (tanto) => tanto.user_id === loginForm.value.tantosha_code
    )

    if (matchingTanto) {
      selectedTanto.value = matchingTanto
    } else {
      selectedTanto.value = null
    }
  }

  const login = async () => {
    emit('loading', true)

    try {
      const response = await axios.post('/api/shire/login', {
        tantosha_code: loginForm.value.tantosha_code,
        password: loginForm.value.password
      })

      if (response.data.success) {
        emit('auth-success', response.data.user.tantosha_mei)
        localStorage.setItem('user', JSON.stringify(response.data.user))
        closeModal()
      }
    } catch (error) {
      emit('error', error.response?.data?.message || 'ログインに失敗しました')
    } finally {
      emit('loading', false)
    }
  }

  const closeModal = () => {
    emit('update:show', false)
  }

  onMounted(() => {
    fetchTantos()
  })
</script>

<style scoped>
  .modal {
    background-color: rgba(0, 0, 0, 0.5);
  }

  .modal-content {
    border-radius: 0;
    width: 500px;
    margin: 0 auto;
    margin-top: 100px;
  }

  .modal-header {
    border-bottom: none;
    padding: 1rem 1rem 0 1rem;
    display: flex;
    justify-content: flex-end;
  }

  .modal-footer {
    border-top: none;
  }

  .close {
    border: none;
    background: none;
    padding: 0;
    margin: 0;
    line-height: 1;
  }

  .modal-body {
    padding: 50px 100px 20px 100px;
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

  .btn {
    height: 40px;
    /* border-radius: 0; */
  }

  .text-end {
    text-align: right;
  }
</style>
