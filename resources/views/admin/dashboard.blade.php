@extends('layouts.app')

@section('content')
<h1>لوحة تحكم الأدمن</h1>

<div>
    <p>إجمالي المستخدمين: {{ $stats['total_users'] }}</p>
    <p>المستخدمون المعلقون: {{ $stats['pending_users'] }}</p>
    <p>المستخدمون الموافق عليهم: {{ $stats['approved_users'] }}</p>
</div>

<a href="{{ route('admin.users.pending') }}">عرض المستخدمين المعلقين</a>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">تسجيل خروج</button>
</form>

@endsection
