<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام إدارة الطلاب</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">قائمة الطلاب (Query Builder)</h2>
            <a href="{{ route('students.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">إضافة طالب جديد</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="p-3 border">ID</th>
                    <th class="p-3 border">الاسم</th>
                    <th class="p-3 border">البريد الإلكتروني</th>
                    <th class="p-3 border">الهاتف</th>
                    <th class="p-3 border">الدورة/التخصص</th>
                    <th class="p-3 border text-center">العمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 border">{{ $student->id }}</td>
                        <td class="p-3 border">{{ $student->name }}</td>
                        <td class="p-3 border">{{ $student->email }}</td>
                        <td class="p-3 border">{{ $student->phone }}</td>
                        <td class="p-3 border">{{ $student->course }}</td>
                        <td class="p-3 border text-center flex justify-center gap-2">
                            <a href="{{ route('students.edit', $student->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">تعديل</a>

                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">لا يوجد طلاب مضافين حالياً.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
