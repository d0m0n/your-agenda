import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * メンバー一覧の表示形式(表形式/カード形式)。切り替えボタンはタイトル
 * バー領域、表示自体は本文領域と、レイアウト上は別ツリーになるため
 * Alpineのstoreで状態を共有する。
 */
const wideQuery = window.matchMedia('(min-width: 768px)');

Alpine.store('membersView', {
    mode: localStorage.getItem('membersViewMode') || 'table',
    // スマホ幅(md未満)では表形式を使わず、常にカード形式で表示する
    wide: wideQuery.matches,

    set(mode) {
        this.mode = mode;
        localStorage.setItem('membersViewMode', mode);
    },
});

wideQuery.addEventListener('change', (event) => {
    Alpine.store('membersView').wide = event.matches;
});

/**
 * Submits a multipart form via XHR so the upload progress can be tracked,
 * then swaps in the server's response as-is (redirect target on success,
 * or the same form re-rendered with validation errors) — mirrors a normal
 * form submission, just with a progress bar during the upload itself.
 */
Alpine.data('uploadProgress', () => ({
    uploading: false,
    percent: 0,

    submitViaXhr(event) {
        const form = event.target;
        const xhr = new XMLHttpRequest();

        this.uploading = true;
        this.percent = 0;

        xhr.upload.addEventListener('progress', (e) => {
            if (e.lengthComputable) {
                this.percent = Math.round((e.loaded / e.total) * 100);
            }
        });

        xhr.addEventListener('load', () => {
            document.open();
            document.write(xhr.responseText);
            document.close();
            history.replaceState(null, '', xhr.responseURL || form.action);
        });

        xhr.addEventListener('error', () => {
            this.uploading = false;
            alert('アップロードに失敗しました。通信環境をご確認のうえ、もう一度お試しください。');
        });

        xhr.open(form.method || 'POST', form.action, true);
        xhr.send(new FormData(form));
    },
}));

/**
 * ドラッグ&ドロップ対応のファイル選択欄(x-file-drop-input)。選択された
 * ファイル名を表示し、titleTargetId の入力欄が空(または前回自動入力した
 * 値のまま)なら、ファイル名(拡張子なし)をタイトルとして自動入力する。
 */
Alpine.data('fileDrop', (titleTargetId = null) => ({
    dragging: false,
    fileName: '',
    autoTitle: '',

    drop(event) {
        this.dragging = false;
        const file = event.dataTransfer?.files?.[0];
        if (!file) {
            return;
        }

        const transfer = new DataTransfer();
        transfer.items.add(file);
        this.$refs.input.files = transfer.files;
        this.changed();
    },

    changed() {
        const file = this.$refs.input.files?.[0];
        this.fileName = file ? file.name : '';

        const titleInput = titleTargetId ? document.getElementById(titleTargetId) : null;
        if (!file || !titleInput) {
            return;
        }

        const current = titleInput.value.trim();
        if (current === '' || current === this.autoTitle) {
            this.autoTitle = file.name.replace(/\.[^.]+$/, '');
            titleInput.value = this.autoTitle;
        }
    },
}));

/**
 * [data-preserve-scroll] 内のフォーム送信(次第の追加・並べ替え・編集等)は
 * サーバー側でリダイレクトされ画面全体が再読み込みされるため、そのままでは
 * 毎回ページ先頭に戻ってしまう。送信直前のスクロール位置を覚えておき、
 * 再読み込み後に同じ位置へ戻す。XHRでのアップロード(uploadProgress)も
 * submitイベント自体は発火するため同じ仕組みで復元される。
 */
const scrollStorageKey = `preserveScroll:${location.pathname}`;

document.addEventListener('submit', (event) => {
    if (event.target.closest('[data-preserve-scroll]')) {
        sessionStorage.setItem(scrollStorageKey, String(window.scrollY));
    }
}, true);

const savedScroll = sessionStorage.getItem(scrollStorageKey);
if (savedScroll !== null) {
    sessionStorage.removeItem(scrollStorageKey);
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }
    window.scrollTo(0, Number(savedScroll));
}

// 直前に操作した次第項目が画面外にある場合だけ、最小限のスクロールで見える位置に出す。
const highlighted = document.querySelector('[data-agenda-highlight]');
if (highlighted) {
    const rect = highlighted.getBoundingClientRect();
    if (rect.top < 0 || rect.bottom > window.innerHeight) {
        highlighted.scrollIntoView({ block: 'nearest' });
    }
}

// 表の行ごとの「…」メニュー。表はoverflow-x-autoの枠の中にあり、
// 通常のabsolute配置だと枠で切れてしまうため、メニュー本体はx-teleportで
// bodyへ出し、ボタンの位置からfixedで配置する。画面下端に近い行では上に開く。
Alpine.data('rowMenu', () => ({
    open: false,
    position: {},

    init() {
        const close = () => this.close();
        window.addEventListener('scroll', close, true);
        window.addEventListener('resize', close);
    },

    toggle() {
        this.open ? this.close() : this.show();
    },

    show() {
        const rect = this.$refs.trigger.getBoundingClientRect();
        const menuWidth = 192;
        const estimatedHeight = 200;
        const left = Math.max(8, Math.min(rect.right - menuWidth, window.innerWidth - menuWidth - 8));
        const opensUp = rect.bottom + 4 + estimatedHeight > window.innerHeight && rect.top > estimatedHeight;

        this.position = opensUp
            ? { left: `${left}px`, top: 'auto', bottom: `${window.innerHeight - rect.top + 4}px` }
            : { left: `${left}px`, top: `${rect.bottom + 4}px`, bottom: 'auto' };
        this.open = true;
        this.$nextTick(() => this.$refs.menu?.querySelector('[role="menuitem"]')?.focus());
    },

    close() {
        this.open = false;
    },

    closeIfOutside(event) {
        if (! this.$refs.trigger.contains(event.target)) {
            this.close();
        }
    },
}));

/**
 * 文字列をクリップボードにコピーする。Clipboard APIが使えない・拒否された
 * 環境(古いブラウザやアプリ内ブラウザ等)では、一時的なテキストエリアを
 * 選択してコピーする旧来の方法にフォールバックする。成否をPromiseで返す。
 */
window.copyText = async (text) => {
    try {
        await navigator.clipboard.writeText(text);

        return true;
    } catch {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        const copied = document.execCommand('copy');
        textarea.remove();

        return copied;
    }
};

Alpine.start();
