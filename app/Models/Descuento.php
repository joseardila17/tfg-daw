<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Descuento
 * 
 * @property int $id
 * @property string $tipo
 * @property float $valor
 * @property Carbon $fecha_inicio
 * @property Carbon $fecha_fin
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|DescuentosAplicado[] $descuentos_aplicados
 *
 * @package App\Models
 */
class Descuento extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'descuentos';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'valor' => 'float',
		'fecha_inicio' => 'datetime',
		'fecha_fin' => 'datetime'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'tipo',
		'valor',
		'fecha_inicio',
		'fecha_fin'
	];

	// Relación con otra tabla, especifica que un descuento puede tener muchos descuentos aplicados
	public function descuentos_aplicados()
	{
		return $this->hasMany(DescuentosAplicado::class);
	}

	public function productos()
	{
		return $this->belongsToMany(Producto::class, 'descuentos_aplicados');
	}
}
