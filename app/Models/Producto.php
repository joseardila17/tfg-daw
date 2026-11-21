<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Producto
 * 
 * @property int $id
 * @property string $nombre
 * @property string|null $descripcion
 * @property float|null $iva
 * @property float|null $precio_base
 * @property float|null $precio_iva
 * @property float|null $precio_total
 * @property int $categoria_id
 * @property int $fabricante_id
 * @property string|null $imagen
 * @property bool|null $activo
 * @property int|null $descuento_id
 * @property float|null $iva
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Subcategoria $subcategoria
 * @property Fabricante $fabricante
 * @property Collection|DescuentosAplicado[] $descuentos_aplicados
 * @property Collection|ProductosTalla[] $productos_tallas
 * @property Collection|Resena[] $resenas
 * @property Collection|ListaDeseo[] $lista_deseos
 *
 * @package App\Models
 */
class Producto extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'productos';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'id' => 'int',
		'precio_base' => 'float',
		'precio_iva' => 'float',
		'precio_total' => 'float',
		'categoria_id' => 'int',
		'fabricante_id' => 'int',
		'activo' => 'bool',
		'iva' => 'float'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'nombre',
		'descripcion',
		'iva',
		'precio_base',
		'precio_iva',
		'precio_total',
		'categoria_id',
		'fabricante_id',
		'imagen',
		'activo',
		'iva'
	];

	protected $appends = ['precio_con_descuento'];

	// Relación con otra tabla, especifica que un producto pertenece a una subcategoria
	public function subcategoria()
	{
		return $this->belongsTo(Subcategoria::class, 'categoria_id', 'id');
	}

	// Relación con otra tabla, especifica que un producto pertenece a un fabricante
	public function fabricante()
	{
		return $this->belongsTo(Fabricante::class, 'fabricante_id', 'id');
	}

	// Relación con otra tabla, especifica que un producto puede tener varios descuentos
	public function descuentos_aplicados()
	{
		return $this->hasMany(DescuentosAplicado::class, 'producto_id', 'id');
	}

	// Relación con otra tabla, especifica que un producto puede tener varias tallas
	public function productos_tallas()
	{
		return $this->hasMany(ProductosTalla::class, 'producto_id', 'id');
	}

	// Relación con otra tabla, especifica que un producto puede estar en varias reseñas
	public function resenas()
	{
		return $this->hasMany(Resena::class, 'producto_id', 'id');
	}

	// Relación con otra tabla, especifica que un producto está en muchas listas de deseos
	public function lista_deseos()
	{
		return $this->hasMany(ListaDeseo::class, 'producto_id', 'id');
	}

	public function getPrecioConDescuentoAttribute()
	{
		$precio = $this->precio_total;

		foreach ($this->descuentos_aplicados as $descuentoAplicado) {
			$descuento = $descuentoAplicado->descuento;

			if ($descuento && \Carbon\Carbon::parse($descuento->fecha_inicio)->isPast() && \Carbon\Carbon::parse($descuento->fecha_fin)->isFuture()) {
				$precio *= (1 - $descuento->valor / 100);
			}
		}

		return round($precio, 2);
	}
}
