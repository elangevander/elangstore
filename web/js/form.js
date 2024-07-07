function ShowPassword(ID){
    var x = document.getElementById(ID)
    if(x.type === "password")
    {
        x.type = "text";
    }else
    {
        x.type = "password";
    }
}