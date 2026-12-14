# あなた(の)次第(Your agenda)

## 概要
青年会議所(JC)の委員会運営を楽にするWebサービス。
委員会組織ごとに契約し、会議・次第・メンバー・資料を一元管理できる。
アップロードしたZipファイル内のHTML議案(gian.htm)や、PDF・画像単体の
議案ファイルをURLひとつで共有できる。
サービス名の由来: 「議題(agenda)はあなた次第」

## ブランディング
- APP_NAME: あなた(の)次第(カッコ書きのまま画面に表示する。ロゴ・タイトル・
  法的文書名・コピーライト等、サービス名そのものを指す箇所はすべてこの表記に
  統一する)
- 「すべては、あなた次第。」「議題を決めるのも、進めるのも――あなた次第です。」
  等、次第(agenda/〜次第)の語呂合わせを使ったキャッチコピー文は、
  サービス名の表記変更後も「あなた次第」のまま維持する(「あなた(の)次第」に
  すると語呂合わせが崩れるため、意図的に区別している)
- 英語表記: Your agenda
- ログイン画面・ヘッダー・LPにサービス名を表示する
- ブランドマーク(`x-brand-mark`、次第の書類としおりをかたどったアイコン)を
  favicon(`public/favicon.svg`、`favicon.ico`、`apple-touch-icon.png`)にも
  使用する。SVGラスタライズツールがサーバー環境に無いため、GDのプリミティブ
  (矩形・楕円・多角形)で同モチーフを直接描画して生成した
  (`resources/views/layouts/_favicon.blade.php`を各レイアウトの
  `<head>`でtheme-initと一緒にincludeする)

## 現在の進捗
- 実装の推奨順序 1〜8 まですべて完了(詳細は下記「実装の推奨順序」参照)
- 実装の推奨順序 1〜4 まで完了:
  1. organizations / role / マルチテナント基盤
  2. メンバー管理 + 誕生日抽出(CSV一括登録・エクスポート込み)
  3. 会議管理 + 次第(agenda_items) + Zip議案リンク
  4. ダッシュボード4ペイン(カレンダー埋め込み含む)
     - 前倒しでmaterials(資料置き場)のCRUD一式と、基本設定(組織名・
       ヘッダー画像・GoogleカレンダーID)の最小実装も完了させた
       (次第の一括ダウンロード機能はStep6で別途実装する)
- 5(資料置き場)・6(基本設定)も完了:
  - 5は4の前倒し実装で完了済み
  - 6: 次第の一括ダウンロード(会議ごとにZip議案の中身も含めて圧縮)、
    オブザーブユーザー管理(作成・ログインID/パスワード変更・削除)、
    ダッシュボードのペイン表示オンオフ、UIのダーク/ライトモード
    手動切り替え(tailwind darkMode:'class' + localStorage永続)を実装
- 上記に加え、進捗ログ未記載のまま以下も実装済み:
  - 役職管理(positions テーブル・CRUD、メンバーへの紐付け、ナビ「役職管理」)
  - 次第(agenda_items)の親子構造(1階層のみ、parent_id)と、
    Member未登録でも担当者名を自由入力できる assignee_name
  - 議案アップロードはZipだけでなく、PDF・画像(jpg/png/gif/webp)単体の
    直接アップロードにも対応(ファイル名がgian.htmでなくても開ける)
  - 会議に終了日時(ends_at)を追加(開始のみだったheld_atに加えて設定可能)
  - ダッシュボードの会議一覧ペインに開催場所を表示
  - 議案ファイル(sites)・資料(materials)のアップロードにプログレスバーを表示
    (XHRで送信し進捗を表示、レスポンスはそのまま画面に差し替えるため
    サーバー側のリダイレクト/バリデーションエラー表示はそのまま機能する)
  - 次第作成画面で、他の会議の次第(トップレベル項目+子項目)を選んで
    コピーする機能(会議専用の議案ファイル(sites)のリンクはコピーしないが、
    組織内共有の資料(materials)のリンクはコピーする)
  - 次第の議案データのリンク先に、この会議専用の議案ファイル(sites)だけ
    でなく、組織内で共有されている資料置き場(materials)のデータも選べる
    ように変更(下記「データ構造」のagenda_itemsを参照)
  - 議案ファイル(sites)・資料(materials)ともに、アップロード済みファイルの
    中身だけを差し替える機能(id・URL・次第からのリンクは維持したまま)
  - オブザーブユーザーのナビに「会議一覧」「メンバー一覧」を追加
    (meetings.index / members.index を一般ユーザーと共有し、
    作成・編集・削除・CSV入出力のUIのみ@can('manage')で隠す)
  - ストレージ容量制限(下記「ストレージ容量」参照)と、基本設定画面での
    使用量表示
  - 管理者アカウント(super_admin)による管理者パネル
    (下記「管理者パネル」参照)
- 7(LP+組織登録フロー)も完了:
  - resources/views/welcome.blade.php を全面刷新し、`/lp`ルートで公開
    (未ログイン時の`/`は引き続き`/login`へ自動リダイレクトするため、
    LPへは`/lp`で個別にアクセスする形。トップイメージはブラウザ枠付き
    スクリーンショットではなく写真/イラスト向けのプレースホルダー画像)
  - `/register`を再有効化し、組織作成+一般ユーザー作成をDBトランザクション
    でセットで行うフローを新設(RegisteredUserController、組織名入力欄を
    追加)。登録後は自動ログインしてダッシュボードへ
- 上記に加え、進捗ログ未記載のまま以下も実装済み(このセッションで追加):
  - メンバープロフィール画面(`members.show`、名刺風デザイン)。メンバー
    一覧から行クリックで遷移。一覧は表形式/カード形式をAlpineの
    storeで切り替え可能(localStorageに保持)。プロフィール画面には
    前後のメンバーへ移動するリンクがあり、対応ブラウザではView
    Transitions APIでカードがめくれるアニメーションが入る
  - 会議一覧・メンバー一覧は行全体をクリックすると詳細画面に遷移する
    (編集・削除ボタン領域はx-on:click.stopで行クリックと分離)
  - 次第(会議詳細)画面に印刷ボタンを追加。印刷時はナビ・ヘッダー画像・
    操作ボタンを隠し、次第シートを白黒・A4基準の配色に切り替える
    (resources/css/app.cssの`.print-hidden`/`.print-sheet`)
  - 次第の外部公開共有リンク(下記「次第の公開共有リンク」参照)
  - 案内文作成機能(下記「案内文作成」参照): PDF/メール/LINEの3種類を
    会議情報から自動生成し、手直しして保存できる
  - 会議の管理画面を「会議情報編集」(`meetings.edit`)と「次第編集」
    (`meetings.agenda`、議案ファイル・過去の次第からコピー・次第項目の
    管理)の2画面に分割
  - 会議に開催場所の住所・地図URL・懇親会/2次会情報・推奨ホテル情報を
    追加(案内文のプレースホルダーとして利用)
  - オブザーブユーザーは自分自身のプロフィール編集画面(Breeze標準の
    `/profile`)にアクセスできないようにルート・ナビ両方でガード
    (`can:manage`ミドルウェア配下に移動)
- 上記に加え、進捗ログ未記載のまま以下も実装済み(さらに別セッションで追加):
  - 管理者パネル(`/admin`)へのBasic認証によるアクセス制限
    (`ADMIN_BASIC_AUTH_USERNAME`/`PASSWORD`、両方設定時のみ有効。
    `admin.basic_auth`ミドルウェア、`auth`より先に実行されるよう
    優先度リストに追加)
  - super_adminアカウントの二段階認証(TOTP、pragmarx/google2fa)と
    ログイン失敗10回でのアカウントロック(30分、自動解除)。初回ログイン時に
    QRコードでのセットアップを強制し、リカバリーコードを1回だけ表示する。
    `php artisan admin:reset-two-factor {email}`で紛失時にリセット可能
  - 一般/オブザーブユーザー向けの「お問い合わせ」機能(問い合わせ・不具合
    報告・機能要望の3種、ナビ右側のアイコンからモーダルで送信)と、
    管理者パネルでの一覧・フィルタ(状態/種類/組織/キーワード)・
    対応済みトグル(`inquiries`テーブル、`Inquiry`モデル)。送信時、
    管理者パネルを定期的に見に行かなくても新着に気づけるよう運営者へ
    メール通知する(`InquiryController::store()`→`App\Mail\
    NewInquiryReceived`)。通知先は`.env`の`INQUIRY_NOTIFICATION_EMAIL`
    (未設定なら`ERROR_ALERT_EMAIL`→`BACKUP_NOTIFICATION_EMAIL`→
    `LEGAL_CONTACT_EMAIL`の順にフォールバック、`config/inquiry.php`)。
    宛先が無い場合は何もしない
  - ブランドマーク(`x-brand-mark`)を、次第の書類としおりをかたどった
    アイコンに変更(`currentColor`で利用箇所ごとのブランドカラーに追従)
  - LP・登録画面から「青年会議所」表記を削除し、「会議運営」という
    汎用的な表現に統一(特定団体名を出さない方針)
- 8(課金)完了: Stripe + Laravel Cashierによる月額課金と、14日間の
  無料トライアル(カード登録不要)を実装。詳細は下記「契約・課金」参照
- 上記に加え、進捗ログ未記載のまま以下も実装済み:
  - 部署管理(departments テーブル・CRUD、メンバーへの紐付け、ナビ
    「部署管理」。positionsと同じマスタ管理方式)
  - 解約・トライアル終了後を「次第の閲覧専用モード」にする変更、無償提供
    モード、常設の再課金導線バナー(詳細は「契約・課金」参照)
  - 次第の個別ダウンロード(会議一覧から会議1件分だけダウンロード、
    `meetings.export`)と、一括/個別ダウンロード共通のフォルダ命名を
    開催日時ベース(`YmdHi`)に変更(詳細は「次第の一括ダウンロード・
    個別ダウンロード」参照)
  - 案内文作成画面(会議ごと)に、基本設定のデフォルト編集画面と同じ
    `>>`(右揃え)・`[改ページ]`の説明文を追記
  - 基本設定画面のカード表示順を変更(オブザーブユーザー管理を案内文の
    デフォルトより上に配置)
  - ダークモードの配色統一(下記「デザイン方針」のガイドライン参照。
    テーブルヘッダー・ドロップダウンメニュー・お問い合わせフォーム等で
    Tailwind標準のgray-*系が混入していたのをブランドトークンに統一)
  - 一般ユーザー・オブザーブユーザー向けの利用ガイド(`/help`、ナビ右側の
    ？アイコンからリンク)。ログインユーザーのロールに応じて一般向け・
    オブザーブ向けのいずれかの内容が自動的に表示される(`HelpController`、
    `resources/views/help/`。目次リンクでページ内の各セクションへ移動できる)。
    契約状態に関わらず読めるよう、can:manage・subscribedいずれの
    ミドルウェアも外している
