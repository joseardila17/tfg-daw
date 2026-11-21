<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Fabricante
 * 
 * @property int $id
 * @property string $nombre
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|Producto[] $productos
 *
 * @package App\Models
 */
class Fabricante extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'fabricantes';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'activo' => 'bool',
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'nombre',
		'activo'
	];

	// Relación con otra tabla, especifica que un fabricante puede tener muchos productos
	public function productos()
	{
		return $this->hasMany(Producto::class);
	}
}
