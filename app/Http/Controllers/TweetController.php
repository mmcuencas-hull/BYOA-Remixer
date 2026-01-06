<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Tweet;
use App\Services\ChatGPTService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    public function generate(BlogPost $post, ChatGPTService $chatGPTService)
    {
        $this->authorize('view', $post);

        try {
            $tweets = $chatGPTService->generateTweets($post->content);
            
            foreach ($tweets as $tweetContent) {
                // Remove hashtags and mentions
                $tweetContent = preg_replace('/#\w+/', '', $tweetContent);
                $tweetContent = preg_replace('/@\w+/', '', $tweetContent);
                $tweetContent = trim($tweetContent);
                
                // Ensure it's within 280 characters
                if (mb_strlen($tweetContent) > 280) {
                    $tweetContent = mb_substr($tweetContent, 0, 277) . '...';
                }

                $post->tweets()->create([
                    'content' => $tweetContent,
                    'status' => 'pending',
                ]);
            }

            return redirect()->route('posts.show', $post)->with('success', 'Tweets generated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('posts.show', $post)->with('error', 'Failed to generate tweets: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Tweet $tweet)
    {
        $this->authorize('update', $tweet->blogPost);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:280'],
        ]);

        // Remove hashtags and mentions
        $content = preg_replace('/#\w+/', '', $validated['content']);
        $content = preg_replace('/@\w+/', '', $content);
        $content = trim($content);

        // Ensure it's within 280 characters
        if (mb_strlen($content) > 280) {
            $content = mb_substr($content, 0, 277) . '...';
        }

        $tweet->update(['content' => $content]);

        return response()->json(['success' => true, 'tweet' => $tweet->fresh()]);
    }

    public function markAsPosted(Tweet $tweet)
    {
        $this->authorize('update', $tweet->blogPost);
        $tweet->markAsPosted();
        return response()->json(['success' => true]);
    }

    public function markAsDiscarded(Tweet $tweet)
    {
        $this->authorize('update', $tweet->blogPost);
        $tweet->markAsDiscarded();
        return response()->json(['success' => true]);
    }

    public function restore(Tweet $tweet)
    {
        $this->authorize('update', $tweet->blogPost);
        $tweet->update(['status' => 'pending']);
        return response()->json(['success' => true]);
    }

    public function regenerate(BlogPost $post, ChatGPTService $chatGPTService)
    {
        $this->authorize('view', $post);

        try {
            $tweets = $chatGPTService->generateTweets($post->content);
            
            // Get one random tweet from the generated ones
            $tweetContent = $tweets[array_rand($tweets)];
            
            // Remove hashtags and mentions
            $tweetContent = preg_replace('/#\w+/', '', $tweetContent);
            $tweetContent = preg_replace('/@\w+/', '', $tweetContent);
            $tweetContent = trim($tweetContent);
            
            // Ensure it's within 280 characters
            if (mb_strlen($tweetContent) > 280) {
                $tweetContent = mb_substr($tweetContent, 0, 277) . '...';
            }

            $tweet = $post->tweets()->create([
                'content' => $tweetContent,
                'status' => 'pending',
            ]);

            return response()->json(['success' => true, 'tweet' => $tweet]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Tweet $tweet)
    {
        $this->authorize('update', $tweet->blogPost);
        $tweet->delete();
        return response()->json(['success' => true]);
    }
}
