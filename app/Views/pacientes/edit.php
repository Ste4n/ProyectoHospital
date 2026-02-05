<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
       <h3>Editar Paciente</h3>

       <?php if (isset($validation)): ?>
              <div class="alert alert-danger">
                     <ul>
                            <?php foreach ($validation->getErrors() as $error): ?>
                                   <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                     </ul>
              </div>
       <?php endif ?>

       <form method="post" action="<?= base_url('pacientes/update/' . $paciente['id']) ?>">


              <div class="row">
                     <div class="col-md-4 mb-3">
                            <label>Documento Identidad</label>
                            <input type="text" name="documento_identidad" class="form-control"
                                   value="<?= old('documento_identidad', $paciente['documento_identidad']) ?>" required>
                     </div>

                     <div class="col-md-4 mb-3">
                            <label>Nombres</label>
                            <input type="text" name="nombres" class="form-control"
                                   value="<?= old('nombres', $paciente['nombres']) ?>" required>
                     </div>

                     <div class="col-md-4 mb-3">
                            <label>Apellidos</label>
                            <input type="text" name="apellidos" class="form-control"
                                   value="<?= old('apellidos', $paciente['apellidos']) ?>" required>
                     </div>
              </div>


              <div class="row">
                     <div class="col-md-3 mb-3">
                            <label>Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control"
                                   value="<?= old('fecha_nacimiento', $paciente['fecha_nacimiento']) ?>">
                     </div>

                     <div class="col-md-3 mb-3">
                            <label>Sexo</label>
                            <select name="sexo" class="form-select">
                                   <?php foreach (['Masculino', 'Femenino', 'Otro'] as $s): ?>
                                          <option value="<?= $s ?>"
                                                 <?= old('sexo', $paciente['sexo']) === $s ? 'selected' : '' ?>>
                                                 <?= $s ?>
                                          </option>
                                   <?php endforeach ?>
                            </select>
                     </div>

                     <div class="col-md-3 mb-3">
                            <label>Estado Civil</label>
                            <input type="text" name="estado_civil" class="form-control"
                                   value="<?= old('estado_civil', $paciente['estado_civil']) ?>">
                     </div>

                     <div class="col-md-3 mb-3">
                            <label>Grupo Sanguíneo</label>
                            <input type="text" name="grupo_sanguineo" class="form-control"
                                   value="<?= old('grupo_sanguineo', $paciente['grupo_sanguineo']) ?>">
                     </div>
              </div>

              <hr>


              <h5>Contacto</h5>
              <div class="row">
                     <div class="col-md-3 mb-3">
                            <label>Teléfono</label>
                            <input type="text" name="telefono" class="form-control"
                                   value="<?= old('telefono', $paciente['telefono']) ?>">
                     </div>

                     <div class="col-md-3 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= old('email', $paciente['email']) ?>">
                     </div>

                     <div class="col-md-6 mb-3">
                            <label>Dirección</label>
                            <input type="text" name="direccion" class="form-control"
                                   value="<?= old('direccion', $paciente['direccion']) ?>">
                     </div>

                     <div class="col-md-3 mb-3">
                            <label>Ciudad</label>
                            <input type="text" name="ciudad" class="form-control"
                                   value="<?= old('ciudad', $paciente['ciudad']) ?>">
                     </div>
              </div>

              <hr>

              <h5>Antecedentes Médicos</h5>

              <div class="mb-3">
                     <label>Alergias</label>
                     <textarea name="alergias" class="form-control"><?= old('alergias', $paciente['alergias']) ?></textarea>
              </div>

              <div class="mb-3">
                     <label>Enfermedades Crónicas</label>
                     <textarea name="enfermedades_cronicas" class="form-control"><?= old('enfermedades_cronicas', $paciente['enfermedades_cronicas']) ?></textarea>
              </div>

              <div class="mb-3">
                     <label>Medicamentos Actuales</label>
                     <textarea name="medicamentos_actuales" class="form-control"><?= old('medicamentos_actuales', $paciente['medicamentos_actuales']) ?></textarea>
              </div>

              <div class="mb-3">
                     <label>Antecedentes Familiares</label>
                     <textarea name="antecedentes_familiares" class="form-control"><?= old('antecedentes_familiares', $paciente['antecedentes_familiares']) ?></textarea>
              </div>

              <button class="btn btn-primary">Actualizar Paciente</button>
              <a href="<?= base_url('pacientes/show/' . $paciente['id']) ?>" class="btn btn-secondary">
                     Cancelar
              </a>

       </form>
</div>

<?= $this->endSection() ?>