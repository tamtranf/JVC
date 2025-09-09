import { defineConfig } from 'cypress'

export default defineConfig({
  e2e: {
    baseUrl: process.env.CYPRESS_BASE_URL || 'http://localhost',
    supportFile: 'cypress/support/e2e.js',
    specPattern: 'cypress/e2e/**/*.cy.{js,jsx,ts,tsx}',
    video: true,
    screenshotOnRunFailure: true,
    viewportWidth: 1280,
    viewportHeight: 720,
    // eslint-disable-next-line no-unused-vars
    setupNodeEvents(on, config) {
      on('before:browser:launch', (browser, launchOptions) => {
        if (browser.family === 'electron') {
          launchOptions.preferences.defaultEncoding = 'UTF-8'
          launchOptions.args.push('--lang=ja')
          launchOptions.env.LANG = 'ja_JP.UTF-8'
          launchOptions.env.LC_ALL = 'ja_JP.UTF-8'
        }
        return launchOptions
      })
    },
    // Docker環境でのテスト実行用の設定
    chromeWebSecurity: false,
    experimentalModifyObstructiveThirdPartyCode: true,
    // ヘッドレスモードの設定
    headless: false,
    // テスト実行時の設定
    retries: {
      runMode: 2,
      openMode: 0
    },
    // タイムアウト設定
    defaultCommandTimeout: 10000,
    pageLoadTimeout: 30000,
    requestTimeout: 10000,
    responseTimeout: 30000
  }
})
