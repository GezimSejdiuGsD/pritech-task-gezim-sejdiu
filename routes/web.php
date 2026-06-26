<?php

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return redirect()->route('projects.index');
});


//Core CRUD Routes (Standard Blade Views)

Route::resource('projects', ProjectController::class);
Route::resource('issues', IssueController::class);
Route::resource('tags', TagController::class)->only(['index', 'store']);


//AJAX Endpoints (JavaScript Dynamic Requests)
Route::prefix('issues/{issue}')->name('issues.')->group(function () {
    // Tags AJAX Toggle (Attach/Detach)
    Route::post('tags/toggle', [TagController::class, 'toggleTag'])->name('tags.toggle');

    // Comments AJAX Endpoints
    Route::get('comments', [CommentController::class, 'index'])->name('comments.index');
    Route::post('comments', [CommentController::class, 'store'])->name('comments.store');
});