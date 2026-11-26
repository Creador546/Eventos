<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificado extends Model
{
    protected $table = 'certificados';
    protected $primaryKey = 'id_certificado';

    protected $fillable = [
        'id_asistencia',
        'fecha_emision',
        'archivo_pdf',
    ];

    public function asistencia(): BelongsTo
    {
        return $this->belongsTo(Asistencia::class, 'id_asistencia', 'id_asistencia');
    }
}
