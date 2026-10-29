<?php

namespace App\Models\MasterBackend\SettingInput;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TahunAnggaran extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'tahun_anggarans';
    protected $fillable = ['id', 'nama_tahun_anggaran', 'status'];
    public $incrementing = false;
    protected $keyType = 'string';

}
