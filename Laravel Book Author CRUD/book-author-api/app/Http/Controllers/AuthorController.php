<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Models\Author;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class AuthorController extends Controller
{
    /**
     * Display a listing of authors.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $authors = Author::withCount('books')->get();

        return response()->json([
            'success' => true,
            'message' => 'Authors retrieved successfully',
            'data' => $authors,
        ], Response::HTTP_OK);
    }

    /**
     * Store a newly created author.
     *
     * @param StoreAuthorRequest $request
     * @return JsonResponse
     */
    public function store(StoreAuthorRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $author = Author::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Author created successfully',
            'data' => $author,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified author.
     *
     * @param Author $author
     * @return JsonResponse
     */
    public function show(Author $author): JsonResponse
    {
        $author->load('books');
        $author->loadCount('books');

        return response()->json([
            'success' => true,
            'message' => 'Author retrieved successfully',
            'data' => $author,
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified author.
     *
     * @param UpdateAuthorRequest $request
     * @param Author $author
     * @return JsonResponse
     */
    public function update(UpdateAuthorRequest $request, Author $author): JsonResponse
    {
        $validated = $request->validated();

        $author->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Author updated successfully',
            'data' => $author->fresh(),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified author.
     *
     * @param Author $author
     * @return JsonResponse
     */
    public function destroy(Author $author): JsonResponse
    {
        $author->delete();

        return response()->json([
            'success' => true,
            'message' => 'Author deleted successfully',
            'data' => null,
        ], Response::HTTP_OK);
    }
}
