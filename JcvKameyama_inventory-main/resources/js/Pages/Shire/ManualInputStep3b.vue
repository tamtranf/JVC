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
          <li class="breadcrumb-item">
            <Link :href="breadcrumbs[3].to">{{ breadcrumbs[3].text }}</Link>
          </li>
          <li class="breadcrumb-item active">
            {{ breadcrumbs[4].text }}
          </li>
        </ol>
      </nav>

      <!-- Main Content -->
      <div class="content-wrapper">
        <div class="row">
          <!-- Left Column - Camera/Image Area -->
          <div :class="cameraContainerClass">
            <div class="camera-container" @click="handleCameraClick">
              <div v-if="!isStreaming && !capturedImage" class="camera-placeholder">
                <i class="fas fa-camera"></i>
                <p>端末の製造番号をスキャン</p>
              </div>
              <video
                ref="video"
                :style="{ display: isStreaming ? 'block' : 'none' }"
                :class="{ 'ready-to-capture': isStreaming }"
                playsinline
                webkit-playsinline
              ></video>
              <img
                v-if="capturedImage"
                :src="capturedImage"
                alt="Captured"
                class="captured-image"
              />
              <canvas ref="canvas" style="display: none"></canvas>
              <div v-if="isStreaming" class="camera-instructions">
                <p>画面をタップして撮影</p>
              </div>
              <div v-if="isProcessing" class="processing-overlay">
                <div class="processing-content">
                  <i class="fas fa-spinner fa-spin"></i>
                  <p>OCR処理中...</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column - Serial Numbers -->
          <div class="col-md-5">
            <div class="serial-numbers-container">
              <h5 class="mb-4 text-center">製造番号候補</h5>
              <div class="serial-numbers-list">
                <div
                  v-for="(serial, index) in serialNumbers"
                  :key="index"
                  class="serial-number-item"
                >
                  <div class="form-check d-flex align-items-center">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      :id="'serial-' + index"
                      v-model="serial.selected"
                    />
                    <label
                      class="form-check-label"
                      :for="'serial-' + index"
                      :style="{
                        color: serial.number.length === props.expectedLength ? '#665665' : '#f84a6c'
                      }"
                    >
                      {{ serial.number }}
                    </label>
                    <div class="ms-2">
                      <template v-if="ocrSources.get(serial.number)?.includes('google')">
                        <i class="fa-brands fa-g me-1" style="color: #2a89e6; font-size: 11px"></i>
                      </template>
                      <template v-if="ocrSources.get(serial.number)?.includes('local')">
                        <i
                          class="fa-solid fa-l me-1"
                          style="color: #2a89e6; font-size: 12px; margin-left: 2px"
                        ></i>
                      </template>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="action-buttons d-flex justify-content-between">
        <div></div>
        <div class="d-flex gap-3">
          <button
            class="btn"
            style="background-color: #999999; color: white; width: 120px"
            @click="handleClose"
          >
            一つ戻る
          </button>
          <button
            class="btn"
            style="background-color: #39c6da; color: white; width: 120px"
            @click="selectAll"
          >
            全選択
          </button>
          <button
            class="btn"
            :style="{
              backgroundColor: canSave ? '#2a89e6' : '#e7e6e6',
              color: 'white',
              width: '120px'
            }"
            :disabled="!canSave"
            @click="checkSerialNumbers"
          >
            保存
          </button>
        </div>
      </div>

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
        message="スキャンされた製造番号が保存されません。本当に閉じますか？"
        :isError="false"
        @close="handleCloseConfirm"
      />
    </div>
  </MainLayout>
</template>

