<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CompraDetalle
 * 
 * @property int $id
 * @property int|null $compra_id
 * @property int|null $producto_talla_id
 * @property int $cantidad
 * @property float $precio_unitario
 * @property float|null $iva
 * @property float|null $precio_base
 * @property float|null $precio_iva
 * @property float|null $precio_total
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property CompraProveedor|null $compras_proveedore
 * @property ProductosTalla|null $productos_talla
 *
 * @package App\Models
 */
class CompraDetalle extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'compra_detalle';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'compra_id' => 'int',
		'producto_talla_id' => 'int',
		'cantidad' => 'int',
		'precio_unitario' => 'float',
		'iva' => 'float',
		'precio_base' => 'float',
		'precio_iva' => 'float',
		'precio_total' => 'float'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'compra_id',
		'producto_talla_id',
		'cantidad',
		'precio_unitario',
		'iva',
		'precio_base',
		'precio_iva',
		'precio_total'
	];

	// Relación con otra tabla, especifica que un detalle de compra pertenece a una compra
	public function compra_proveedor()
	{
		return $this->belongsTo(CompraProveedor::class, 'compra_id', 'id');
	}

	// Relación con otra tabla, especifica que un detalle de compra pertenece a una talla de producto
	public function producto_talla()
	{
		return $this->belongsTo(ProductosTalla::class, 'producto_talla_id', 'id');
	}
}
