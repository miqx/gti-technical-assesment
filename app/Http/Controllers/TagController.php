<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tag\TagDestroyRequest;
use App\Http\Requests\Tag\TagIndexRequest;
use App\Http\Requests\Tag\TagStoreRequest;
use App\Http\Requests\Tag\TagUpdateRequest;
use App\Http\Resources\TagResource;
use App\Http\Resources\TagResourceCollection;
use App\Repositories\Contracts\TagRepositoryInterface;

class TagController extends Controller
{
    public function __construct(private TagRepositoryInterface $tagRepository)
    {

    }
    public function index(TagIndexRequest $request) : mixed
    {
        return new TagResourceCollection($this->tagRepository->all());
    }

    public function store(TagStoreRequest $request) : mixed
    {
        return new TagResource(
            $this->tagRepository
                ->create($request->validated())
        );
    }

    public function update(TagUpdateRequest $request) : mixed
    {
        return new TagResource($this->tagRepository->update(
            data: $request->validated(),
            id: $request->tag->id
        ));
    }

    public function delete(TagDestroyRequest $request) : mixed
    {
        $request->tag->delete();
        return response()->json(['message' => 'Tag deleted successfully']);
    }
}
