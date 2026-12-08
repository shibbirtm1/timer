<?php

namespace App\Http\Requests;

use App\Enums\TimerMode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'default_timer_mode' => ['required', Rule::enum(TimerMode::class)],
            'default_focus_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'default_countdown_seconds' => ['required', 'integer', 'min:1', 'max:86400'],
            'use_24_hour_clock' => ['required', 'boolean'],
            'timer_sound_enabled' => ['required', 'boolean'],
        ];
    }
}
