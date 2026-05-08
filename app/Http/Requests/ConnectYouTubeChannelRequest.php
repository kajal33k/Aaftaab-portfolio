<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConnectYouTubeChannelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'channel_input' => ['required', 'string', 'max:255'],
            'youtube_account_id' => ['required', 'integer', 'exists:youtube_accounts,id'],
        ];
    }
}
