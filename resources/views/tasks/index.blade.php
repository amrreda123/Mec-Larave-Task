<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مدير المهام الشخصي</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">قائمة المهام المشرفة</h1>
        
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="w-full text-right">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4">المهمة</th>
                        <th class="p-4">القسم</th>
                        <th class="p-4">الحالة</th>
                        <th class="p-4">التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 font-semibold">{{ $task->title }}</td>
                        <td class="p-4">
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                {{ $task->category->name }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="{{ $task->status == 'completed' ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $task->status == 'completed' ? 'مكتملة' : 'قيد الانتظار' }}
                            </span>
                        </td>
                        <td class="p-4 text-gray-500 text-sm">{{ $task->created_at->format('Y-m-d') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>