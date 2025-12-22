@extends('layouts.auth')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold">Welcome, {{ Auth::user()->name }}!</h1>
    <p class="mt-4">You are logged in.</p>
@endsection