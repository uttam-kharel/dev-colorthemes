@props([
    'boardClass' => '',
    'class' => '',
    'columns' => [],
])
<div {{ $attributes->merge(['class' => 'rounded-xl border border-base-200 overflow-hidden bg-base-100 shadow-sm ' . $class]) }}
     x-data="{
        columns: @json($columns),
        dragItem: null,
        dragColumn: null,
        startDrag(item, column) {
            this.dragItem = item;
            this.dragColumn = column;
        },
        dropOn(columnIndex) {
            if (!this.dragItem || this.dragColumn === columnIndex) return;
            this.columns[columnIndex].items.push(this.dragItem);
            this.columns[this.dragColumn].items = this.columns[this.dragColumn].items.filter(i => i !== this.dragItem);
            this.dragItem = null;
            this.dragColumn = null;
        }
     }">
    <div class="bg-base-200/30 px-4 py-2.5 border-b border-base-200 flex items-center gap-2">
        <span class="text-xs font-semibold">{{ $header ?? 'Kanban Board' }}</span>
        <span class="text-[9px] text-base-content/30">{{ $count ?? '' }}</span>
    </div>
    <div class="layout-kanban p-3 {{ $boardClass }}">
        <template x-for="(col, ci) in columns" :key="ci">
            <div class="rounded-lg bg-base-200/40 p-2.5 space-y-2"
                 @dragover.prevent
                 @drop="dropOn(ci)">
                <div class="flex items-center justify-between px-1">
                    <span class="text-[10px] font-semibold" x-text="col.title"></span>
                    <span class="text-[9px] text-base-content/30" x-text="col.items.length"></span>
                </div>
                <template x-for="(item, ii) in col.items" :key="ii">
                    <div class="rounded-lg bg-base-100 p-2.5 border border-base-200 shadow-sm cursor-grab hover:shadow-md transition-shadow text-[10px]"
                         draggable="true"
                         @dragstart="startDrag(item, ci)">
                        <div class="font-medium" x-text="item.title"></div>
                        <div class="text-[9px] text-base-content/40 mt-0.5" x-text="item.description"></div>
                    </div>
                </template>
                {{ $addCard ?? '' }}
            </div>
        </template>
        {{ $slot }}
    </div>
</div>
