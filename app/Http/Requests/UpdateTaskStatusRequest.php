<?php

namespace App\Http\Requests;

use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskStatusRequest extends FormRequest
{
    public const USER_ID = 'user_id';
    public const STATUS = 'status';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::USER_ID => [
                'required',
                'integer',
                'exists:users,id',
            ],

            self::STATUS => [
                'required',
                Rule::enum(TaskStatus::class)
            ],
        ];
    }

    public function getUserId(): int
    {
        return $this->get(self::USER_ID);
    }

    public function getStatus(): string
    {
        return $this->get(self::STATUS);
    }

    public function getId(): int
    {
        return $this->route('id');
    }
}
