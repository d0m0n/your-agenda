<?php

namespace App\Models;

use App\Enums\OrganizationPlan;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Cashier\Billable;

#[Fillable([
    'name', 'billing_email', 'header_image_path', 'icon_image_path', 'google_calendar_id', 'contracted_at',
    'show_meetings_pane', 'show_calendar_pane', 'show_birthday_pane', 'show_materials_pane',
    'invitation_pdf_template', 'invitation_email_template', 'invitation_line_template',
    'free_access_enabled', 'plan',
])]
class Organization extends Model
{
    use Billable, HasFactory;

    protected function casts(): array
    {
        return [
            'contracted_at' => 'date',
            'trial_ends_at' => 'datetime',
            'trial_ending_reminder_sent_at' => 'datetime',
            'access_lost_at' => 'datetime',
            'show_meetings_pane' => 'boolean',
            'show_calendar_pane' => 'boolean',
            'show_birthday_pane' => 'boolean',
            'show_materials_pane' => 'boolean',
            'free_access_enabled' => 'boolean',
            'plan' => OrganizationPlan::class,
        ];
    }

    /**
     * カード登録なしの14日間トライアル中(Cashierの汎用トライアル判定)か、
     * 有効なサブスクリプションを持っているか、または管理者が無償提供モードを
     * 有効にしているかどうか。EnsureOrganizationHasAccessミドルウェアが
     * これを見て保護ルートへのアクセス可否を判定する。
     */
    public function hasActiveAccess(): bool
    {
        return $this->free_access_enabled || $this->onGenericTrial() || $this->subscribed('default');
    }

    /**
     * プラス限定機能を利用できるかどうか。管理者パネルでplanをプラスに
     * 切り替えた組織に加え、無償提供モードの組織・トライアル中の組織は
     * 全機能を試せる方針のためtrueを返す(hasActiveAccess()と同様、
     * トライアル終了後は自動的にfalseへ戻る)。プラス限定のルート・機能は
     * Gate('plus')経由でこれを参照する。
     */
    public function hasPlusAccess(): bool
    {
        return $this->free_access_enabled || $this->onGenericTrial() || $this->plan === OrganizationPlan::Plus;
    }

    /**
     * access_lost_at(アクセス権を失った日時)からの猶予期間
     * (config('billing.deletion_grace_period_days'))が過ぎ、
     * まだアクセスが回復していない(=まだhasActiveAccess()がfalseの)
     * 組織かどうか。ProcessOrganizationRetentionコマンドが、これがtrueの
     * 組織を自動的に完全削除する。
     */
    public function isPastDeletionGracePeriod(): bool
    {
        if (! $this->access_lost_at || $this->hasActiveAccess()) {
            return false;
        }

        return $this->access_lost_at->addDays((int) config('billing.deletion_grace_period_days'))->isPast();
    }

    /**
     * トライアル中の残り日数(トライアル中でなければ0)。ナビのバッジ表示用。
     */
    public function trialDaysRemaining(): int
    {
        if (! $this->onGenericTrial()) {
            return 0;
        }

        return max(0, (int) now()->startOfDay()->diffInDays($this->trial_ends_at->startOfDay(), false));
    }

    /**
     * 管理者パネル表示用の契約状態ラベル。plan_status(廃止済み)の代わりに
     * Cashierのサブスクリプション状態・トライアル状態から都度導出する。
     */
    public function subscriptionStatusLabel(): string
    {
        if ($this->free_access_enabled) {
            return __('無償提供中');
        }

        if ($this->subscribed('default')) {
            return __('契約中');
        }

        if ($this->onGenericTrial()) {
            return __('トライアル中(残り:day日)', ['day' => $this->trialDaysRemaining()]);
        }

        if ($this->trial_ends_at) {
            return __('未契約(トライアル終了)');
        }

        return __('未契約');
    }

    /**
     * CashierがStripe顧客を新規作成するときに使うメールアドレス
     * (Stripeからの領収書・請求書メール等の最初の送付先になる)。
     * 組織にはemailカラムが無いため、一般ユーザーのログイン用メールアドレスを使う。
     * 作成後の送付先の変更は、利用者がStripeのカスタマーポータルで行う
     * (アプリ側からは上書きしない。OrganizationSettingsController::update()参照)。
     * `billing_email`は以前基本設定画面で入力できた名残で、既に入力済みの
     * 組織だけ優先して使う(入力欄は廃止済み。新たに設定する経路は無い)。
     */
    public function stripeEmail(): ?string
    {
        return $this->billing_email ?: $this->users()->where('role', UserRole::General)->value('email');
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<Site, $this>
     */
    public function sites(): HasMany
    {
        return $this->hasMany(Site::class);
    }

    /**
     * @return HasMany<Material, $this>
     */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    /**
     * @return HasMany<Member, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    /**
     * @return HasMany<Meeting, $this>
     */
    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }

    /**
     * @return HasMany<Position, $this>
     */
    public function positions(): HasMany
    {
        return $this->hasMany(Position::class);
    }

    /**
     * @return HasMany<Inquiry, $this>
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }
}
