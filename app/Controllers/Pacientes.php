<?php

namespace App\Controllers;

use App\Models\PacientesModel;

class Pacientes extends BaseController
{
    public function index()
    {
        $model = new PacientesModel();
        $data['pacientes'] = $model->findAll();
        return view('pacientes/index', $data);
    }

    public function create()
    {
        return view('pacientes/create');
    }

    public function store()
    {
        helper(['form']);

        $rules = [
            'documento_identidad' => [
                'rules' => 'required|min_length[5]|max_length[20]|is_unique[pacientes.documento_identidad]',
                'errors' => [
                    'required'  => 'El documento es obligatorio',
                    'is_unique' => 'Este documento ya está registrado'
                ]
            ],
            'nombres' => 'required|min_length[2]|max_length[100]',
            'apellidos' => 'required|min_length[2]|max_length[100]',
            'fecha_nacimiento' => 'required|valid_date',
            'sexo' => 'required|in_list[Masculino,Femenino,Otro]',
            'estado_civil' => 'permit_empty|max_length[30]',
            'telefono' => 'permit_empty|min_length[6]|max_length[20]',
            'email' => 'permit_empty|valid_email|max_length[100]',
            'direccion' => 'permit_empty|max_length[150]',
            'ciudad' => 'permit_empty|max_length[50]',
            'grupo_sanguineo' => 'permit_empty|max_length[5]',
            'alergias' => 'permit_empty|string',
            'enfermedades_cronicas' => 'permit_empty|string',
            'medicamentos_actuales' => 'permit_empty|string',
            'antecedentes_familiares' => 'permit_empty|string'
        ];

        if (!$this->validate($rules)) {
            return view('pacientes/create', [
                'validation' => $this->validator
            ]);
        }

        $model = new \App\Models\PacientesModel();
        $model->insert($this->request->getPost());

        return redirect()->to(base_url('pacientes'));
    }



    public function edit($id)
    {
        $model = new \App\Models\PacientesModel();
        $data['paciente'] = $model->find($id);

        if (!$data['paciente']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Paciente no encontrado');
        }

        return view('pacientes/edit', $data);
    }


    public function update($id)
    {
        $model = new PacientesModel();
        $model->update($id, $this->request->getPost());
        return redirect()->to('/pacientes');
    }

    public function show($id)
    {
        $model = new \App\Models\PacientesModel();
        $data['paciente'] = $model->find($id);

        if (!$data['paciente']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Paciente no encontrado');
        }

        return view('pacientes/show', $data);
    }
}
