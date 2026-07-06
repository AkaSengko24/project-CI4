<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
helper('form');
$ket = "TAMBAH";
$tombol = "SIMPAN";
echo form_open('BukuController/tambahdata');
echo form_open('/tambahdata', ['method' => 'post']);
print_r($_POST);
?>

<h2><?php echo $ket; ?> DATA BUKU</h2>

<table>
    <tr></tr>
        <td>Kode Buku</td>
        <td>:</td>
        <td><?php echo form_input('KD_BUKU', '', 'required'); ?></td>
    </tr>
    <tr>
        <td>Judul Buku</td>
        <td>:</td>
        <td><?php echo form_input('JUDUL', '', 'required'); ?></td>
    </tr>
    <tr>
        <td>Pengarang Buku</td>
        <td>:</td>
        <td><?php echo form_input('PENGARANG', '', 'required'); ?></td>
    </tr>
    <tr>
        <td>Penerbit Buku</td>
        <td>:</td>
        <td><?php echo form_input('PENERBIT', '', 'required'); ?></td>
    </tr>
    <tr>
        <td colspan="2"><?php echo form_submit('submit', $tombol); ?></td>
    </tr>
</table>

<?php echo form_close(); ?>

</body>
</html>