<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Carrito
 * 
 * @property int $id
 * @property int|null $usuario_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property User|null $usuario
 * @property Collection|CarritoDetalle[] $carrito_detalles
 *
 * @package App\Models
 */
class Carrito extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'carritos';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'usuario_id' => 'int'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'usuario_id'
	];

	// Relación con otra tabla, especifica que un carrito tiene solo un usuario
	public function usuario()
	{
		return $this->belongsTo(User::class, 'usuario_id', 'id');
	}

	// Relación con otra tabla, especifica que un carrito puede tener muchos detalles
	public function carrito_detalles()
	{
		return $this->hasMany(CarritoDetalle::class, 'carrito_id', 'id');
	}
}
