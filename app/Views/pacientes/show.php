<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3>Ficha del Paciente</h3>

    <table class="table table-bordered">
        <?php foreach ($paciente as $campo => $valor): ?>
            <tr>
                <th><?= ucfirst(str_replace('_', ' ', $campo)) ?></th>
                <td><?= esc($valor) ?></td>
            </tr>
        <?php endforeach ?>
    </table>

    <a href="<?= base_url('pacientes') ?>" class="btn btn-secondary">Volver</a>
    <a href="<?= base_url('pacientes/edit/' . $paciente['id']) ?>"
        class="btn btn-warning">
        Editar Paciente
    </a>
</div>



<?= $this->endSection() ?>