- 上記に加え、次第編集画面(`meetings.agenda`)の操作改善と不具合修正を実施:
  - 不具合修正: 次第編集画面で議案ファイルを削除すると、ナビに無い旧画面
    (`sites.index`)へ飛ばされていたのを、会議専用の議案ファイル
    (meeting_idあり)なら次第編集画面へ戻すよう修正(`SiteController::destroy()`)。
    削除確認には、その議案ファイルにリンクしている次第項目の件数を表示する
  - 次第の追加・編集・並べ替え後も画面全体の再読み込み自体は従来どおりだが、
    `[data-preserve-scroll]`内のフォーム送信前のスクロール位置を
    sessionStorageに保存して復元する(`resources/js/app.js`)。直前に操作した
    項目はセッションの`highlightAgendaItem`で一瞬縁取り表示(`.agenda-item-highlight`)
  - 項目追加後は同じ入力欄(子項目なら同じ親の子項目追加フォーム)を開いた
    ままフォーカスし、続けて入力できる(セッションの`continueAdding`)
  - 議案ファイルのアップロード欄をドラッグ&ドロップ対応に
    (`x-file-drop-input`コンポーネント+Alpineの`fileDrop`)。タイトルは任意に
    なり、空欄ならファイル名(拡張子なし)を使う(`StoreSiteRequest::siteTitle()`)
  - アップロード時に「リンクする次第項目」を選ぶと、その項目のsite_idに直接
    紐付ける(material_idは排他のため外す)。同じ会議の次第項目IDのみ受け付ける。
    リンクの無い次第項目には「議案を追加」ボタンがあり、押すとアップロード欄で
    その項目が選択された状態になる
- 上記に加え、ナビと画面構成を整理:
  - 一般ユーザーのナビを6項目→4項目(会議管理・メンバー管理・資料管理・
    基本設定)に整理。役職・部署はナビから外し、メンバー管理画面上部の
    タブ(メンバー/役職/部署、`members/_tabs.blade.php`)から切り替える。
    ルート名(`positions.*`/`departments.*`)は変更していない
  - 会議まわりの画面(次第・次第編集・会議情報・案内文・議事録)の見出しを
    `x-meeting-header`コンポーネントに共通化。「会議一覧」へ戻るリンク、
    会議名、開催日時・場所を同じ位置に出し、画面の切り替えは下端のタブで行う
    (以前は画面ごとにヘッダー右側のリンクの並びがばらばらだった)。
    タブは一般ユーザーのみ、議事録タブは`@can('plus')`の場合のみ表示する。
    オブザーブユーザーには「会議一覧」へのリンクだけを出す
  - タブの見た目は汎用の`x-sub-nav`コンポーネント(横スクロール対応)
  - 会議一覧の行の操作を整理。行クリックで次第、右端は「次第編集」ボタンと
    「…」メニュー(会議情報を編集・案内文を作成・ダウンロード・削除)のみ。
    メニューは表の`overflow-x-auto`で切れないよう`x-teleport`でbodyへ出し、
    ボタン位置からfixed配置する(Alpineの`rowMenu`、画面下端では上に開く)。
    削除確認モーダルは非表示のメニュー内に置けないため、ボタンと切り離した
    `x-confirm-delete-modal`を新設(`x-confirm-delete-button`も内部でこれを使う)
  - スマホ幅(md未満)対応: 会議一覧・資料置き場・オブザーブユーザー一覧は、
    同じ表のマークアップをmd未満で`block`に切り替えて1件ずつ縦積みの
    カード状に表示する(`block md:table`/`md:table-row`/`md:table-cell`、
    見出しは`hidden md:table-header-group`)。会議一覧は見出しの並び替え
    リンクが隠れるため、表の上にスマホ専用の並び替えバーを置く。
    メンバー一覧はmd未満では常にカード形式で表示し、表形式/カード形式の
    切り替えも隠す(`membersView`ストアの`wide`、`matchMedia`で追従)。
    各画面の上下余白は`py-6 sm:py-12`
  - ログイン前の画面(ログイン・新規登録・パスワード再設定等)を整備:
    Breeze標準のまま英語表示だったパスワード再設定・パスワード確認・
    メール確認画面を日本語化し、見出し+説明文の形にそろえた。
    パスワード再設定メール等、Laravel標準の通知メールの文言は
    `lang/ja.json`で日本語化している(**本番の`.env`で`APP_LOCALE=ja`に
    なっていること**が前提。未設定だと英語に戻る)。新規登録画面に
    見出しと「14日間無料・カード登録不要」の説明、パスワードの条件
    (8文字以上)を表示。ログイン画面の登録導線は「14日間無料ではじめる」
    ボタンに変更。各画面のタブ名は`<x-guest-layout :title="...">`で
    「画面名 | サービス名」にしている
  - 次第・次第編集画面のスマホ対応: 次第編集の各項目は、スマホ幅では題名を
    全幅で表示し、操作ボタン(↑↓・議案を追加・編集・削除)を下の行に回す
    (横並びだと子項目の題名が数文字ずつで折り返していた)。↑↓は押しやすい
    枠付きボタンに。子項目の字下げもスマホ幅では浅くする。次第画面では、
    議案・資料へのリンクに書類アイコンを付けて押せることを分かるように
    し、Wi-Fi情報(SSID・パスワード)にコピーボタンを付けた。コピーは
    `window.copyText()`(`resources/js/app.js`)に共通化し、Clipboard APIが
    使えない環境では一時テキストエリア+`execCommand('copy')`に
    フォールバックする(公開リンク・案内文のコピーも同じ関数を使う)
  - 案内文作成画面のスマホ対応: 本文欄はスマホ幅で16px(iOSで入力時に
    画面が拡大されるのを防ぐ)、対応ブラウザでは`field-sizing: content`で
    内容に合わせて高さが伸びる(欄内と画面の二重スクロール解消)。保存ボタン
    の並びはスマホ幅では画面下端に固定(sticky)。`>>`・`[改ページ]`の説明は
    PDF案内文タブ内だけに表示。メール・LINE本文には、Web Share API対応
    ブラウザ(主にスマホ)でのみ表示される「共有」ボタンを追加し、共有
    シートからメール・LINEアプリへ本文をそのまま渡せる。PDF案内文の
    プレビュー画面はスマホ幅で見出しと操作を縦に並べ、印刷ボタンを主ボタン化
  - ダッシュボード・メンバーのプロフィール・資料管理・基本設定のスマホ対応:
    ダッシュボードの資料置き場ペインは長い資料名でも「ダウンロード」が
    折り返さないよう固定幅に。プロフィールはスマホ幅で左右に余白を取り、
    電話番号・メールアドレスを`tel:`/`mailto:`リンクにした(メールは省略
    せず折り返して全文表示)。資料管理の操作リンクはスマホ幅で押しやすい
    高さに。基本設定のプラン選択・案内文テンプレート、議事録画面の本文欄は
    スマホ幅で16px(iOSの入力時拡大防止)にし、テンプレート・議事録本文は
    `field-sizing: content`で内容に合わせて伸びる。**入力欄(select/textarea
    含む)にスマホ幅で`text-sm`等の16px未満の文字サイズを付けないこと**
    (付ける場合は`text-base sm:text-sm`)

## 開発環境
- Docker + Laravel Sail
- PHP 8.3 に固定(本番のさくらのレンタルサーバーに合わせる)
  - sail導入時: php artisan sail:install 後、docker-compose.yml の
    build context を ./vendor/laravel/sail/runtimes/8.3 にする
- DB は MySQL(さくらの提供DBがMySQLのため。SQLiteは使わない)
- composer.json に "require": { "php": "^8.3" } を明記

## タイムゾーン表記(必ず守ること)
- `config('app.timezone')`は`UTC`のまま変更しない。DB(MySQL)には
  タイムゾーン情報を持たないnaiveな日時文字列が保存されており、
  `app.timezone`を後からJSTに変更すると、既存データ(会議日時・
  トライアル終了日時・猶予期間の判定等)がすべて9時間ずれて誤解釈される
  重大な事故につながるため
- 画面・メール・ダウンロードファイル名等、**ユーザーに見せる日時表示は
  必ずJSTに変換すること**。`created_at`/`updated_at`や`now()`など
  UTCで保持している値をそのまま`->format(...)`しない
- 変換には`AppServiceProvider`で登録したCarbonマクロ`->jst()`を使う
  (例: `$material->created_at->jst()->format('Y-m-d H:i')`、
  `now()->jst()->format('Ymd')`)。一度全箇所を洗い出して対応した経緯が
  あるため、新しく日時を表示するコードを書く際は必ずこれを使うこと
  (`held_at`のようにユーザーがフォームで直接入力した日時は、既にJSTの
  つもりで保存されているため変換不要)

## 本番環境(さくらのレンタルサーバー)の制約
- Webサーバーは Apache。nginx設定は不可、.htaccess で制御する
- PHPはコントロールパネルでバージョン選択(8.3を使用)
- root権限なし。サーバー全体の設定変更は不可
- ドキュメントルートは ~/www 配下。Laravel本体は www の外に置き、
  public の内容を公開ディレクトリに配置する。index.php のパス書き換えでも
  良いが、`ln -s ~/your-agenda/public ~/www/your-agenda` のように
  シンボリックリンクで公開ディレクトリに見せる方法でも動作確認済み
  (index.phpの相対パスがそのまま使えるため書き換え不要)
- SSH接続可、composer は SSH 経由で実行
- 本番でSailは使わない(Dockerは開発専用)。デプロイは git pull +
  composer install --no-dev + migrate を想定
- フロントエンド資材(public/build/)は.gitignore対象のためgit pullでは
  配置されず、サーバーにNode.jsも無い想定。デプロイ前にローカルで
  npm run build を実行し、生成された public/build/ を rsync/scp/FTP
  (FTPSかSFTP推奨)でサーバーへ手動アップロードする(この手順を忘れると
  Vite manifest not foundで500エラーになる)。再デプロイ時はファイル名に
  ハッシュが付くため古いassetsが残っても動作に支障はないが、容量整理の
  ため定期的に public/build/ ごと差し替えるとよい
