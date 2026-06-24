<?php

use App\Http\Controllers\IssueTracker\IssueCommentController;
use App\Http\Controllers\IssueTracker\IssueController;
use App\Http\Controllers\IssueTracker\IssueTagController;
use App\Http\Controllers\IssueTracker\ProjectController;
use App\Http\Controllers\IssueTracker\TagController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->prefix('issue-tracker')
    ->name('issue-tracker.')
    ->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::resource('issues', IssueController::class);
        Route::resource('tags', TagController::class)->only(['index', 'store']);

        Route::get('issues/{issue}/comments', [IssueCommentController::class, 'index'])
            ->name('issues.comments.index');
        Route::post('issues/{issue}/comments', [IssueCommentController::class, 'store'])
            ->name('issues.comments.store');

        Route::post('issues/{issue}/tags/{tag}', [IssueTagController::class, 'store'])
            ->name('issues.tags.store');
        Route::delete('issues/{issue}/tags/{tag}', [IssueTagController::class, 'destroy'])
            ->name('issues.tags.destroy');
    });
