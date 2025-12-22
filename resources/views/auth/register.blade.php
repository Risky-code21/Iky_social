@extends('layouts.auth')

@section('title', 'Register')
@section('form-action','/register')
@section('heading', 'Start your medsos daily')
@section('paragraph', 'Create an account to start your journey.')
@section('form-field')
    @parent
    <x-auth.input 
        id="name" 
        name="name" 
        type="text" 
        label="Username" 
        container_style="max-w-sm"
        required 
    />

    <x-auth.input 
        id="email" 
        name="email" 
        type="email" 
        label="Email" 
        container_style="max-w-sm"
        required 
    />

    <x-auth.input 
        id="password" 
        name="password" 
        type="password" 
        label="Password" 
        container_style="max-w-sm"
        input_style="pr-[var(--spacing-xl)]"
        required 
    />

    <x-auth.input 
        id="password_confirmation" 
        name="password_confirmation" 
        type="password" 
        label="Confirm your password" 
        container_style="max-w-sm"
        input_style="pr-[var(--spacing-xl)]"
        required 
    />


    {{-- 
    <x-auth.checkbox 
        id="terms" 
        name="terms" 
        label="I agree with the terms" 
    /> --}}

    <button type="submit" class="btn-common max-w-sm mx-auto">Sign Up</button>
@endsection

@section('redirect-action')
    <p class="text-center">already have an account? <a href="{{route('login')}}" class="font-semibold">Sign In now</a></p>
@endsection
