<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductosTalla
 * 
 * @property int $id
 * @property int $producto_id
 * @property string $talla
 * @property int $stock
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Producto $producto
 * @property Collection|CarritoDetalle[] $carrito_detalles
 * @property Collection|CompraDetalle[] $compra_detalles
 * @property Collection|ListaDeseo[] $lista_deseos
 * @property Collection|PedidoDetalle[] $pedido_detalles
 *
 * @package App\Models
 */
class ProductosTalla extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'productos_tallas';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'producto_id' => 'int',
		'stock' => 'int',
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'producto_id',
		'talla',
		'stock',
	];

	// Relación con otra tabla, especifica que una talla de un producto pertenece a un producto
	public function producto()
	{
		return $this->belongsTo(Producto::class, 'producto_id', 'id');
	}

	// Relación con otra tabla, especifica que un producto puede estar en muchos detalles
	public function carrito_detalles()
	{
		return $this->hasMany(CarritoDetalle::class, 'producto_talla_id', 'id');
	}

	// Relación con otra tabla, especifica que una talla de un producto puede estar en muchos detalles de compra
	public function compra_detalles()
	{
		return $this->hasMany(CompraDetalle::class, 'producto_talla_id', 'id');
	}

	// Relación con otra tabla, especifica que una talla de un producto puede estar en muchos detalles de pedido
	public function pedido_detalles()
	{
		return $this->hasMany(PedidoDetalle::class, 'producto_talla_id', 'id');
	}
}
