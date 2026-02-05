<?php

namespace App\Models;
use CodeIgniter\Model;

class PacientesModel extends Model
{
    protected $table = 'pacientes';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'documento_identidad','nombres','apellidos','fecha_nacimiento',
        'sexo','estado_civil','telefono','email','direccion','ciudad',
        'grupo_sanguineo','alergias','enfermedades_cronicas',
        'medicamentos_actuales','antecedentes_familiares',
        'observaciones'
    ];
}