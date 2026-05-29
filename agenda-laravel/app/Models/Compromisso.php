<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo Compromisso — equivalente à classe Compromisso do agenda.php original.
 *
 * @property int    $id
 * @property string $titulo
 * @property string $descricao
 * @property string $data        (AAAA-MM-DD)
 * @property string $horario     (HH:MM)
 * @property string $categoria   (trabalho | saude | pessoal | outro)
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Compromisso extends Model
{
    use HasFactory;

    protected $table = 'compromissos';

    /** Campos que podem ser preenchidos em massa */
    protected $fillable = [
        'titulo',
        'descricao',
        'data',
        'horario',
        'categoria',
    ];

    /** Cast automático de tipos */
    protected $casts = [
        'data' => 'date:Y-m-d',
    ];

    /** Categorias válidas */
    public const CATEGORIAS = ['trabalho', 'saude', 'pessoal', 'outro'];
}
