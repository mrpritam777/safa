<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'icon', 'color', 'description', 'status', 'sort_order'];

    public function tasks()
    {
        return $this->hasMany(Task::class, 'category_id');
    }

    public function activeTasks()
    {
        return $this->tasks()->where('status', 'active');
    }
}
