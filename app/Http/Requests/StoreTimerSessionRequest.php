<?php

namespace App\Http\Requests;

use App\Enums\TimerMode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTimerSessionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mode' => ['required', Rule::enum(TimerMode::class)],
            'label' => ['nullable', 'string', 'max:100'],
            'duration_seconds' => ['required', 'integer', 'min:1', 'max:86400'],
            'target_seconds' => ['nullable', 'integer', 'min:1', 'max:86400'],
            'started_at' => ['required', 'date', 'before_or_equal:now'],
            'ended_at' => ['required', 'date', 'after_or_equal:started_at', 'before_or_equal:now'],
        ];
    }
}
