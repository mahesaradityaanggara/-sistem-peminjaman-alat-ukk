<nav class="bg-white shadow px-6 py-3 flex justify-between items-center">
    <h1 class="font-semibold text-gray-700">
        {{ $title ?? 'Dashboard' }}
    </h1>

    <div class="text-sm text-gray-600">
        {{ auth()->user()->name }}
    </div>
</nav>