- 初回デプロイ時（サーバー移行時など）は php artisan storage:link を
  1回実行しておくこと（public/storage → storage/app/public のシンボリック
  リンク）。忘れると議案Zipのgian.htmリンクや会議/組織のヘッダー画像、
  メンバー写真などstorage/app/public配下のアップロードファイルが軒並み
  404になる。git pullでは作られないため、通常のデプロイフローとは別に
  一度だけ実行が必要
- cron はコントロールパネルから設定(Laravelスケジューラ用に
  php artisan schedule:run を毎分または最小間隔で登録)

## ユーザー権限(3種類)
1. 一般ユーザー
   - 委員会組織ごとに契約するアカウント
   - 組織情報・メンバー情報・会議・次第・資料の管理(全CRUD)ができる
2. オブザーブユーザー
   - 一般ユーザー(の組織)に紐付く閲覧専用アカウント
   - ダッシュボード・会議画面・資料・会議一覧・メンバー一覧の閲覧のみ可能
   - ナビゲーションメニューの管理系項目は一切表示しない
3. 管理者アカウント(super_admin)
   - 運営側がプラットフォーム全体を管理するための、組織に属さないアカウント
   - 詳細は下記「管理者パネル」を参照
- 認証は Laravel Breeze(Bladeスタック)
- 認可は role カラム + Gate で制御(すべての管理操作をガード)。
  Policyクラスは使わず、AppServiceProvider の
  Gate::define('manage', fn (User $user) => $user->isGeneral()) と
  Gate::define('super-admin', fn (User $user) => $user->isSuperAdmin())
  に一本化し、ルート側は Route::middleware(['auth', 'can:manage']) /
  Route::middleware(['auth', 'can:super-admin']) でグループ化する
- マルチテナント: 全データは organization_id でスコープする。
  他組織のデータには絶対にアクセスできないこと
  (BelongsToOrganization トレイトのグローバルスコープで実装済み)。
  super_adminは組織に属さない(organization_id が null)ため、
  管理者パネルのコントローラでは意図的に
  ->withoutGlobalScope(OrganizationScope::class) を使って組織を横断する

## データ構造(実装済み)
- organizations: name, billing_email(nullable。以前は基本設定画面で
  入力できた請求先メールアドレスの名残。入力欄は廃止済みで、既に入力
  済みの組織だけ`Organization::stripeEmail()`がStripe顧客の新規作成時に
  優先して使う。領収書・請求書メールの送付先は、Stripe顧客の作成時は
  一般ユーザーのログイン用メールアドレス、その後の変更は利用者が
  Stripeのカスタマーポータルで行う運用。基本設定の保存時は組織名が
  変わった場合だけ`updateStripeCustomer(['name' => ...])`で名前のみを
  同期し、メールアドレスは上書きしない(`syncStripeCustomerDetails()`を
  使うとポータルで変えたアドレスが元に戻ってしまうため。
  `OrganizationSettingsController::update()`。Stripe API呼び出しが
  失敗しても設定保存自体は失敗させずreport()のみ)),
  plan(`App\Enums\OrganizationPlan`にキャスト。standard/plusの2値、
  デフォルトstandard。プラス限定機能を将来追加するための準備で、
  プラスの金額・機能はまだ未確定のため、Stripe側の価格連携は行わず
  管理者パネルからの手動切り替えのみで運用する。詳細は下記
  「プラン(スタンダード/プラス)」参照),
  header_image_path, icon_image_path,
  google_calendar_id, contracted_at,
  stripe_id, pm_type, pm_last_four(Laravel Cashierの`Billable`トレイトが
  管理する顧客ID・支払い方法情報。Cashierの標準マイグレーションを
  usersではなくorganizationsに向けて発行している),
  trial_ends_at(nullable datetime, 14日間無料トライアルの終了日時。
  組織登録時にセットする。カード登録不要のトライアルのため、Stripe側には
  サブスクリプションを作らずCashierの`onGenericTrial()`で判定する。
  詳細は下記「契約・課金」参照。旧`plan_status`カラムは廃止し、
  `Organization::subscriptionStatusLabel()`で都度導出する形に統一した),
  show_meetings_pane, show_calendar_pane, show_birthday_pane,
  show_materials_pane(ダッシュボード各ペインの表示オンオフ),
  invitation_pdf_template, invitation_email_template,
  invitation_line_template(nullable text, 案内文のデフォルトテンプレート。
  未設定なら組み込みの既定テンプレートを使う。詳細は下記「案内文作成」参照),
  timestamps
- users: organization_id(nullable, super_adminのみnull), role
  (general / observer / super_admin), name, email, password,
  storage_quota_bytes(nullable, nullならconfig('storage_quota.default_bytes')
  =2GBを使う。管理者パネルから一般ユーザーごとに上書きできる)
  - オブザーブユーザーは一般ユーザーが招待・作成する
  - super_adminはUIからの登録経路がなく、
    php artisan admin:create-super-admin {name} {email} {password}
    でのみ作成する(一般ユーザーの登録がseeder/tinker限定なのと同じ方針)
- members: organization_id, name, name_kana, name_romaji, birth_date,
  gender, position_id(nullable, positionsへのFK), department_id
  (nullable, departmentsへのFK。小委員会・小会議など組織内の所属部署),
  serial_number(組織内一意),
  company, phone, email, line_id, x_account, instagram_account,
  facebook_account, tiktok_account, hobby, motto, photo_path, timestamps
  - ログインユーザーとは別概念。誕生日表示・議題担当者に使う
  - 必須項目は name のみ、他は任意
  - CSVの一括登録・テンプレートDL・一括エクスポートに対応
    (photo_path/position_id/department_idはCSVの対象外。写真は
    メンバーごとに個別アップロード、役職・部署はマスタ選択のため)
  - 顔写真はjpg/png/webpのみ許可し、リサイズ・再エンコードして保存する
- positions(役職): organization_id, serial_number(組織内一意, 表示順),
  name, timestamps
  - メンバー管理から独立した役職マスタ。ナビ「役職管理」から管理する
- departments(部署): organization_id, serial_number(組織内一意, 表示順),
  name, timestamps
  - positionsと同じマスタ管理方式の部署(小委員会・小会議等)マスタ。
    ナビ「部署管理」から管理し、メンバー登録時に紐付ける
- meetings: organization_id, name, held_at, ends_at(nullable, 終了日時),
  location, venue_address(nullable, 開催場所の住所), venue_map_url
  (nullable, 地図URL。設定するとPDF案内文にQRコードが自動掲載される),
  social_event_info(nullable text, 懇親会・2次会情報), recommended_hotel_info
  (nullable text, 推奨ホテル情報), wifi_ssid, wifi_password, header_image_path,
  memo, public_token(nullable uuid, unique, 外部公開共有リンク用。詳細は
  下記「次第の公開共有リンク」参照), invitation_pdf_body,
  invitation_email_body, invitation_line_body(いずれもnullable text,
  会議ごとに手直しして保存した案内文の最終テキスト。詳細は下記
  「案内文作成」参照), timestamps
- agenda_items(次第): meeting_id, parent_id(nullable, 自己参照FKで1階層の
  子項目に対応), order, title, member_id(担当者, nullable),
  assignee_name(nullable, member未登録時の自由入力担当者名),
  site_id(nullable, この会議専用の議案ファイルへのリンク),
  material_id(nullable, 組織内共有の資料置き場データへのリンク),
  timestamps
  - site_id/material_idは排他(同時に両方は入らない)。画面上は
    「議案データのリンク」という単一のセレクトで選ばせ、
    site:{id} / material:{id} という値(フォーム上のフィールド名は
    agenda_link)をAgendaItemRequest::prepareForValidation()で
    site_id/material_idに振り分けてから通常のバリデーションにかける
  - 次第コピー機能(過去の次第からコピー)では、site_idは会議ごとに
    紐付くためコピーされないが、material_idは組織内で共有される
    データのため次第と一緒にコピーされる
- sites(議案ファイル): organization_id, meeting_id(nullable), uuid, title,
  original_filename, index_path, user_id, timestamps
  - meeting_id が null の場合は組織共通の公開サイト、値がある場合はその
    会議専用の議案ファイルとして扱う
  - Zip(展開してgian.htmを探す)だけでなく、PDF・画像(jpg/jpeg/png/gif/
    webp)単体の直接アップロードにも対応。単体アップロードの場合は
    ファイル名を問わずそのまま公開する(gian.htmという名前は不要)
- materials(資料置き場): organization_id, title, file_path,
  original_filename, user_id, timestamps
  - 差し替え(MaterialController::update)に対応。id・title・ダウンロードURL
    (materials.downloadはidキー)は変わらず、file_path/original_filenameの
    みが更新される。site同様、新ファイルを先に保存してから旧ファイルを
    削除する順序で処理し、失敗時に既存ファイルが消えないようにしている
  - ダウンロード(`MaterialController::download()`)は、PDFの場合のみ
    `Content-Disposition: inline`で返す(それ以外の形式は従来通り
    `attachment`)。次第画面のリンクは`target="_blank"`で新しいタブを
    開くため、PDFはそのタブでそのまま閲覧できる(以前は形式によらず
    強制ダウンロードになっていた)。公開共有リンク側の
    `PublicMeetingController::downloadMaterial()`も同じ方針

## 画面構成

### ダッシュボード(トップページ・4ペイン構造)
- 上部に組織のヘッダー画像を表示(基本設定でアップロード)
- ペイン1: 今後の会議予定(本日以降に開催予定の会議を開催日時の昇順で表示。
  開催日時・開催場所・会議画面へのリンク。該当なしの場合は「予定なし」と表示)
- ペイン2: カレンダー(組織で設定したGoogleカレンダーをiframe埋め込み表示。
  Google側の埋め込みUIは背景色をこちらで指定できないため、show*系パラメータで
  タブ・ナビ等の不要なUIだけ非表示にしている)
- ペイン3: 今月の誕生日メンバー(membersのbirth_dateから当月分を抽出。
  本日が誕生日のメンバーは強調表示される。絵文字は使わない方針)
- ペイン4: その他の資料置き場(materialsの一覧・ダウンロード)
- オブザーブユーザーも閲覧可能
- 組織にメンバー・会議が1件も無い状態(初回セットアップ時)は、一般
  ユーザー向けに「メンバー登録→最初の会議作成→組織情報設定」の
  3ステップ案内カードを表示する

