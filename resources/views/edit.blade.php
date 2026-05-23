<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل بيانات الطالب</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-6 text-gray-800">تعديل بيانات الطالب</h2>

        <form action="{{ route('students.update', $student->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-gray-700 mb-1">الاسم الكامل</label>
                <input type="text" name="name" value="{{ $student->name }}" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-1">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ $student->email }}" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-1">رقم الهاتف</label>
                <input type="text" name="phone" value="{{ $student->phone }}" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-1">الدورة / التخصص</label>
                <input type="text" name="course" value="{{ $student->course }}" class="w-full p-2 border rounded" required>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">تحديث البيانات</button>
                <a href="{{ route('students.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">إلغاء</a>
            </div>
        </form>
    </div>
</body>
</html>