@extends('layouts.app')

@section('content')
<h1>المستخدمون المعلقون</h1>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>الاسم الكامل</th>
            <th>الهاتف</th>
            <th>الحالة</th>
            <th>إجراءات</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->first_name }} {{ $user->last_name }}</td>
            <td>{{ $user->phone }}</td>
            <td>{{ $user->status }}</td>
            <td>
                <form action="{{ route('admin.users.approve', $user->id) }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit">موافقة</button>
                </form>
                <form action="{{ route('admin.users.reject', $user->id) }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit">رفض</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $users->links() }}

<a href="{{ route('admin.dashboard') }}">العودة للوحة التحكم</a>
@endsection
