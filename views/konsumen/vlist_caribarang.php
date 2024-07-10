<table>
<thead>
    <th>Kategori</th>
    <th>Merk</th>
    <th>Nama</th>
</thead>
<tbody>

    <?php
    foreach ($listResult as $itemresult) 
    {
        $strKategori = $itemresult['idKategori'];
        $strMerk = $itemresult['idmerk'];
        $strNama = $itemresult['nama'];

        echo "
        <tr>
            <td>$strKategori</td>
            <td>$strMerk</td>
            <td>$strNama</td>
        </tr>
        ";
    }
    ?>

</tbody>
</table>