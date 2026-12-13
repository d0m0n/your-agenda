<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\EnforcesStorageQuota;
use App\Models\Meeting;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSiteRequest extends FormRequest
{
    use EnforcesStorageQuota;

    public function authorize(): bool
    {
        return $this->user()?->can('manage') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $meeting = $this->route('meeting');

        return [
            // 省略時はアップロードしたファイル名(拡張子なし)をタイトルにする(SiteController)。
            'title' => ['nullable', 'string', 'max:255'],
            'zip_file' => ['required', 'file', 'mimes:zip,pdf,jpg,jpeg,png,gif,webp', 'max:'.(200 * 1024)],
            // アップロードと同時にリンクする次第項目。会議専用の議案ファイルのため、
            // 同じ会議の次第項目だけを受け付ける(他会議・他組織の項目IDは拒否)。
            'agenda_item_id' => $meeting instanceof Meeting
                ? ['nullable', 'integer', Rule::exists('agenda_items', 'id')->where('meeting_id', $meeting->id)]
                : ['prohibited'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $this->enforceStorageQuota($validator, ['zip_file']);
    }

    /**
     * 入力されたタイトル。空欄ならアップロードしたファイル名(拡張子なし)を使う。
     */
    public function siteTitle(): string
    {
        if ($this->filled('title')) {
            return (string) $this->string('title');
        }

        $name = pathinfo($this->file('zip_file')->getClientOriginalName(), PATHINFO_FILENAME);

        return mb_substr($name !== '' ? $name : '議案ファイル', 0, 255);
    }
}
