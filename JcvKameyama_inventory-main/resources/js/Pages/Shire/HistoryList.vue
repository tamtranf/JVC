<template>
  <MainLayout redirectOnUnauthorized="/shire">
    <div class="container-fluid">
      <!-- Close Button -->
      <button class="close-button" @click="handleClose">
        <i class="fas fa-times"></i>
      </button>

      <!-- Breadcrumb -->
      <div class="breadcrumb-container mt-3">
        <Link href="/">ホーム</Link>
        <span class="separator">/</span>
        <Link href="/shire">仕入処理</Link>
        <span class="separator">/</span>
        <Link href="/shire/list">仕入処理一覧</Link>
        <span class="separator">/</span>
        <span class="current">{{ isDetailView ? '詳細表示' : 'リスト表示' }}</span>
      </div>

      <!-- Summary Section -->
      <div class="summary-section">
        <div class="summary-box">
          <span class="summary-item">種類数 合計:</span>
          <span class="summary-item" data-cy="summary-type-count">{{ totalTypes }}</span>
          <span class="summary-item">個数 合計:</span>
          <span class="summary-item" data-cy="summary-quantity">{{ totalQuantity }}</span>
          <span class="summary-item">仕入金額 合計(税抜):</span>
          <span class="summary-item" data-cy="summary-price">{{ formatNumber(totalAmount) }}</span>
        </div>
        <button class="btn btn-success excel-btn" @click="exportToExcel">Excel</button>
      </div>

      <!-- Filter Section -->
      <div class="filter-section">
        <div class="filter-group">
          <div class="dropdown">
            <button class="list-select">
              今月の仕入一覧
              <i class="fas fa-chevron-down"></i>
            </button>
          </div>
          <button class="extract-btn" @click="showFilterModal">
            抽出
            <i class="fas fa-filter"></i>
          </button>
          <div class="date-section">
            <label class="date-label">仕入日</label>
            <input
              type="date"
              v-model="selectedDate"
              class="date-display"
              @change="handleDateChange"
            />
          </div>
          <button class="gear-btn" @click="showSettingsModal">
            <i class="fas fa-cog"></i>
          </button>
        </div>

        <div class="view-toggle-container">
          <span
            :class="['view-option', { active: !isDetailView }]"
            @click="isDetailView = false"
            role="button"
            data-cy="list-view-btn"
          >
            リスト表示
          </span>
          <div class="toggle-switch">
            <input
              type="checkbox"
              id="view-toggle"
              v-model="isDetailView"
              @change="handleViewChange"
            />
            <label for="view-toggle"></label>
          </div>
          <span
            :class="['view-option', { active: isDetailView }]"
            @click="isDetailView = true"
            role="button"
            data-cy="detail-view-btn"
          >
            詳細表示
          </span>
        </div>
      </div>

      <!-- Table Section -->
      <div class="table-container">
        <div v-if="isLoading" class="loading-container">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <span class="loading-text">データを読み込み中...</span>
        </div>
        <div v-else-if="error" class="error-container">
          <i class="fas fa-exclamation-triangle error-icon"></i>
          <span class="error-text">{{ error }}</span>
        </div>
        <div v-else-if="data.length === 0" class="empty-container">
          <i class="fas fa-info-circle empty-icon"></i>
          <span class="empty-text">データがありません</span>
        </div>
        <table v-else class="table table-striped">
          <thead>
            <tr>
              <th style="width: 50px"></th>
              <th
                v-for="column in columns"
                :key="column.key"
                @click="sortBy(column.key)"
                class="header-cell"
                :data-key="column.key"
              >
                <div class="header-content">
                  <span>{{ column.label }}</span>
                  <i
                    :class="[
                      'fas',
                      sortColumn === column.key
                        ? sortDirection === 'asc'
                          ? 'fa-chevron-up'
                          : 'fa-chevron-down'
                        : 'fa-chevron-down'
                    ]"
                  ></i>
                </div>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in sortedData" :key="item.id" :data-cy="`${item.id}`">
              <td
                class="edit-icon"
                @click="navigateToDetail(item.deliveryNumber)"
                role="button"
                :data-cy="`edit-icon-${item.id}`"
              >
                <i class="fa-regular fa-pen-to-square"></i>
              </td>
              <td v-if="!isDetailView" :data-cy="`delivery-number-${item.id}`">
                {{ item.deliveryNumber }}
              </td>
              <td v-if="!isDetailView" :data-cy="`purchase-date-${item.id}`">
                {{ formatDate(item.purchaseDate) }}
              </td>
              <td v-if="!isDetailView" :data-cy="`supplier-date-${item.id}`">
                {{ formatDate(item.supplierDate) }}
              </td>
              <td v-if="!isDetailView" :data-cy="`supplier-${item.id}`">{{ item.supplier }}</td>
              <td v-if="!isDetailView" :data-cy="`store-name-${item.id}`">{{ item.storeName }}</td>
              <td v-if="!isDetailView" class="text-right" :data-cy="`type-count-${item.id}`">
                {{ item.typeCount }}
              </td>
              <td v-if="!isDetailView" class="text-right" :data-cy="`quantity-${item.id}`">
                {{ item.quantity }}
              </td>
              <td v-if="!isDetailView" class="text-right" :data-cy="`price-${item.id}`">
                ¥ {{ formatNumber(item.price) }}
              </td>
              <td v-if="!isDetailView" :data-cy="`import-staff-${item.id}`">
                {{ item.importStaff }}
              </td>
              <td v-if="!isDetailView" :data-cy="`register-staff-${item.id}`">
                {{ item.registerStaff }}
              </td>
              <td v-if="!isDetailView" :data-cy="`purchase-type-${item.id}`">
                {{ item.purchaseType }}
              </td>
              <td v-if="!isDetailView" :data-cy="`document-status-${item.id}`">
                {{ item.documentStatus }}
              </td>
              <td v-if="!isDetailView" :data-cy="`process-method-${item.id}`">
                {{ item.processMethod }}
              </td>

              <td v-if="isDetailView" :data-cy="`detail-delivery-number-${item.id}`">
                {{ item.deliveryNumber }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-purchase-date-${item.id}`">
                {{ formatDate(item.purchaseDate) }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-supplier-date-${item.id}`">
                {{ formatDate(item.supplierDate) }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-supplier-${item.id}`">
                {{ item.supplier }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-store-name-${item.id}`">
                {{ item.storeName }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-product-type-${item.id}`">
                {{ item.productType }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-product-code-${item.id}`">
                {{ item.productCode }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-product-name-${item.id}`">
                {{ item.productName }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-serial-number-${item.id}`">
                {{ item.serialNumber }}
              </td>
              <td v-if="isDetailView" class="text-right" :data-cy="`detail-quantity-${item.id}`">
                {{ item.quantityItem }}
              </td>
              <td v-if="isDetailView" class="text-right" :data-cy="`detail-price-item-${item.id}`">
                ¥ {{ formatNumber(item.priceItem) }}
              </td>
              <td v-if="isDetailView" class="text-right" :data-cy="`detail-total-price-${item.id}`">
                ¥ {{ formatNumber(item.priceItem * item.quantityItem) }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-purchase-type-${item.id}`">
                {{ item.purchaseType }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-import-staff-${item.id}`">
                {{ item.importStaff }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-register-staff-${item.id}`">
                {{ item.registerStaff }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-document-status-${item.id}`">
                {{ item.documentStatus }}
              </td>
              <td v-if="isDetailView" :data-cy="`detail-process-method-${item.id}`">
                {{ item.processMethod }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Back Button -->
      <div class="back-button-container">
        <button class="back-button" @click="handleBack">戻る</button>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
  import { ref, computed, onMounted } from 'vue'
  import MainLayout from '@/Layouts/MainLayout.vue'
  import { Link, router } from '@inertiajs/vue3'
  import axios from 'axios'
  import { ManualInputConstants } from '@/Mixins/shireManualInputMixin'

  const today = new Date()
  const selectedDate = ref(today.toISOString().split('T')[0])
  const isDetailView = ref(false)
  const isLoading = ref(false)
  const data = ref([])
  const listData = ref([])
  const detailData = ref([])
  const error = ref(null)

  const handleViewChange = () => {
    // Switch between list and detail views without reloading data
    data.value = isDetailView.value ? detailData.value : listData.value
  }

  // Table columns definition for UI display
  const listViewColumns = [
    { key: 'deliveryNumber', label: '納品書番号' },
    { key: 'purchaseDate', label: '仕入日' },
    { key: 'supplierDate', label: '相手先処理日' },
    { key: 'supplier', label: '仕入先' },
    { key: 'storeName', label: '店舗名' },
    { key: 'typeCount', label: '種類数' },
    { key: 'quantity', label: '個数' },
    { key: 'price', label: '仕入金額(税抜)' },
    { key: 'importStaff', label: '取込担当' },
    { key: 'registerStaff', label: '登録担当' },
    { key: 'purchaseType', label: '仕入形式' },
    { key: 'documentStatus', label: '伝票ステータス' },
    { key: 'processMethod', label: '仕入処理方法' }
  ]

  const detailViewColumns = [
    { key: 'deliveryNumber', label: '納品書番号' },
    { key: 'purchaseDate', label: '仕入日' },
    { key: 'supplierDate', label: '相手先処理日' },
    { key: 'supplier', label: '仕入先' },
    { key: 'storeName', label: '店舗名' },
    { key: 'productType', label: '商品種別' },
    { key: 'productCode', label: '商品コード' },
    { key: 'productName', label: '商品名' },
    { key: 'serialNumber', label: '製造番号' },
    { key: 'quantityItem', label: '個数' },
    { key: 'priceItem', label: '仕入単価' },
    { key: 'price', label: '仕入金額(税抜)' },
    { key: 'purchaseType', label: '仕入形式' },
    { key: 'importStaff', label: '取込担当' },
    { key: 'registerStaff', label: '登録担当' },
    { key: 'documentStatus', label: '伝票ステータス' },
    { key: 'processMethod', label: '仕入処理方法' }
  ]

  // Not useing fields:
  // shiiresaki_code
  // tenpo_code

  // Field mapping from API to UI
  const apiToUiFieldMapping = {
    // List view mappings
    nohinsho_bango: 'deliveryNumber', // 納品書番号
    nyuka_ymd: 'purchaseDate', // 仕入日
    shukka_ymd: 'supplierDate', // 相手先処理日
    shiiresaki_meisho: 'supplier', // 仕入先
    tenpo_meisho: 'storeName', // 店舗名
    syurui_su: 'typeCount', // 種類数
    suryo_gokei: 'quantity', // 個数（リスト表示）// Sum as 種類数 合計:
    kingaku_gokei: 'price', // 仕入金額（税抜）（リスト表示）
    torikomi_tantosha_mei: 'importStaff', // 取込担当
    tantosha_mei: 'registerStaff', // 登録担当
    dempyo_kubun: 'purchaseType', // 仕入形式
    tenpo_stats: 'documentStatus', // 伝票ステータス
    shiire_syori: 'processMethod', // 仕入処理方法

    // Detail view additional mappings
    tanmatsu_handan: 'productType', // 商品種別
    shohin_code: 'productCode', // 商品コード
    shohin_mei: 'productName', // 商品名
    kotai_shikibetsu_id: 'serialNumber', // 製造番号・ICCID
    suryo: 'quantityItem', // 個数（詳細表示）
    shiire_tanka: 'priceItem' // 仕入金額（税抜）
  }

  // Computed property for active columns
  const columns = computed(() => {
    return isDetailView.value ? detailViewColumns : listViewColumns
  })

  // Fetch data from API
  const fetchData = async () => {
    try {
      isLoading.value = true
      error.value = null

      // Format current date as YYYYMMDD
      const currentDate = new Date()
      const year = currentDate.getFullYear()
      const month = String(currentDate.getMonth() + 1).padStart(2, '0')
      const day = String(currentDate.getDate()).padStart(2, '0')
      const formattedDate = parseInt(`${year}${month}${day}`)

      // Get user data from localStorage or other source
      let userData = {}
      try {
        userData = JSON.parse(localStorage.getItem('user')) || {}
      } catch (err) {
        console.error('Error parsing user data:', err)
      }
      const selected_company = JSON.parse(localStorage.getItem('selected_company'))

      const response = await axios.post('/api/shire/history-list', {
        page_id: 'SHIIRE_SHIRE_ICHIRAN',
        process_code: 'SHIIRE',
        operation_code: 'REQUEST_SHIRE_ICHIRAN',
        send_ymd: formattedDate,
        keiyaku_id: userData.keiyaku_id || '',
        unei_hojin_code: selected_company.company['unei_hojin_code'],
        tenpo_code: selected_company.store['tenpo_code'],
        user_id: userData.user_id || '',
        kensaku_zyouken: 0,
        date: selectedDate.value
      })

      if (response.data.status === 'success' && response.data.data) {
        // Process the data for list view
        if (response.data.data.shiire_dempyo && Array.isArray(response.data.data.shiire_dempyo)) {
          // Map API fields to UI fields for list view
          listData.value = response.data.data.shiire_dempyo.map((item) => {
            // Create a UI object with mapped field names
            const uiItem = {
              id: item.sequence_bango // Use sequence_bango as the unique ID
            }

            // Map each API field to its corresponding UI field
            Object.keys(apiToUiFieldMapping).forEach((apiField) => {
              if (item[apiField] !== undefined) {
                const uiField = apiToUiFieldMapping[apiField]
                uiItem[uiField] = item[apiField]
              }
            })

            return uiItem
          })

          response.data.data.shiire_dempyo.forEach((item) => {
            totalTypes.value += item.syurui_su || 0
          })

          // Process the data for detail view
          detailData.value = []
          response.data.data.shiire_dempyo.forEach((dempyo) => {
            if (dempyo.shiire_meisai && Array.isArray(dempyo.shiire_meisai)) {
              dempyo.shiire_meisai.forEach((meisai) => {
                // For each serial number, create a separate row
                if (
                  meisai.kotai_shikibetsu_id &&
                  Array.isArray(meisai.kotai_shikibetsu_id) &&
                  meisai.kotai_shikibetsu_id.length > 0
                ) {
                  meisai.kotai_shikibetsu_id.forEach((serialNumber) => {
                    // Create a UI object with mapped field names
                    const uiItem = {
                      id: `${dempyo.sequence_bango}_${meisai.shohin_code}_${serialNumber}`
                    }

                    // Map dempyo level fields
                    Object.keys(apiToUiFieldMapping).forEach((apiField) => {
                      if (dempyo[apiField] !== undefined) {
                        const uiField = apiToUiFieldMapping[apiField]
                        uiItem[uiField] = dempyo[apiField]
                      }
                    })

                    // Map meisai level fields
                    Object.keys(apiToUiFieldMapping).forEach((apiField) => {
                      if (meisai[apiField] !== undefined) {
                        const uiField = apiToUiFieldMapping[apiField]
                        uiItem[uiField] = meisai[apiField]
                      }
                    })

                    // Handle special case for serial number
                    uiItem.serialNumber = serialNumber
                    // uiItem.quantity = 1 // Each serial number is one item

                    // Map product type to human-readable value
                    if (meisai.tanmatsu_handan !== undefined) {
                      uiItem.productType = mapProductType(meisai.tanmatsu_handan)
                    }

                    detailData.value.push(uiItem)
                  })
                } else {
                  // If no serial numbers, create a single row
                  const uiItem = {
                    id: `${dempyo.sequence_bango}_${meisai.shohin_code}`
                  }

                  // Map dempyo level fields
                  Object.keys(apiToUiFieldMapping).forEach((apiField) => {
                    if (dempyo[apiField] !== undefined) {
                      const uiField = apiToUiFieldMapping[apiField]
                      uiItem[uiField] = dempyo[apiField]
                    }
                  })

                  // Map meisai level fields
                  Object.keys(apiToUiFieldMapping).forEach((apiField) => {
                    if (meisai[apiField] !== undefined) {
                      const uiField = apiToUiFieldMapping[apiField]
                      uiItem[uiField] = meisai[apiField]
                    }
                  })

                  // Handle special case for serial number
                  uiItem.serialNumber = '-'

                  // Map product type to human-readable value
                  if (meisai.tanmatsu_handan !== undefined) {
                    uiItem.productType = mapProductType(meisai.tanmatsu_handan)
                  }

                  detailData.value.push(uiItem)
                }
              })
            }
          })

          // Set the data based on the current view
          data.value = isDetailView.value ? detailData.value : listData.value
        } else {
          listData.value = []
          detailData.value = []
          data.value = []
        }
      } else {
        error.value = response.data.message || 'データの取得に失敗しました'
        console.error('Error fetching history list:', response.data.message)
      }
    } catch (err) {
      error.value = 'データの取得中にエラーが発生しました'
      console.error('Error fetching history list:', err)
    } finally {
      isLoading.value = false
    }
  }

  // Helper function to map product type codes to human-readable values
  const mapProductType = (typeCode) => {
    switch (typeCode) {
      case 1:
        return '端末'
      case 2:
        return 'SIM'
      default:
        return 'その他'
    }
  }

  // Sorting
  const sortColumn = ref('purchaseDate')
  const sortDirection = ref('desc')

  // Computed properties for totals
  const totalTypes = ref(0)

  const totalQuantity = computed(() => {
    return data.value.reduce((sum, item) => sum + (item.quantityItem || item.quantity || 0), 0)
  })

  const totalAmount = computed(() => {
    return data.value.reduce((sum, item) => sum + (item.priceItem || item.price || 0), 0)
  })

  // Sorted data
  const sortedData = computed(() => {
    return [...data.value].sort((a, b) => {
      const aValue = a[sortColumn.value]
      const bValue = b[sortColumn.value]

      if (sortDirection.value === 'asc') {
        return aValue > bValue ? 1 : -1
      } else {
        return aValue < bValue ? 1 : -1
      }
    })
  })

  // Methods
  const sortBy = (column) => {
    if (sortColumn.value === column) {
      sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
    } else {
      sortColumn.value = column
      sortDirection.value = 'asc'
    }
  }

  const formatDate = (date) => {
    if (!date) return '-'

    // Check if date is a number in YYYYMMDD format
    if (typeof date === 'number') {
      const dateStr = date.toString()
      if (dateStr.length === 8) {
        const year = dateStr.substring(0, 4)
        const month = dateStr.substring(4, 6)
        const day = dateStr.substring(6, 8)
        return `${year}-${month}-${day}`
      }
    }

    // Fallback to original implementation
    try {
      return new Date(date).toLocaleDateString('ja-JP')
    } catch (error) {
      console.error('Error formatting date:', error)
      return '-'
    }
  }

  const formatNumber = (number) => {
    return (number || 0).toLocaleString('ja-JP')
  }

  const handleClose = () => {
    router.visit('/shire')
  }

  const handleBack = () => {
    router.visit('/shire')
  }

  const exportToExcel = () => {
    // TODO: Implement Excel export functionality
    console.log('Export to Excel')
  }

  const showFilterModal = () => {
    // TODO: Implement filter modal
    console.log('Show filter modal')
  }

  const showSettingsModal = () => {
    // TODO: Implement settings modal
    console.log('Show settings modal')
  }

  const handleDateChange = async (event) => {
    selectedDate.value = event.target.value
    await fetchData()
  }

  const navigateToDetail = (deliveryNumber) => {
    // Find the data associated with the deliveryNumber in listData and detailData
    if (deliveryNumber) {
      // Create a container object for both orderDetail and productList
      const shireManualInputProducts = {
        orderDetail: null,
        productList: []
      }

      // Find in listData
      const foundListItem = listData.value.find((item) => item.deliveryNumber === deliveryNumber)

      if (foundListItem) {
        console.log('Found item in listData:', JSON.stringify(foundListItem))

        // Create orderDetail object
        shireManualInputProducts.orderDetail = {
          storeName: foundListItem.storeName || '--',
          deliveryNumber: foundListItem.deliveryNumber,
          purchaseDate: formatDate(foundListItem.purchaseDate),
          processingDate: formatDate(foundListItem.supplierDate),
          supplierName: foundListItem.supplier || '---',
          tantoshaMei: foundListItem.registerStaff || '----'
        }

        console.log('Created orderDetail:', shireManualInputProducts.orderDetail)
      } else {
        console.log(`No data found in listData for delivery number: ${deliveryNumber}`)
      }

      // Find all related items in detailData
      const relatedDetailItems = detailData.value.filter(
        (item) => item.deliveryNumber === deliveryNumber
      )

      if (relatedDetailItems && relatedDetailItems.length > 0) {
        console.log(
          `Found ${relatedDetailItems.length} related items in detailData:`,
          JSON.stringify(relatedDetailItems)
        )

        // Create product list
        shireManualInputProducts.productList = relatedDetailItems.reduce((acc, item) => {
          // Check if this product code already exists in our accumulator
          const existingProductIndex = acc.findIndex((p) => p.productCode === item.productCode)

          if (existingProductIndex >= 0) {
            // If the product already exists, just add the serial number to its array
            if (item.serialNumber && item.serialNumber !== '-') {
              acc[existingProductIndex].serialNumbers.push(item.serialNumber)
            }
          } else {
            // Otherwise create a new product entry
            const newProduct = {
              productCode: item.productCode,
              productName: item.productName,
              unitPrice: item.priceItem,
              quantity: item.quantityItem || 1,
              tanmatsu_handan: item.productType === '端末' ? 1 : item.productType === 'SIM' ? 2 : 0,
              serialNumbers: []
            }

            // Add serial number if it exists and is not a placeholder
            if (item.serialNumber && item.serialNumber !== '-') {
              newProduct.serialNumbers.push(item.serialNumber)
            }

            acc.push(newProduct)
          }

          return acc
        }, [])

        console.log('Created productList:', shireManualInputProducts.productList)
      } else {
        console.log(`No related data found in detailData for delivery number: ${deliveryNumber}`)
      }

      // Save the combined data to sessionStorage
      try {
        const shireManualInputProductsJson = JSON.stringify(shireManualInputProducts)
        console.log('Combined data JSON size:', shireManualInputProductsJson.length, 'bytes')

        // Save to sessionStorage
        sessionStorage.setItem(
          ManualInputConstants.SESSION_STORAGE_KEY,
          shireManualInputProductsJson
        )

        // Verify the data was saved correctly
        const savedData = sessionStorage.getItem(ManualInputConstants.SESSION_STORAGE_KEY)
        if (savedData) {
          console.log('Verified data was saved to sessionStorage, size:', savedData.length, 'bytes')

          // Don't yet navigate to the detail page
          router.visit(`/shire/list/detail`)
        } else {
          console.error('Failed to save data to sessionStorage')
        }
      } catch (error) {
        console.error('Error saving data to sessionStorage:', error)
      }
    }
  }

  // Load data on mount
  onMounted(async () => {
    await fetchData()
  })
</script>

<style scoped>
  .history-list-container {
    padding: 20px;
    background-color: #fff;
    position: relative;
    min-height: calc(100vh - 40px);
    display: flex;
    flex-direction: column;
  }

  .close-button {
    position: absolute;
    top: 20px;
    right: 20px;
    background: none;
    border: none;
    font-size: 20px;
    color: #999999;
    cursor: pointer;
  }

  .breadcrumb-container {
    margin-bottom: 15px;
    font-size: 12pt;
    color: #665665;
  }

  .breadcrumb-container a {
    color: #2a89e6;
    text-decoration: none;
  }

  .separator {
    margin: 0 8px;
    color: #665665;
  }

  .current {
    color: #665665;
  }

  .summary-section {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
    margin-top: 40px;
  }

  .summary-box {
    display: flex;
    gap: 20px;
    padding: 10px 45px 10px 15px;
    background-color: #fff;
    border: 1px solid #d9d9d9;
    border-radius: 4px;
  }

  .summary-item {
    color: #665665;
    font-size: 12pt;
  }

  .excel-btn {
    min-width: 80px;
    height: 40px;
    font-size: 12pt;
    padding-left: 40px;
    padding-right: 40px;
  }

  .filter-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
  }

  .filter-group {
    display: flex;
    gap: 15px;
    align-items: flex-end;
  }

  .list-select,
  .extract-btn {
    border: 1px solid #d9d9d9;
    background: white;
    padding: 6px 12px;
    color: #665665;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12pt;
    height: 34px;
  }

  .date-section {
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .date-label {
    color: #665665;
    font-size: 12pt;
    margin-bottom: 2px;
  }

  .date-display {
    border: 1px solid #d9d9d9;
    padding: 6px 12px;
    color: #665665;
    font-size: 12pt;
    background: white;
    height: 34px;
    display: flex;
    align-items: center;
    width: 150px;
  }

  .gear-btn {
    background: none;
    border: none;
    color: #999999;
    padding: 6px;
    font-size: 16px;
    cursor: pointer;
    height: 34px;
    display: flex;
    align-items: center;
  }

  .view-toggle-container {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .view-option {
    color: #999999;
    font-size: 12pt;
    cursor: pointer;
    user-select: none;
  }

  .view-option.active {
    color: #000000;
  }

  .toggle-switch {
    position: relative;
    width: 48px;
    height: 24px;
  }

  .toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
  }

  .toggle-switch label {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #999999;
    transition: 0.4s;
    border-radius: 24px;
    border: 1px solid #999999;
  }

  .toggle-switch label:before {
    position: absolute;
    content: '';
    height: 18px;
    width: 18px;
    left: 2px;
    bottom: 2px;
    background-color: white;
    transition: 0.4s;
    border-radius: 50%;
  }

  .toggle-switch input:checked + label {
    background-color: white;
  }

  .toggle-switch input:checked + label:before {
    transform: translateX(24px);
    background-color: #999999;
  }

  .table-container {
    overflow: auto;
    border: 1px solid #d9d9d9;
    border-radius: 4px;
    margin-bottom: 20px;
    max-height: 320px; /* Approximately 8 rows (40px each) */
  }

  .table {
    width: max-content;
    min-width: 100%;
    border-collapse: separate;
    border-spacing: 0;
  }

  /* Make the header sticky */
  .table thead {
    position: sticky;
    top: 0;
    z-index: 1;
  }

  .table thead th {
    box-shadow: 0 1px 0 0 #d9d9d9;
    background-color: white;
    padding-top: 15px;
    padding-bottom: 15px;
  }

  .header-cell {
    white-space: nowrap !important;
    min-width: 100px;
  }

  .header-content {
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  .header-content i {
    font-size: 10px;
    margin-top: 2px;
  }

  .table th {
    background-color: #f8f9fa;
    padding: 8px 12px;
    font-size: 12pt;
    color: #665665;
    border-bottom: 1px solid #d9d9d9;
    text-align: left;
    height: 40px;
    vertical-align: middle;
  }

  .table td {
    padding: 8px 12px;
    font-size: 12pt;
    color: #665665;
    border-bottom: 1px solid #d9d9d9;
    white-space: nowrap;
    height: 40px;
    vertical-align: middle;
  }

  .text-right {
    text-align: right;
  }

  .edit-icon {
    text-align: center;
    color: #665665;
    width: 40px;
    min-width: 40px;
    cursor: pointer;
    transition: color 0.2s ease;
  }

  .edit-icon:hover {
    color: #2a89e6;
  }

  .table-striped tbody tr:nth-of-type(odd) {
    background-color: #f8f9fa;
  }

  /* Specific column widths */
  .header-cell[data-key='deliveryNumber'] {
    min-width: 120px;
  }
  .header-cell[data-key='purchaseDate'] {
    min-width: 100px;
  }
  .header-cell[data-key='supplierDate'] {
    min-width: 120px;
  }
  .header-cell[data-key='supplier'] {
    min-width: 120px;
  }
  .header-cell[data-key='storeName'] {
    min-width: 150px;
  }
  .header-cell[data-key='typeCount'] {
    min-width: 80px;
  }
  .header-cell[data-key='quantity'] {
    min-width: 80px;
  }
  .header-cell[data-key='price'] {
    min-width: 120px;
  }
  .header-cell[data-key='importStaff'] {
    min-width: 100px;
  }
  .header-cell[data-key='registerStaff'] {
    min-width: 100px;
  }
  .header-cell[data-key='purchaseType'] {
    min-width: 100px;
  }
  .header-cell[data-key='documentStatus'] {
    min-width: 120px;
  }
  .header-cell[data-key='processMethod'] {
    min-width: 120px;
  }
  /* Detail view specific columns */
  .header-cell[data-key='productType'] {
    min-width: 100px;
  }
  .header-cell[data-key='productCode'] {
    min-width: 120px;
  }
  .header-cell[data-key='productName'] {
    min-width: 250px;
  }
  .header-cell[data-key='serialNumber'] {
    min-width: 150px;
  }

  .back-button-container {
    margin-top: auto;
    display: flex;
    justify-content: flex-end;
    padding-top: 20px;
  }

  .back-button {
    background-color: #999999;
    color: white;
    border: none;
    padding: 8px 24px;
    border-radius: 4px;
    cursor: pointer;
  }

  /* Loading indicator styles */
  .loading-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 200px;
    width: 100%;
  }

  .loading-text {
    margin-top: 15px;
    color: #665665;
    font-size: 12pt;
  }

  .spinner-border {
    width: 3rem;
    height: 3rem;
    color: #2a89e6 !important;
  }

  .error-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 200px;
    width: 100%;
  }

  .error-icon {
    font-size: 40px;
    color: #dc3545;
    margin-bottom: 10px;
  }

  .error-text {
    color: #dc3545;
    font-size: 12pt;
  }

  .empty-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 200px;
    width: 100%;
  }

  .empty-icon {
    font-size: 40px;
    color: #6c757d;
    margin-bottom: 10px;
  }

  .empty-text {
    color: #6c757d;
    font-size: 12pt;
  }
</style>
