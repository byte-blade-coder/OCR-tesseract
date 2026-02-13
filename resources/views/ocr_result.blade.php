<!DOCTYPE html>
<html lang="en">
<head>
    <title>OCR Result</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">

<div class="w-full max-w-3xl bg-white rounded-2xl shadow-xl p-8">

    <h1 class="text-3xl font-bold text-gray-800 text-center mb-6">
        🔍 OCR Result
    </h1>

    <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 mb-6 overflow-x-auto">
        <pre class="text-gray-700 whitespace-pre-wrap break-words">{{ $text }}</pre>
    </div>

    <div class="flex justify-center">
        <a href="{{ url('/') }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow transition">
            🔄 Scan Another Image
        </a>
    </div>

</div>

</body>
</html>
