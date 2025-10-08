<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetTaskByIdRequest extends FormRequest
{
    public function getId(): int
    {
        return $this->route('id');
    }
}
