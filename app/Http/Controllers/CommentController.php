<?php

namespace App\Http\Controllers;

use App\Services\DTO\StoreCommentDTO;
use App\Http\Resources\CommentResource;
use App\Http\Requests\StoreCommentRequest;
use App\Services\Actions\Comment\AddCommentAction;
use Illuminate\Validation\ValidationException;

class CommentController extends Controller
{
    public function __construct(
        private readonly AddCommentAction $addCommentAction,
    ) {}

    /**
     * @throws ValidationException
     */
    public function store(StoreCommentRequest $request): CommentResource
    {
        $dto = StoreCommentDTO::fromRequest($request);

        $comment = $this->addCommentAction->run($dto);

        return new CommentResource($comment);
    }
}
