// グローバル変数の定義
// eslint-disable-next-line no-unused-vars
/* global Cypress, cy, describe, it, beforeEach, window */

describe('仕入れ機能', () => {
  beforeEach(() => {
    // ログイン処理を実行
    cy.login()
    cy.wait(300)

    // 仕入れページに遷移
    cy.visit('/shire')
    cy.wait(1000)
  })

  it('Add a new record', () => {
    // 仕入処理方法選択画面の表示確認
    cy.contains('仕入処理方法を選択してください。', { timeout: 10000 }).should('exist')

    // 手入力カードの選択
    cy.contains('手入力', { timeout: 10000 }).should('exist')
    cy.get('[data-cy="shire-method-card-manual"]').click()
    cy.wait(200)
    cy.contains('店舗名', { timeout: 10000 }).should('exist')

    // 納品書番号の生成と入力
    const now = new Date().getTime()
    const number20 = 'N' + now.toString().padStart(19, '2')
    const number30 = 'N' + now.toString().padStart(29, '3')
    cy.get('[data-cy="delivery-note-number-input"]').type(`TEST-${now}`)
    cy.contains('次へ', { timeout: 10000 }).click()
    cy.wait(200)

    // 商品コード入力画面の表示確認
    cy.contains(
      '商品コード・数量を入力してください。製造番号は入力・参照ボタンより入力してください。',
      { timeout: 10000 }
    ).should('exist')

    // 商品コードの入力
    cy.get('[data-cy="product-code-input-0"]').type('1000{ENTER}')
    cy.get('[data-cy="product-code-input-1"]').type('1001{ENTER}')
    cy.get('[data-cy="product-code-input-2"]').type('1002{ENTER}')

    // 次へボタンの無効状態確認
    cy.get('[data-cy="manual-input-step2-next-btn"]').should('have.class', 'disabled')

    // 1つ目の商品のシリアル番号入力
    cy.get('[data-cy="product-serial-input-0"]').click()
    cy.wait(200)
    cy.get('[data-cy="step3-product-serial-input-0"]').type(number20)
    cy.get('[data-cy="step3-save-btn"]', { timeout: 10000 }).click()

    // 2つ目の商品のシリアル番号入力
    cy.get('[data-cy="product-serial-input-1"]').click()
    cy.wait(200)
    cy.get('[data-cy="step3-product-serial-input-0"]').type(number30)
    cy.get('[data-cy="step3-save-btn"]', { timeout: 10000 }).click()

    // 次へボタンの有効化確認とクリック
    cy.wait(200)
    cy.get('[data-cy="manual-input-step2-next-btn"]').should('not.have.class', 'disabled')
    cy.get('[data-cy="manual-input-step2-next-btn"]').click()
    cy.wait(200)

    // 確認画面での商品情報の表示確認
    cy.get('[data-cy="step4-product-code-0"]').should('have.text', '1000')
    cy.get('[data-cy="step4-product-name-0"]').should('have.text', 'テスト商品1000')
    cy.get('[data-cy="step4-product-code-1"]').should('have.text', '1001')
    cy.get('[data-cy="step4-product-name-1"]').should('have.text', 'テスト商品1001')
    cy.get('[data-cy="step4-product-code-2"]').should('have.text', '1002')
    cy.get('[data-cy="step4-product-name-2"]').should('have.text', 'テスト商品1002')

    // 仕入先と納品書番号の確認
    cy.get('[data-cy="step4-supplier-input"]').should('have.value', 'デフォルト')
    cy.get('[data-cy="step4-delivery-number-input"]').should('have.value', `TEST-${now}`)
    cy.wait(500)
    cy.get('[data-cy="step4-save-btn"]').should('not.have.class', 'disabled')
    cy.get('[data-cy="step4-save-btn"]').click()
    cy.wait(100)
    cy.get('[data-cy="alert-modal-confirm-btn"]', { timeout: 10000 }).click()
    cy.wait(1000)
  })

  it('Check records history', () => {
    // メイン画面の要素表示確認
    cy.contains('仕入処理方法を選択してください。', { timeout: 10000 }).should('exist')
    cy.contains('仕入一覧', { timeout: 10000 }).should('exist')

    // 仕入一覧カードの選択
    cy.get('[data-cy="shire-method-card-list"]').click()

    // 仕入一覧画面の表示確認
    cy.contains('仕入処理一覧', { timeout: 10000 }).should('exist')

    // サマリーセクションの表示確認
    cy.get('[data-cy="summary-type-count"]').should('exist')
    cy.get('[data-cy="summary-quantity"]').should('exist')
    cy.get('[data-cy="summary-price"]').should('exist')

    // フィルターセクションの表示確認
    cy.contains('今月の仕入一覧').should('exist')
    cy.contains('抽出').should('exist')
    cy.contains('仕入日').should('exist')

    // テーブル行の存在確認
    cy.get('tbody tr').should('have.length.at.least', 1)

    // 最初の行の詳細要素確認
    cy.get('tbody tr')
      .first()
      .invoke('attr', 'data-cy')
      .then((rowId) => {
        // 行内の各セルの表示確認
        cy.get(`[data-cy="delivery-number-${rowId}"]`).should('exist')
        cy.get(`[data-cy="purchase-date-${rowId}"]`).should('exist')
        cy.get(`[data-cy="supplier-${rowId}"]`).should('exist')
      })

    // リストビューの切り替えテスト
    cy.get('[data-cy="list-view-btn"]').click()
    cy.wait(1000)
    // リストビューの列数確認（13列 + 編集アイコン）
    cy.get('thead th').should('have.length', 14)

    // 詳細ビューの切り替えテスト
    cy.get('[data-cy="detail-view-btn"]').click()
    cy.wait(1000)
    // 詳細ビューの列数確認（17列 + 編集アイコン）
    cy.get('thead th').should('have.length', 18)

    // リストビューに戻す
    cy.get('[data-cy="list-view-btn"]').click()
    cy.wait(1000)
    cy.get('thead th').should('have.length', 14)
  })

  it.skip('仕入れ一覧ページが正しく表示される', () => {
    // メインコンテンツの存在を確認
    cy.get('.container-fluid').should('exist')

    // 仕入れ一覧のテーブルが表示されることを確認
    cy.get('table').should('exist')

    // テーブルのヘッダーが正しく表示されることを確認
    cy.get('th').should('have.length.at.least', 1)
  })

  it.skip('手動入力ページに遷移できる', () => {
    cy.contains('手入力').click()
    cy.url().should('include', '/shire/manual')
    cy.wait(2000)
  })

  it.skip('手動入力ステップ1で商品コードを入力できる', () => {
    // 手入力ページに遷移
    cy.contains('手入力').click()
    cy.wait(2000)

    // 店舗名が表示されることを確認
    cy.get('input[type="text"]').first().should('exist')

    // 納品書番号を入力
    cy.get('input[type="text"]').eq(1).type('TEST001')

    // 次へボタンをクリック
    cy.contains('次へ').click()
    cy.wait(2000)
  })

  it.skip('手動入力ステップ2で商品情報を入力できる', () => {
    // 手入力ページに遷移
    cy.contains('手入力').click()
    cy.wait(2000)

    // 納品書番号を入力
    cy.get('input[type="text"]').eq(1).type('TEST001')

    // 次へボタンをクリック
    cy.contains('次へ').click()
    cy.wait(2000)

    // 商品コードを入力
    cy.get('input[type="text"]').first().type('TEST001')
    cy.wait(2000)

    // 数量を入力
    cy.get('input[type="text"]').eq(2).type('10')

    // 次へボタンをクリック
    cy.contains('次へ').click()
    cy.wait(2000)
  })

  it.skip('手動入力ステップ3でシリアル番号を入力できる', () => {
    // 手入力ページに遷移
    cy.contains('手入力').click()
    cy.wait(2000)

    // 納品書番号を入力
    cy.get('input[type="text"]').eq(1).type('TEST001')

    // 次へボタンをクリック
    cy.contains('次へ').click()
    cy.wait(2000)

    // 商品コードを入力
    cy.get('input[type="text"]').first().type('TEST001')
    cy.wait(2000)

    // 数量を入力
    cy.get('input[type="text"]').eq(2).type('10')

    // 次へボタンをクリック
    cy.contains('次へ').click()
    cy.wait(2000)

    // シリアル番号を入力
    cy.get('input[type="text"]').first().type('SN001')

    // 次へボタンをクリック
    cy.contains('次へ').click()
    cy.wait(2000)
  })

  it.skip('手動入力ステップ4で確認と保存ができる', () => {
    // 手入力ページに遷移
    cy.contains('手入力').click()
    cy.wait(2000)

    // 納品書番号を入力
    cy.get('input[type="text"]').eq(1).type('TEST001')

    // 次へボタンをクリック
    cy.contains('次へ').click()
    cy.wait(2000)

    // 商品コードを入力
    cy.get('input[type="text"]').first().type('TEST001')
    cy.wait(2000)

    // 数量を入力
    cy.get('input[type="text"]').eq(2).type('10')

    // 次へボタンをクリック
    cy.contains('次へ').click()
    cy.wait(2000)

    // シリアル番号を入力
    cy.get('input[type="text"]').first().type('SN001')

    // 次へボタンをクリック
    cy.contains('次へ').click()
    cy.wait(2000)

    // 登録ボタンをクリック
    cy.contains('登録').click()
    cy.wait(2000)

    // 登録完了のメッセージが表示されることを確認
    cy.contains('登録が完了しました').should('exist')
  })
})
