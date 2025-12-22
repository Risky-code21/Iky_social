@extends('layouts.auth')

{{-- @section('title', 'Login')
@section('form-action', '/login')
@section('heading', 'Sign in to Iso')
@section('form-field')
    @parent
    <x-auth.input id="email" name="email" type="email" label="Email" container_style="max-w-sm" required />

    <x-auth.input id="password" name="password" type="password" label="Password" container_style="max-w-sm"
        input_style="pr-[var(--spacing-xl)]" required />

    <x-auth.checkbox id="cookie-checkbox" name="cookie-checkbox" label="Remamber me">
        <a href="#">
            Forgot password
        </a>
    </x-auth.checkbox>

    <button type="submit" class="btn-common max-w-sm mx-auto">Sign In</button>
@endsection

@section('redirect-action')
    <p class="text-center">Haven't account? <a href="{{ route('register') }}" class="font-semibold">Sign Up now</a></p>
@endsection --}}
