<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** @property list<string> $steps
 * @property string|null $pcode_secret
 */
#[Fillable(['user_id', 'uuid', 'name', 'steps', 'pcode_secret', 'active'])]
class DynamicEndpoint extends Model
{
    /** @return HasMany<DynamicPoolItem, $this> */
    public function poolItems(): HasMany
    {
        return $this->hasMany(DynamicPoolItem::class);
    }

    protected function casts(): array
    {
        return ['steps' => 'array', 'pcode_secret' => 'encrypted', 'active' => 'boolean'];
    }
}
