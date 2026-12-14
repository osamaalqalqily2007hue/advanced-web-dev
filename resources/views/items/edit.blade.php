<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل منتج</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-warning">
            <h4 class="mb-0">تعديل بيانات المنتج</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('items.update', $item) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" value="{{ old('name', $item->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">السعر</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $item->price) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">الكمية المتوفرة</label>
                    <input type="number" name="stock" value="{{ old('stock', $item->stock) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $item->description) }}</textarea>
                </div>

                <button type="submit" class="btn btn-warning">حفظ التعديلات</button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">رجوع</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>