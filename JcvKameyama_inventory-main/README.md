# JcvKameyama_inventory

For the english version, please see the `README-en.md` file.

## Docker を使用して開発環境を起動する

1 - クローンした場所でターミナルを開き、実行してください：

```bash
.\development\start-docker.bat
```

2 - Docker Desktop で、コンテナが実行中であることを確認してください。実行されていない場合は起動してください。

3 - コンテナにアタッチする

```bash
.\development\attach.bat
# または development フォルダにいる場合は実行：
.\attach.bat
```

4 - コンテナ内でインストールを完了してください。初回のみ実行してください。

```bash

# .env.dockerlocal ファイルを .env にコピー
cp .env.dockerlocal .env

# 依存関係をインストール
dev-tools install

# データベースをマイグレートしてデータをシード
php artisan migrate --force --seed

```

5 - Vue 開発サーバーを実行してください。

```bash
npm run dev
```

6 - アプリケーションにアクセス：http://localhost:8090

7 - データベース管理画面にアクセス：http://localhost:8091

- サーバー: jcv_kameyama_inventory_mysql
- ユーザー名: root
- パスワード: admin

8 - コードを変更する場合

コードを変更する場合は、VSCode（または同様のエディタ）で変更し、`npm run dev` コマンドを実行している場所で `r+Enter` を押すとページがリロードされます。

## ローカルマシンを使用する

より良いパフォーマンスのために、ローカルマシンを使用して開発環境を実行することもできます。または両方の組み合わせを作成することもできます。例えば、MySQL をコンテナで実行し、残りをローカルマシンで実行する場合などです。