### ナビゲーションメニュー(一般ユーザーのみ表示)
1. 会議管理(会議を開くと、次第・次第編集・会議情報・案内文・議事録を
   画面上部のタブで切り替えられる。`x-meeting-header`)
2. メンバー管理(members の CRUD、誕生日登録)。画面上部のタブから
   以下2つのマスタ管理にも切り替えられる(`members/_tabs.blade.php`)
   - 役職(positions の CRUD、メンバーへの紐付けに使う役職マスタ)
   - 部署(departments の CRUD、メンバーへの紐付けに使う部署マスタ。
     positions と同じ管理方式)
3. 資料管理(資料置き場にアップするデータの管理画面)
4. 基本設定
   - お支払い管理(現在の契約状況表示、Stripeカスタマーポータルへの
     導線。下記「契約・課金」参照)
   - ダッシュボードの組織ヘッダー画像の設定
   - 組織情報の編集(組織名は必須。請求先メールアドレスはStripeの
    カスタマーポータルで変更するため、基本設定には置かない)
   - GoogleカレンダーIDの設定(独立したメニュー項目ではなく基本設定に統合)
   - オブザーブユーザー管理への導線
   - 案内文のデフォルトテンプレート編集(下記「案内文作成」参照)
   - 次第の一括ダウンロード機能(下記参照)
   - データ使用量の表示(下記「ストレージ容量」参照)
   - (画面上の表示順は上記の並びのとおり。お支払い管理を最上部に、
     オブザーブユーザー管理を案内文のデフォルトより上に配置している)
- オブザーブユーザーには上記の管理系メニューを一切表示しない(Blade側の
  @can だけでなく、ルート側でも必ずミドルウェア/Gateでガードする)。
  ただし「会議一覧」「メンバー一覧」は閲覧専用として例外的に表示する
  (meetings.index / members.index への遷移のみ。作成・編集・削除・
  CSV入出力へのリンクはビュー側で @can('manage') により非表示にする)。
  Breeze標準の個人プロフィール編集画面(/profile)も同様にオブザーブ
  ユーザーからは隠し、ルートも can:manage 配下でガードする
- ナビ右側に、割り当て容量に対する使用量が80%を超えた一般ユーザーへ
  さりげなく警告バッジを表示する(基本設定へのリンク付き)

### 会議画面(次第・会議情報編集・次第編集)
- `meetings.index`(会議一覧): 一般ユーザーには新規登録と、各行に
  「次第編集」ボタン+「…」メニュー(会議情報を編集・案内文を作成・
  会議単体の次第の個別ダウンロード(`meetings.export`)・削除)を表示する。オブザーブユーザーには詳細への
  遷移のみ表示する
- `meetings.show`(次第画面): 会議ごとのヘッダー画像をトップに表示
  (設定可能)。アジェンダ(次第)を表示し、各議題にアップ済み議案
  ファイル(sites)や資料(materials)をリンク、クリックで確認できる。
  一般ユーザーには印刷ボタン(下記参照)、この会議単体の次第を個別
  ダウンロードするリンク(`meetings.export`、会議一覧の個別ダウンロードと
  同じもの)、および以下2画面へのリンクを表示
- 会議の管理は目的別に2画面に分かれている(いずれも一般ユーザーのみ):
  - **会議情報編集**(`meetings.edit`): 会議名 / 開始・終了日時(ends_at) /
    開催場所 / 開催場所の住所・地図URL / 懇親会・2次会情報 /
    推奨ホテル情報 / Wi-Fi情報 / メモ / 会議ヘッダー画像
  - **次第編集**(`meetings.agenda`): 議案ファイルのアップロード・差し替え・
    削除、過去の次第からのコピー、次第項目(agenda_items)の追加・編集・
    削除・並び替え
- 次第編集画面の詳細:
  - 各次第項目の「議案データのリンク」は、この会議専用の議案ファイル
    (sites)と、組織内で共有されている資料置き場(materials)のどちらか
    一方を選べる(単一のセレクトに議案ファイル/資料置き場をoptgroupで
    まとめて表示)
  - 次第は他の会議からのコピーにも対応(トップレベル項目を選ぶと
    その子項目もまとめて末尾に追加される。会議専用の議案ファイル
    (sites)のリンクは会議ごとの紐付けのためコピーされないが、
    組織内共有の資料(materials)のリンクはコピーされる)
  - 議案ファイル・資料のアップロードは進捗バー付き
    (XHR送信+アップロード中%表示、完了後は通常のリダイレクト/
    バリデーションエラー表示にそのまま切り替わる)
  - アップロード済みの議案ファイルは「差し替え」で中身だけを置き換えられる
    (SiteController::updateForMeeting)。新ファイルは一時ディレクトリに
    展開・検証してから既存ファイルと入れ替えるため、Zipが壊れている等の
    失敗時は既存ファイルを一切壊さない。site の id・uuid(公開URL)は
    変わらないため、その議案ファイルを参照しているagenda_items.site_idの
    リンクは何もしなくても新しい中身を指したままになる。容量判定は
    「既存ファイル分を差し引いてから新ファイル分を足す」形で行うため、
    容量上限ぎりぎりでも同程度以下のサイズへの差し替えは拒否されない
- **印刷**: 次第画面・PDF案内文画面それぞれに印刷ボタンがあり、印刷時は
  ナビ・ヘッダー画像・操作ボタンを隠して白黒・A4基準の配色に切り替える
  (`.print-hidden`/`.print-sheet`、`@page { size: A4; }`)

### 次第の公開共有リンク
- 会議ごとに、ログイン不要でアクセスできる公開共有リンクを発行できる
  (meetings.public_token、UUID)。一般ユーザーが次第画面から「発行する」
  「再発行」「無効化」を操作する
- 公開ページ(`/s/meetings/{token}`、PublicMeetingController)には
  Wi-Fi情報・メモは一切表示しない(組織メンバー限定の情報のため)
- 公開ページから開ける資料(materials)は、そのトークンの会議に実際に
  紐づいている資料だけに限定する(`/s/meetings/{token}/materials/{material}`
  で毎回検証。トークンを知っていても組織の他の資料にはアクセスできない)
- 議案ファイル(sites)は元々公開ディスク上のURLのためそのまま利用できる

### 案内文作成
- 会議ごとに「案内文作成」画面(`meetings.invitation.edit`)があり、
  PDF・メール・LINE本文の3種類を会議情報から自動生成する。手直しして
  保存すると次回開いたときも編集内容が残り、「テンプレートに戻す」で
  組み込み既定に戻せる(app/Services/MeetingInvitationTemplateService)
- テンプレートは3層構造: ①組み込みの既定テンプレート → ②組織が基本設定
  画面で上書きしたデフォルト(organizations.invitation_{type}_template)
  → ③会議ごとに手直しして保存した最終テキスト(meetings.invitation_{type}_body)。
  優先順位は③>②>①
- プレースホルダー(`{{会議名}}`等)で会議データを差し込める。一覧は
  `MeetingInvitationTemplateService::PLACEHOLDERS`を参照。Wi-Fi・住所・
  懇親会・宿泊・公開URLはopt-in(既定テンプレートには含まれず、使いたい
  組織だけ追記する)
- PDF案内文は「行の先頭に`>>`」で右揃え(差出人情報など)、「行に
  `[改ページ]`とだけ書く」で強制改ページに対応。時候の挨拶
  (`{{時候の挨拶}}`)は表示月に応じて自動選択される
- PDFファイルの生成は専用ライブラリを使わず、印刷用ページをブラウザの
  「PDFとして保存」で書き出す方式(次第画面の印刷と同じ仕組み)
- 地図URL(venue_map_url)が設定されている会議は、PDF案内文にQRコードを
  自動掲載する(endroid/qr-code、外部APIなしでサーバー内生成)

### メンバープロフィール画面
- `members.show`: メンバーごとに名刺風のプロフィールカードを表示
  (顔写真・氏名・役職・所属企業・連絡先・SNS・生年月日・趣味・座右の銘)。
  メンバー一覧から行クリックで遷移する
- 前後のメンバー(氏名順)へ移動するリンクがあり、対応ブラウザでは
  View Transitions APIでカードがめくれるアニメーションが入る
  (非対応ブラウザは通常の画面遷移になるだけで機能に支障はない)
- メンバー一覧は表形式・カード形式をAlpine.jsのstoreで切り替えられる
  (localStorageに保持)

### ランディングページ(LP・未ログイン公開ページ、`/lp`)
- ターゲット: 会議・委員会運営に悩む団体の担当者(青年会議所に限定しない
  一般的な表現にしている)
- コンセプト: 「毎月タバコ1箱分我慢すれば、会議の準備が楽になる」
- コピーの方針: 「青年会議所」「委員会」「部会」「役員」等の特定団体を
  想起させる表現や、「マスタ」「オブザーブユーザー」「CSV」「エクスポート」
  等の専門用語・内部の機能名はLP上では使わない。困りごと(課題提起
  セクション)→解決策の順で、ユーザー目線の平易な言葉で訴求する
  (「役職マスタで組織図を管理」ではなく「役職を登録しておけば、みんなの
  肩書きもすぐ分かる」のように言い換える)
- 料金: 月額タバコ1箱分の価格帯を訴求軸に、具体額(月額600円・税込)を
  表示(`config('billing.monthly_price_yen')`)。14日間の無料トライアル
  (カード登録不要)も明記している
- **プラスプランの掲載**: 料金セクションはスタンダード(600円)・プラス(1,200円、
  `config('billing.plus_price_yen')`)の2枚カード構成。見出し「毎月、タバコ1箱分。」は
  維持し、「議事録までおまかせなら、2箱分。」と添えている。機能紹介の5つ目に
  「AI議事録」(プラス限定バッジ付き)を置き、FAQにプラン差・録音非対応の2問を追加。
  LPのコピーでは「Claude」「API」等の内部用語は使わず「AI」とだけ書き、精度への
  過大な期待を避けるため「議事録の下書き」と表現する。AI議事録の画面キャプチャは
  `public/images/lp/minutes-screenshot.png`を置けば自動で差し替わる(無い間は
  プレースホルダー)。JSON-LDの`offers`も両プランを列挙する
- ヒーロー画像・各機能紹介の画面キャプチャは、実画面に差し替えやすい
  プレースホルダー(`x-image-placeholder`/`x-screenshot-placeholder`)
