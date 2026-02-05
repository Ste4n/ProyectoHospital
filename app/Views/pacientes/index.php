<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3>Listado de Pacientes</h3>

    <a href="<?= base_url('pacientes/create') ?>" class="btn btn-success mb-3">
        Nuevo Paciente
    </a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm">
            <thead class="table-dark">
                <tr>
                    <th>Documento</th>
                    <th>Nombre Completo</th>
                    <th style="width:180px">Acciones</th>
                </tr>
            </thead>
            <tbody>

                <?php if (!empty($pacientes)): ?>
                    <?php foreach ($pacientes as $p): ?>
                        <tr>
                            <td><?= esc($p['documento_identidad']) ?></td>
                            <td><?= esc($p['nombres'] . ' ' . $p['apellidos']) ?></td>
                            <td>
                                <a href="<?= base_url('pacientes/edit/' . $p['id']) ?>"
                                    class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="<?= base_url('pacientes/show/' . $p['id']) ?>"
                                    class="btn btn-info btn-sm">
                                    Ver
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">
                            No hay pacientes registrados
                        </td>
                    </tr>
                <?php endif ?>

            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>