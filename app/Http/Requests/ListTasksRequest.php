<?php

namespace App\Http\Requests;

use App\Enums\TaskStatus;
use App\Enums\TaskPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListTasksRequest extends FormRequest
{
    public const STATUS = 'status';
    public const PRIORITY = 'priority';
    public const USER_ID = 'user_id';

    public function rules(): array
    {
        return [
            self::STATUS => [
                'nullable',
                'string',
                Rule::enum(TaskStatus::class)
            ],

            self::PRIORITY => [
                'nullable',
                'string',
                Rule::enum(TaskPriority::class)
            ],

            self::USER_ID => [
                'nullable',
                'integer',
                'exists:users,id',
            ]
        ];
    }

    public function getStatus(): ?string
    {
        return $this->get(self::STATUS);
    }

    public function getPriority(): ?string
    {
        return $this->get(self::PRIORITY);
    }

    public function getUserId(): ?int
    {
        return $this->get(self::USER_ID);
    }
}
