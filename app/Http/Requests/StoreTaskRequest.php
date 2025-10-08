<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public const TITLE = 'title';
    public const DESCRIPTION = 'description';
    public const PRIORITY = 'priority';
    public const USER_ID = 'user_id';

    public function rules(): array
    {
        return [
            self::TITLE => 'required|string|min:5|max:100',
            self::DESCRIPTION => 'nullable|string|min:3',
            self::PRIORITY => ['sometimes', Rule::enum(TaskPriority::class)],
            self::USER_ID => 'nullable|integer',
        ];
    }

    public function getTitle(): string
    {
        return $this->get(self::TITLE);
    }

    public function getDescription(): ?string
    {
        return $this->get(self::DESCRIPTION);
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
