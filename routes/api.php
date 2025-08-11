<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ApplyServiceController;
use App\Http\Controllers\SoloProviderController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\SoloRequesterController;
use App\Http\Controllers\CompanyproviderController;
use App\Http\Controllers\CompanyRequesterController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
Route::post('/reset-password', [PasswordResetController::class, 'reset']);
Route::middleware('auth:sanctum')->get('/profile', [ProfileController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);


});
Route::middleware(['auth:sanctum', 'roletype:provider,solo'])
    ->post('/solo-provider-action', [SoloProviderController::class, 'handle']);

Route::middleware(['auth:sanctum', 'roletype:provider,company'])
    ->post('/company-provider-action', [CompanyproviderController::class, 'handle']);


Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/jobs/{job}/apply', [ApplyServiceController::class, 'apply'])->name('jobs.apply');
});

Route::middleware(['auth:sanctum', 'roletype:seeker,solo'])
    ->post('/solo-seeker-action', [SoloRequesterController::class, 'handle']);

Route::middleware(['auth:sanctum', 'roletype:seeker,company'])
    ->post('/company-seeker-action', [CompanyRequesterController::class, 'handle']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/jobs', [JobController::class, 'store']);
});
  Route::get('/jobs', [JobController::class, 'index']);   
Route::get('/jobs/{job}', [JobController::class, 'show']);



Route::middleware('auth:sanctum')->get('/search-my-jobs', [JobController::class, 'searchMyJobs'])
    ->name('jobs.searchMine');

Route::middleware('auth:sanctum')->get('/jobs/{job}/candidates', [JobController::class, 'candidates']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/invitations', [InvitationController::class, 'store']); // requester sends
    Route::get('/invitations', [InvitationController::class, 'index']);  // provider list
    Route::post('/invitations/{invitation}/accept', [InvitationController::class, 'accept']);
    Route::post('/invitations/{invitation}/reject', [InvitationController::class, 'reject']);
});
