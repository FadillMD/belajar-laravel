<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist Barang</title>
    <!-- Memanggil Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <div class="container mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg max-w-2xl">

        <!-- Header -->
        <div class="border-b pb-4 mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Barang Impian 🚀</h1>
            <p class="text-gray-500">Daftar barang yang ingin saya beli suatu saat nanti.</p>
        </div>

        <!-- List Barang -->
        <div class="grid grid-cols-1 gap-4">
            @foreach ($items as $index => $b)
                <div
                    class="flex items-center justify-between p-4 bg-gray-50 rounded-md border border-gray-200 hover:bg-blue-50 transition duration-300">
                    <div class="flex items-center">
                        <span
                            class="bg-blue-500 text-white rounded-full h-8 w-8 flex items-center justify-center mr-3 text-sm font-bold">
                            {{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}
                        </span>
                        <p class="text-lg font-medium text-gray-700 capitalize italic">
                            {{ $b->nama_barang }}
                        </p>
                    </div>
                    <span
                        class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded text-blue-600 bg-blue-200 last:mr-0 mr-1">
                        Pending
                    </span>
                </div>
            @endforeach
        </div>

        <!-- Tombol Navigasi Halaman -->
        <div class="mt-6">
            {{ $items->links() }}
        </div>


        <!-- Notifikasi jika data banyak -->
        @if (count($items) > 10)
            <div class="mt-8 p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700">
                <p class="font-bold">Catatan:</p>
                <p>Wah, list kamu sudah ada {{ count($items) }} barang. Ayo menabung lebih giat!</p>
            </div>
        @endif

        <!-- Footer -->
        <div class="mt-10 text-center text-gray-400 text-sm">
            &copy; 2026 Belajar Laravel - Web Dev Pemula
        </div>

    </div>

</body>

</html>
