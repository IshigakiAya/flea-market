# coachtech フリマ

## 環境構築

### 1. プロジェクトをクローン

リポジトリをクローンし、プロジェクトディレクトリに移動します。

```bash
git clone git@github.com:IshigakiAya/practice-project-flea-market.git
cd practice-project-flea-market
```

### 2. .env ファイル作成

```bash
cp src/.env.example src/.env
```

### 3. 初期セットアップ

以下のコマンドで、Docker コンテナの起動・Composer の依存関係インストール・Laravel のキー生成・マイグレーションとシーディングを自動で行います。

```bash
make init
```

### **Stripe 決済機能の設定**

本アプリは Stripe を用いて商品購入の決済画面に遷移します。

1. **Stripe API キーの設定**

   [Stripe ダッシュボード](https://dashboard.stripe.com/test/dashboard)で開発用 API キーを取得

   - 公開可能キー（Publishable key）
   - シークレットキー（Secret key）

2. **.env に記入**

```env
STRIPE_KEY={Stripe公開可能キー}
STRIPE_SECRET={Stripeシークレットキー}
```

3. **Stripe PHP ライブラリのインストール**

```bash
composer require stripe/stripe-php
```

4. **設定の反映**

```bash
php artisan config:clear
php artisan cache:clear
```

## メール認証機能（MailHog の使用）

メール認証機能に MailHog を使用しています。

- 認証誘導画面の「認証はこちら」ボタンを押すと、MailHog の [Web UI](http://localhost:8025)に遷移し、受信メールを確認できます。
- MailHog のコンテナは、make init (内部で docker compose up -d を実行) の際に自動的に起動されます。
- 差出人メールアドレスは .env ファイルに以下のように設定してください。

```env
MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=example@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

## テーブル仕様

### users テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | bigint | ◯ |  | ◯ |  |
| name | varchar(255) |  |  | ◯ |  |
| email | varchar(255) |  | ◯ | ◯ |  |
| password | varchar(255) |  |  | ◯ |  |
| profile_image | varchar(255) |  |  |  |  |
| remember_token | varchar(255) |  |  |  |  |
| email_verified_at | timestamp |  |  |  |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### items テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | bigint | ◯ |  | ◯ |  |
| user_id | bigint |  |  | ◯ | ◯ |
| name | varchar(255) |  |  | ◯ |  |
| brand | varchar(255) |  |  |  |  |
| price | integer |  |  | ◯ |  |
| description | varchar(255) |  |  | ◯ |  |
| condition | varchar(255) |  |  | ◯ |  |
| image | varchar(255) |  |  | ◯ |  |
| status | varchar(255) |  |  | ◯ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### categories テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | bigint | ◯ |  | ◯ |  |
| name | varchar(255) |  |  | ◯ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### category_item テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| item_id | bigint | ◯ |  | ◯ | ◯ |
| category_id | bigint | ◯ |  | ◯ | ◯ |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### likes テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| user_id | bigint | ◯ |  | ◯ | ◯ |
| item_id | bigint | ◯ |  | ◯ | ◯ |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### purchases テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | bigint | ◯ |  | ◯ |  |
| user_id | bigint |  |  | ◯ | ◯ |
| item_id | bigint |  |  | ◯ | ◯ |
| address_id | bigint |  |  | ◯ | ◯ |
| payment_method | varchar(255) |  |  | ◯ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### addresses テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | bigint | ◯ |  | ◯ |  |
| user_id | bigint |  |  | ◯ | ◯ |
| postal_code | varchar(8) |  |  | ◯ |  |
| address | varchar(255) |  |  | ◯ |  |
| building | varchar(255) |  |  |  |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### comments テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | bigint | ◯ |  | ◯ |  |
| user_id | bigint |  |  | ◯ | ◯ |
| item_id | bigint |  |  | ◯ | ◯ |
| comment | varchar(255) |  |  | ◯ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### chats テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | bigint | ◯ |  | ◯ |  |
| purchase_id | bigint |  |  | ◯ | ◯ |
| sender_id | bigint |  |  | ◯ | ◯ |
| chat_message | text |  |  | ◯ |  |
| chat_image | varchar(255) |  |  |  |  |
| is_read | boolean |  |  | ◯ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |
| deleted_at | timestamp |  |  |  |  |

### ratings テーブル

| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | bigint | ◯ |  | ◯ |  |
| purchase_id | bigint |  | (purchase_id, reviewer_id) | ◯ | ◯ |
| reviewer_id | bigint |  | (purchase_id, reviewer_id) | ◯ | ◯ |
| reviewee_id | bigint |  |  | ◯ | ◯ |
| score | tinyint |  |  | ◯ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

## ER 図

![ER図](er.png)

## 使用技術（実行環境）

- php 8.3
- Laravel 8.83.29
- MySQL 8.0.26
- nginx 1.21.1
- Font Awesome 6.5.2
- JavaScript

## 開発環境 URL

- 会員登録画面：http://localhost/register
- ログイン画面：http://localhost/login
- phpMyAdmin：http://localhost:8080/
- MailHog：http://localhost:8025/

### テストユーザー情報

ログインには以下のアカウントを使用してください。

| ユーザー名 | メールアドレス    | パスワード | 備考   |
| :--------- | :---------------- | :--------- | :----- |
| Test User1 | test@example.com  | user1234   | 出品商品: CO01〜CO05 |
| Test User2 | test2@example.com | user1234   | 出品商品: CO06〜CO10 |
| Test User3 | test3@example.com | user1234   |  |

## PHPUnit によるテスト

### 1. テスト環境の準備

テスト用データベースを `MySQL` コンテナ上に作成します。

```bash
docker compose exec -it mysql \
  mysql -u root -p \
  -e "CREATE DATABASE IF NOT EXISTS test_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
# パスワードは root と入力

```

### 2. .env.testing の作成

`.env.testing` は Laravel が自動で読み込みます。（リポジトリ内に同梱済み）

### 3. 設定キャッシュをクリア

```bash
docker compose exec php php artisan config:clear
docker compose exec php php artisan optimize:clear
```

### 4. マイグレーション & シーディング（testing 環境）

```bash
docker compose exec php php artisan migrate:fresh --seed --env=testing
```

### 5. テスト実行

以下のコマンドを実行し、テストを実行します。

```bash
docker compose exec php php artisan test
```
