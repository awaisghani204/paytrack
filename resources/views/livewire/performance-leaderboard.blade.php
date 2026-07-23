<div class="space-y-8">
    {{-- Header & Filters --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-navy tracking-tight flex items-center gap-2">
                <span>🏆 Performance Leaderboard</span>
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Monthly employee performance scores based on task delivery, client reviews, difficulty, and attendance.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            {{-- Search Bar --}}
            <div class="relative">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search employee..."
                       class="text-xs font-semibold rounded-xl border-gray-200 focus:border-navy focus:ring-navy pl-9 pr-4 py-2 bg-white shadow-xs w-52" />
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>

            {{-- Month Filter Dropdown --}}
            <select wire:model.live="selectedMonth" class="text-xs font-bold rounded-xl border-gray-200 focus:border-navy focus:ring-navy py-2 px-3 bg-white shadow-xs cursor-pointer">
                @foreach($availableMonths as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl text-sm border border-emerald-100 font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Top 3 Podium Highlights --}}
    @if($leaderboard->count() >= 1)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $podiumOrder = [
                    1 => ['medal' => '🥇', 'title' => '1st Place', 'border' => 'border-amber-300 bg-amber-50/40', 'badge' => 'bg-amber-500 text-white', 'star' => 'text-amber-500'],
                    2 => ['medal' => '🥈', 'title' => '2nd Place', 'border' => 'border-slate-300 bg-slate-50/40', 'badge' => 'bg-slate-400 text-white', 'star' => 'text-slate-400'],
                    3 => ['medal' => '🥉', 'title' => '3rd Place', 'border' => 'border-orange-300 bg-orange-50/40', 'badge' => 'bg-orange-400 text-white', 'star' => 'text-orange-400'],
                ];
            @endphp

            @foreach($leaderboard->take(3) as $item)
                @php $style = $podiumOrder[$item->rank] ?? $podiumOrder[1]; @endphp
                <div class="relative border-2 {{ $style['border'] }} rounded-2xl p-5 shadow-sm flex flex-col justify-between transition-all hover:shadow-md">
                    <div class="flex items-start justify-between">
                        <span class="text-3xl">{{ $style['medal'] }}</span>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full {{ $style['badge'] }}">
                            {{ $style['title'] }}
                        </span>
                    </div>

                    <div class="mt-4 flex items-center gap-3">
                        <x-ui.avatar :name="$item->employee->full_name" :src="$item->employee->profile_photo_url" size="lg" />
                        <div>
                            <h3 class="text-base font-bold text-gray-900 leading-snug">{{ $item->employee->full_name }}</h3>
                            <p class="text-xs text-gray-500 font-medium">{{ $item->employee->designation->name ?? 'Employee' }}</p>
                            <p class="text-[11px] text-gray-400">{{ $item->employee->department->name ?? 'Department' }}</p>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-gray-200/60 flex items-center justify-between">
                        <div class="text-xs text-gray-500 font-medium">
                            <span>{{ $item->completed_count }} Tasks Completed</span>
                            @if($item->on_time_count > 0)
                                <span class="text-emerald-600 block text-[11px]">✓ {{ $item->on_time_count }} On-Time</span>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-black text-navy">{{ $item->total_score }}</span>
                            <span class="text-xs text-gray-400 font-semibold block">/ 100 PTS</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Main Leaderboard Table --}}
    <x-ui.card class="p-0 overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-base font-bold text-navy">Monthly Employee Ranking ({{ $displayMonth }})</h3>
                <p class="text-xs text-gray-500 mt-0.5">Calculated using 5 performance pillars + HR Quality override</p>
            </div>
            <span class="text-xs font-semibold text-gray-400 bg-white border px-3 py-1 rounded-full">
                {{ $leaderboard->count() }} Employees Evaluated
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200 text-left">
                <thead class="bg-gray-50/80 text-[11px] font-extrabold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-3.5">Rank</th>
                        <th class="px-6 py-3.5">Employee</th>
                        <th class="px-6 py-3.5">Delivery & Tasks</th>
                        <th class="px-6 py-3.5">Client Review</th>
                        <th class="px-6 py-3.5">Attendance</th>
                        <th class="px-6 py-3.5">HR Rating</th>
                        <th class="px-6 py-3.5 text-right">Overall Score</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($leaderboard as $item)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            {{-- Rank --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2 font-black">
                                    @if($item->rank === 1)
                                        <span class="text-xl">🥇</span>
                                    @elseif($item->rank === 2)
                                        <span class="text-xl">🥈</span>
                                    @elseif($item->rank === 3)
                                        <span class="text-xl">🥉</span>
                                    @else
                                        <span class="w-6 h-6 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-xs font-bold">
                                            #{{ $item->rank }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Employee Details --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :name="$item->employee->full_name" :src="$item->employee->profile_photo_url" size="md" />
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">{{ $item->employee->full_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $item->employee->designation->name ?? 'Staff' }} • {{ $item->employee->department->name ?? 'Dept' }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Delivery & Tasks Pillar --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-44 space-y-1.5">
                                    <div class="flex justify-between text-[11px] font-semibold text-gray-600">
                                        <span>On-Time: {{ $item->on_time_score }}%</span>
                                        <span>Completion: {{ $item->completion_score }}%</span>
                                    </div>
                                    <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden flex">
                                        <div style="width: {{ $item->on_time_score }}%" class="bg-emerald-500 h-full"></div>
                                    </div>
                                    <div class="text-[10px] text-gray-400 flex justify-between">
                                        <span>{{ $item->completed_count }}/{{ $item->assigned_count }} Tasks Done</span>
                                        <span>Diff: {{ $item->difficulty_score }}%</span>
                                    </div>
                                </div>
                            </td>

                            {{-- Client Review Pillar --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->has_client_reviews)
                                    <div class="space-y-1">
                                        <div class="inline-flex items-center gap-1 bg-purple-50 text-purple-900 px-2.5 py-1 rounded-lg border border-purple-200 text-xs font-bold">
                                            <span>💬 {{ $item->client_score }}%</span>
                                        </div>
                                        <p class="text-[10px] text-purple-600 font-medium">{{ $item->reviewed_count }} reviewed</p>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400 italic">No reviews yet</span>
                                @endif
                            </td>

                            {{-- Attendance Pillar --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="space-y-1">
                                    <div class="text-xs font-bold text-gray-800">
                                        {{ $item->attendance_score }}% Attendance
                                    </div>
                                    <div class="h-1.5 w-24 bg-gray-100 rounded-full overflow-hidden">
                                        <div style="width: {{ $item->attendance_score }}%" class="bg-blue-500 h-full"></div>
                                    </div>
                                </div>
                            </td>

                            {{-- HR Quality Rating (Interactive Stars) --}}
                            <td class="px-6 py-4 whitespace-nowrap" x-data="{ rating: {{ $item->hr_quality_rating ?? 0 }} }">
                                <div class="flex items-center gap-0.5">
                                    @for($s = 1; $s <= 5; $s++)
                                        <button type="button" 
                                                @click="rating = {{ $s }}; $wire.saveHrRating({{ $item->employee->id }}, {{ $s }})" 
                                                class="text-lg transition-transform hover:scale-125 focus:outline-none"
                                                title="Rate {{ $s }} Star">
                                            <span :class="rating >= {{ $s }} ? 'text-amber-400' : 'text-gray-200'">★</span>
                                        </button>
                                    @endfor
                                </div>
                                <span class="text-[10px] text-gray-400 block mt-0.5" x-text="rating > 0 ? rating + ' Star Quality' : 'Click to Rate'"></span>
                            </td>

                            {{-- Overall Score --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex flex-col items-end">
                                    <span class="px-3 py-1 rounded-xl text-base font-black bg-navy text-white shadow-xs">
                                        {{ $item->total_score }}
                                    </span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase mt-0.5">PTS</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                                No employee performance records found for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</div>
