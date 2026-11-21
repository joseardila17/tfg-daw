<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Categoria
 * 
 * @property int $id
 * @property string $nombre
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|Subcategoria[] $subcategorias
 *
 * @package App\Models
 */
class Categoria extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'categorias';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'activo' => 'bool',
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'nombre',
		'activo'
	];

	// Relación con otra tabla, especifica que una categoría puede tener muchas subcategorías
	public function subcategorias()
	{
		return $this->hasMany(Subcategoria::class, 'categoria_padre_id');
	}
}
