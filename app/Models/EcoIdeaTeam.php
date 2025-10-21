<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EcoIdeaTeam extends Model
{
    use HasFactory;

    protected $fillable = [
        'eco_idea_id',
        'user_id',
        'role',
        'specialization',
        'responsibilities',
        'status',
    ];

    public function ecoIdea(): BelongsTo
    {
        return $this->belongsTo(EcoIdea::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->hasOne(EcoIdeaApplication::class, 'user_id', 'user_id')
                    ->whereColumn('eco_idea_applications.eco_idea_id', 'eco_idea_teams.eco_idea_id');
    }
}



