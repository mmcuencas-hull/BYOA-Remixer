@extends('layouts.app')

@section('title', ($post->title ?: 'Untitled Post') . ' - Remixer')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Post Header -->
    <div class="bg-white rounded-3xl shadow-xl p-8 mb-8 border-4 border-blue-300">
        <div class="flex justify-between items-start mb-6">
            <div class="flex-1">
                <h1 class="text-4xl font-extrabold text-gray-800 mb-4">
                    {{ $post->title ?: 'Untitled Post' }}
                </h1>
                <div class="flex items-center gap-4 text-sm text-gray-600 font-semibold">
                    <span>{{ $post->created_at->format('M d, Y') }}</span>
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        {{ $pendingCount }} pending tweets
                    </span>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('posts.edit', $post) }}" class="bg-blue-100 text-blue-700 px-2.5 py-1 rounded-md font-medium text-xs hover:bg-blue-200 transition-colors">
                    Edit
                </a>
                <form method="POST" action="{{ route('posts.archive', $post) }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-gray-100 text-gray-700 px-2.5 py-1 rounded-md font-medium text-xs hover:bg-gray-200 transition-colors">
                        Archive
                    </button>
                </form>
            </div>
        </div>

        <div class="prose max-w-none">
            <p class="text-gray-700 whitespace-pre-wrap">{{ $post->content }}</p>
        </div>
    </div>

    @if($post->tweets->count() === 0)
        <!-- Generate Tweets Section - Only shown when no tweets exist -->
        <div class="bg-white rounded-3xl shadow-xl p-8 mb-8 border-4 border-blue-300">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-extrabold text-blue-600 mb-2">Generate Tweets</h2>
                    <p class="text-gray-600 font-semibold">Generate 10 tweets from this blog post using ChatGPT</p>
                </div>
                <form method="POST" action="{{ route('tweets.generate', $post) }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-blue-600 text-white px-3 py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
                        Generate 10 Tweets
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- Tweets Section -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-extrabold text-blue-600">Generated Tweets</h2>
            @if($post->tweets->count() > 0)
                <form method="POST" action="{{ route('tweets.regenerate', $post) }}" id="regenerate-form" class="inline">
                    @csrf
                    <button type="submit" class="bg-blue-600 text-white px-3 py-1.5 rounded-md font-medium text-xs hover:bg-blue-700 transition-colors">
                        More Tweets
                    </button>
                </form>
            @endif
        </div>
        
        @php
            $unusedTweets = $post->tweets->where('status', 'pending');
            $postedTweets = $post->tweets->where('status', 'posted');
            $discardedTweets = $post->tweets->where('status', 'discarded');
        @endphp
        
        @if($post->tweets->count() === 0)
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No tweets generated yet</h3>
                <p class="text-gray-500 mb-6">Click "Generate 10 Tweets" to create tweets from this blog post</p>
            </div>
        @else
            <!-- Tabs Navigation -->
            <div class="bg-white rounded-t-3xl shadow-xl border-b-4 border-blue-300">
                <div class="flex">
                    <button 
                        onclick="switchTab('unused')" 
                        id="tab-unused"
                        class="tab-button flex-1 px-3 py-1.5 text-center font-medium text-xs text-gray-700 hover:text-blue-600 transition-colors border-b-2 border-blue-500 text-blue-600">
                        <div class="flex items-center justify-center gap-2">
                            <span>Unused</span>
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                                {{ $unusedTweets->count() }}
                            </span>
                        </div>
                    </button>
                    <button 
                        onclick="switchTab('posted')" 
                        id="tab-posted"
                        class="tab-button flex-1 px-3 py-1.5 text-center font-medium text-xs text-gray-700 hover:text-blue-600 transition-colors border-b-2 border-transparent hover:border-blue-300">
                        <div class="flex items-center justify-center gap-2">
                            <span>Posted</span>
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                {{ $postedTweets->count() }}
                            </span>
                        </div>
                    </button>
                    <button 
                        onclick="switchTab('discarded')" 
                        id="tab-discarded"
                        class="tab-button flex-1 px-3 py-1.5 text-center font-medium text-xs text-gray-700 hover:text-blue-600 transition-colors border-b-2 border-transparent hover:border-blue-300">
                        <div class="flex items-center justify-center gap-2">
                            <span>Discarded</span>
                            <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold">
                                {{ $discardedTweets->count() }}
                            </span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="bg-white rounded-b-3xl shadow-xl p-6">
                <!-- Unused Tweets Content -->
                <div id="content-unused" class="tab-content">
                    @if($unusedTweets->count() > 0)
                        <div class="space-y-4">
                            @foreach($unusedTweets as $tweet)
                                @include('posts.partials.tweet-card', ['tweet' => $tweet])
                            @endforeach
                        </div>
                    @else
                        <div class="border-2 border-dashed border-gray-200 rounded-lg p-8 text-center text-gray-500">
                            <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <p class="text-sm">No unused tweets</p>
                        </div>
                    @endif
                </div>

                <!-- Posted Tweets Content -->
                <div id="content-posted" class="tab-content hidden">
                    @if($postedTweets->count() > 0)
                        <div class="space-y-4">
                            @foreach($postedTweets as $tweet)
                                @include('posts.partials.tweet-card', ['tweet' => $tweet])
                            @endforeach
                        </div>
                    @else
                        <div class="border-2 border-dashed border-gray-200 rounded-lg p-8 text-center text-gray-500">
                            <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <p class="text-sm">No posted tweets</p>
                        </div>
                    @endif
                </div>

                <!-- Discarded Tweets Content -->
                <div id="content-discarded" class="tab-content hidden">
                    @if($discardedTweets->count() > 0)
                        <div class="space-y-4">
                            @foreach($discardedTweets as $tweet)
                                @include('posts.partials.tweet-card', ['tweet' => $tweet])
                            @endforeach
                        </div>
                    @else
                        <div class="border-2 border-dashed border-gray-200 rounded-lg p-8 text-center text-gray-500">
                            <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            <p class="text-sm">No discarded tweets</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<script>
