<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    protected $guarded = [];

    public function editeur(): BelongsTo {
        return $this->belongsTo(User::class, "user_id");
    }

    public function avis(): HasMany {
        return $this->hasMany(Avis::class);
    }

    public function likes(): BelongsToMany {
        return $this->belongsToMany(User::class, 'likes')->withPivot("nature");
    }

    public function accessibilite(): BelongsTo {
        return $this->belongsTo(Accessibilite::class);
    }
    

    public function conclusion(): BelongsTo {
        return $this->belongsTo(Conclusion::class);
    }

    public function rythme(): BelongsTo {
        return $this->belongsTo(Rythme::class);
    }


}
