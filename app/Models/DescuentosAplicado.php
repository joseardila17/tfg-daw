<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DescuentosAplicado
 * 
 * @property int $id
 * @property int|null $producto_id
 * @property int|null $descuento_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Producto|null $producto
 * @property Descuento|null $descuento
 *
 * @package App\Models
 */
class DescuentosAplicado extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'descuentos_aplicados';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'producto_id' => 'int',
		'descuento_id' => 'int'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'producto_id',
		'descuento_id'
	];

	// Relación con otra tabla, especifica que un descuento aplicado tiene solo un producto
	public function producto()
	{
		return $this->belongsTo(Producto::class);
	}

	// Relación con otra tabla, especifica que un descuento aplicado tiene solo un descuento
	public function descuento()
	{
		return $this->belongsTo(Descuento::class);
	}
}
