<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Class User
 * 
 * @property int $id
 * @property string $nombre
 * @property string $apellidos
 * @property string $email
 * @property string $password
 * @property string|null $telefono
 * @property string|null $direccion
 * @property Carbon|null $fecha_nacimiento
 * @property string|null $genero
 * @property bool|null $email_verificado
 * @property string|null $codigo_verificacion
 * @property Carbon|null $fecha_registro
 * @property string $rol
 * @property bool $primera_compra
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|Carrito[] $carritos
 * @property Collection|ListaDeseo[] $lista_deseos
 * @property Collection|Pedido[] $pedidos
 * @property Collection|Resena[] $resenas
 *
 * @package App\Models
 */
class User extends Authenticatable
{
	use HasFactory, Notifiable;

	// Especifica la tabla asociada a este modelo
	protected $table = 'users';

	// Especifica el tipo de dato de los atributos que se añadirán
	protected $casts = [
		'fecha_nacimiento' => 'datetime',
		'email_verificado' => 'bool',
		'fecha_registro' => 'datetime',
		'primera_compra' => 'bool',
		'activo'
	];

	// Especifica el dato que será escondido en los formularios
	protected $hidden = [
		'password'
	];

	// Especifica los atributos que se pueden asignar masivamente
	protected $fillable = [
		'nombre',
		'apellidos',
		'email',
		'password',
		'telefono',
		'direccion',
		'fecha_nacimiento',
		'genero',
		'email_verificado',
		'codigo_verificacion',
		'fecha_registro',
		'rol',
		'primera_compra',
		'activo'
	];

	// Relación con otra tabla, especifica que un usuario tiene solo un carrito
	public function carrito()
	{
		return $this->hasOne(Carrito::class, 'usuario_id', 'id');
	}

	// Relación con otra tabla, especifica que un usuario tiene solo una lista deseo
	public function lista_deseos()
	{
		return $this->hasOne(ListaDeseo::class, 'usuario_id', 'id');
	}

	// Relación con otra tabla, especifica que un usuario puede tener muchos pedidos
	public function pedidos()
	{
		return $this->hasMany(Pedido::class, 'usuario_id', 'id');
	}

	// Relación con otra tabla, especifica que un usuario tiene muchas reseñas
	public function resenas()
	{
		return $this->hasMany(Resena::class, 'usuario_id', 'id');
	}
}
