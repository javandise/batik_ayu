@if (session('status'))
    <div class="mx-auto max-w-7xl px-5 pt-6 lg:px-8" aria-live="polite">
        <div class="rounded border border-emas/40 bg-parchment px-4 py-3 text-sm text-soga">{{ session('status') }}</div>
    </div>
@endif
@if ($errors->any())
    <div class="mx-auto max-w-7xl px-5 pt-6 lg:px-8" role="alert">
        <div class="rounded border border-soga/30 bg-parchment px-4 py-3 text-sm text-soga">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
