@if (session('success'))
    <div role="status" class="mb-6 rounded-xl border border-[#16A078]/30 bg-[#16A078]/10 px-4 py-3 text-sm font-medium text-[#16A078]">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif