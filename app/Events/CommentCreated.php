<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CommentCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $blogToken;
    public $blogTitle;
    public $blogSlug;
    public $commenterName;
    public $commentContent;
    public $commentToken;
    public $writerToken;

    /**
     * Create a new event instance.
     */
    public function __construct($blogToken, $blogTitle, $blogSlug, $commenterName, $commentContent, $commentToken, $writerToken)
    {
        $this->blogToken = $blogToken;
        $this->blogTitle = $blogTitle;
        $this->blogSlug = $blogSlug;
        $this->commenterName = $commenterName;
        $this->commentContent = $commentContent;
        $this->commentToken = $commentToken;
        $this->writerToken = $writerToken;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Yazara özel private channel
        return [
            new PrivateChannel('user.' . $this->writerToken),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'comment.created';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'blogToken' => $this->blogToken,
            'blogTitle' => $this->blogTitle,
            'blogSlug' => $this->blogSlug,
            'commenterName' => $this->commenterName,
            'commentContent' => $this->commentContent,
            'commentToken' => $this->commentToken,
            'message' => $this->commenterName . ' adlı kullanıcı "' . $this->blogTitle . '" blog yazınıza yorum yaptı.',
            'url' => env('APP_URL', 'http://localhost') . '/blog/' . $this->blogSlug,
        ];
    }
}
