<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Subcategoria
 * 
 * @property int $id
 * @property string $nombre
 * @property int $categoria_padre_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Categoria $categoria
 * @property Collection|Producto[] $productos
 *
 * @package App\Models
 */
class Subcategoria extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'subcategorias';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'categoria_padre_id' => 'int'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'nombre',
		'categoria_padre_id'
	];

	// Relación con otra tabla, especifica que una subcategoría pertenece a una sola categoría
	public function categoria()
	{
		return $this->belongsTo(Categoria::class, 'categoria_padre_id');
	}

	// Relación con otra tabla, especifica que una subcategoría puede estar en varios productos
	public function productos()
	{
		return $this->hasMany(Producto::class, 'categoria_id');
	}
}
