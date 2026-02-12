# seltstudy (Self Study Reservation)

軽量な自習室予約アプリケーションです。ローカルの XAMPP 上で動作するシンプルな PHP + PDO (MySQL) 構成を想定しています。

## 概要
- ユーザーがログインして席を予約できます。
- 予約は日付単位と時間帯（start/end）どちらも扱えるように実装済みです（DB スキーマによって挙動が切り替わります）。
- Bootstrap を利用してフロントエンドの見た目を整えています（CDN を使用）。

## 目次
- 要件
- インストール / 起動手順
- データベース（重要）
- 主要ファイル構成
- よくある問題と対処
- 開発メモ

---

## 要件
- PHP 7.4 以上（推奨）
- MySQL（MariaDB）
- XAMPP（ローカルで簡単に試す場合）

## インストール / 起動（ローカル XAMPP での手順）
1. このリポジトリを `htdocs/seltstudy` として配置します。
2. XAMPP の Apache と MySQL を起動します。
3. ブラウザで `http://localhost/seltstudy/` にアクセスします。

必要な初期データやユーザー登録は `register.php` から行えます（初回はユーザーを作成してください）。

## 主要ファイル
- `index.php` — トップページ（ルーティング簡易版）
- `login.php`, `logout.php`, `register.php` — 認証関連
- `reserve.php` — 予約フォーム表示（GET）と登録処理（POST）を扱う（start/end または reserved_date をサポート）
- `seats.php` — 席一覧（ビューは `public/src/views/seat_view.php`）
- `my_reservations.php` — ユーザーの予約一覧（表示とキャンセル）
- `public/src/views/` — 共通のヘッダー/フッターやビュー
- `public/css/style.css` — 追加のカスタム CSS
- `config/db.php` — DB 接続設定
- `auth_check.php`, `public/src/helpers/auth.php` — ログインチェッカー等

## よくある問題と対処
- 「Unknown column 'start'」など SQL エラーが出る場合:
  - DB に `start` / `end` カラムが存在するか確認してください。存在しない場合は上の ALTER 文で追加するか、日付ベース運用に合わせてください。
- 予約後に一覧が空のまま戻る／時間が `1970/01/01` のように出る:
  - これは日時が正しく保存されていない（NULL や空文字が入っている）ケースが考えられます。フォームの `start`/`end` が送信されているか、Network タブで Form Data を確認してください。

## 開発メモ / 変更履歴
- ヘッダーとフッターに Bootstrap を導入し、`public/css/style.css` で一部上書きしています。
- ビュー（ログイン、席一覧、予約フォーム、予約一覧）を Bootstrap ベースで修正しました。
- 予約処理は `reserve.php` と `public/src/controllers/ReservationController.php` の両方で時間帯・日付の両対応をしています（移行期間を想定）。

## 今後の展望
このプロジェクトをより堅牢で拡張しやすくするための中長期的な方針をまとめます。優先度に応じて段階的に移行・強化してください。

### 1  
Laravel へ移行

### 2  
見た目（CSS / UX）の強化



