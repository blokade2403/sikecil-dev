<?php

namespace App\Models\MasterBackend\SettingUser;

use App\Models\Hiradc;
use App\Models\MasterBackend\UserProfil\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Sabberworm\CSS\Position\Position;

class Unit extends Model
{
    use HasFactory, HasUuids;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['nama_unit'];

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function hiradcs()
    {
        return $this->hasMany(Hiradc::class, 'unit_id');
    }
}
