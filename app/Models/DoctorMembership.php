<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A professional membership of a doctor.
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string|null $about
 */
class DoctorMembership extends Model
{
    protected $fillable = ['title', 'about'];

    /**
     * @return BelongsTo<User, $this>
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
