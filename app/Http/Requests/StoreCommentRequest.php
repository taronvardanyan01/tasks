<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public const COMMENT = 'comment';
    public const USER_ID = 'user_id';

    public function rules(): array
    {
        return [
            self::COMMENT => 'required|string|min:3',
            self::USER_ID => 'required|integer|exists:users,id',
        ];
    }

    public function getTaskId(): int
    {
        return $this->route('id');
    }

    public function getComment(): string
    {
        return $this->get(self::COMMENT);
    }

    public function getUserId(): int
    {
        return $this->get(self::USER_ID);
    }
}
