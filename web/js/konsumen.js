$("#templatemo_search").bind(
  'show.bs.modal',
  function(event)
  {
    $.ajax({
      url: 'index.php',
      data: {
        r: 'konsumen/get-produsen',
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
          .appendTo("select[name='cbProdusen']");

        $.each(
          data.listProdusen,
          function(index, value)
          {
            $("<option>")
              .text(value.text)
              .val(value.val)
              .appendTo("select[name='cbProdusen']");
          }
        );
      }
    });
  }
);

function Konsumen_CariBarang_Submit()
{
    var data = {
        r: 'konsumen/cari-barang',
        keyword: $("#inputModalSearch").val(),
        idprodusen: $("select[name='cbProdusen'] :selected").val(),
        idmerk: $("select[name='cbMerk'] :selected").val(),
        idkategori: $("select[name='cbKategori'] :selected").val(),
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

/**
 * Mengambil daftar kategori berdasarkan filter Merk yang dipilih.
 */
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
        .text( "Semua Kategori" )
        .val( -1 )
        .appendTo( "select[name='cbKategori']" );

      $.each(
        data.listKategori,
        function(index, value)
        {
          $("<option>")
            .text( value.text )
            .val( value.id )
            .appendTo( "select[name='cbKategori']" );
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
        .text( "Semua Merk" )
        .val( -1 )
        .appendTo( "select[name='cbMerk']" );

      $.each(
        data.listMerk,
        function(index, value)
        {
          $("<option>")
            .text( value.nama )
            .val( value.id )
            .appendTo( "select[name='cbMerk']" );
        }
      );
    }
  });
}

function Konsumen_WishList(idbarang, event)
{
  var parent = $(event.target).parents("li")[0];
  debugger;

  var data = {
    r: 'konsumen/wish-list',
    idbarang: idbarang,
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
      if(data.validwish == true)
      {
        var iconHeart = $(parent).find("i.fa-heart");
        debugger;

        if(data.isAdd == true)
        {
          
          // set icon class to fas fa-heart

          $(iconHeart).removeClass("far").addClass("fas");
        }
        else
        {
          // set icon clas to far fa-heart
          $(iconHeart).removeClass("fas").addClass("far");
        }

        alert("Berhasil ditambahkan ke WishList")
      }
      else
      {
        alert("Konsumen harus login sebelum dapat menambahkan Wish List. ")
      }
    }
  });
}

function Konsumen_Open_WishList()
{
  var data = {
    r: 'konsumen/konsumen',
    command: "openwishlist",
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

function  WishList_View()
{
  var data = {
    r: 'konsumen/konsumen',
    command: "openwishlistview",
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
      debugger;
      $(".Konsumen_Main_View").html(data.html);
    }
  });
}

function Wishlist_Check(idbarang)
{
  $( function() {
    var data = {
      r: 'konsumen/wishlist-delete',
      idbarang: idbarang,
    };

    $( ".dialog-confirm" ).dialog({
      resizable: false,
      height: "auto",
      width: 400,
      modal: true,
      buttons: {
        "Yes!": function() {
          $.ajax({
            url: 'index.php',
            data: data,
            processData: true,
            dataType: 'json', 
            eror: function()
            {
              alert("Gagal")
            },
            success: function()
            {
              alert("Berhail")
            }
          });
          $( this ).dialog( "close" );
        },
        "Cancel": function() {
          $( this ).dialog( "close" );
        }
      }
    });
    $(".dialog-confirm").dialog();
  } );
  
}
