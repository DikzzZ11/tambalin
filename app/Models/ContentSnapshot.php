<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentSnapshot extends Model
{
    protected $fillable = ['content_id', 'captured_on', 'likes', 'comments', 'views'];

    protected $casts = ['captured_on' => 'date'];

    public function content(): BelongsTo
    {
        return $this->belongsTo(Content::class);
    }
}
