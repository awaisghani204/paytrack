<div wire:poll.visible.30s>
    <div class="divide-y divide-gray-100">
        @forelse($recentActivity as $activity)
            @php
                $iconData = match($activity->type ?? '') {
                    'present' => ['color' => 'text-green-600', 'bg' => 'bg-green-50', 'badge' => 'green', 'badgeText' => 'PRESENT', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                    'leave_request' => ['color' => 'text-amber-600', 'bg' => 'bg-amber-50', 'badge' => 'amber', 'badgeText' => 'PENDING', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />'],
                    'updated' => ['color' => 'text-blue-600', 'bg' => 'bg-blue-50', 'badge' => 'gray', 'badgeText' => 'UPDATED', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />'],
                    'late' => ['color' => 'text-gray-600', 'bg' => 'bg-gray-100', 'badge' => 'gray-outline', 'badgeText' => 'LATE', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                    'task_submitted' => ['color' => 'text-purple-600', 'bg' => 'bg-purple-50', 'badge' => 'purple', 'badgeText' => 'SUBMITTED', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                    default => ['color' => 'text-gray-400', 'bg' => 'bg-gray-50', 'badge' => 'gray', 'badgeText' => 'LOG', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />']
                };
            @endphp
            <a href="{{ $activity->url ?? '#' }}" class="flex items-start gap-3 py-3 last:pb-0 hover:bg-gray-50 transition-colors -mx-4 px-4 rounded-lg cursor-pointer">
                <div class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center {{ $iconData['bg'] }} {{ $iconData['color'] }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">{!! $iconData['svg'] !!}</svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ $activity->description ?? 'Unknown activity' }}</p>
                    <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $activity->timestamp ?? 'Just now' }}</p>
                </div>
                <div class="shrink-0 ml-4">
                    <x-ui.badge :color="$iconData['badge']">{{ $iconData['badgeText'] }}</x-ui.badge>
                </div>
            </a>
        @empty
            <div class="py-10 text-center">
                <p class="text-sm text-gray-400">No recent activity yet</p>
            </div>
        @endforelse
    </div>
</div>
