<?php

use yii\helpers\Html;
use Symfony\Component\Console\Input\Input;




?>

<h1>
    <marquee>Hey, Chief!</marquee>
</h1>
<div id="frmToko">
    <div class="container">
        <div class="row justify-content-md-center">
            <div class="col col-lg-12">
                <div class="mb-3">
                    <label class="form-label">Nama Toko</label>
                    <?php
                    echo Html::textInput(
                        'nama_toko',
                        ($isToko == true ? $dataToko['nama'] : ''),
                        [
                            'class' => 'form-control',
                            'type' => 'text',
                            'placeholder' => 'Masukan Nama Toko',
                        ]
                    )
                    ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Toko</label>
                    <?php
                    echo Html::textInput(
                        'alamat_toko',
                        ($isToko == true ? $dataToko['alamat'] : ''),
                        [
                            'class' => 'form-control',
                            'type' => 'text',
                            'placeholder' => 'Tuliskan Alamat Toko', 
                        ]
                    )
                    ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi Toko</label>
                    <?php
                    echo Html::textInput(
                        'deskripsi_toko',
                        ($isToko == true ? $dataToko['deskripsi'] : ''),
                        [
                            'class' => 'form-control',
                            'type' => 'text',
                            'placeholder' => 'Berikan Deskripsi Toko',
                        ]
                    )
                    ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">No Handphone</label>
                    <?php
                    echo Html::textInput(
                        'no_handphone',
                        ($isToko == true ? $dataToko['noHandphone'] : ''),
                        [
                            'class' => 'form-control',
                            'type' => 'number',
                            'placeholder' => 'Masukan Nomor Handphone',
                        ]
                    )
                    ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <?php
                    echo Html::textInput(
                        'input_email',
                        ($isToko == true ? $dataToko['email'] : ''),
                        [
                            'class' => 'form-control',
                            'type' => 'text',
                            'placeholder' => 'Masukan Email Toko',
                        ]
                    )
                    ?>
                </div>
                <?php
                    echo Html::textInput(
                        'buttonToko',
                        ($isToko == true ? 'Edit Toko' : 'Create Toko'),
                        [
                            'class' => 'btn-success',
                            'type' => 'button',
                            'onclick' => ''
                        ]
                    )
                    ?>
            </div>
        </div>
    </div>
</div>


<script> 
    function Toko_Submit()
    {
        $.ajax({
            url: 'index.php',
            data: {
                r: 'site/pedagang',
                command: 'submittoko',
                nama:  $("#frmToko input[name='nama_toko']").val(),
                alamat:  $("#frmToko input[name='alamat_toko']").val(),
                deskripsi:  $("#frmToko input[name='deskripsi_toko']").val(),
                handphone:  $("#frmToko input[name='no_handphone']").val(),
                email:  $("#frmToko input[name='input_email']").val(),
            },
            processData: true,
            dataType: 'json',
            error: function() {

            },
            success: function(data) {
                // $("#frmToko input[name='idbarang']").val(data.dataToko.ID);
                $("#frmToko input[name='nama_toko']").val(data.dataToko.nama);
                $("#frmToko input[name='alamat_toko']").val(data.dataToko.alamat);
                $("#frmToko input[name='deskripsi_toko']").val(data.dataToko.deskripsi);
                $("#frmToko input[name='no_handphone']").val(data.dataToko.noHandphone);
                $("#frmToko input[name='input_email']").val(data.dataToko.email);
            }
        });
    }
</script>

