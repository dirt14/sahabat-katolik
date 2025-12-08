<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use Config\Services;

class YouTubeService
{
    private $apiKey;
    private $channelId;
    private $cache;

    public function __construct()
    {
        $this->apiKey = getenv('YOUTUBE_API_KEY') ?: 'YOUR_YOUTUBE_API_KEY'; // Set in .env
        $this->channelId = 'UC_CHANNEL_ID_KOMSOS_MINOMARTANI'; // Replace with actual channel ID
        $this->cache = Services::cache();
    }

    public function getLiveStreams()
    {
        $cacheKey = 'youtube_live_streams';
        $cached = $this->cache->get($cacheKey);

        if ($cached !== null) {
            return $cached;
        }

        $client = Services::curlrequest();
        $url = 'https://www.googleapis.com/youtube/v3/search';

        $params = [
            'part' => 'snippet',
            'channelId' => $this->channelId,
            'eventType' => 'live,upcoming',
            'type' => 'video',
            'order' => 'date',
            'maxResults' => 10,
            'key' => $this->apiKey
        ];

        try {
            $response = $client->get($url, ['query' => $params]);
            $data = json_decode($response->getBody(), true);

            if ($response->getStatusCode() !== 200 || !isset($data['items'])) {
                return $this->getFallbackData();
            }

            $streams = [];
            foreach ($data['items'] as $item) {
                $videoId = $item['id']['videoId'] ?? null;
                if (!$videoId) continue;

                // Get detailed info including live status
                $details = $this->getVideoDetails($videoId);
                if (!$details) continue;

                $stream = [
                    'videoId' => $videoId,
                    'title' => $item['snippet']['title'],
                    'thumbnail' => $item['snippet']['thumbnails']['medium']['url'],
                    'status' => $details['liveBroadcastContent'],
                    'scheduledStartTime' => $details['liveStreamingDetails']['scheduledStartTime'] ?? null,
                    'embedUrl' => "https://www.youtube.com/embed/{$videoId}"
                ];

                // Only include live or upcoming
                if (in_array($stream['status'], ['live', 'upcoming'])) {
                    $streams[] = $stream;
                }
            }

            // Sort: live first, then upcoming by date
            usort($streams, function($a, $b) {
                if ($a['status'] === 'live' && $b['status'] !== 'live') return -1;
                if ($b['status'] === 'live' && $a['status'] !== 'live') return 1;
                if ($a['scheduledStartTime'] && $b['scheduledStartTime']) {
                    return strtotime($a['scheduledStartTime']) - strtotime($b['scheduledStartTime']);
                }
                return 0;
            });

            // Limit to 2 streams max (1 live + 1 upcoming)
            $result = array_slice($streams, 0, 2);

            // Cache for 5 minutes
            $this->cache->save($cacheKey, $result, 300);

            return $result;

        } catch (\Exception $e) {
            log_message('error', 'YouTube API Error: ' . $e->getMessage());
            return $this->getFallbackData();
        }
    }

    private function getVideoDetails($videoId)
    {
        $client = Services::curlrequest();
        $url = 'https://www.googleapis.com/youtube/v3/videos';

        $params = [
            'part' => 'liveStreamingDetails',
            'id' => $videoId,
            'key' => $this->apiKey
        ];

        try {
            $response = $client->get($url, ['query' => $params]);
            $data = json_decode($response->getBody(), true);

            if ($response->getStatusCode() === 200 && isset($data['items'][0])) {
                return $data['items'][0];
            }
        } catch (\Exception $e) {
            log_message('error', 'YouTube Video Details API Error: ' . $e->getMessage());
        }

        return null;
    }

    private function getFallbackData()
    {
        return [
            'fallback' => true,
            'message' => 'Belum ada jadwal live streaming dari KOMSOS Minomartani.'
        ];
    }
}
