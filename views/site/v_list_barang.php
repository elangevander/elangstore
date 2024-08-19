<?php

use yii\helpers\Html;


?>
<br>
<div class="text-center">
    <h1>
        <marquee>Welcome!</marquee>
    </h1>
</div>

<div class="container">
    <div class="row justify-content-md-center">
        <div class="col col-lg-12">
            <div id="frmBarang">
                <?php
                echo Html::hiddenInput(
                    "idbarang",
                    -1
                );

                echo Html::hiddenInput(
                  "csrf",
                  Yii::$app->request->csrfToken
                );
                ?>



                <div class="TabelView">
                    <div class="mb-3">
                        <label class="form-label" for="">Kategori</label>
                        <?php
                        echo Html::dropDownList(
                            "cbKategori",
                            null,
                            $listKategori,
                            array(
                                "class" => "form-control",

                            )
                        )
                        ?>
                    </div>


                    <div class="mb-3">
                        <label class="form-label" for="">Merek</label>
                        <select class="form-control" name="cbMerek">
                            <?php
                            foreach ($listMerk as $itemMerk) //List merk = id_merk, nama_merk, nama_produsem
                            {
                                echo "
                                <option value='{$itemMerk['id_merk']}'>
                                    {$itemMerk['nama_merk']} - {$itemMerk['nama_produsen']}
                                </option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="">Nama Barang</label>
                        <input class="form-control" type="text" name="edNamaBarang" placeholder="Masukan Nama Barang">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="">Harga</label>
                        <input class="form-control" type="number" name="edHarga" placeholder="Masukan Harga">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="">Deskripsi</label>
                        <textarea class="form-control" type="text" name="edDeskripsi" placeholder="Masukan Deskripsi"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="">Stock</label>
                        <input class="form-control" type="number" name="edStock" placeholder="Masukan Stock">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="">Gambar</label>
                        <input class="form-control" type="file" name="fileGambar">
                    </div>


                    <div class="mb-3">
                        <label class="form-label" for="">Gambar</label>
                        <input class="form-control" type="file" name="fileGambar">
                    </div>


                    <input class="btn-success" type="button" onclick="Pedagang_Barang_Submit()" value="Submit Barang">
                </div>
            </div>
        </div>
    </div>

    <br>
    <div class="container">
        <div class="row justify-content-md-center">
            <div class="col col-lg-12">
                <table id="tblListBarang" class="cell-border hover compact row-border stripe order-column">
                    <thead>
                        <th>Kategori</th>
                        <th>Merk</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Stock</th>
                        <th>Gambar</th>
                        <th>Action</th>
                    </thead>

                    <tbody class="listBarang">
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <script>
        function Pedagang_Barang_Submit() {

            var dataForm = new FormData();

            dataForm.append("data[idbarang]", $("input[name='idbarang']").val());
            dataForm.append("data[idkategori]", $("select[name='cbKategori'] :selected").val());
            dataForm.append("data[idmerk]", $("select[name='cbMerek'] :selected").val());
            dataForm.append("data[nama]", $("input[name='edNamaBarang']").val());
            dataForm.append("data[deskripsi]", $("textarea[name='edDeskripsi']").val());
            dataForm.append("data[harga]", $("input[name='edHarga']").val());
            dataForm.append("data[stock]", $("input[name='edStock']").val());

            dataForm.append("gambar", $("input[name='fileGambar']")[0].files[0]);

            dataForm.append("_csrf", $("input[name='csrf']").val());
            // dataForm.append("r", "site/pedagang");
            dataForm.append("command", "barangadd");

            // debugger;

            $.ajax({
                url: 'index.php?r=site/pedagang',
                type: 'POST',
                data: dataForm,
                contentType: false,
                processData: false,
                dataType: 'json',
                error: function() {

                },
                success: function(data) {
                    $("input[name='idbarang']").val(-1);
                    if (data.status == "ok") {
                        Pedagang_Barang_Refresh();
                    } else {}
                }
            })
        }

        function Pedagang_Barang_Refresh() {
            $.ajax({
                url: 'index.php',
                data: {
                    r: 'site/pedagang',
                    command: 'list',
                },
                processData: true,
                dataType: 'json',
                error: function() {

                },
                success: function(data) {
                    var tbody = $(".listBarang");

                    $(tbody).empty()

                    $.each(
                        data.listBarang,
                        function(index, value) {
                            var row = $("<tr>");
                            var column = $("<td>");
                            $(column).text(value.nama_kategori);
                            $(column).appendTo(row);

                            var column = $("<td>");
                            $(column).text(value.nama_merk);
                            $(column).appendTo(row);

                            var column = $("<td>");
                            $(column).text(value.nama);
                            $(column).appendTo(row);

                            var column = $("<td>");
                            $(column).text(value.deskripsi);
                            $(column).appendTo(row);

                            var column = $("<td>");
                            $(column).text(value.harga);
                            $(column).appendTo(row);

                            var column = $("<td>");
                            $(column).text(value.stock);
                            $(column).appendTo(row);

                            var column = $("<td>");
                            var img = $("<IMG>")
                                .attr("src", "images/products/" + value.image_name)
                                .attr("width", '250px')
                            $(img).appendTo(column);
                            $(column).appendTo(row)

                            var column = $("<td>");
                            // Edit
                            var button = $("<span>");
                            $(button)
                                .addClass("btn")
                                .addClass("btn-sm")
                                .addClass("btn-success")
                                .text("Edit")
                                .click(
                                    function() {
                                        Pedagang_Barang_Edit(value.ID);
                                    }
                                )
                            $(button).appendTo(column);
                            // Delete 
                            var button = $("<span>");
                            $(button)
                                .addClass("btn")
                                .addClass("btn-sm")
                                .addClass("btn-danger")
                                .text("Delete")
                                .click(
                                    function() {
                                        Pedagang_Barang_Delete(value.ID);
                                    }
                                )
                            $(button).appendTo(column)
                            $(column).appendTo(row);

                            $(row).appendTo(tbody);

                        }
                    )
                    new DataTable("#tblListBarang");
                }
            });


        }

        function Pedagang_Barang_Edit(intIDBarang) {
            $.ajax({
                url: 'index.php',
                data: {
                    r: 'site/pedagang',
                    command: 'edit',
                    idbarang: intIDBarang
                },
                processData: true,
                dataType: 'json',
                error: function() {

                },
                success: function(data) {
                    $("#frmBarang input[name='idbarang']").val(data.dataBarang.ID);
                    $("#frmBarang select[name='cbKategori']").val(data.dataBarang.idKategori);
                    $("#frmBarang select[name='cbMerek']").val(data.dataBarang.idmerk);
                    $("#frmBarang input[name='edNamaBarang']").val(data.dataBarang.nama);
                    $("#frmBarang textarea[name='edDeskripsi']").val(data.dataBarang.deskripsi);
                    $("#frmBarang input[name='edStock']").val(data.dataBarang.stock);
                    $("#frmBarang input[name='edHarga']").val(data.dataBarang.harga);
                }
            });
        }

        function Pedagang_Barang_Delete(intIDBarang) {
            $.ajax({
                url: 'index.php',
                data: {
                    r: 'site/pedagang',
                    command: 'delete',
                    idbarang: intIDBarang
                },
                processData: true,
                dataType: 'json',
                error: function() {

                },
                success: function(data) {
                    Pedagang_Barang_Refresh();
                }
            });
        }

        // $(document).ready(
        //     function()
        //     {
        //         Pedagang_Barang_Refresh();
        //     }
        // )

        Pedagang_Barang_Refresh();
    </script>