<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ListaDeseo
 * 
 * @property int $id
 * @property int $usuario_id
 * @property int $producto_id
 * @property Carbon|null $fecha_agregado
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property User $usuario
 * @property Producto $producto
 *
 * @package App\Models
 */
class ListaDeseo extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'lista_deseos';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'usuario_id' => 'int',
		'producto_id' => 'int',
		'fecha_agregado' => 'datetime'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'usuario_id',
		'producto_id',
		'fecha_agregado'
	];

	// Relación con otra tabla, especifica que una lista de deseos tiene solo un usuario
	public function usuario()
	{
		return $this->belongsTo(User::class, 'usuario_id', 'id');
	}

	// Relación con otra tabla, especifica que una lista de deseos tiene un solo producto
	public function producto()
	{
		return $this->belongsTo(Producto::class, 'producto_id', 'id');
	}
}
