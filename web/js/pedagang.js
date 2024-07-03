function Pedagang_Form_Toko()
{
    $.ajax(
        {
            url:'index.php',
            data:{
                r:'site/pedagang',
                command:'opentoko',
            },
            prosesData:true,
            dataType:'json',
            error:function()
            {

            },
            success:function(data)
            {
                $(".Pedagang_Main_View").html(data.html);
            },
        }
    )
};

function Form_Validate()
{
    
}