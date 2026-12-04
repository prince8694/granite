<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'original_name', 'file_path', 'mime_type', 'file_size'])]
class Document extends Model
{
    public function petition(): BelongsTo
    {
        return $this->belongsTo(Petition::class);
    }
}
