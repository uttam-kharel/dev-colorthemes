{{-- Use plain PHP defaults instead of @props to avoid ComponentAttributeBag overhead (called 37 times on components-demo) --}}
@php
    $id = $id ?? 'code-' . uniqid();
    $code = $code ?? '';
    $lang = $lang ?? 'blade';
@endphp

{{-- Define highlighting helpers once (called from multiple includes) --}}
@php
if (!function_exists('highlightCodeComponent')) {
    function highlightCodeComponent($code, $lang = 'blade') {
        $lines = explode("\n", $code);
        $output = '';
        foreach ($lines as $i => $line) {
            $lineNum = $i + 1;
            $escaped = htmlspecialchars($line, ENT_QUOTES, 'UTF-8');
            $highlighted = highlightLineComponent($escaped, $lang);
            $output .= "<span style=\"display:block;\"><span style=\"display:inline-block;width:2em;text-align:right;margin-right:1.5em;color:rgba(255,255,255,0.15);font-size:0.9em;user-select:none;\">{$lineNum}</span>{$highlighted}</span>";
        }
        return $output;
    }

    function highlightLineComponent($line, $lang) {
        $line = @preg_replace('/\b(blade|php|endif|endforeach|endforelse|endwhile|endfor|section|yield|extends|include|component|slot|props|stack|parent|show|stop|append|overwrite|lang|auth|guest|can|else|elseif|isset|unless|for|switch|case|default|break|while|continue|empty|env|production|verbatim)\b/', '<span style="color:#c678dd;">$1</span>', $line);
        $line = @preg_replace('#(&lt;/?)([a-zA-Z0-9_-]+)#', '$1<span style="color:#e06c75;">$2</span>', $line);
        $line = @preg_replace('#(\s)([a-zA-Z0-9_: -]+)(=)#', '$1<span style="color:#d19a66;">$2</span>$3', $line);
        $line = @preg_replace('/"([^"]*)"/', '<span style="color:#98c379;">"$1"</span>', $line);
        $line = @preg_replace('#(@@?[a-zA-Z_:]+)#', '<span style="color:#61afef;">$1</span>', $line);
        $line = @preg_replace('/\{\{--(.*?)--\}\}/', '<span style="color:#5c6370;font-style:italic;">{{--$1--}}</span>', $line);
        $line = @preg_replace('#//(.*)#', '<span style="color:#5c6370;font-style:italic;">//$1</span>', $line);
        $line = @preg_replace('#(\\\\\$)([a-zA-Z_][a-zA-Z0-9_>]*)#', '<span style="color:#e5c07b;">$1$2</span>', $line);
        return $line;
    }
}
@endphp

<div class="rounded-box border border-base-200 overflow-hidden bg-[#1a1b2e] dark:bg-[#0f0f1a]">
    <div class="code-header flex items-center justify-between border-b border-white/5 bg-[#1a1b2e]/80 px-4 py-2">
        <div class="flex items-center gap-2">
            <span class="flex items-center gap-1.5">
                <span class="h-2.5 w-2.5 rounded-full bg-red-500/80"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-yellow-500/80"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-green-500/80"></span>
            </span>
            <span class="ml-2 text-[10px] font-mono text-white/30">{{ $lang === 'blade' ? 'blade.php' : $lang }}</span>
        </div>
        <button data-copy-btn="{{ $id }}"
                onclick="copyToClipboard({{ json_encode($code) }}, '{{ $id }}')"
                class="copy-btn flex items-center gap-1.5 rounded-field px-2.5 py-1 text-[10px] font-medium text-white/40 transition-all hover:bg-white/10 hover:text-white/80">
            <span class="default">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            </span>
            <span class="check">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </span>
            <span class="default">Copy</span>
            <span class="check">Copied!</span>
        </button>
    </div>
    <div class="overflow-x-auto">
        <pre class="code-block p-4 text-[11px] leading-relaxed font-mono text-white/80" style="background: #1a1b2e; tab-size: 4; overflow-x: auto;"><code>{!! highlightCodeComponent($code, $lang) !!}</code></pre>
    </div>
</div>