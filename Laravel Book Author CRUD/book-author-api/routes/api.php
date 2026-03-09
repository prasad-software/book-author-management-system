<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Author Routes
|--------------------------------------------------------------------------
|
| API endpoints for managing authors.
| Routes:
|   GET    /api/authors       - List all authors
|   POST   /api/authors       - Create a new author
|   GET    /api/authors/{id}  - Get a specific author
|   PUT    /api/authors/{id}  - Update an author
|   DELETE /api/authors/{id}  - Delete an author
|
*/
Route::apiResource('authors', AuthorController::class);

/*
|--------------------------------------------------------------------------
| Book Routes
|--------------------------------------------------------------------------
|
| API endpoints for managing books.
| Routes:
|   GET    /api/books       - List all books
|   POST   /api/books       - Create a new book
|   GET    /api/books/{id}  - Get a specific book
|   PUT    /api/books/{id}  - Update a book
|   DELETE /api/books/{id}  - Delete a book
|
*/
Route::apiResource('books', BookController::class);
