@props([
    'headers' => [],
    'rows' => [],
    'striped' => false,
    'hover' => false,
    'compact' => false,
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'overflow-x-auto rounded-box border border-base-200 ' . $class]) }}>
    <table class="w-full text-xs">
        @if(!empty($headers))
            <thead>
                <tr class="bg-base-200 text-left text-base-content/60">
                    @foreach($headers as $header)
                        <th class="px-4 py-2.5 font-medium {{ $loop->first ? 'rounded-tl-box' : '' }} {{ $loop->last ? 'rounded-tr-box' : '' }}">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody class="text-base-content/70">
            @forelse($rows as $row)
                <tr class="border-t border-base-200 transition-colors
                    {{ $striped && $loop->even ? 'bg-base-100/50' : 'bg-base-100' }}
                    {{ $hover ? 'hover:bg-base-200/50' : '' }}
                    {{ $compact ? 'py-1' : '' }}">
                    @foreach($row as $cell)
                        <td class="px-4 {{ $compact ? 'py-2' : 'py-2.5' }}">
                            {!! $cell !!}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr class="border-t border-base-200">
                    <td colspan="{{ count($headers) ?: 1 }}" class="px-4 py-8 text-center text-base-content/30">
                        No data available
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