<script setup>
  import { ref, computed, onUnmounted } from 'vue'
  import { Link, router } from '@inertiajs/vue3'
  import MainLayout from '@/Layouts/MainLayout.vue'
  import AlertModal from '@/Components/Shire/AlertModal.vue'
  import { ManualInputConstants } from '@/Mixins/shireManualInputMixin'
  import Tesseract from 'tesseract.js'
  import axios from 'axios'

  const props = defineProps({
    shohinCd: {
      type: String,
      required: true
    },
    expectedLength: {
      type: Number,
      required: true
    },
    productQuantity: {
      type: Number,
      required: true
    }
  })

  const breadcrumbs = ref([
    { text: 'ホーム', to: '/' },
    { text: '仕入処理', to: '/shire' },
    { text: '手入力', to: '/shire/manual' },
    { text: '商品コード入力', to: '/shire/manual_s2' },
    { text: '写真読込', active: true }
  ])

  const video = ref(null)
  const canvas = ref(null)
  const capturedImage = ref(null)
  const serialNumbers = ref([])
  const showAlert = ref(false)
  const alertTitle = ref('')
  const alertMessage = ref('')
  const alertSubMessage = ref('')
  const alertIsError = ref(false)
  const showCloseConfirm = ref(false)
  const stream = ref(null)
  const isStreaming = ref(false)
  const useGrayscale = ref(true)
  const isProcessing = ref(false)
  const cameraContainerClass = ref('col-md-7')

  // Add new data properties for tracking OCR sources
  const ocrSources = ref(new Map()) // Map to store OCR sources for each number

  const canSave = computed(() => {
    const selectedCount = serialNumbers.value.filter((serial) => serial.selected).length
    return selectedCount > 0 && selectedCount <= props.productQuantity
  })

  const handleCameraClick = async () => {
    if (!isStreaming.value && !capturedImage.value) {
      // Step 1: Open camera
      await activateCamera()
    } else if (isStreaming.value) {
      // Step 2: Take picture
      await takePicture()
    } else if (capturedImage.value) {
      // Step 3: Click on captured image to retake
      capturedImage.value = null
      // Keep only checked serial numbers
      serialNumbers.value = serialNumbers.value.filter((serial) => serial.selected)
      await activateCamera()
    }
  }

  const activateCamera = async () => {
    cameraContainerClass.value = 'col-md-12'
    try {
      // Set constraints without forcing landscape
      const constraints = {
        video: {
          facingMode: 'environment',
          width: { ideal: 1920, min: 1280 },
          height: { ideal: 1080, min: 720 },
          focusMode: 'continuous'
        }
      }

      stream.value = await navigator.mediaDevices.getUserMedia(constraints)
      video.value.srcObject = stream.value
      video.value.style.display = 'block'
      await video.value.play()
      isStreaming.value = true

      // Set focus mode
      const track = stream.value.getVideoTracks()[0]
      const capabilities = track.getCapabilities?.()
      if (capabilities) {
        await track.applyConstraints({
          focusMode: 'continuous'
        })
      }
    } catch (err) {
      console.error('Error accessing camera:', err)
      showErrorAlert('カメラへのアクセスに失敗しました')
    }
  }

  const takePicture = async () => {
    if (video.value && canvas.value) {
      console.log('Starting image capture and processing...')
      const startTime = performance.now()

      // Get the video dimensions
      const videoWidth = video.value.videoWidth
      const videoHeight = video.value.videoHeight

      // Use original dimensions
      canvas.value.width = videoWidth
      canvas.value.height = videoHeight

      const context = canvas.value.getContext('2d')
      context.imageSmoothingEnabled = true
      context.imageSmoothingQuality = 'high'

      // Draw the image in its original orientation
      context.drawImage(video.value, 0, 0, videoWidth, videoHeight)

      // Apply image processing for better OCR
      try {
        const imageData = context.getImageData(0, 0, canvas.value.width, canvas.value.height)
        const data = imageData.data

        if (useGrayscale.value) {
          for (let i = 0; i < data.length; i += 4) {
            const brightness = 0.34 * data[i] + 0.5 * data[i + 1] + 0.16 * data[i + 2]
            const contrast = (brightness - 128) * 1.5 + 128
            data[i] = contrast
            data[i + 1] = contrast
            data[i + 2] = contrast
          }
        } else {
          for (let i = 0; i < data.length; i += 4) {
            data[i] = Math.min(255, Math.max(0, (data[i] - 128) * 1.5 + 128))
            data[i + 1] = Math.min(255, Math.max(0, (data[i + 1] - 128) * 1.5 + 128))
            data[i + 2] = Math.min(255, Math.max(0, (data[i + 2] - 128) * 1.5 + 128))
          }
        }

        context.putImageData(imageData, 0, 0)
      } catch (err) {
        console.error('Error processing image:', err)
      }

      capturedImage.value = canvas.value.toDataURL('image/jpeg', 0.8)
      isStreaming.value = false
      stopCamera()

      await processImage(startTime)
    }
  }

  const processImage = async (startTime) => {
    cameraContainerClass.value = 'col-md-7'
    isProcessing.value = true
    try {
      // Start both OCR processes simultaneously
      const [localResult, googleResult] = await Promise.all([processLocalOCR(), processGoogleOCR()])

      // Process local OCR results
      const localNumbers = localResult.match(/\d+/g) || []

      // Process Google OCR results
      const googleNumbers = googleResult?.text?.match(/\d+/g) || []

      // Get existing selected numbers
      const existingNumbers = new Set(
        serialNumbers.value.filter((s) => s.selected).map((s) => s.number)
      )

      // Create a map to track sources for each number
      const newOcrSources = new Map()

      // Track local OCR numbers
      localNumbers.forEach((num) => {
        newOcrSources.set(num, ['local'])
      })

      // Track Google OCR numbers and merge sources
      googleNumbers.forEach((num) => {
        if (newOcrSources.has(num)) {
          newOcrSources.get(num).push('google')
        } else {
          newOcrSources.set(num, ['google'])
        }
      })

      // Combine all unique numbers
      const allNumbers = [...new Set([...localNumbers, ...googleNumbers])]

      // Create new serial numbers entries
      const newSerialNumbers = allNumbers
        .filter((number) => !existingNumbers.has(number))
        .map((number) => ({
          number,
          selected: false,
          isValidLength: number.length === props.expectedLength
        }))

      // Update the OCR sources map
      ocrSources.value = newOcrSources

      // Combine existing selected numbers with new ones and sort them
      const combinedSerialNumbers = [
        ...serialNumbers.value.filter((s) => s.selected),
        ...newSerialNumbers
      ]

      // Sort the serial numbers according to the requirements
      serialNumbers.value = combinedSerialNumbers.sort((a, b) => {
        // First, prioritize numbers that match expectedLength
        const aMatchesLength = a.number.length === props.expectedLength
        const bMatchesLength = b.number.length === props.expectedLength

        if (aMatchesLength && !bMatchesLength) return -1
        if (!aMatchesLength && bMatchesLength) return 1

        // If both match or both don't match expectedLength, sort by length in descending order
        return b.number.length - a.number.length
      })

      const endTime = performance.now()
      const totalTime = (endTime - startTime) / 1000
      console.log(`Total processing time: ${totalTime.toFixed(2)} seconds`)
    } catch (err) {
      console.error('OCR Error:', err)
      showErrorAlert('OCR処理に失敗しました')
    } finally {
      isProcessing.value = false
    }
  }

  const processLocalOCR = async () => {
    const result = await Tesseract.recognize(capturedImage.value, 'eng', {
      tessedit_char_whitelist: '0123456789',
      preserve_interword_spaces: '1',
      textord_heavy_nr: '1',
      logger: (m) => console.log(m)
    })
    return result.data.text
  }

  const processGoogleOCR = async () => {
    try {
      const response = await axios.post('/api/picture/ocr', {
        image: capturedImage.value
      })
      return response.data
    } catch (error) {
      console.error('Google OCR Error:', error)
      return null
    }
  }

  const stopCamera = () => {
    if (stream.value) {
      stream.value.getTracks().forEach((track) => track.stop())
      if (video.value) {
        video.value.style.display = 'none'
      }
    }
  }

  // const handleRetake = () => {
  //   capturedImage.value = null
  //   // Keep only checked serial numbers
  //   serialNumbers.value = serialNumbers.value.filter((serial) => serial.selected)
  //   isStreaming.value = false
  //   activateCamera()
  // }

  const checkSerialNumbers = async () => {
    try {
      const selectedSerials = serialNumbers.value
        .filter((serial) => serial.selected)
        .map((serial) => serial.number)

      // Get the product list from session storage
      const sessionData = JSON.parse(
        sessionStorage.getItem(ManualInputConstants.SESSION_STORAGE_KEY)
      )

      if (!sessionData || !sessionData.productList) {
        showErrorAlert('セッションデータが見つかりませんでした')
        return
      }

      // Find the product and update its serial numbers
      const productIndex = sessionData.productList.findIndex(
        (product) => product.productCode === props.shohinCd
      )

      if (productIndex === -1) {
        showErrorAlert('商品が見つかりませんでした')
        return
      }

      // Update the serial numbers
      sessionData.productList[productIndex].serialNumbers = selectedSerials

      // Save back to session storage
      sessionStorage.setItem(ManualInputConstants.SESSION_STORAGE_KEY, JSON.stringify(sessionData))

      // wait 1 second before from navigage
      setTimeout(() => {
        router.visit('/shire/manual_s3/' + props.shohinCd)
      }, 1000)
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
    showAlert.value = false
  }

  const handleClose = () => {
    if (serialNumbers.value.length > 0) {
      showCloseConfirm.value = true
    } else {
      router.visit('/shire/manual_s3/' + props.shohinCd)
    }
  }

  const handleCloseConfirm = (confirmed) => {
    showCloseConfirm.value = false
    if (confirmed) {
      router.visit('/shire/manual_s3/' + props.shohinCd)
    }
  }

  const selectAll = () => {
    serialNumbers.value.forEach((serial) => {
      serial.selected = serial.number.length === props.expectedLength
    })
  }

  onUnmounted(() => {
    try {
      stopCamera()
    } catch (error) {
      console.error('Error stopping camera:', error)
    }
  })
</script>

<style scoped>
  .content-wrapper {
    padding: 20px 0;
    margin-bottom: 10px;
    margin-left: 0;
    margin-right: 0;
  }

  .camera-container {
    width: 100%;
    height: 600px;
    background-color: #f0f2f4;
    border: 1px solid #d9d9d9;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    position: relative;
    overflow: hidden;
  }

  /* Base video styles */
  video {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  /* iOS specific styles with orientation handling */
  @supports (-webkit-touch-callout: none) {
    .camera-container {
      position: relative;
      width: 100%;
      height: 600px;
      overflow: hidden;
    }

    .camera-container video {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      min-width: 100%;
      min-height: 100%;
      width: auto;
      height: auto;
      object-fit: cover;
    }

    /* Landscape orientation specific styles */
    @media (orientation: landscape) {
      .camera-container {
        height: calc(100vh - 150px);
      }

      .camera-container video {
        width: 100%;
        height: auto;
      }
    }

    /* Portrait orientation specific styles */
    @media (orientation: portrait) {
      .camera-container {
        height: 400px;
      }

      .camera-container video {
        width: auto;
        height: 100%;
      }
    }
  }

  .camera-placeholder {
    text-align: center;
    color: #999999;
  }

  .camera-placeholder i {
    font-size: 48px;
    margin-bottom: 10px;
  }

  .captured-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
  }

  .serial-numbers-container {
    padding: 20px;
    background-color: white;
    border: 1px solid #d9d9d9;
    height: 600px;
  }

  .serial-numbers-list {
    overflow-y: auto;
    height: calc(100% - 60px);
  }

  .serial-number-item {
    padding: 10px;
    border-bottom: 1px solid #d9d9d9;
  }

  .form-check-label {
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
    left: 50px;
    right: 0;
    padding: 20px 40px 20px 80px;
    margin-left: 30px;
    z-index: 5;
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

  .camera-instructions {
    position: absolute;
    bottom: 20px;
    left: 0;
    right: 0;
    text-align: center;
    color: #ffffff;
    background-color: rgba(0, 0, 0, 0.5);
    padding: 10px;
  }

  .camera-instructions p {
    margin: 0;
    font-size: 16px;
  }

  .ready-to-capture {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .processing-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.7);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
  }

  .processing-content {
    text-align: center;
    color: white;
  }

  .processing-content i {
    font-size: 48px;
    margin-bottom: 10px;
  }

  .processing-content p {
    margin: 0;
    font-size: 16px;
  }
</style>
