@props([
    'class' => '',
    'headers' => [],
    'striped' => true,
])
<div {{ $attributes->merge(['class' => 'overflow-x-auto rounded-xl border border-base-200 ' . $class]) }}>
    <table class="w-full text-xs">
        <thead>
            <tr class="bg-base-200/70 text-left text-base-content/50">
                @foreach($headers as $header)
                    <th class="px-4 py-2.5 font-medium text-base-content/50">
                        {{ $header['label'] ?? $header }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
