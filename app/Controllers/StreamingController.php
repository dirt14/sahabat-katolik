<?php

namespace App\Controllers;

use App\Libraries\YouTubeService;

class StreamingController extends BaseController
{
    protected $youtubeService;

    public function __construct()
    {
        $this->youtubeService = new YouTubeService();
    }

    public function getStreams()
    {
        $streams = $this->youtubeService->getLiveStreams();

        return $this->response->setJSON($streams);
    }
}
