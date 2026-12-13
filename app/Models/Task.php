<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    public const STATUSES = ['pending' => 'جديده', 'in_progress' => 'جاريه', 'done' => 'منتهيه'];
    public const PRIORITIES = ['low' => 'منخفضه', 'medium' => 'متوسطه', 'high' => 'عاليه'];

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'completed_at'
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeStatus($q, ?string $status)
    {
        return $q->when($status, fn($q) => $q->where('status', $status));
    }

    public function scopePriority($q, ?string $priority)
    {
        return $q->when($priority, fn($q) => $q->where('priority', $priority));
    }

    public function scopeSearch($q, ?string $term)
    {
        return $q->when($term, fn($q) => $q->where('title', 'like', '%' . $term . '%'));
    }

    public function scopeOverdue($q)
    {
        return $q->where('status', '!=', 'done')->whereDate('due_date', '<', today());
    }

    public function scopeDueSoon($q)
    {
        return $q->where('status','!=','done')->whereNotNull('due_date')->whereDate('due_date','<=',today()->addDay());
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'done'
            && $this->due_date
            && $this->due_date->isPast()
            && !$this->due_date->isToday();
    }

    public function getPriorityColorAttribute(): string
    {
        return [
            'low'    => 'bg-green-100 text-green-700',
            'medium' => 'bg-yellow-100 text-yellow-700',
            'high'   => 'bg-red-100 text-red-700'
        ][$this->priority];
    }
}