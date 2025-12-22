<?php

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;


// TODO untuk tester styling akan diimplementasikan ke design utama
Route::get('/test/style', function () {
    return view('design_test');
});


Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/test-queue', function () {
    \App\Jobs\TestJob::dispatch();
    return 'Job dispatched!';
});

Route::get('/test-mail', function () {
    $user = User::first();
    Mail::to($user->email)->queue(new \App\Mail\WelcomeMail($user));
    return 'Mail dikirim ke queue!';
});
