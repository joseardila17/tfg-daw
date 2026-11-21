<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CarritoDetalle
 * 
 * @property int $id
 * @property int|null $carrito_id
 * @property int|null $producto_talla_id
 * @property int $cantidad
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Carrito|null $carrito
 * @property ProductosTalla|null $productos_talla
 *
 * @package App\Models
 */
class CarritoDetalle extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'carrito_detalle';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'carrito_id' => 'int',
		'producto_talla_id' => 'int',
		'cantidad' => 'int',
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'carrito_id',
		'producto_talla_id',
		'cantidad',
	];

	// Relación con otra tabla, especifica que un detalle tiene solo un carrito
	public function carrito()
	{
		return $this->belongsTo(Carrito::class, 'carrito_id', 'id');
	}

	// Relación con otra tabla, especifica que un detalle solo tiene un producto
	public function productos_talla()
	{
		return $this->belongsTo(ProductosTalla::class, 'producto_talla_id', 'id');
	}
}
