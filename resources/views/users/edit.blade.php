<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل المستخدم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="mb-4">تعديل بيانات المستخدم</h2>
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">كلمة المرور الجديدة (اختياري)</label>
            <input type="password" name="password" class="form-control" placeholder="اتركيها فارغة إذا لم تقومي بتغييرها">
        </div>
        <button type="submit" class="btn btn-warning">حفظ التعديلات</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</body>
</html>