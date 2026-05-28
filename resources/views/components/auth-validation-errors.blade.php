@props(['errors'])

@if ($errors && $errors->any())
    <div {{ $attributes->merge(['class' => 'rounded-3xl border border-red-500/10 bg-red-500/10 p-4 text-sm text-red-300']) }}>
        <ul class="space-y-2 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
