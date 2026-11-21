<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CompraProveedor
 * 
 * @property int $id
 * @property int|null $proveedor_id
 * @property Carbon|null $fecha
 * @property float $total
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Proveedor|null $proveedore
 * @property Collection|CompraDetalle[] $compra_detalles
 *
 * @package App\Models
 */
class CompraProveedor extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'compras_proveedores';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'proveedor_id' => 'int',
		'fecha' => 'datetime',
		'total' => 'float'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'proveedor_id',
		'fecha',
		'total'
	];

	// Relación con otra tabla, especifica que una compra de un proveedor tiene solo un proveedor
	public function proveedor()
	{
		return $this->belongsTo(Proveedor::class, 'proveedor_id');
	}

	// Relación con otra tabla, especifica que una compra a un proveedor puede tener muchos detalles
	public function compra_detalles()
	{
		return $this->hasMany(CompraDetalle::class, 'compra_id');
	}
}
