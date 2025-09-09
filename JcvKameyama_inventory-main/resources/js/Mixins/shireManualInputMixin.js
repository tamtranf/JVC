import moment from 'moment'

const ManualInputConstants = {
  SESSION_STORAGE_KEY: 'shire_manual_input_products',
  DEVICE_CLASSIFICATION_SIM: 2,
  DEVICE_CLASSIFICATION_TERMINAL: 1,
  DEVICE_CLASSIFICATION_OTHER: 0
}

const ManualInputSession = {
  orderDetail: {
    keiyakuId: '',
    companyName: '',
    companyCode: '',
    storeName: '',
    storeCode: '',
    deliveryNumber: '',
    purchaseDate: '',
    processingDate: '',
    supplier: 'default',
    supplierOverride: false
  },
  productList: [
    {
      productCode: '',
      productName: '',
      unitPrice: '',
      quantity: 1,
      serialCount: 0,
      tanmatsu_handan: -1,
      serialNumbers: [],
      error: false,
      errorMessage: ''
    }
  ]
}

function getPreviousBusinessDay(date = moment()) {
  let prevDay = moment(date).subtract(1, 'day')

  // If it's Sunday, go back to Friday
  if (prevDay.weekday() === 0) {
    prevDay.subtract(2, 'days')
  }
  // If it's Saturday, go back to Friday
  else if (prevDay.weekday() === 6) {
    prevDay.subtract(1, 'days')
  }

  return prevDay.format('YYYY-MM-DD')
}

function resetSession() {
  // load the local storage
  const localSession = localStorage.getItem('selected_company')
  if (localSession) {
    const company = JSON.parse(localSession)
    ManualInputSession.orderDetail.keiyakuId = company?.company?.keiyaku_id || ''
    ManualInputSession.orderDetail.companyName = company?.company?.hojin_mei || ''
    ManualInputSession.orderDetail.companyCode = company?.company?.unei_hojin_code || ''
    ManualInputSession.orderDetail.storeName = company?.store?.tenpo_meisho || ''
    ManualInputSession.orderDetail.storeCode = company?.store?.tenpo_code || ''
    ManualInputSession.orderDetail.purchaseDate = moment().format('YYYY-MM-DD')
    ManualInputSession.orderDetail.processingDate = getPreviousBusinessDay(
      moment().format('YYYY-MM-DD')
    )
    sessionStorage.setItem(
      ManualInputConstants.SESSION_STORAGE_KEY,
      JSON.stringify(ManualInputSession)
    )
  } else {
    sessionStorage.removeItem(ManualInputConstants.SESSION_STORAGE_KEY)
  }
  return null
}

export { ManualInputConstants, ManualInputSession, resetSession }
