<!DOCTYPE html>
<html>
<head>
    <title>Form Tagihan Listrik</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        fieldset{
            width: 550px;
            margin: 30px auto;
            background-color: white;
            border: 1px solid #999;
            border-radius: 10px;
            padding: 20px;
        }
        legend{
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            padding: 10px;
        }
        h2{
            text-align: center;
        }
        label{
            font-weight: bold;
        }
        input, select{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #aaa;
            box-sizing: border-box;
        }
        input[type=submit]{
            background-color: #007bff;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }
        input[type=submit]:hover{
            background-color: #0056b3;
        }
        .info{
            background-color: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.8;
        }
        .hasil{
            margin-top: 20px;
            background-color: #eef3ff;
            padding: 20px;
            border-radius: 10px;
            line-height: 1.9;
        }
        .hasil h2{
            margin-top: 0;
        }
        .garis{
            border-top: 1px solid #999;
            margin: 10px 0;
        }
        .total{
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<fieldset>
    <legend>LATIHAN PERCABANGAN DENGAN FORM</legend>
    <div class="info">
        <b>Biaya per KWH :</b> Rp. 12.000 <br><br>
        <b>Biaya Administrasi :</b><br>
        Golongan A = Rp. 20.000 <br>
        Golongan B = Rp. 50.000 <br>
        Golongan C = Rp. 130.000 <br><br>
        <b>Rumus :</b><br>
        Biaya Pemakaian = Biaya per KWH × Pemakaian (Watt)<br>
        Total Tagihan = Biaya Administrasi + Biaya Pemakaian
    </div>
    <form method="post">
        <label>ID Pelanggan :</label>
        <input type="text" name="id_pelanggan" required>
        <label>Nama Pelanggan :</label>
        <input type="text" name="nama_pelanggan" required>
        <label>Golongan :</label>
        <select name="golongan" required>
            <option value="">-- Pilih Golongan --</option>
            <option value="A">Golongan A</option>
            <option value="B">Golongan B</option>
            <option value="C">Golongan C</option>
        </select>
        <label>Pemakaian (Watt) :</label>
        <input type="number" name="pemakaian" placeholder="Masukkan Pemakaian" required>
        <input type="submit" name="proses" value="Hitung Tagihan">
    </form>

<?php
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
if(isset($_POST['proses'])){
    $id = $_POST['id_pelanggan'];
    $nama = $_POST['nama_pelanggan'];
    $golongan = $_POST['golongan'];
    $pemakaian = $_POST['pemakaian'];
    $biaya_per_kwh = 12000;
    if($golongan == "A"){
        $biaya_admin = 20000;
    }
    elseif($golongan == "B"){
        $biaya_admin = 50000;
    }
    elseif($golongan == "C"){
        $biaya_admin = 130000;
    }
    $biaya_pemakaian = $biaya_per_kwh * $pemakaian;
    $total_tagihan = $biaya_admin + $biaya_pemakaian;
?>
    <div class="hasil">
        <h2>HASIL PERHITUNGAN TAGIHAN</h2>
        <div class="garis"></div>
        <b>ID Pelanggan :</b> <?php echo $id; ?> <br>
        <b>Nama Pelanggan :</b> <?php echo $nama; ?> <br>
        <b>Golongan :</b> <?php echo $golongan; ?> <br>
        <b>Pemakaian :</b> <?php echo $pemakaian; ?> Watt <br>
        <div class="garis"></div>
        <b>Biaya per KWH :</b> Rp. <?php echo number_format($biaya_per_kwh); ?> <br>
        <b>Perhitungan Biaya Pemakaian :</b><br>
        Rp. <?php echo number_format($biaya_per_kwh); ?>
        ×
        <?php echo $pemakaian; ?>
        =
        Rp. <?php echo number_format($biaya_pemakaian); ?>
        <br><br>
        <b>Biaya Administrasi Golongan <?php echo $golongan; ?> :</b>
        Rp. <?php echo number_format($biaya_admin); ?>
        <div class="garis"></div>
        <div class="total">
            Total Tagihan : <br>
            Rp. <?php echo number_format($biaya_admin); ?>
            +
            Rp. <?php echo number_format($biaya_pemakaian); ?>
            <br>
            = Rp. <?php echo number_format($total_tagihan); ?>
        </div>
    </div>
<?php
}
?>
</fieldset>
</body>
</html>