// Tab switching functionality
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active state from all tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active-tab', 'border-blue-500', 'text-blue-600');
        button.classList.add('border-transparent', 'text-gray-700');
    });
    
    // Show selected tab content
    document.getElementById(`content-${tabName}`).classList.remove('hidden');
    
    // Add active state to selected tab
    const activeTab = document.getElementById(`tab-${tabName}`);
    activeTab.classList.add('active-tab', 'border-blue-500', 'text-blue-600');
    activeTab.classList.remove('border-transparent', 'text-gray-700', 'border-b-2');
}

// Initialize with Unused tab active
document.addEventListener('DOMContentLoaded', function() {
    switchTab('unused');
});

// Auto-save tweet edits
document.querySelectorAll('.tweet-content').forEach(textarea => {
    let timeout;
    textarea.addEventListener('input', function() {
        clearTimeout(timeout);
        const tweetId = this.dataset.tweetId;
        const content = this.value;
        
        // Remove hashtags and mentions
        let cleanedContent = content.replace(/#\w+/g, '').replace(/@\w+/g, '').trim();
        
        // Ensure 280 character limit
        if (cleanedContent.length > 280) {
            cleanedContent = cleanedContent.substring(0, 277) + '...';
            this.value = cleanedContent;
        }
        
        timeout = setTimeout(() => {
            updateTweet(tweetId, cleanedContent);
        }, 1000);
    });
});

function updateTweet(tweetId, content) {
    fetch(`/tweets/${tweetId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ content: content })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update character count
            const tweetCard = document.querySelector(`[data-tweet-id="${tweetId}"]`);
            const charCount = tweetCard.querySelector('.text-gray-500');
            if (charCount) {
                charCount.textContent = `${data.tweet.character_count}/280 characters`;
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

function copyTweet(tweetId) {
    const textarea = document.querySelector(`.tweet-content[data-tweet-id="${tweetId}"]`);
    textarea.select();
    textarea.setSelectionRange(0, 99999); // For mobile devices
    navigator.clipboard.writeText(textarea.value).then(() => {
        // Show feedback
        const button = event.target;
        const originalText = button.textContent;
        button.textContent = 'Copied!';
        button.classList.add('bg-green-200');
        setTimeout(() => {
            button.textContent = originalText;
            button.classList.remove('bg-green-200');
        }, 2000);
    }).catch(err => {
        // Fallback for older browsers
        document.execCommand('copy');
    });
}

function markAsPosted(tweetId) {
    fetch(`/tweets/${tweetId}/mark-posted`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function markAsDiscarded(tweetId) {
    fetch(`/tweets/${tweetId}/mark-discarded`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function restoreTweet(tweetId) {
    fetch(`/tweets/${tweetId}/restore`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteTweet(tweetId) {
    if (!confirm('Are you sure you want to delete this tweet? This action cannot be undone.')) {
        return;
    }
    
    fetch(`/tweets/${tweetId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the tweet card from the DOM
            const tweetCard = document.querySelector(`[data-tweet-id="${tweetId}"]`);
            if (tweetCard) {
                tweetCard.style.transition = 'opacity 0.3s';
                tweetCard.style.opacity = '0';
                setTimeout(() => {
                    tweetCard.remove();
                    // Reload to update counts
                    location.reload();
                }, 300);
            } else {
                location.reload();
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to delete tweet');
    });
}

// Handle regenerate form (only if it exists)
const regenerateForm = document.getElementById('regenerate-form');
if (regenerateForm) {
    regenerateForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + (data.error || 'Failed to generate tweet'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to generate tweet');
        });
    });
}
</script>
@endsection

