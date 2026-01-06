<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class ChatGPTService
{
    public function generateTweets(string $blogPostContent): array
    {
        $prompt = "Based on the following blog post, generate exactly 10 engaging tweets. Each tweet should be:
- Maximum 280 characters
- No hashtags
- No mentions (@username)
- Engaging and shareable
- Each tweet should be unique and highlight different aspects of the content
- Format: Return only the tweets, one per line, no numbering or bullets

Blog post content:\n\n" . $blogPostContent;

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a social media expert who creates engaging tweets from blog content.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ]);

        $content = $response->choices[0]->message->content;
        
        // Split by newlines and clean up
        $tweets = array_filter(
            array_map('trim', explode("\n", $content)),
            fn($tweet) => !empty($tweet) && !preg_match('/^\d+[\.\)]/', $tweet)
        );

        // Remove numbering if present
        $tweets = array_map(function($tweet) {
            return preg_replace('/^\d+[\.\)]\s*/', '', $tweet);
        }, $tweets);

        // Ensure we have exactly 10 tweets
        $tweets = array_slice($tweets, 0, 10);
        
        // If we have fewer than 10, pad with additional generations
        if (count($tweets) < 10) {
            $additionalNeeded = 10 - count($tweets);
            $additionalTweets = $this->generateAdditionalTweets($blogPostContent, $additionalNeeded);
            $tweets = array_merge($tweets, $additionalTweets);
        }

        return array_slice($tweets, 0, 10);
    }

    private function generateAdditionalTweets(string $blogPostContent, int $count): array
    {
        $prompt = "Based on the following blog post, generate exactly {$count} more engaging tweets. Each tweet should be:
- Maximum 280 characters
- No hashtags
- No mentions (@username)
- Engaging and shareable
- Each tweet should be unique and highlight different aspects of the content
- Format: Return only the tweets, one per line, no numbering or bullets

Blog post content:\n\n" . $blogPostContent;

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a social media expert who creates engaging tweets from blog content.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ]);

        $content = $response->choices[0]->message->content;
        
        $tweets = array_filter(
            array_map('trim', explode("\n", $content)),
            fn($tweet) => !empty($tweet) && !preg_match('/^\d+[\.\)]/', $tweet)
        );

        $tweets = array_map(function($tweet) {
            return preg_replace('/^\d+[\.\)]\s*/', '', $tweet);
        }, $tweets);

        return array_slice($tweets, 0, $count);
    }
}

