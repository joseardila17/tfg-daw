<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Proveedor
 * 
 * @property int $id
 * @property string $nombre
 * @property string|null $contacto
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|CompraProveedor[] $compras_proveedores
 *
 * @package App\Models
 */
class Proveedor extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'proveedores';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'activo' => 'bool',
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'nombre',
		'contacto',
		'activo'
	];

	// Relación con otra tabla, especifica que un proveedor puede tener muchas compras
	public function compras_proveedores()
	{
		return $this->hasMany(CompraProveedor::class, 'proveedor_id', 'id');
	}
}