- CTAは`/register`(組織登録フロー)へ誘導する
- 未ログイン時に`/`へアクセスすると引き続き`/login`へ自動リダイレクトする
  (LP自体は`/`を差し替えず、`/lp`で個別に公開する方針)
- **SEO**: `/lp`にOGP(`og:title`/`og:description`/`og:image`/`og:url`)・
  Twitter Card(`summary_large_image`)・`canonical`・JSON-LD
  (`SoftwareApplication`、料金は`config('billing.monthly_price_yen')`から
  生成)を設定している。og:imageはヒーロー画像(`public/images/lp/hero.jpg`)
  を流用。JSON-LDの`@context`キーは`'@'.'context'`という文字列結合で
  書く必要がある(Laravelの`Context`機能用Blade標準ディレクティブ`@context`
  と衝突し、`'@context' => '...'`とそのまま書くと文字列内であっても
  Blade側に構文としてマッチしてコンパイルが壊れるため)。
  `/sitemap.xml`(`routes/web.php`の`sitemap`ルート、`resources/views/
  sitemap.blade.php`)は`url('/lp')`から動的にURLを生成する(本番URLが
  独自ドメイン設定前後で変わる想定のため、`public/`直下に静的ファイルとしては
  置いていない)。`public/robots.txt`はSitemapディレクティブでこれを指す
  (robots.txt自体は静的ファイルなので、独自ドメイン設定時はここだけ
  手動で書き換えが必要)。次第の外部公開共有リンク(`/s/meetings/{token}`)
  および利用不可ページには元から`<meta name="robots" content="noindex">`
  が設定済み

## 法務ページ(特商法表記・利用規約・プライバシーポリシー)
- `/legal/tokushoho`(特定商取引法に基づく表記)・`/legal/terms`(利用規約)・
  `/legal/privacy`(プライバシーポリシー)の3ページを用意している
  (`resources/views/legal/`、専用レイアウト`<x-legal-layout>` ==
  `App\View\Components\LegalLayout` → `layouts/legal.blade.php`)
- **公開前に必ず内容を確認・差し替えること**。事業者名・運営者名・
  連絡先メールアドレスは`config('legal.*')`(`.env`の`LEGAL_OPERATOR_NAME`/
  `LEGAL_OPERATOR_REPRESENTATIVE`/`LEGAL_CONTACT_EMAIL`)から生成する。
  未設定時は「［...を入力してください］」という形のプレースホルダー文言が入り、
  該当箇所は`.legal-content .legal-placeholder`(黄色background)で
  視覚的に強調表示される(各ビューの`$isPlaceholder`クロージャが
  ブラケット文字「［」の有無で判定)
  - `LEGAL_OPERATOR_NAME`は現在「プラン・ディー」(個人事業主の屋号)。
    特定商取引法上、個人事業主が屋号を使う場合は運営者の本名(個人名)の
    併記が原則必要なため、`LEGAL_OPERATOR_REPRESENTATIVE`に本名を
    設定すること(未設定の間は「運営者」欄がプレースホルダー表示のまま)
  - 所在地・電話番号は、個人事業主向けの「請求があれば遅滞なく開示する」
    旨の文言(`config('legal.disclose_address_on_request')`、デフォルト
    true)で代替する方針を採用した。実際の住所・電話番号を表記したい場合は
    `LEGAL_DISCLOSE_ADDRESS_ON_REQUEST=false`にし、`LEGAL_ADDRESS`/
    `LEGAL_PHONE`を設定する。この特例の適用可否は消費者庁のガイドライン確認、
    または行政書士等への確認を推奨(このプロジェクトのCLAUDE.mdでは判断しない)
  - 利用規約・プライバシーポリシーの本文も雛形(下書き)であり、特に
    利用規約の免責事項は公開前に内容の妥当性を確認すること
- LP(`welcome.blade.php`)・ログイン/登録画面共通レイアウト
  (`layouts/guest.blade.php`)のフッターに3ページへのリンクを設置
- `/register`に「利用規約とプライバシーポリシーに同意する」チェックボックスを
  必須化(`RegisteredUserController`のバリデーションに`'terms' => ['accepted']`
  を追加。DBには保存しない、送信時点の同意確認のみ)

## プラン(スタンダード/プラス)
- 月額600円の「スタンダード」と、その上位プランとして月額1,200円の
  「プラス」の2プラン。プラス限定機能の第一号としてAI議事録生成機能
  (下記「AI議事録生成」参照)を実装済み
- `organizations.plan`(`App\Enums\OrganizationPlan`、standard/plus、
  デフォルトstandard)で組織ごとのプランを保持する。
  `OrganizationPlan::priceId()`/`priceYen()`が各プランに対応する
  StripeのPrice ID(`config('billing.monthly_price_id')`/
  `config('billing.plus_price_id')`、`.env`の`STRIPE_PRICE_ID_MONTHLY`/
  `STRIPE_PRICE_ID_PLUS`)と表示用月額を返す
- `Organization::hasPlusAccess()`がプラス機能を使えるかどうかを判定する。
  planがplusの場合に加えて、無償提供モード(`free_access_enabled`)中・
  トライアル中(`onGenericTrial()`)の組織もtrueを返す(トライアル中は
  プラス限定機能も含めて全機能を試せる方針のため)
- `Gate::define('plus', ...)`(`AppServiceProvider`)。プラス限定のルート・
  画面は既存の`can:manage`/`can:super-admin`と同様に
  `Route::middleware(['auth', 'can:plus'])`や`@can('plus')`でガードする
  (`meetings.minutes.*`が実際の利用箇所)
- **プラン切替はアドオン課金ではなく、1組織=1サブスクリプションのまま
  Priceそのものを差し替える方式**(スタンダード600円⇔プラス1,200円)。
  経路は2つ:
  1. **セルフサービス切替(通常の経路)**: 基本設定画面から
     `BillingController::updatePlan()`(`PUT /settings/plan`、
     `can:manage`+`subscribed`)を呼ぶ。既に有効なサブスクリプションが
     ある組織は`Subscription::swap()`でStripe側のPriceを実際に差し替え、
     差額はStripeのデフォルト挙動どおり次回請求に反映される(即時請求は
     しない、`swapAndInvoice()`は使わない)。まだ契約前(トライアル中)の
     組織はStripeへの通信を行わずローカルの`organizations.plan`のみ
     更新し、選択は後日`checkout()`を呼んだ時点で反映される
     (`checkout()`は`$organization->plan->priceId()`を見て契約する)
  2. **管理者パネルからの手動上書き**: `AdminOrganizationController::
     updatePlan()`(`free_access_enabled`のトグルと同じ方式)。こちらは
     `organizations.plan`カラムを書き換えるだけでStripe側の契約価格には
     一切影響しない(サポート対応等でプラン表示だけを一時的に上書き
     したい場合の経路。通常運用では1のセルフサービス切替を使う想定)
- **既知の制約**: `organizations.plan`はStripeの実際の価格から都度導出
  するのではなくアプリ側で保持するキャッシュ値。1・2以外の経路
  (Stripeダッシュボード側で直接Priceを変更した場合等)ではここが追従
  しない(Webhookでの同期は未実装。ひとり運用規模でのリスクは限定的と
  判断し、あえてシンプルにしている)
- 一般ユーザーの基本設定画面(お支払い管理カード内のプラン切替UI)、
  管理者パネルの組織詳細画面それぞれで現在のプランを表示する
- LP(`/lp`)・特定商取引法に基づく表記・利用規约(第5条)にも両プランの料金を
  載せている(金額はいずれも`config('billing.*')`から生成。
  `tests/Feature/LandingPagePlusPlanTest.php`)。料金を変える際は表示側の修正は不要

## AI議事録生成(プラスプラン限定)
- 会議の文字起こしテキストを貼り付けると、次第(agenda_items)の構成・
  議案ファイル(sites)・資料(materials)の内容とあわせてAnthropicのClaude API
  (モデル: `claude-haiku-4-5`。`config('claude.model')`、`.env`の
  `CLAUDE_MODEL`で変更可能。コード変更不要)に渡し、議事録ドラフトを生成する
  (`meetings.minutes.*`ルート、`can:manage`+`can:plus`+`subscribed`で
  ガード。`Gate::define('plus', ...)`の実質最初の利用箇所)
- `composer require anthropic-ai/sdk`(公式PHP SDK)を使用。
  `Anthropic\Client`は`AppServiceProvider::register()`でsingleton登録
  (`config('claude.api_key')`、`.env`の`ANTHROPIC_API_KEY`)
- **同期実行**: 本番(さくらのレンタルサーバー)にはキューワーカーが常駐
  していないため、Claude API呼び出しは1つのHTTPリクエスト内で同期的に
  完結させる設計。`MeetingMinutesController::generate()`で
  `set_time_limit()`を設定しているが、これは**PHP自体の実行時間上限のみ**
  を変更するものでApache側のタイムアウト(root権限が無く確認・変更不可)
  には効果が無い。添付資料が多い会議で生成に60〜90秒以上かかると
  Apacheがコネクションを切る可能性があるため、**本番で実際に大きめの
  入力を投げてタイムアウトしないことを確認すること**。厳しい場合は
  `config('claude.max_attachment_bytes')`/`max_attachments`を絞って対応する
  (キュー化はしない、`TrialEndingSoonMail`が同期送信なのと同じ方針)
- `App\Services\MeetingMinutesContextBuilder`が次第構造+添付内容を
  Claude用コンテンツブロックへ組み立てる。対応形式はPDF・画像
  (jpg/jpeg/png/gif/webp)・Zip議案内のgian.htm(プレーンHTMLとして
  `strip_tags()`後にテキストブロック化。`<meta charset>`からShift_JIS等を
  判定してUTF-8へ変換)・txt/csv資料のみ。次第項目のsite・materialの
  両方を読み込む(`MeetingArchiveExportService`と同じ方針)。
  docx/xlsx/pptx等は変換用ライブラリを導入しない方針(root権限が無い)の
  ため自動読み込み対象外とし、`skipped`配列に理由付きで記録して画面上に
  表示する(黙って無視しない)。`config('claude.max_attachment_bytes')`/
  `max_attachments`を超えた添付も同様にskipped扱いにする
- `App\Services\ClaudeMinutesGenerator`がAPI呼び出しとエラーハンドリングを
  担当。Anthropic SDKの例外(`NotFoundException`→`RateLimitException`→
  `APIStatusException`→`APIConnectionException`の順に具体的な例外から
  キャッチ)を日本語の案内文に変換して`App\Exceptions\
  MinutesGenerationException`としてrethrowする。テストでモックしやすい
  よう`final`にしていない
