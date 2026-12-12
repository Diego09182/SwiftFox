@extends('layouts.app')

@section('content')
<div class="container">
    <h1>重設密碼</h1>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label for="email">電子郵件</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">新密碼</label>
        <input id="password" type="password" name="password" minlength="8" maxlength="15" required>

        <label for="password_confirmation">確認新密碼</label>
        <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" maxlength="15" required>

        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach

        <button type="submit">確認重設</button>
    </form>
</div>
@endsection
