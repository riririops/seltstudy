# seltstudy (Self Study Reservation)

軽量な自習室予約アプリケーションです。ローカルの XAMPP 上で動作するシンプルな PHP + PDO (MySQL) 構成を想定しています。  

---  


## 概要
- ユーザーがログインして席を予約できます。
- 予約は日付単位と時間帯（start/end）どちらも扱えるように実装済みです（DB スキーマによって挙動が切り替わります）。
- Bootstrap を利用してフロントエンドの見た目を整えています（CDN を使用）。  

---  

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

---  


## インストール / 起動（ローカル XAMPP での手順）
1. このリポジトリを `htdocs/seltstudy` として配置します。
2. XAMPP の Apache と MySQL を起動します。
3. ブラウザで `http://localhost/seltstudy/` にアクセスします。

必要な初期データやユーザー登録は `register.php` から行えます（初回はユーザーを作成してください）。  

---  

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

---  

## 開発メモ / 変更履歴
- ヘッダーとフッターに Bootstrap を導入し、`public/css/style.css` で一部上書きしています。
- ビュー（ログイン、席一覧、予約フォーム、予約一覧）を Bootstrap ベースで修正しました。
- 予約処理は `reserve.php` と `public/src/controllers/ReservationController.php` の両方で時間帯・日付の両対応をしています（移行期間を想定）。  

---  

## 今後の展望  

### 1  
Laravel へ移行

### 2  
見た目（CSS / UX）の強化  

## 感想・学習内容

本プロジェクトは、データベースを用いた初めてのWebアプリケーション実装でした。  
特に、PHP側の処理とデータベースの状態を正しく同期させる部分に苦労しました。

SQLの実行結果と画面表示が一致しない問題や、意図しないデータ更新が発生する場面があり、  
原因を一つずつ切り分けながらデバッグを行いました。

その過程で、

- SQLクエリの動作確認方法
- データベース設計の重要性
- エラーメッセージの読み取り方

を実践的に学ぶことができました。

単に機能を実装するだけでなく、「データの流れを理解すること」の重要性を強く実感しました。


