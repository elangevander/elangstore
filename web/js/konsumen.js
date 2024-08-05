$("#templatemo_search").bind(
    'show.bs.modal',
    function(event)
    {
        debugger;
        $.ajax({
            url: 'index.php',
            data: {
                r: 'konsumen/get-produsen'
            },
            processData: true,
            dataType: 'json',
            error: function()
            {

            },
            success: function(data)
            {
                $("select[name='cbProdusen']").empty();

                $("<option>")
                    .text("Semua Produsen")
                    .val(-1)
                    .appendTo("select[name='cbProdusen']")

                $.each(
                    data.listProdusen,
                    function(index,value)
                    {
                        $("<option>")
                            .text(value.text)
                            .val(value.val)
                            .appendTo("select[name='cbProdusen']")
                    }
                )
            }
        });
    }
);


function Konsumen_CariBarang_Submit()
{
    var data = {
        r: 'konsumen/cari-barang',
        keyword: $("#inputModalSearch").val(),
        idprodusen: $("select[name='cbProdusen']").val(),
        idmerk: $("select[name='cbMerk']").val(),
        idkategori: $("select[name='cbKategori']").val(),
    };

    $.ajax({
        url: 'index.php',
        data: data,
        processData: true,
        dataType: 'json',
        eror: function()
        {

        },
        success: function(data)
        {
            $(".main-viewer").html(data.html);
        }
    });
}

//Mengambil daftar kategori berdasarkan filter Merk yang dipilih
function Konsumen_CariBarang_FilterMerkChanged()
{
    
    var data = {
        r: 'konsumen/get-filter-kategori',
        idmerk: $("select[name='cbMerk'] :selected").val(),
    };

    $.ajax({
        url: 'index.php',
        data: data,
        processData: true,
        dataType: 'json',
        eror: function()
        {

        },
        success: function(data)
        {
            $("select[name='cbKategori']").empty();

            $("<option>")
            .text("Semua Kategori")
            .val(-1)
            .appendTo("select[name='cbKategori']")

            $.each(
                data.listKategori,
                function(index, value)
                {
                    $("<option>")
                        .text(value.text)
                        .val(value.id)
                        .appendTo("select[name='cbKategori']");
                }
            );
        }
    });
}

function Konsumen_CariBarang_FilterProdusenChanged()
{
    var data = {
        r: 'konsumen/get-filter-merk',
        idprodusen: $("select[name='cbProdusen'] :selected").val(),
    };

    $.ajax({
        url: 'index.php',
        data: data,
        processData: true,
        dataType: 'json',
        eror: function()
        {

        },
        success: function(data)
        {
            $("select[name='cbMerk']").empty();

            $("<option>")
            .text("Semua Merk")
            .val(-1)
            .appendTo("select[name='cbMerk']")

            $.each(
                data.listMerk,
                function(index, value)
                {
                    $("<option>")
                        .text(value.nama)
                        .val(value.id)
                        .appendTo("select[name='cbMerk']");
                }
            );
        }
    });
}