<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Resena
 * 
 * @property int $id
 * @property int $usuario_id
 * @property int $producto_id
 * @property int|null $calificacion
 * @property string|null $comentario
 * @property Carbon|null $fecha
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property User $usuario
 * @property Producto $producto
 *
 * @package App\Models
 */
class Resena extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'resenas';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'usuario_id' => 'int',
		'producto_id' => 'int',
		'calificacion' => 'int',
		'fecha' => 'datetime'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'usuario_id',
		'producto_id',
		'calificacion',
		'comentario',
		'fecha'
	];

	// Relación con otra tabla, especifica que una reseña pertenece a un usuario
	public function usuario()
	{
		return $this->belongsTo(User::class, 'usuario_id', 'id');
	}

	// Relación con otra tabla, especifica que una reseña pertenece a un producto
	public function producto()
	{
		return $this->belongsTo(Producto::class, 'producto_id', 'id');
	}
}
