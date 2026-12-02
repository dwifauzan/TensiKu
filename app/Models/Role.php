<?php

namespace App\Models;

use Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(name: 'role', key: 'id_role', timestamps: false)]
#[Fillable(['nama_role'])]
class Role extends Model
{
    /** @use HasFactory<RoleFactory> */
    use HasFactory;

    /**
     * Role name given to everyone who signs up.
     */
    public const string Pengguna = 'pengguna';

    /**
     * Role name for health workers (perawat/bidan) who record patient data.
     */
    public const string Nakes = 'nakes';

    public function label(): string
    {
        return $this->nama_role === self::Nakes ? 'Tenaga Kesehatan' : str($this->nama_role)->ucfirst();
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_role', 'id_role');
    }
}