- `meetings.minutes_transcript`(貼り付けた文字起こし、生成失敗時も
  消えないよう保存)・`minutes_body`(生成・手動編集後の本文、
  `invitation_pdf_body`等と同じ方針)・`minutes_generated_at`をmeetings
  テーブルに保持。PDF出力は新規ライブラリを使わず、既存の
  `.print-sheet`/`window.print()`方式を踏襲(`meetings/minutes-pdf.blade.php`)
- 文字起こし・議案ファイル・資料の内容が第三者(Anthropic, PBC)に
  送信されるため、プライバシーポリシー(`resources/views/legal/
  privacy.blade.php`)の業務委託先リストに追記済み
- テストは実際のClaude APIを呼ばず、`ClaudeMinutesGenerator`を
  `$this->mock(...)`でモックする方針(`BillingTest.php`が実Stripe APIを
  呼ぶ経路を自動テスト対象外にしているのと同じ考え方)。実API疎通・
  本番での同期実行タイムアウト確認は手動で行う
- 実際のAPIキー・サンプルデータでの動作確認済み。`claude-haiku-4-5`のままで
  実用に足る精度の議事録が生成できることを確認したため、Sonnet等への
  変更は不要と判断(モデルは`config('claude.model')`経由で`.env`の
  `CLAUDE_MODEL`から切り替え可能、コード変更不要)。生成結果がMarkdown
  記法(#見出し・**太字**等)で返ってくる問題が実際に発生したため、
  システムプロンプトに「Markdownを使わずプレーンテキストで出力する
  (見出しは【】、箇条書きは・)」という指示を追加済み
  (`ClaudeMinutesGenerator::SYSTEM_PROMPT`)

## 契約・課金
- 1組織 = 1契約。月額600円(税込)、Stripe + Laravel Cashierで実装済み
- Cashierの`Billable`トレイトは`User`ではなく`Organization`モデルに付与
  (1組織=1契約のため、Stripeの顧客は組織単位)。
  `Cashier::useCustomerModel(Organization::class)`を`AppServiceProvider`
  で指定している
- **14日間の無料トライアル**: 組織登録時にカード情報の入力は求めない。
  `RegisteredUserController`が`organizations.trial_ends_at`に
  `now()->addDays(config('billing.trial_days'))`をセットするのみで、
  Stripe側にはサブスクリプションを作らない(Cashierの
  `newSubscription()->trialDays()`は使わず、`onGenericTrial()`
  ——trial_ends_atがサブスクリプション無しでも未来日時かどうかだけを見る
  ——をそのまま使う)
- **トライアル終了後のアクセス制御**: `App\Http\Middleware\
  EnsureOrganizationHasAccess`(エイリアス`subscribed`)が、一般/
  オブザーブユーザー向けの保護ルート(`routes/web.php`)に適用されている。
  `Organization::hasActiveAccess()`(トライアル中 or 有効な
  サブスクリプションあり)がfalseならペイウォール(`/billing`、
  `billing.paywall`)へリダイレクトする。super_adminは対象外
  (`routes/admin.php`には適用しない)
- **支払い方法**: Stripe Checkout(ホスト型決済ページ)にリダイレクトする
  方式。カード情報は自社サーバーを経由しない。支払い操作(`billing.checkout`、
  POST)は一般ユーザーのみ(`can:manage`)。支払い完了後はStripeの
  Webhook(`/stripe/webhook`、Cashier標準の`WebhookController`、
  CSRF検証は`bootstrap/app.php`で除外)がサブスクリプションを同期する
- **決済完了直後の反映待ち画面**: Webhookでのサブスクリプション反映は
  非同期(数秒遅れる、あるいはローカル開発で`stripe listen`を起動し忘れて
  いると届かないことすらある。実際にサンドボックスで、Webhookが届かず
  「無料お試し期間が終了しました」画面に押し戻される不具合が発生した)。
  対策は二段構え:
  1. `checkout()`のsuccess_urlに`?session_id={CHECKOUT_SESSION_ID}`
     (Stripeが実URLに置換するプレースホルダー)を付与し、`billing.success`
     到着時に`BillingController::syncSubscriptionFromCheckoutSession()`が
     Webhookを待たずCheckout Session APIから直接サブスクリプションを
     同期する(`WebhookController::handleCustomerSubscriptionCreated()`
     相当の処理を能動的に行う保険。`updateOrCreate`なので後から本来の
     Webhookが届いても安全に上書きされるだけ)。session_idは利用者が
     改変できるクエリ文字列のため、取得したセッションの顧客IDがこの
     組織の`stripe_id`と一致する場合のみ同期する(他組織のセッションIDを
     渡されても反映されないようにするガード)
  2. それでも反映が間に合わない場合の保険として、`billing.success`は
     即座に`/dashboard`へ飛ばさず`resources/views/billing/
     processing.blade.php`という中間画面を挟み、`billing.status`
     (`hasActiveAccess()`をJSONで返すだけのポーリング用エンドポイント)を
     1.5秒間隔・最大20回ポーリングして有効化を確認してからリダイレクトする。
     タイムアウト時は「もう一度確認する」リンクを出す
- **ペイウォールに弾かれた元の画面へ戻す**: `EnsureOrganizationHasAccess`
  がGETリクエストをブロックする際、Laravel標準の`url.intended`
  セッションキー(認証リダイレクトと同じ仕組み)に行き先を保存する。
  `BillingController::success`が`session()->pull('url.intended', ...)`
  で読み出し、支払い完了後は元々開こうとしていた画面(無ければ
  ダッシュボード)へ遷移する
- **お支払い管理(基本設定画面)**: 一度でも決済に進んだことがある組織
  (`organizations.stripe_id`が設定済み)には、基本設定画面に現在の契約
  状況(`subscriptionStatusLabel()`)とStripeカスタマーポータルへの
  ボタンを表示する(`billing.portal`、POST、`can:manage`)。ポータルでは
  カード変更・請求書確認・解約がセルフサービスで行える。`stripe_id`が
  無い組織(決済に一度も進んでいない)にはボタンの代わりに案内文を表示する
- **トライアル終了間近のリマインドメール**: トライアル終了の3日前に、
  対象組織の一般ユーザー全員へリマインドメールを送る
  (`App\Console\Commands\SendTrialEndingReminders`、
  `trials:send-ending-reminders`、`routes/console.php`で毎日9時に
  スケジュール実行。本番の`schedule:run`cronにそのまま乗るため追加の
  cron設定は不要)。`organizations.trial_ending_reminder_sent_at`で
  同一トライアルへの重複送信を防ぐ。無償提供モードの組織や、トライアル
  終了前に前倒しで契約済みの組織には送らない。本番でキューワーカーの
  常駐を前提にできない(さくらのレンタルサーバーの制約)ため、
  `App\Mail\TrialEndingSoonMail`はqueue化せず同期送信する
- **解約後は次第の閲覧専用モードになる**: トライアル終了・未払い状態
  (`hasActiveAccess()`がfalse)でも、`meetings.index`/`meetings.show`
  (次第の一覧・閲覧)だけは`subscribed`ミドルウェアの対象外にしており
  引き続き閲覧できる。新規作成・編集・削除(`meetings.create`等)は
  引き続き`can:manage`+`subscribed`でブロックされる
- **未契約状態でもお問い合わせは送れる**: `inquiries.store`も
  `subscribed`ミドルウェアの対象外(`help.index`と同じ、常時アクセス可能な
  `auth`のみのグループに配置)。以前は`subscribed`グループ内にあり、
  未契約状態でフォームを送信すると何の案内もなくペイウォールへ差し戻され、
  問い合わせ自体が保存されない不具合があった(困っているからこそ問い合わせ
  たい状況を塞いでいた)
- **次第にリンクされた議案データは開けなくなる**: 議案ファイル(sites)は
  Zip展開後、Webサーバーが`public/storage`経由で直接配信する静的ファイル
  でありLaravelのルート/ミドルウェアを経由しないため、「開く入口」だけを
  `SiteController::open`(ルート名`sites.open`、`subscribed`ミドルウェア
  付き)でラップし、`AgendaItem::linkUrl()`はここを経由するURLを返す
  ようにしている。未契約時はここで`billing.paywall`へリダイレクトされる
  (フォルダ内のCSS/画像等の付随アセット自体は技術的には静的配信のまま
  だが、入口である`gian.htm`等を開けなければ実用上は同じ効果になる、
  というトレードオフを採用している)。`materials.download`は元々
  `subscribed`ミドルウェア配下のため変更不要。`resources/views/meetings/
  show.blade.php`では、リンクをクリックしてからペイウォールに弾かれる
  体験を避けるため、未契約時はそもそもリンクにせず鍵アイコン付きの
  案内テキストとして表示する
- **公開共有リンクも未契約なら閲覧不可**: 発行元組織が未契約の場合、
  `PublicMeetingController::show()`は次第本体の代わりに専用の利用不可
  ビュー(`meetings/public-unavailable.blade.php`)を返す。資料・議案
  ファイルの公開ダウンロード(`public.meetings.materials.download`、
  新設`public.meetings.sites.open`)も同様に404にする
- **解約後もデータ持ち出し可能**: `/settings/export`(次第の一括
  ダウンロード)は`subscribed`ミドルウェアの対象外にしている。トライアル
  終了・未払い状態でもこれまでのデータをダウンロードできる
- **無償提供モード**: super_adminが管理者パネル(組織詳細画面)から、
  特定組織に対して課金なしで全機能を使わせる「無償提供モード」を
  オン/オフできる(`organizations.free_access_enabled`、
  `AdminOrganizationController::toggleFreeAccess`)。
  `Organization::hasActiveAccess()`はこのフラグが立っていれば
  トライアル・サブスクリプション状態に関わらずtrueを返す
- **常設の再課金導線**: `layouts.app`のView composerが
  `organizationHasActiveAccess`を共有し、アクセス制限中は
  `layouts/_access-blocked-banner.blade.php`がどのページにも(ペイウォール
  画面自体を除き)表示され、`/billing`への導線を常に提供する
- 旧`organizations.plan_status`カラムは廃止(実質未使用だった上、
  Cashierのサブスクリプション状態と二重管理になり食い違いの元になるため)。
  契約状態の表示は`Organization::subscriptionStatusLabel()`が
  無償提供/トライアル/サブスクリプション状態から都度導出する
- 未実装: 管理者パネルからの契約ステータス手動変更(無償提供モードの
  オン/オフは実装済み)。詳細はREADME.mdの「課金・トライアル」セクション
  参照(テストモードでのセットアップ手順を含む)
- **退会処理(組織の完全削除)**: 2通りの削除経路がある。実際の削除処理
  (Stripeサブスクリプションの即時解約→`OrganizationDataPurgeService`で
  アップロード済みファイルを削除→Cashierの`subscriptions`テーブルの行を
  削除(organization_idに外部キー制約が無いためOrganization削除時に
  連鎖しない)→Organizationレコードを削除)は`App\Services\
  OrganizationDeleter`に共通化してあり、以下どちらの経路からもここを通る。
  組織・ユーザー・メンバー・会議・次第・役職・部署・お問い合わせは、
  meetings/members/positions/departments/sites/users/inquiriesの各
  テーブルがorganization_idにcascadeOnDeleteを設定しているため、
  Organizationレコードの削除だけで連鎖的に消える。Stripe側の顧客情報
  そのもの(領収書・請求書等の会計記録)は税法上の保存義務との兼ね合いから
  あえて残す(完全に消したい場合は別途Stripeダッシュボードから手動対応)
  1. **手動削除(即時の退会依頼)**: `php artisan organizations:delete
     {organization_id}`をサーバー上で実行する(UI経由の操作経路はなく、
     super_adminアカウント作成等と同じ方針。本人確認はSSHアクセス権限に
     委ねる)。`--force`を付けない場合は組織名の入力による確認を挟む
  2. **猶予期間経過後の自動削除**: トライアル終了・解約で
     `hasActiveAccess()`がfalseになった時点から
     `config('billing.deletion_grace_period_days')`(`.env`の
     `DELETION_GRACE_PERIOD_DAYS`、デフォルト90日)が経過しても再契約が
     無い場合、自動的に完全削除される。日次バッチ
     `organizations:process-retention`(`routes/console.php`、毎日06:00)
     が担当し、次の3つを行う:
     - アクセスを新たに失った組織: `organizations.access_lost_at`に記録し、
       一般ユーザー全員へ削除予定日を知らせるメールを送る
       (`App\Mail\AccountScheduledForDeletion`)
     - 再契約等でアクセスが回復した組織: `access_lost_at`をnullに戻し、
       削除予定を解除する
     - 猶予期間が過ぎてもアクセスが回復していない組織:
       `OrganizationDeleter`で自動削除し、運営者へ通知する
       (`App\Mail\OrganizationAutomaticallyDeleted`、宛先は
       `config('error_alerts.mail_to')`と共通)
     - 無償提供モード(`free_access_enabled`)の組織は`hasActiveAccess()`が
       常にtrueになるため対象外(特別扱いのロジックは不要)
     - この設計を選んだ理由: 解約即削除だと、委員会組織にありがちな
       季節性の活動休止・カード更新忘れ・担当者交代による決済失敗だけで
       意図せずデータが消えてしまうリスクがあるため、猶予期間を設けた
       (経緯は本セッションのやり取り参照)

## 次第の一括ダウンロード・個別ダウンロード
- 組織の meetings + agenda_items + 紐付くsites(Zip議案)をまとめて
  1つのZipに固めてダウンロードさせる(基本設定、`settings.export`)。
  会議一覧からは会議1件分だけをダウンロードすることもできる
  (`meetings.export`、`MeetingArchiveExportService::exportMeeting()`)。
  どちらも中身の構成(HTML書き出し+sites同梱)を共有する
  private `addMeetingContents()` を経由する
- 会議ごとのフォルダ名は `held_at` を `YmdHi`(例: `202608221900`)形式に
  したもの(以前は会議IDとスラッグ化した会議名だったが、わかりにくいため
  変更した)。`held_at` が未設定(開催日時未定)の会議は会議IDを使う。
  同一分に複数の会議がある場合は2件目以降に `-{会議ID}` を付けて衝突を
  回避する(衝突したままだとZip内で同名の agenda.html が欠落するため)
- 次第はHTMLで書き出す(app/Services/MeetingArchiveExportService)
- 資料置き場の資料(materials)もZipの`materials/{資料ID}_{元のファイル名}`に
  同梱し、agenda.htmlから相対リンクする。一括ダウンロードは次第にリンク
  していない資料も含めて組織の全資料をZip直下の`materials/`に入れ、各会議
  フォルダの agenda.html からは`../materials/...`を参照する(重複同梱を
  避けるため)。個別ダウンロードはその会議の次第からリンクされた資料だけを
  入れる。以前は次第項目のmaterialを読み込んでおらず、リンクした資料が
  Zipから漏れていた(`tests/Feature/MeetingArchiveMaterialsExportTest.php`)。
  元のファイル名はパス区切り・制御文字を`_`に置き換えてから使う
- 一括ダウンロードは解約時のデータ持ち出し手段でもあるため、確実に
  全件含めること。一括・個別どちらのダウンロードルートも
  `subscribed`ミドルウェアの対象外(トライアル終了・未契約でも
  ダウンロードできる。詳細は下記「契約・課金」参照)

## ストレージ容量
- 一般ユーザー1人あたり、デフォルトで最大2GBのデータ容量を割り当てる
  (config('storage_quota.default_bytes')、users.storage_quota_bytesで
  ユーザーごとに上書き可能。上書きは管理者パネルからのみ行う)
- 集計対象(組織単位で合算し、アップロードを行った一般ユーザー自身の
  割り当て容量と比較する): 資料置き場(materials)、議案ファイル
  (sites。Zipは展開後の全ファイル、PDF/画像は本体)、組織のヘッダー/
  アイコン画像、会議のヘッダー画像、メンバーの顔写真
  - app/Services/StorageUsageService が集計を担当。ファイルサイズは
    その都度ディスクから実測する(size列をDBに持たせていない)
- 上限を超える場合は新規アップロードをバリデーションエラーとして拒否する
  (app/Http/Requests/Concerns/EnforcesStorageQuota トレイトを各
  FormRequestのwithValidator()から呼び出す)。既存データの保持には
  影響しない
- 基本設定画面に現在の使用量/割り当て容量をプログレスバーで表示する

## 管理者パネル(super_admin)
- 一般ユーザー・オブザーブユーザーとは別のロール。ログイン画面・URLは
  共通(Breezeのlogin)だが、ログイン後は layouts/admin.blade.php という
  専用レイアウト(通常ナビとは別、組織アイコン等に依存しない)を使う
- ルートは routes/admin.php、prefix('admin')・name('admin.')・
  middleware(['admin.basic_auth', 'auth', 'can:super-admin']) でグループ化
- 提供機能:
  - 組織一覧(契約ステータス・契約日・ユーザー数・データ使用量・
    お問い合わせ件数)
  - 組織詳細: 契約状況(トライアル/契約中/無償提供中の別、トライアル
    終了日、Stripe Customer ID)の確認、ユーザー一覧(一般/オブザーブ)、
    一般ユーザーごとの割り当て容量(GB)の変更、アカウント削除、
    「無償提供モード」のオン/オフ切り替え、プラン(スタンダード/プラス)の
    手動切り替え
  - 「アップロード済みデータを削除」: その組織のmaterials/sites/
    各種画像を全て削除して使用量をゼロに戻す(app/Services/
    OrganizationDataPurgeServiceが担当)。会議・メンバー等のレコード
    自体は削除しない点が組織削除とは異なる
- 組織の完全削除(退会処理)は管理者パネルからは行えず、
  `php artisan organizations:delete`をサーバー上で実行する運用。詳細は
  上記「契約・課金」の「退会処理(組織の完全削除)」参照

## バックアップ
- `spatie/laravel-backup`を導入し、DB(mysqldump)とアップロード済みデータを
  1つのzipにまとめて日次でバックアップする(`config/backup.php`)
- バックアップ対象は`storage/app/public`(議案ファイル・ヘッダー画像・
  顔写真等)と`storage/app/private`(資料置き場=materials。'local'ディスクの
  ルートで、資料ファイルはpublicディスクではなくここに保存されるため、
  publicだけを対象にすると資料が漏れる。実際に一度この漏れが発生し、
  修正した経緯がある)の両方
- バックアップzipの保存先は専用の`backups`ディスク(`storage/app/backups`、
  `config/filesystems.php`)。`local`ディスク(`storage/app/private`)を
  バックアップ対象にも含めているため、保存先を同じ場所にすると生成したzipが
  次回のバックアップに再帰的に取り込まれてしまうため分離している
- バックアップの保存先フォルダ名(`config('backup.backup.name')`)は
  `BACKUP_ARCHIVE_NAME`(デフォルト`your-agenda`)という英数字固定値にしている。
  APP_NAME(「あなた(の)次第」)をそのまま使うと、FileZilla等のSFTP
  クライアントで日本語フォルダ名が文字化けし、ディレクトリに入れなくなる
  不具合が実際に発生したため(本番環境で確認済み)。`monitor_backups`側の
  `name`も必ず同じ値に揃えること(ずれると正常なバックアップが「見つからない」
  として異常通知されてしまう)
- Laravelスケジューラ(`routes/console.php`)に登録済みで、本番のcron
  (`php artisan schedule:run`、CLAUDE.mdの「本番環境の制約」参照)に
  自動的に乗る。**新たにcron設定を追加する必要はない**
  - `backup:run` 毎日03:00 -- バックアップ作成
  - `backup:clean` 毎日03:30 -- 保持ポリシーに従い古いバックアップを削除
    (7日間は全件保持→16日間は日次→8週間は週次→4か月は月次→2年は年次、
    合計5GBを超えたら古いものから削除。`config('backup.cleanup')`)
  - `backup:monitor` 毎日04:00 -- 直近のバックアップが1日以内に作成されて
    いるか、合計容量が5000MBを超えていないかを確認
- 保存先の`storage/app/backups/`は`public/storage`シンボリックリンクの
  外にあるため、Web経由ではアクセスできない(セキュリティ要件の一部)
- バックアップ失敗時・異常検知時は`config('backup.notifications.mail.to')`
  (`.env`の`BACKUP_NOTIFICATION_EMAIL`。未設定なら`LEGAL_CONTACT_EMAIL`を
  流用)へメール通知される
- **これはサーバー内バックアップに過ぎず、サーバー自体の障害には対応できない。
  必ずサーバー外(ローカルMac等)へ定期的に引き揚げること**。例:
  ```
  rsync -avz -e ssh user@your-agenda.jp:~/your-agenda/storage/app/backups/ ~/backups/your-agenda/
  ```
  さくらの「バックアップ&ステージング」機能(有料オプション)を併用しても良い。
  復元手順(zipを展開し、`mysql < *.sql`でDBを戻し、
  `storage/app/public`・`storage/app/private`配下にファイルを配置し直す)は
  一度リハーサルしておくと安心
- `mysqldump`コマンドがサーバー上のPATHに存在している必要がある
  (さくらのレンタルサーバーではMySQL関連コマンドが標準で使えるはずだが、
  本番で`php artisan backup:run`を手動実行して疎通確認しておくこと)
- ローカルMacから自動で引き揚げたい場合は、SSH鍵認証(`ssh-copy-id`)+
  `~/.ssh/config`のHostエイリアス+launchd(またはcrontab)でスケジュール
  実行する。実際に本番でSSH鍵認証・rsync・launchdの一連の動作を確認済み

## エラー検知(ひとり運用向けの簡易アラート)
- 本番で未知の500系エラーが発生した際、運営者へメールで知らせる仕組みを
  用意している(Sentry等の外部サービスは使わず、既存のMail基盤で完結)
- `bootstrap/app.php`の`withExceptions()`が例外発生のたびに
  `App\Services\ErrorAlertMailer::notifyIfNeeded()`を呼ぶ
  (`$exceptions->report(...)`。falseを返さないため、通常の
  `storage/logs/laravel.log`への記録は今まで通り行われる)
- 通知するのは本番環境(`APP_ENV=production`)かつ「想定外」の例外のみ。
  以下は通知しない(日常的なユーザー操作で普通に起こり得るため):
  - `ValidationException`・`AuthenticationException`・
    `AuthorizationException`・`ModelNotFoundException`・
    `TokenMismatchException`(CSRF切れ)
  - `HttpExceptionInterface`を実装する例外のうちステータスコードが
    500未満のもの(404, 419, 429等)
- 同一エラー(例外クラス+発生ファイル+行)の通知は、`ERROR_ALERT_THROTTLE_MINUTES`
  (デフォルト60分)の間は1通に絞る(`Cache`ドライバはDBベースの
  `database`を使っているため、Webリクエストをまたいでも正しく機能する)
- 通知先は`.env`の`ERROR_ALERT_EMAIL`。未設定なら
  `BACKUP_NOTIFICATION_EMAIL`→`LEGAL_CONTACT_EMAIL`の順にフォールバックする
  (config/error_alerts.php)
- メール本文にはスタックトレース全体を含めない(例外クラス・メッセージ・
  発生箇所・URL・日時のみ)。メールはサーバーログより保護が弱いため、
  詳細調査は`storage/logs/laravel.log`を見る前提

## 運用体制(ひとり運用向け)
バックアップ・エラー検知(上記)以外の、外部サービス設定・運用習慣でカバー
している項目。コードでの実装は無いため、ここに手順・方針だけ記録しておく。
- **死活監視**: UptimeRobot(無料)で`https://your-agenda.jp/up`
  (Laravel標準のヘルスチェックルート。`bootstrap/app.php`の
  `health: '/up'`で有効化されている)を5分間隔で監視し、応答が無くなったら
  メール通知する設定にしている。`/login`ではなく`/up`を監視対象にしている
  のは、DBセッション等を経由せず軽量に生死判定できるため
- **Stripe Webhookの失敗通知**: Stripeダッシュボード(ワークベンチ→
  Webhooks→該当エンドポイント)側の設定で、配信失敗時にメール通知が届く
  ようにしている
- **月次メンテ習慣**: 毎月1回、`composer.phar audit`(本番サーバー上)で
  既知の脆弱性がある依存パッケージを確認し、必要ならローカルで
  `sail composer update`→テスト→デプロイする。これを補完する形で
  Dependabot(`.github/dependabot.yml`)を導入済み。composer/npm/
  github-actionsの各エコシステムを毎週月曜に確認し、更新があれば自動でPRを
  作成する(minor/patchはグループ化して1つのPRにまとめ、通知過多を防ぐ)。
  GitHub側でSecurity機能内の「Dependabot alerts」も有効化しておくと、
  週次のPRを待たず脆弱性が公表され次第すぐ気づける

## セキュリティ要件(必ず守ること)
- Zip Slip対策: エントリ名に「..」や先頭「/」を含む場合は拒否
- Zip爆弾対策: 展開後合計200MB以下、ファイル数1000以下
- 拡張子ホワイトリスト: html, htm, css, js, png, jpg, jpeg, gif, svg,
  webp, ico, woff, woff2, ttf, json, txt, pdf, mp4 のみ展開
- .php等は絶対に展開しない
- PHP実行禁止は .htaccess で行う(Apacheのため。nginx設定は書かない):
  展開ルートディレクトリ(sites/)にアプリ側から .htaccess を自動生成する
  内容: RemoveHandler .php .phtml .phar / RemoveType .php /
        <FilesMatch "\.(php|phtml|phar|cgi|pl)$"> Require all denied </FilesMatch>
  ※ Zip展開先の各ディレクトリではなく sites/ 直下に1つ置けば配下全体に効く
- X-Robots-Tag(noindex)も .htaccess の Header ディレクティブで付与
- AddDefaultCharset Off も同じ .htaccess に付与する:
  Apacheのデフォルト設定はcharset=UTF-8をレスポンスヘッダーで強制するため、
  アップロードされるサイトにUTF-8とShift_JIS(Word書き出しHTML等)が混在する
  現状では、ファイル自身の<meta charset>宣言より優先されて文字化けする。
  Offにしてブラウザに各ファイルの宣言を判断させる。
- gian.htmはルート直下または1階層下フォルダを探索(__MACOSXは除外)
- 見つからなければ展開ディレクトリを削除してエラー
- Zipではなく単体ファイル(PDF・jpg・jpeg・png・gif・webp)をアップロード
  した場合はこの探索は行わず、拡張子ホワイトリストで許可した種類だけを
  そのまま保存してそのまま開く(ファイル名にgian.htmを要求しない)
- ヘッダー画像等のアップロードは画像形式(jpg/png/webp)のみ許可し、
  リサイズ・再エンコードして保存する
- Wi-Fiパスワードは閲覧権限のある組織メンバーだけが見られること
- マルチテナント境界: organization_id によるスコープ漏れを疑うテストを書く
  (他組織のsites/meetings/materialsのURL直叩きで403/404になること)

## デザイン方針
- 管理画面・LPのUI作成・改修時は frontend-design スキルを適用する
- トーン: 青年会議所の運営ツールとして、誠実さと前向きなエネルギーが
  両立するデザイン。堅すぎず、しかし議案書を扱うのにふさわしい品位を保つ
- サービス名「あなた(の)次第(Your agenda)」をLP・ログイン画面で印象的に見せる
- LPは「毎月タバコ1箱分で委員会運営が楽になる」を軸にしたコピーで構成する
- Breeze標準のレイアウト(layouts/app.blade.php)をベースに管理画面を統一
- デザイン変更時は機能・ルーティング・バリデーションに手を加えないこと
- 進め方: まず機能を動く状態まで実装し、その後デザインを磨く2段階で行う
- **ダークモードの配色は、Tailwind標準のgray-*系ではなくブランドトークン
  (ink/paper/brass/leather、tailwind.config.jsのcolors参照)を使うこと**。
  Breezeの標準コンポーネント(x-dropdown、x-text-input以外の生の
  select/textarea等)をコピーして使うと`dark:bg-gray-900`のような汎用色が
  混入しやすく、実際に複数箇所で「他のUIパーツと色が浮く」不具合が
  発生した。特に`dark:bg-night`(ページ背景)と`dark:bg-ink-900`は
  たまたま同一色(#16110B)のため、テーブルヘッダー等の背景に
  `dark:bg-ink-900`を使うと背景と一体化して見えなくなる点に注意
  (カード本体は`dark:bg-ink-800`、それより目立たせたい見出し帯は
  `dark:bg-ink-700`を使う)
- ビュー全体からgray-*系を一掃済み(約700箇所)。置き換えの対応表は、
  ライト: gray-100→ink-50 / 200→ink-100 / 300→ink-200 / 400→ink-300 /
  500→ink-400 / 600→ink-500 / 700→ink-600 / 800→ink-700 / 900→ink-800
  (bg-gray-50はpaper-100)、ダーク(文字色): gray-100・200→paper-100 /
  300→ink-100 / 400→ink-200 / 500→ink-300。ink-300・ink-500はこのために
  tailwind.config.jsへ追加した中間色。ダークモードの枠線は、区切り線は
  `dark:border-ink-700`、入力欄・チェックボックス・次第項目の枠など
  「囲み」は`dark:border-ink-600`(x-text-inputと同じ)を使う。
  ファイル選択欄の標準ボタンも`file:`バリアントでブランド色にしている
- `tests/Feature/BrandColorTokensTest.php`がビュー内のgray-*の再混入を
  検出する(emails/exportsはTailwindのビルド対象外のため除外)
- **文字色はWCAG AA(コントラスト比4.5:1以上)を満たす組み合わせを使う**。
  ライト(背景paper-50/100/200)の補助テキストは`text-ink-500`(約7.7:1)、
  見出し・ラベルは`text-ink-600`以上、本文は`text-ink-800`。`text-ink-400`は
  アイコン程度にとどめ、`text-ink-300`は文字に使わない。ダーク(背景
  ink-700/800/900)の補助テキストは`dark:text-ink-200`、リンク・アクセントは
  `dark:text-leather-200`(leather-300は約4.1〜4.5:1で不足)。半透明の
  `text-paper-100/NN`は60%以上にする。同テストがこれらの再混入も検出する。
  入力欄のプレースホルダーもapp.cssでブランド色(ライトink-400・ダーク
  ink-300)に指定している。LPのヒーローは写真の上に文字を載せるため、
  左側に横方向のグラデーションを重ねて文字の背景を暗くしている

## 実装の推奨順序
1. organizations / role / マルチテナント基盤(既存sitesにorganization_id追加) ✅
2. メンバー管理 + 誕生日抽出 ✅
3. 会議管理 + 次第(agenda_items) + Zip議案リンク ✅
4. ダッシュボード4ペイン(カレンダー埋め込み含む) ✅
5. 資料置き場 ✅
6. 基本設定(ヘッダー画像・組織情報・一括ダウンロード) ✅
7. LP + 組織登録フロー ✅
8. 課金(Stripe + Laravel Cashier、14日間無料トライアル) ✅