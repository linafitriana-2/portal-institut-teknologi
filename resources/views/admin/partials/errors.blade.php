@if ($errors->any())
    <div role="alert" class="rounded border border-light-error/30 bg-light-error-container px-4 py-3 font-body text-body-md text-light-on-error-container">
        <p class="font-semibold">Periksa kembali data yang Anda masukkan:</p>
        <ul class="mt-1 list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
