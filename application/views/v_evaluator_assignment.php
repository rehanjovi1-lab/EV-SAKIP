<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Penugasan Evaluator</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label>Pilih Evaluator</label>
                        <select id="evaluator-select" class="form-control select2" style="width: 100%;">
                            <option value="">-- Pilih Evaluator --</option>
                            <?php foreach ($evaluators as $evaluator): ?>
                                <option value="<?php echo $evaluator['id_user']; ?>">
                                    <?php echo $evaluator['nama']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Unit yang Ditugaskan</label>
                        <select id="unit-select" class="form-control select2" multiple="multiple" style="width: 100%;" disabled>
                            <option value="">Loading units...</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button id="save-btn" class="btn btn-primary" disabled>Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2();

    // When evaluator is selected
    $('#evaluator-select').on('change', function() {
        const evaluatorId = $(this).val();
        if (evaluatorId) {
            $('#unit-select').prop('disabled', false);
            $('#save-btn').prop('disabled', false);
            
            // Load assigned units
            $.get('<?php echo site_url('evaluator_assignment/get_units'); ?>', { evaluator_id: evaluatorId }, function(data) {
                const units = JSON.parse(data);
                const $select = $('#unit-select');
                
                $select.empty();
                $.each(units, function(i, unit) {
                    const option = new Option(unit.text, unit.id, unit.selected, unit.selected);
                    $select.append(option);
                });
                $select.trigger('change');
            });
        } else {
            $('#unit-select').prop('disabled', true);
            $('#save-btn').prop('disabled', true);
        }
    });

    // Save assignments
    $('#save-btn').on('click', function() {
        const evaluatorId = $('#evaluator-select').val();
        const unitIds = $('#unit-select').val() || [];
        
        $.post('<?php echo site_url('evaluator_assignment/save_assignments'); ?>', {
            evaluator_id: evaluatorId,
            unit_ids: unitIds
        }, function(response) {
            if (response.success) {
                toastr.success('Penugasan berhasil disimpan');
            } else {
                toastr.error('Terjadi kesalahan saat menyimpan penugasan');
            }
        });
    });
});
</script>
