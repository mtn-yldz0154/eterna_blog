<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CommentApproved implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $blogToken;
    public $blogTitle;
    public $blogSlug;
    public $commentContent;
    public $commentToken;
    public $commenterToken;

    /**
     * Create a new event instance.
     */
    public function __construct($blogToken, $blogTitle, $blogSlug, $commentContent, $commentToken, $commenterToken)
    {
        $this->blogToken = $blogToken;
        $this->blogTitle = $blogTitle;
        $this->blogSlug = $blogSlug;
        $this->commentContent = $commentContent;
        $this->commentToken = $commentToken;
        $this->commenterToken = $commenterToken;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Yorum yapan kişiye özel private channel
        return [
            new PrivateChannel('user.' . $this->commenterToken),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'comment.approved';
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
            'commentContent' => $this->commentContent,
            'commentToken' => $this->commentToken,
            'message' => '"' . $this->blogTitle . '" blog yazısına yaptığınız yorum onaylandı ve yayınlandı.',
            'url' => env('APP_URL', 'http://localhost') . '/blog/' . $this->blogSlug,
        ];
    }
}
