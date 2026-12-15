<?php

use App\Http\Controllers\Article\ArticleController;
use App\Http\Controllers\Article\PostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Tag\TagController;
use App\Http\Controllers\Technology\TechnologyController;
use App\Http\Controllers\Project\ProjectController;
use App\Http\Controllers\Journey\JourneyController;
use App\Http\Controllers\Certificate\CertificateController;
use App\Http\Controllers\Comment\CommentController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Skill\SkillGroupController;
use App\Http\Controllers\Skill\SkillItemController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->middleware('throttle:auth')->group(function () {
        Route::post('/register', [ RegisterController::class, 'register' ]); // all
        Route::post('/login', [ LoginController::class, 'login' ]); // all 
        Route::post('/logout', [ LogoutController::class, 'logout' ])->middleware('auth:sanctum'); // admin & author
    });

    Route::prefix('categories')->middleware('throttle:categories')->group(function () {
        Route::get('/', [ CategoryController::class, 'index' ]); // all
        Route::get('/{slug}', [ CategoryController::class, 'show' ]); // all
        
        Route::middleware(['auth:sanctum', 'role:admin,author'])->group(function () {
            Route::post('/', [ CategoryController::class, 'store' ]); // admin & author
            Route::put('/{id}', [ CategoryController::class, 'update' ]); // admin & author
            Route::delete('/{id}', [ CategoryController::class, 'destroy' ]); // admin & author
        });
    });

    Route::prefix('tags')->middleware('throttle:tags')->group(function () {
        Route::get('/', [ TagController::class, 'index' ]); // all
        Route::get('/{slug}', [ TagController::class, 'show' ]); // all
        
        Route::middleware(['auth:sanctum', 'role:admin,author'])->group(function () {
            Route::post('/', [ TagController::class, 'store' ]); // admin & author
            Route::put('/{id}', [ TagController::class, 'update' ]); // admin & author
            Route::delete('/{id}', [ TagController::class, 'destroy' ]); // admin & author
        });
    });

    Route::prefix('technologies')->middleware('throttle:technologies')->group(function () {
        Route::get('/', [ TechnologyController::class, 'index' ]); // all
        Route::get('/{slug}', [ TechnologyController::class, 'show' ]); // all
        
        Route::middleware(['auth:sanctum', 'role:admin,author'])->group(function () {
            Route::post('/', [ TechnologyController::class, 'store' ]); // admin & author
            Route::put('/{id}', [ TechnologyController::class, 'update' ]); // admin & author
            Route::delete('/{id}', [ TechnologyController::class, 'destroy' ]); // admin & author
        });
    });

    Route::prefix('projects')->middleware('throttle:projects')->group(function () {
        Route::get('/', [ ProjectController::class, 'index' ]); // all
        Route::get('/{id}', [ ProjectController::class, 'show' ]); // all
        
        Route::middleware(['auth:sanctum', 'role:admin,author'])->group(function () {
            Route::post('/', [ ProjectController::class, 'store' ]); // admin & author
            Route::post('/{id}', [ ProjectController::class, 'update' ]); // POST for update to support multipart/form-data image upload
            Route::delete('/{id}', [ ProjectController::class, 'destroy' ]); // admin & author
        });
    });

    Route::prefix('journeys')->middleware('throttle:journeys')->group(function () {
        Route::get('/', [ JourneyController::class, 'index' ]); // all
        Route::get('/{id}', [ JourneyController::class, 'show' ]); // all
        
        Route::middleware(['auth:sanctum', 'role:admin,author'])->group(function () {
            Route::post('/', [ JourneyController::class, 'store' ]); // admin & author
            Route::put('/{id}', [ JourneyController::class, 'update' ]); // admin & author
            Route::delete('/{id}', [ JourneyController::class, 'destroy' ]); // admin & author
        });
    });

    Route::prefix('certificates')->middleware('throttle:certificates')->group(function () {
        Route::get('/', [ CertificateController::class, 'index' ]); // all
        Route::get('/{id}', [ CertificateController::class, 'show' ]); // all
        
        Route::middleware(['auth:sanctum', 'role:admin,author'])->group(function () {
            Route::post('/', [ CertificateController::class, 'store' ]); // admin & author
            Route::put('/{id}', [ CertificateController::class, 'update' ]); // admin & author
            Route::delete('/{id}', [ CertificateController::class, 'destroy' ]); // admin & author
        });
    });

    Route::prefix('users')->middleware(['throttle:users', 'auth:sanctum', 'role:admin'])->group(function () {
        Route::post('/', [ UserController::class, 'store' ]); // admin
        Route::get('/', [ UserController::class, 'index' ]); // admin
        Route::get('/{id}', [ UserController::class, 'show' ]); // admin
        Route::put('/{id}', [ UserController::class, 'update' ]); // admin
        Route::delete('/{id}', [ UserController::class, 'destroy' ]); // admin
    });

    Route::prefix('comments')->middleware('throttle:comments')->group(function () {
        Route::post('/', [ CommentController::class, 'store' ])->middleware('throttle:comments-post'); // all

        Route::middleware(['auth:sanctum', 'role:admin,author'])->group(function () {
            Route::get('/', [ CommentController::class, 'index' ]); // ?
            Route::patch('/{id}/approve', [ CommentController::class, 'approve' ]); // admin & author toggle
            Route::delete('/{id}', [ CommentController::class, 'destroy' ]); // admin & author
        });
    });

    Route::prefix('profiles')->middleware(['throttle:profiles', 'auth:sanctum', 'role:admin,author'])->group(function () {
        Route::get('/', [ ProfileController::class, 'me' ]); // admin & author
        Route::get('/{username}', [ ProfileController::class, 'show' ]); // admin & author
        Route::put('/', [ ProfileController::class, 'update' ]); // admin & author
        Route::delete('/', [ ProfileController::class, 'destroy' ]); // admin & author
    });

    Route::prefix('articles')->middleware('throttle:articles')->group(function () {
        Route::get('/', [ ArticleController::class, 'index' ]); // all
        Route::get('/{slug}', [ ArticleController::class, 'show' ]); // all
    });

    Route::prefix('posts')->middleware(['throttle:posts', 'auth:sanctum', 'role:admin,author'])->group(function () {
        Route::get('/', [ PostController::class, 'index' ]);
        Route::post('/upload-image', [ PostController::class, 'uploadImage' ]);
        Route::post('/', [ PostController::class, 'store' ]);
        Route::post('/{id}', [ PostController::class, 'update' ]);
        Route::delete('/{id}', [ PostController::class, 'destroy' ]);
    });

    Route::prefix('skills')->middleware('throttle:skills')->group(function () {
        Route::get('/groups', [ SkillGroupController::class, 'index' ]);
        Route::get('/groups/{id}', [ SkillGroupController::class, 'show' ]);
        Route::get('/items', [ SkillItemController::class, 'index' ]);
        Route::get('/items/{id}', [ SkillItemController::class, 'show' ]);

        Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
            Route::post('/groups', [ SkillGroupController::class, 'store' ]);
            Route::put('/groups/{id}', [ SkillGroupController::class, 'update' ]);
            Route::delete('/groups/{id}', [ SkillGroupController::class, 'destroy' ]);

            Route::post('/items', [ SkillItemController::class, 'store' ]);
            Route::post('/items/{id}', [ SkillItemController::class, 'update' ]); // using POST for file upload updates
            Route::delete('/items/{id}', [ SkillItemController::class, 'destroy' ]);
        });
    });
});
