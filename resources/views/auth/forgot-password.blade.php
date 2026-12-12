@extends('layouts.app')

@section('content')
<div class="container">
    <h1>忘記密碼</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label for="email">電子郵件</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email')<p>{{ $message }}</p>@enderror
        <button type="submit">寄送重設連結</button>
    </form>
</div>
@endsection
