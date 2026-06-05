<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Kategori;

use Illuminate\Database\Eloquent\Factories\HasFactory;
class MasterSapi extends Model
{
    use HasFactory; // <-- Wajib ada agar fungsi factory() bisa berjalan
    
    protected $table = 'master_sapis';
    protected $guarded = ['id'];

    public function kategori()
    {
        // Asumsi: kolom 'jenis_sapi' di master_sapis merujuk ke 'id' di tabel kategoris
        return $this->belongsTo(Kategori::class, 'jenis_sapi', 'id');
    }
}
