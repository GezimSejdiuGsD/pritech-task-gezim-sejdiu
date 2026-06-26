<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use App\Models\User;

class LocalAutoLogin
{
    public function handle($request, $next)
    {
        if (app()->environment('local') && !auth()->check()) {
            // Automatically find the seeder's Test User and log them in
            $testUser = User::where('email', 'test@example.com')->first();
            if ($testUser) {
                auth()->login($testUser);
            }
        }
        return $next($request);
    }
}

Route::get('/', function () {
    return redirect()->route('projects.index');
});

Route::middleware(LocalAutoLogin::class)->group(function () {

    // All resource and AJAX routes are now safely simulated under the Test User
    Route::resource('projects', ProjectController::class);
    Route::resource('issues', IssueController::class);
    Route::resource('tags', TagController::class)->only(['index', 'store']);

    Route::prefix('issues/{issue}')->name('issues.')->group(function () {
        Route::post('users/toggle', [IssueController::class, 'toggleUser'])->name('users.toggle');
        Route::post('tags/toggle', [TagController::class, 'toggleTag'])->name('tags.toggle');
        Route::get('comments', [CommentController::class, 'index'])->name('comments.index');
        Route::post('comments', [CommentController::class, 'store'])->name('comments.store');
    });

});