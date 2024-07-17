<table>
<thead>
    <th>Kategori</th>
    <th>Merk</th>
    <th>Nama</th>
    <th>Deskripsi</th>
</thead>
<tbody>

    <?php
    foreach ($listResult as $itemresult) 
    {
        $strKategori = $itemresult['nama_kategori'];
        $strMerk = $itemresult['nama_merk'];
        $strNama = $itemresult['nama'];
        $strDeskripsi = $itemresult['deskripsi'];

        echo "
        <tr>
            <td>$strKategori</td>
            <td>$strMerk</td>
            <td>$strNama</td>
            <td>$strDeskripsi</td>
        </tr>
        ";
    }
    ?>

</tbody>
</table>