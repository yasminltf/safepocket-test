@if($url && $filename)
    <div class="space-y-2">
        @if($type === 'image')
            <div class="flex items-center space-x-2">
                <img src="{{ $url }}" alt="{{ $filename }}" class="w-32 h-32 object-cover rounded-lg border">
                <div class="space-y-1">
                    <a href="{{ $url }}" target="_blank" class="text-primary-600 hover:text-primary-500 text-sm font-medium block">
                        View Full Size
                    </a>
                    <span class="text-gray-500 text-xs">{{ $filename }}</span>
                </div>
            </div>
        @elseif($type === 'video')
            <div class="space-y-2">
                <video controls class="w-full max-w-md rounded-lg border">
                    <source src="{{ $url }}" type="video/{{ pathinfo($filename, PATHINFO_EXTENSION) }}">
                    Your browser does not support the video tag.
                </video>
                <div class="space-y-1">
                    <a href="{{ $url }}" target="_blank" class="text-primary-600 hover:text-primary-500 text-sm font-medium block">
                        Open Video in New Tab
                    </a>
                    <span class="text-gray-500 text-xs">{{ $filename }}</span>
                </div>
            </div>
        @else
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-gray-100 rounded flex items-center justify-center">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="space-y-1">
                    <a href="{{ $url }}" target="_blank" class="text-primary-600 hover:text-primary-500 text-sm font-medium block">
                        Download File
                    </a>
                    <span class="text-gray-500 text-xs">{{ $filename }}</span>
                </div>
            </div>
        @endif
    </div>
@else
    <div class="text-gray-500 text-sm">No file uploaded</div>
@endif 