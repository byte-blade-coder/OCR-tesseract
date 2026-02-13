<!DOCTYPE html>
<html lang="en">
<head>
    <title>Laravel OCR</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">

<div class="w-full max-w-lg bg-white rounded-2xl shadow-xl p-8">

    <h1 class="text-2xl font-bold text-gray-800 text-center mb-2">
        OCR Image Upload
    </h1>
    <p class="text-sm text-gray-500 text-center mb-6">
        Drag & drop, paste (Ctrl+V) or select an image or PDF
    </p>

    <form action="{{ route('ocr.scan') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Hidden file input -->
        <input type="file" name="image" id="imageInput" accept="image/*,.pdf" hidden required>

        <!-- Drop Zone -->
        <div
            id="dropZone"
            class="flex flex-col items-center justify-center h-48 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer transition
                   hover:border-blue-500 hover:bg-blue-50 text-gray-500 text-center px-4"
        >
            <svg class="w-12 h-12 mb-3 text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 16v-8m0 0L8 12m4-4l4 4M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1"/>
            </svg>

            <p class="font-medium">
                Drag & Drop Image or PDF
            </p>
            <p class="text-sm">
                or click to browse · Ctrl + V to paste
            </p>
        </div>
        
        @error('image')
            <p class="text-red-500 text-xs mt-2 text-center">{{ $message }}</p>
        @enderror

        <button
            type="submit"
            class="mt-6 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition shadow"
        >
            🔍 Scan Image
        </button>
    </form>
</div>

<script>
/* Prevent browser default drag behavior */
document.addEventListener('dragover', e => e.preventDefault());
document.addEventListener('drop', e => e.preventDefault());

const dropZone = document.getElementById('dropZone');
const imageInput = document.getElementById('imageInput');

/* Click to browse */
dropZone.addEventListener('click', () => imageInput.click());

/* File selected via browse */
imageInput.addEventListener('change', () => {
    if (imageInput.files.length > 0) {
        dropZone.innerHTML = `
            <p class="text-green-600 font-semibold">✔ File Selected</p>
            <p class="text-sm text-gray-600 mt-1">${imageInput.files[0].name}</p>
        `;
    }
});

/* Drag over */
dropZone.addEventListener('dragover', () => {
    dropZone.classList.add('border-blue-500','bg-blue-50');
});

/* Drag leave */
dropZone.addEventListener('dragleave', () => {
    dropZone.classList.remove('border-blue-500','bg-blue-50');
});

/* Drop */
dropZone.addEventListener('drop', (e) => {
    dropZone.classList.remove('border-blue-500','bg-blue-50');

    const files = e.dataTransfer.files;
    if (!files || !files.length) return;

    const dt = new DataTransfer();
    dt.items.add(files[0]);
    imageInput.files = dt.files;

    dropZone.innerHTML = `
        <p class="text-green-600 font-semibold">✔ Image Dropped</p>
        <p class="text-sm text-gray-600 mt-1">${files[0].name}</p>
    `;
});

/* Paste */
document.addEventListener('paste', (e) => {
    const items = e.clipboardData?.items || [];
    for (let item of items) {
        if (item.type.startsWith('image')) {
            const file = item.getAsFile();
            const dt = new DataTransfer();
            dt.items.add(file);
            imageInput.files = dt.files;

            dropZone.innerHTML = `
                <p class="text-green-600 font-semibold">✔ Image Pasted</p>
            `;
        }
    }
});
</script>

</body>
</html>
