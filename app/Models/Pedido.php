<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Pedido
 * 
 * @property int $id
 * @property int|null $usuario_id
 * @property Carbon|null $fecha
 * @property float $total
 * @property string $direccion_envio
 * @property string|null $estado
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property User|null $usuario
 * @property Collection|PedidoDetalle[] $pedido_detalles
 *
 * @package App\Models
 */
class Pedido extends Model
{
	// Especifica la tabla asociada a este modelo
	protected $table = 'pedidos';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'usuario_id' => 'int',
		'fecha' => 'datetime',
		'total' => 'float'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'usuario_id',
		'fecha',
		'total',
		'direccion_envio',
		'estado'
	];

	// Relación con otra tabla, especifica que un pedido pertenece a un solo usuario
	public function usuario()
	{
		return $this->belongsTo(User::class, 'usuario_id', 'id');
	}

	// Relación con otra tabla, especifica que un pedido puede tener muchos detalles
	public function pedido_detalles()
	{
		return $this->hasMany(PedidoDetalle::class, 'pedido_id', 'id');
	}
}
