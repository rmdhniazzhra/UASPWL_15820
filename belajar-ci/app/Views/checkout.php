<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<?php echo form_open('checkout/proses') ?>
<div class="row">
    <div class="col-md-7">
        <div class="card p-4">
            <h4>Checkout</h4>
                <div class="form-group mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="aprilns" required>
                </div>

                <div class="form-group mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>

                <div class="form-group mb-3">
                    <label for="kelurahan">Kelurahan</label>
                    <select name="kelurahan" id="kelurahan" class="form-control" style="width: 100%;" required>
                        <option value="">Ketik nama kelurahan...</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="layanan">Layanan</label>
                    <select name="layanan" id="layanan" class="form-control" required disabled>
                        <option value="">Pilih layanan...</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="ongkir">Ongkir</label>
                    <input type="text" name="ongkir" id="ongkir" class="form-control" readonly required>
                </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card p-4">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)) : ?>
                        <?php foreach ($items as $item) : ?>
                            <tr>
                                <td><?= $item['name'] ?></td>
                                <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                                <td><?= $item['qty'] ?></td>
                                <td><?= number_to_currency($item['subtotal'], 'IDR') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Subtotal</strong></td>
                        <td id="subtotal-display"><?= number_to_currency($total, 'IDR') ?></td>
                    </tr>
                    <tr id="ongkir-row" style="display: none;">
                        <td colspan="3" class="text-end"><strong>Ongkir</strong></td>
                        <td id="ongkir-display">IDR 0</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total</strong></td>
                        <td id="total-display"><?= number_to_currency($total, 'IDR') ?></td>
                    </tr>
                </tbody>
            </table>
            
            <button type="submit" class="btn btn-primary w-100 mt-3">Buat Pesanan</button>
        </div>
    </div>
</div>
<?php echo form_close() ?>

<script>
$(document).ready(function() {
    var subtotal = <?= $total ?>;

    function formatCurrency(value) {
        return 'IDR ' + value.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    $('#kelurahan').select2({
        placeholder: 'Ketik nama kelurahan...',
        minimumInputLength: 3, 
        ajax: {
            url: '<?= base_url('api/destinations') ?>', 
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term 
                };
            },
            processResults: function (data) {
                return {
                    results: $.map(data.data, function (item) {
                        return {
                            id: item.id, 
                            text: item.label 
                        }
                    })
                };
            },
            cache: true
        }
    });

    $('#kelurahan').on('change', function() {
        var destinationId = $(this).val();
        if (!destinationId) {
            $('#layanan').val('').prop('disabled', true);
            $('#ongkir').val('');
            $('#ongkir-row').hide();
            $('#total-display').text(formatCurrency(subtotal));
            return;
        }
        
        $('#layanan').html('<option value="">Loading layanan...</option>').prop('disabled', true);
        
        $.ajax({
            url: '<?= base_url('api/calculate-cost') ?>',
            method: 'POST',
            data: {
                destination: destinationId
            },
            dataType: 'json',
            success: function(response) {
                if (response.meta && response.meta.status === 'success') {
                    var html = '<option value="">Pilih layanan...</option>';
                    $.each(response.data, function(index, item) {
                        var text = item.description + ' (' + item.service + ') : estimasi ' + item.etd;
                        html += '<option value="' + item.cost + '">' + text + '</option>';
                    });
                    $('#layanan').html(html).prop('disabled', false);
                } else {
                    $('#layanan').html('<option value="">Gagal memuat layanan</option>').prop('disabled', true);
                }
            },
            error: function() {
                $('#layanan').html('<option value="">Gagal memuat layanan</option>').prop('disabled', true);
            }
        });
    });

    $('#layanan').on('change', function() {
        var cost = parseInt($(this).val()) || 0;
        
        if (cost > 0) {
            $('#ongkir').val(cost);
            $('#ongkir-display').text(formatCurrency(cost));
            $('#ongkir-row').show();
            
            var total = subtotal + cost;
            $('#total-display').text(formatCurrency(total));
        } else {
            $('#ongkir').val('');
            $('#ongkir-display').text('IDR 0');
            $('#ongkir-row').hide();
            $('#total-display').text(formatCurrency(subtotal));
        }
    });
});
</script>

<?= $this->endSection() ?>