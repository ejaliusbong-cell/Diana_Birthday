<?php

namespace App\Models;

use Database\Factories\TimelineEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['slug', 'title', 'description', 'occurred_on', 'media_asset_id', 'is_published'])]
class TimelineEvent extends Model
{
    /** @use HasFactory<TimelineEventFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['occurred_on' => 'immutable_date', 'is_published' => 'boolean'];
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'media_asset_id')->published();
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->whereNotNull('occurred_on');
    }
}
