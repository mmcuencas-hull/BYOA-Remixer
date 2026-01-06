<div class="bg-white rounded-3xl shadow-xl p-6 tweet-card border-4 border-blue-200 hover:border-blue-300 transition-all" data-tweet-id="{{ $tweet->id }}" data-status="{{ $tweet->status }}">
    <div class="flex items-start justify-between gap-4">
        <div class="flex-1">
            <div class="flex items-center gap-2 mb-2">
                @if($tweet->status === 'pending')
                    <span class="px-2 py-0.5 bg-yellow-200 text-yellow-900 rounded-full text-xs font-medium">Unused</span>
                @elseif($tweet->status === 'posted')
                    <span class="px-2 py-0.5 bg-green-200 text-green-900 rounded-full text-xs font-medium">Posted</span>
                @else
                    <span class="px-2 py-0.5 bg-gray-200 text-gray-900 rounded-full text-xs font-medium">Discarded</span>
                @endif
                <span class="text-xs text-gray-600 font-medium">{{ $tweet->character_count }}/280 characters</span>
            </div>
            
            <textarea 
                class="tweet-content w-full px-3 py-2 border-2 border-blue-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none font-medium text-sm"
                rows="3"
                data-tweet-id="{{ $tweet->id }}"
                {{ $tweet->status !== 'pending' ? 'readonly' : '' }}
            >{{ $tweet->content }}</textarea>
            
            @if($tweet->character_count > 280)
                <p class="mt-2 text-sm text-red-600 font-bold">⚠️ Tweet exceeds 280 characters!</p>
            @endif
        </div>
        
        <div class="flex flex-col gap-2">
            @if($tweet->status === 'pending')
                <button 
                    onclick="copyTweet({{ $tweet->id }})"
                    class="bg-blue-200 text-blue-900 px-2 py-1 rounded-md text-xs font-medium hover:bg-blue-300 transition-colors whitespace-nowrap">
                    Copy
                </button>
                <button 
                    onclick="markAsPosted({{ $tweet->id }})"
                    class="bg-green-200 text-green-900 px-2 py-1 rounded-md text-xs font-medium hover:bg-green-300 transition-colors whitespace-nowrap">
                    Mark Posted
                </button>
                <button 
                    onclick="markAsDiscarded({{ $tweet->id }})"
                    class="bg-red-200 text-red-900 px-2 py-1 rounded-md text-xs font-medium hover:bg-red-300 transition-colors whitespace-nowrap">
                    Discard
                </button>
            @endif
            
            @if($tweet->status === 'posted')
                <button 
                    onclick="copyTweet({{ $tweet->id }})"
                    class="bg-blue-200 text-blue-900 px-2 py-1 rounded-md text-xs font-medium hover:bg-blue-300 transition-colors whitespace-nowrap">
                    Copy
                </button>
            @endif
            
            @if($tweet->status === 'discarded')
                <button 
                    onclick="restoreTweet({{ $tweet->id }})"
                    class="bg-yellow-200 text-yellow-900 px-2 py-1 rounded-md text-xs font-medium hover:bg-yellow-300 transition-colors whitespace-nowrap">
                    Restore
                </button>
            @endif
            
            <button 
                onclick="deleteTweet({{ $tweet->id }})"
                class="text-gray-400 hover:text-gray-600 transition-colors p-2 flex items-center justify-center"
                title="Delete tweet">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>
    </div>
</div>

