<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A language a doctor speaks.
 *
 * @property int $id
 * @property int $user_id
 * @property string $language
 */
class DoctorLanguage extends Model
{
    protected $fillable = ['language'];

    /**
     * @return BelongsTo<User, $this>
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
