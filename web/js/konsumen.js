function Konsumen_CariBarang_Submit()
{
    var data = {
        r: 'konsumen/cari-barang',
        keyword: $("#inputModalSearch").val(),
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