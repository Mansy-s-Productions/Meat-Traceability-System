<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Batch Summary --}}
        <x-filament::section>
            <x-slot name="heading">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-cube class="w-5 h-5" />
                    Batch Information
                </div>
            </x-slot>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                    <div class="text-sm text-gray-500 dark:text-gray-400">Batch #</div>
                    <div class="text-lg font-semibold">{{ $record->id }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                    <div class="text-sm text-gray-500 dark:text-gray-400">Supplier</div>
                    <div class="text-lg font-semibold">{{ $record->supplier->name }}</div>
                    <div class="text-xs text-gray-400">{{ $record->supplier->country }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                    <div class="text-sm text-gray-500 dark:text-gray-400">Weight</div>
                    <div class="text-lg font-semibold">{{ $record->weight }} kg</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                    <div class="text-sm text-gray-500 dark:text-gray-400">Status</div>
                    <x-filament::badge :color="match($record->status) {
                        'import' => 'gray',
                        'cutting' => 'info',
                        'storage' => 'warning',
                        'distribution' => 'primary',
                        'sold' => 'success',
                        'spoiled' => 'danger',
                        default => 'gray'
                    }">
                        {{ ucfirst($record->status) }}
                    </x-filament::badge>
                </div>
            </div>

            @if($record->status === 'spoiled')
                <div class="mt-4 p-4 bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 rounded-lg">
                    <div class="flex items-center gap-2 text-danger-600 dark:text-danger-400">
                        <x-heroicon-o-exclamation-triangle class="w-5 h-5" />
                        <span class="font-semibold">This batch has been marked as spoiled!</span>
                    </div>
                </div>
            @endif

            @if($record->expiry_date->isPast())
                <div class="mt-4 p-4 bg-danger-50 dark:bg-danger-900/20 border border-danger-200 dark:border-danger-800 rounded-lg">
                    <div class="flex items-center gap-2 text-danger-600 dark:text-danger-400">
                        <x-heroicon-o-clock class="w-5 h-5" />
                        <span class="font-semibold">This batch has expired on {{ $record->expiry_date->format('M d, Y') }}</span>
                    </div>
                </div>
            @elseif($record->expiry_date->diffInDays(now()) < 7)
                <div class="mt-4 p-4 bg-warning-50 dark:bg-warning-900/20 border border-warning-200 dark:border-warning-800 rounded-lg">
                    <div class="flex items-center gap-2 text-warning-600 dark:text-warning-400">
                        <x-heroicon-o-clock class="w-5 h-5" />
                        <span class="font-semibold">This batch expires on {{ $record->expiry_date->format('M d, Y') }} ({{ $record->expiry_date->diffForHumans() }})</span>
                    </div>
                </div>
            @endif
        </x-filament::section>

        {{-- Timeline --}}
        <x-filament::section>
            <x-slot name="heading">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-clock class="w-5 h-5" />
                    Traceability Timeline
                </div>
            </x-slot>

            <div class="relative">
                <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200 dark:bg-gray-700"></div>

                <div class="space-y-6">
                    {{-- Import Stage --}}
                    <div class="relative pl-10">
                        <div class="absolute left-0 w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center border-2 border-gray-300 dark:border-gray-600">
                            <x-heroicon-s-truck class="w-4 h-4 text-gray-500" />
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-semibold text-gray-900 dark:text-white">Import</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        Imported from {{ $record->supplier->name }} ({{ $record->supplier->country }})
                                    </div>
                                </div>
                                <div class="text-xs text-gray-400">{{ $record->created_at->format('M d, Y H:i') }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Cutting Stage --}}
                    @if($record->cutBatches->count() > 0)
                        <div class="relative pl-10">
                            <div class="absolute left-0 w-8 h-8 bg-info-100 dark:bg-info-900/30 rounded-full flex items-center justify-center border-2 border-info-300 dark:border-info-600">
                                <x-heroicon-s-scissors class="w-4 h-4 text-info-500" />
                            </div>
                            <div class="bg-info-50 dark:bg-info-900/20 p-4 rounded-lg border border-info-200 dark:border-info-800">
                                <div class="font-semibold text-info-900 dark:text-info-100">Cutting</div>
                                <div class="mt-2 space-y-2">
                                    @foreach($record->cutBatches as $cut)
                                        <div class="bg-white dark:bg-gray-800 p-3 rounded border">
                                            <div class="flex justify-between">
                                                <span class="font-medium">Cut #{{ $cut->id }} - {{ ucfirst($cut->type) }}</span>
                                                <span class="text-sm text-gray-500">{{ $cut->weight }} kg</span>
                                            </div>
                                            <div class="text-xs text-gray-400 mt-1">
                                                By: {{ $cut->operator?->name ?? 'N/A' }} | {{ $cut->cut_at->format('M d, Y H:i') }}
                                            </div>

                                            {{-- Manufacturing from this cut --}}
                                            @if($cut->manufacturingBatches->count() > 0)
                                                <div class="mt-3 pl-4 border-l-2 border-info-300">
                                                    <div class="text-sm font-medium text-info-700 dark:text-info-300 mb-2">Manufacturing:</div>
                                                    @foreach($cut->manufacturingBatches as $mfg)
                                                        <div class="bg-info-50 dark:bg-info-900/10 p-2 rounded mb-2">
                                                            <div class="flex justify-between text-sm">
                                                                <span>{{ ucfirst($mfg->process_type) }}</span>
                                                                <span>{{ $mfg->input_weight }}kg → {{ $mfg->output_weight }}kg</span>
                                                            </div>
                                                            <div class="text-xs text-gray-400">
                                                                By: {{ $mfg->operator?->name ?? 'N/A' }} | {{ $mfg->manufactured_at->format('M d, Y H:i') }}
                                                            </div>
                                                            @if($mfg->steps->count() > 0)
                                                                <div class="mt-2 text-xs">
                                                                    <span class="text-gray-500">Steps:</span>
                                                                    @foreach($mfg->steps as $step)
                                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 mr-1">
                                                                            {{ $step->step_order }}. {{ ucfirst($step->step_name) }}
                                                                            @if($step->completed_at)
                                                                                <x-heroicon-s-check-circle class="w-3 h-3 ml-1 text-success-500" />
                                                                            @endif
                                                                        </span>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Distribution Stage --}}
                    @if($record->distributions->count() > 0)
                        <div class="relative pl-10">
                            <div class="absolute left-0 w-8 h-8 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center border-2 border-primary-300 dark:border-primary-600">
                                <x-heroicon-s-truck class="w-4 h-4 text-primary-500" />
                            </div>
                            <div class="bg-primary-50 dark:bg-primary-900/20 p-4 rounded-lg border border-primary-200 dark:border-primary-800">
                                <div class="font-semibold text-primary-900 dark:text-primary-100">Distribution</div>
                                <div class="mt-2 space-y-2">
                                    @foreach($record->distributions as $dist)
                                        <div class="bg-white dark:bg-gray-800 p-3 rounded border flex justify-between items-center">
                                            <div>
                                                <div class="font-medium">{{ $dist->store->name }}</div>
                                                <div class="text-xs text-gray-400">
                                                    {{ $dist->store->location }} | Vehicle: {{ $dist->vehicle ?? 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                @if($dist->delivered_at)
                                                    <x-filament::badge color="success">Delivered</x-filament::badge>
                                                    <div class="text-xs text-gray-400 mt-1">{{ $dist->delivered_at->format('M d, Y H:i') }}</div>
                                                @else
                                                    <x-filament::badge color="warning">In Transit</x-filament::badge>
                                                    <div class="text-xs text-gray-400 mt-1">Dispatched: {{ $dist->created_at->format('M d, Y H:i') }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Sales Stage --}}
                    @if($record->sales->count() > 0)
                        <div class="relative pl-10">
                            <div class="absolute left-0 w-8 h-8 bg-success-100 dark:bg-success-900/30 rounded-full flex items-center justify-center border-2 border-success-300 dark:border-success-600">
                                <x-heroicon-s-shopping-cart class="w-4 h-4 text-success-500" />
                            </div>
                            <div class="bg-success-50 dark:bg-success-900/20 p-4 rounded-lg border border-success-200 dark:border-success-800">
                                <div class="font-semibold text-success-900 dark:text-success-100">Sales</div>
                                <div class="mt-2 space-y-2">
                                    @foreach($record->sales as $sale)
                                        <div class="bg-white dark:bg-gray-800 p-3 rounded border flex justify-between items-center">
                                            <div>
                                                <div class="font-medium">{{ $sale->store->name }}</div>
                                                <div class="text-xs text-gray-400">{{ $sale->store->location }}</div>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $sale->sold_at->format('M d, Y H:i') }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </x-filament::section>

        {{-- Activity Log --}}
        <x-filament::section collapsible>
            <x-slot name="heading">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-document-text class="w-5 h-5" />
                    Activity Log ({{ $record->logs->count() }} entries)
                </div>
            </x-slot>

            <div class="divide-y dark:divide-gray-700">
                @forelse($record->logs->sortByDesc('created_at') as $log)
                    <div class="py-3 flex items-start justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <x-filament::badge size="sm" :color="match($log->stage) {
                                    'import' => 'gray',
                                    'cutting' => 'info',
                                    'storage' => 'warning',
                                    'distribution' => 'primary',
                                    'shop' => 'success',
                                    default => 'gray'
                                }">
                                    {{ ucfirst($log->stage) }}
                                </x-filament::badge>
                                <span class="font-medium">{{ $log->action }}</span>
                            </div>
                            @if($log->note)
                                <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $log->note }}</div>
                            @endif
                            <div class="text-xs text-gray-400 mt-1">
                                By: {{ $log->user?->name ?? 'System' }}
                            </div>
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ $log->created_at->format('M d, Y H:i') }}
                        </div>
                    </div>
                @empty
                    <div class="py-4 text-center text-gray-500">No activity logs found.</div>
                @endforelse
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>

