<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<?php echo form_open('buy') ?>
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

                <div class="form-group mb-3">
                    <label for="kupon_code">Kode Kupon</label>
                    <input type="text" name="kupon_code" id="kupon_code" class="form-control" placeholder="Masukkan kode kupon jika ada">
                    <small class="text-muted">Tersedia: HEMAT (15%), SUPER (20%)</small>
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
                     <tr>
                         <td colspan="3" class="text-end" style="color: red;"><strong>Diskon Kupon</strong></td>
                         <td id="diskon-kupon-display" style="color: red;">-IDR 0<br>(0%)</td>
                     </tr>
                     <tr>
                         <td colspan="3" class="text-end"><strong>Biaya Admin</strong></td>
                         <td id="biaya-admin-display">IDR 0</td>
                     </tr>
                     <tr>
                         <td colspan="3" class="text-end" style="color: green;"><strong>Cashback</strong></td>
                         <td id="cashback-display" style="color: green;">IDR 0</td>
                     </tr>
                     <tr>
                         <td colspan="3" class="text-end" style="color: blue;"><strong>Subtotal (+Admin-Kupon)</strong></td>
                         <td id="subtotal-plus-admin-display" style="color: blue;">IDR 0</td>
                     </tr>
                     <tr id="ongkir-row" style="display: none;">
                         <td colspan="3" class="text-end"><strong>Ongkir</strong></td>
                         <td id="ongkir-display">IDR 0</td>
                     </tr>
                     <tr>
                         <td colspan="3" class="text-end"><strong>Grand Total</strong><br><small class="text-muted">(incl. Ongkir)</small></td>
                         <td id="total-display" style="font-weight: bold; font-size: 1.1rem;">IDR 0</td>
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
    var ongkir = 0;

    function formatCurrency(value) {
        return 'IDR ' + value.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    function calculateValues() {
        var couponInput = document.getElementById('kupon_code');
        var couponCode = '';
        if (couponInput && couponInput.value) {
            couponCode = couponInput.value.toUpperCase().trim();
        }
        var diskonPersen = 0;
        if (couponCode === 'HEMAT') {
            diskonPersen = 15;
        } else if (couponCode === 'SUPER') {
            diskonPersen = 20;
        }

        var diskonKupon = Math.round(subtotal * (diskonPersen / 100));
        
        var adminRate = 0.005;
        if (subtotal > 20000000) {
            adminRate = 0.0075;
        }
        var biayaAdmin = Math.round(subtotal * adminRate);

        var cashback = 0;
        if (subtotal > 10000000) {
            cashback = Math.round(subtotal * 0.02);
        }

        var subtotalPlusAdmin = subtotal - diskonKupon + biayaAdmin;
        var grandTotal = subtotalPlusAdmin + ongkir;

        // Update displays
        $('#diskon-kupon-display').html('-' + formatCurrency(diskonKupon) + '<br>(' + diskonPersen + '%)');
        $('#biaya-admin-display').text(formatCurrency(biayaAdmin));
        $('#cashback-display').text(formatCurrency(cashback));
        $('#subtotal-plus-admin-display').text(formatCurrency(subtotalPlusAdmin));
        $('#total-display').text(formatCurrency(grandTotal));
    }

    // Call on load and register events using vanilla JavaScript to bypass any library limitations
    calculateValues();
    var couponInput = document.getElementById('kupon_code');
    if (couponInput) {
        couponInput.addEventListener('input', calculateValues);
        couponInput.addEventListener('change', calculateValues);
        couponInput.addEventListener('keyup', calculateValues);
        couponInput.addEventListener('keydown', calculateValues);
        couponInput.addEventListener('paste', calculateValues);
    }

    $('#kelurahan').select2({
        placeholder: 'Cari daerah tujuan',
        minimumInputLength: 3,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function (params) {
                return {
                    q: params.term
                };
            },
            processResults: function (data) {
                return data;
            },
            cache: true
        }
    });

    $("#kelurahan").on('change', function () {
        let id_kelurahan = $(this).val();

        $("#layanan").empty();
        ongkir = 0;
        $('#ongkir').val('');
        $('#ongkir-display').text('IDR 0');
        $('#ongkir-row').hide();
        calculateValues(); 

        if (!id_kelurahan) {
            $('#layanan').val('').prop('disabled', true);
            return;
        }

        $('#layanan').html('<option value="">Loading layanan...</option>').prop('disabled', true);

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>", 
            dataType: "json",
            data: {
                destination: id_kelurahan
            },
            success: function (data) { 
                $("#layanan").empty();
                if (data.length > 0) {
                    $("#layanan").append('<option value="">Pilih layanan...</option>');
                    $("#layanan").prop('disabled', false);
                } else {
                    $("#layanan").append('<option value="">Tidak ada layanan</option>').prop('disabled', true);
                }
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: item.description + ' (' + item.service + ') : estimasi ' + item.etd
                        })
                    );
                });
            },
            error: function () {
                $("#layanan").html('<option value="">Gagal memuat layanan</option>').prop('disabled', true);
            }
        });
    });

    $("#layanan").on('change', function() {
        var cost = parseInt($(this).val()) || 0;
        ongkir = cost;
        if (cost > 0) {
            $('#ongkir').val(cost);
            $('#ongkir-display').text(formatCurrency(cost));
            $('#ongkir-row').show();
        } else {
            $('#ongkir').val('');
            $('#ongkir-display').text('IDR 0');
            $('#ongkir-row').hide();
        }
        calculateValues();
    });
});
</script>

<?= $this->endSection() ?>