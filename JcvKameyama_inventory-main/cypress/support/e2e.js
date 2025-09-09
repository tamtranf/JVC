// Import commands.js using ES2015 syntax:
import './commands'
import '@testing-library/cypress/add-commands'

// グローバル変数の定義
// eslint-disable-next-line no-unused-vars
/* global Cypress, cy, describe, it, beforeEach, window */

// Alternatively you can use CommonJS syntax:
// require('./commands')

// Hide XHR requests from command log
const app = window.top
if (app) {
  app.console.log = () => {}
}

// カスタムコマンドの定義
Cypress.Commands.add('login', () => {
  // ログイン処理を実装
  cy.visit('/')
  cy.wait(1000)

  // 運営法人を選択
  cy.get('[data-cy="company-select"]', { timeout: 10000 }).select('テスト運営法人1')
  cy.wait(200)

  // 店舗を選択
  cy.get('[data-cy="store-select"]').select('ドコモショップ東京店')
  cy.wait(200)

  // 仕入れボタンをクリック
  cy.get('a[href="/shire"]').click()
  cy.wait(200)

  // ログインモーダルが表示されることを確認
  cy.get('.modal', { timeout: 10000 }).should('be.visible')

  // 担当者を選択
  cy.get('[data-cy="tanto-select"]').first().select('Admin')

  // パスワードを入力
  cy.get('input[type="password"]').type('1234')

  // ログインボタンをクリック
  cy.contains('button', 'ログイン').click()
  cy.wait(200)
})

// 仕入れ関連のカスタムコマンド
Cypress.Commands.add('navigateToShire', () => {
  cy.visit('/shire')
  cy.wait(2000)
})

Cypress.Commands.add('navigateToManualInput', () => {
  cy.visit('/shire/manual')
  cy.wait(2000)
})

Cypress.on('window:before:load', (win) => {
  // Add meta tags for UTF-8 if they don't exist
  if (!win.document.querySelector('meta[charset="UTF-8"]')) {
    const meta = win.document.createElement('meta')
    meta.setAttribute('charset', 'UTF-8')
    win.document.head.appendChild(meta)
  }

  // Force Content-Type header via service worker if possible
  if (win.navigator.serviceWorker) {
    // Register a service worker to intercept requests and add proper headers
    const swCode = `
      self.addEventListener('fetch', event => {
        event.respondWith(
          fetch(event.request).then(response => {
            const newHeaders = new Headers(response.headers);
            newHeaders.set('Content-Type', 'text/html; charset=UTF-8');
            return new Response(response.body, {
              status: response.status,
              statusText: response.statusText,
              headers: newHeaders
            });
          })
        );
      });
    `

    const blob = new Blob([swCode], { type: 'application/javascript' })
    const url = URL.createObjectURL(blob)
    win.navigator.serviceWorker.register(url).catch(() => {})
  }
})
