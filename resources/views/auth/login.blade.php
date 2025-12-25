<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل دخول الأدمن</title>
</head>
<body>

<h2>تسجيل دخول الأدمن</h2>

@if($errors->any())
    <div style="color:red;">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <label>رقم الهاتف:</label>
    <input type="text" name="phone" required><br><br>

    <label>كلمة المرور:</label>
    <input type="password" name="password" required><br><br>

    <button type="submit">تسجيل الدخول</button>
</form>

</body>
</html>
