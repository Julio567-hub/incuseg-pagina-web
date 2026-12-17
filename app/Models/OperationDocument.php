<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class OperationDocument extends Model
{
    protected $fillable = ['operation_id', 'uploaded_by', 'nombre', 'path', 'mime', 'size'];

    protected static function booted(): void
    {
        // Al borrar el registro, borra también el archivo
        static::deleted(fn (self $doc) => Storage::disk('local')->delete($doc->path));
    }

    public function operation(): BelongsTo
    {
        return $this->belongsTo(Operation::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getSizeHumanAttribute(): string
    {
        $kb = $this->size / 1024;

        return $kb >= 1024 ? number_format($kb / 1024, 1).' MB' : number_format(max($kb, 1), 0).' KB';
    }
}
