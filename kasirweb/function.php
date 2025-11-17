<?php

    session_start();
    //koneksi
    $koneksi = mysqli_connect("localhost","root","","kasir_web");
    

    //login
    if(isset($_POST['login'])){
        //inisiasi variabel
        $username = $_POST['username'];
        $password = $_POST['password'];

        $check = mysqli_query($koneksi,"SELECT * FROM user WHERE username='$username' and password='$password' ");
        $counter = mysqli_num_rows($check);


        if ($counter>0){
            $_SESSION['login'] = 'True';
            header('location:index.php');

        } else {
            echo'
            <script>alert("Username atau password salah");
            window.location.href="login.php"
            </script>
            ';

        }
    }
   
    if(isset($_POST['tambahbarang'])){
           //inisiasi variabel
           $namaproduk=$_POST['namaproduk'];
           $deskripsi=$_POST['deskripsi'];
           $stock=$_POST['stock'];
           $harga=$_POST['harga'];
        
           $insert=mysqli_query($koneksi,"insert into produk (namaproduk,deskripsi,harga,stock) values ('$namaproduk','$deskripsi','$harga','$stock')");
           if($insert){
            header('location:stock.php');

        }else{
            echo'
            <script>alert("Gagal tambah barang baru");
            window.location.href="stock.php"
            </script>
            ';

        }

    }

    if(isset($_POST['tambahpelanggan'])){
        //inisiasi variabel
        $namapelanggan=$_POST['namapelanggan'];
        $notelp=$_POST['notelp'];
        $alamat=$_POST['alamat'];
 
     
        $insert=mysqli_query($koneksi,"insert into pelanggan (namapelanggan,notelp,alamat) values ('$namapelanggan','$notelp','$alamat')");
        if($insert){
         header('location:pelanggan.php');

     }else{
         echo'
         <script>alert("Gagal tambah pelanggan baru");
         window.location.href="pelanggan.php"
         </script>
         ';

     }

 }

 if(isset($_POST['tambahpesanan'])){
    //inisiasi variabel
    $idpelanggan=$_POST['idpelanggan'];

 
    $insert=mysqli_query($koneksi,"insert into pesanan (idpelanggan) values ('$idpelanggan')");
    if($insert){
     header('location:index.php');

 }else{
     echo'
     <script>alert("Gagal tambah pesanan baru");
     window.location.href="index.php"
     </script>
      ';

 }

}


//produk dipilih dipesanan
if(isset($_POST['addproduk'])){
    //inisiasi variabel
    $idproduk = $_POST['idproduk'];
    $idp = $_POST['idp']; //idpesanan
    $qty = $_POST['qty'];

    //hitung stock sekarang
    $hitung1 = mysqli_query($koneksi,"select * from produk where idproduk='$idproduk' ");
    $hitung2 = mysqli_fetch_array($hitung1);
    $stocksekarang = $hitung2['stock']; //stock barang saat ini


    if($stocksekarang>=$qty){

        //pengurangan stock dengan jumlah yang akan dikeluarkan
        $selisih = $stocksekarang-$qty;

        //stock cukup
        $insert = mysqli_query($koneksi,"insert into detailpesanan (idpesanan,idproduk,qty) values ('$idp','$idproduk','$qty')");
        $update = mysqli_query($koneksi,"update produk set stock='$selisih' where idproduk='$idproduk'");

        if($insert&&$update){
            header('location:view.php?idp='.$idp);
        } else {
            echo'
            <script>alert("Gagal tambah pesanan baru");
            window.location.href="view.php?idp='.$idp.'"
            </script>
            ';
        }

    } else {
        //stock tidak cukup
        echo'
        <script>alert("Stock barang tidak cukup");
        window.location.href="view.php?idp='.$idp.'"
        </script>
        ';
    }

}


//Menambah barang masuk
if(isset($_POST['barangmasuk'])){
    $idproduk = $_POST['idproduk'];
    $qty = $_POST['qty'];

    //Cari tahu berapa stock sekarang
    $caristock = mysqli_query($koneksi,"select * from produk where idproduk='$idproduk'");
    $caristock2 = mysqli_fetch_array($caristock);
    $stocksekarang = $caristock2['stock'];

    //Hitung stock baru
    $newstock = $stocksekarang+$qty;

    $insertb = mysqli_query($koneksi,"insert into masuk (idproduk,qty) values('$idproduk','$qty')");
    $updatetb = mysqli_query($koneksi,"update produk set stock='$newstock' where idproduk='$idproduk'");

    if($insertb&&$updatetb){
        header('location:masuk.php');
    } else {
        //gagal
        echo'
        <script>alert("Gagal");
        window.location.href="masuk.php"
        </script>
        ';
    }
}


//Hapus produk pesanan
if(isset($_POST['hapusprodukpesanan'])){
    $iddp = $_POST['iddp'];
    $idpr = $_POST['idpr'];
    $idorder = $_POST['idorder'];


    //cek qty
    $cek1 = mysqli_query($koneksi,"select * from detailpesanan where iddetailpesanan='$iddp'");
    $cek2 = mysqli_fetch_array($cek1);
    $qtysekarang = $cek2['qty'];


    //cek stock sekarang
    $cek3 = mysqli_query($koneksi,"select * from produk where idproduk='$idpr'");
    $cek4 = mysqli_fetch_array($cek3);
    $stocksekarang = $cek4['stock'];

    $hitung = $stocksekarang+$qtysekarang;

    $update = mysqli_query($koneksi,"update produk set stock='$hitung' where idproduk='$idpr'"); //update stock
    $hapus = mysqli_query($koneksi,"delete from detailpesanan where idproduk='$idpr' and iddetailpesanan='$iddp'");

    if($update&&$hapus){
        header('location:view.php?idp='.$idorder);
    } else {
        echo'
        <script>alert("Gagal Menghapus Barang");
        window.location.href="view.php?idp='.$idorder.'"
        </script>
        ';
    }
}


//Edit barang
if(isset($_POST['editbarang'])){
    $namaproduk = $_POST['namaproduk'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $idp = $_POST['idp'];

    $query = mysqli_query($koneksi,"update produk set namaproduk='$namaproduk', deskripsi='$deskripsi', harga='$harga' where idproduk='$idp' ");

    if($query){
        header('location:stock.php');
    } else {
        //gagal
        echo'
        <script>alert("Gagal");
        window.location.href="stock.php"
        </script>
        ';
    }
}

//Hapus barang
if(isset($_POST['hapusbarang'])){
    $idp = $_POST['idp'];

    $query = mysqli_query($koneksi,"delete from produk where idproduk='$idp'");

    if($query){
        header('location:stock.php');
    } else {
        //gagal
        echo'
        <script>alert("Gagal");
        window.location.href="stock.php"
        </script>
        ';
    }
}


//Edit pelanggan
if(isset($_POST['editpelanggan'])){
    $namapelanggan = $_POST['namapelanggan'];
    $notelp = $_POST['notelp'];
    $alamat = $_POST['alamat'];
    $idpel = $_POST['idpelanggan'];

    $query = mysqli_query($koneksi,"update pelanggan set namapelanggan='$namapelanggan', notelp='$notelp', alamat='$alamat' where idpelanggan='$idpel' ");

    if($query){
        header('location:pelanggan.php');
    } else {
        //gagal
        echo'
        <script>alert("Gagal");
        window.location.href="pelanggan.php"
        </script>
        ';
    }
}

//Hapus pelanggan
if(isset($_POST['hapuspelanggan'])){
    $idpel = $_POST['idpelanggan'];

    $query = mysqli_query($koneksi,"delete from pelanggan where idpelanggan='$idpel'");

    if($query){
        header('location:pelanggan.php');
    } else {
        //gagal
        echo'
        <script>alert("Gagal");
        window.location.href="pelanggan.php"
        </script>
        ';
    }
}

//Mengubah data barang masuk
if(isset($_POST['editbarangmasuk'])){
    $qty = $_POST['qty'];
    $idm = $_POST['idmasuk'];
    $idp = $_POST['idproduk'];

    //Cari berapa qty sekarang
    $caritahu = mysqli_query($koneksi,"select * from masuk where idmasuk='$idm'");
    $caritahu2 = mysqli_fetch_array($caritahu);
    $qtysekarang = $caritahu2['qty'];

    //cari tahu berapa stock sekarang
    $caristock = mysqli_query($koneksi,"select * from produk where idproduk='$idp'");
    $caristock2 = mysqli_fetch_array($caristock);
    $stocksekarang = $caristock2['stock'];

    if($qty >= $qtysekarang){
        //kalau inputan user lebih besar daripada qty yang tersedia
        //hitung selisih
        $selisih = $qty-$qtysekarang;
        $newstock = $qtys+$selisih;

        $query1 = mysqli_query($koneksi,"update masuk set qty='$qty' where idmasuk='$idm' ");
        $query2 = mysqli_query($koneksi,"update produk set stock='$newstock' where idproduk='$idp' ");

            if($query1&&$query2){
                header('location:masuk.php');
            } else {
                //gagal
                echo'
                <script>alert("Gagal");
                window.location.href="masuk.php"
                </script>
                ';
            }

    } else{
        //kalau lebih kecil
        //hitung selisih
        $selisih = $qtysekarang-$qty;
        $newstock = $stocksekarang-$selisih;

        $query1 = mysqli_query($koneksi,"update masuk set qty='$qty' where idmasuk='$idm'");
        $query2 = mysqli_query($koneksi,"update produk set stock='$newstock' where idproduk='$idp'");
        
        if($query1&&$query2){
            header('location:masuk.php');
        } else {
            //gagal
            echo'
            <script>alert("Gagal");
            window.location.href="masuk.php"
            </script>
            ';
        }
    }  
}

//Hapus data barang masuk
if(isset($_POST['hapusbarangmasuk'])){
    $idm = $_POST['idmasuk'];
    $idp = $_POST['idproduk'];

    //Cari berapa qty sekarang
    $caritahu = mysqli_query($koneksi,"select * from masuk where idmasuk='$idm'");
    $caritahu2 = mysqli_fetch_array($caritahu);
    $qtysekarang = $caritahu2['qty'];

    //cari tahu berapa stock sekarang
    $caristock = mysqli_query($koneksi,"select * from produk where idproduk='$idp'");
    $caristock2 = mysqli_fetch_array($caristock);
    $stocksekarang = $caristock2['stock'];

    //pengurangan stock produk
    $newstock = $stocksekarang-$qtysekarang;

    $query1 = mysqli_query($koneksi,"delete from masuk where idmasuk='$idm'");
    $query2 = mysqli_query($koneksi,"update produk set stock='$newstock' where idproduk='$idp'");
    
    if($query1&&$query2){
        header('location:masuk.php');
    } else {
        //gagal
        echo'
        <script>alert("Gagal");
        window.location.href="masuk.php"
        </script>
        ';
    }
}


//Hapus order
    if(isset($_POST['hapusorder'])){
    $ido = $_POST['idorder'];

    $cekdata = mysqli_query($koneksi,"select * from detailpesanan dp where idpesanan='$ido'");

    while($orderk=mysqli_fetch_array($cekdata)){
        //Balikkan stock
        $qty = $orderk['qty'];
        $idproduk = $orderk['idproduk'];
        $iddp = $orderk['iddetailpesanan'];

        //cari tahu berapa stock sekarang
        $caristock = mysqli_query($koneksi,"select * from produk where idproduk='$idproduk'");
        $caristock2 = mysqli_fetch_array($caristock);
        $stocksekarang = $caristock2['stock'];

        $newstock = $stocksekarang+$qty;

        $queryupdate = mysqli_query($koneksi,"update produk set stock='$newstock' where idproduk='$idproduk'");

        //Hapus data
        $querydelete = mysqli_query($koneksi,"delete from detailpesanan where iddetailpesanan='$iddp'");
    }

    $query = mysqli_query($koneksi,"delete from pesanan where idorder='$ido'");

    if($queryupdate && $querydelete && $query){
        header('location:index.php');
    } else {
        //gagal
        echo'
        <script>alert("Gagal");
        window.location.href="index.php"
        </script>
        ';
    }
}


//Mengubah detail pesanan
if(isset($_POST['editdetailpesanan'])){
    $qty = $_POST['qty'];
    $iddp = $_POST['iddp'];
    $idpr = $_POST['idpr'];
    $idorder = $_POST['idorder'];

    //Cari berapa qty sekarang
    $caritahu = mysqli_query($koneksi,"select * from detailpesanan where iddetailpesanan='$iddp'");
    $caritahu2 = mysqli_fetch_array($caritahu);
    $qtysekarang = $caritahu2['qty'];

    //cari tahu berapa stock sekarang
    $caristock = mysqli_query($koneksi,"select * from produk where idproduk='$idpr'");
    $caristock2 = mysqli_fetch_array($caristock);
    $stocksekarang = $caristock2['stock'];

    if($qty >= $qtysekarang){
        //kalau inputan user lebih besar daripada qty yang tersedia
        //hitung selisih
        $selisih = $qty-$qtysekarang;
        $newstock = $qtys-$selisih;

        $query1 = mysqli_query($koneksi,"update detailpesanan set qty='$qty' where iddetailpesanan='$iddp' ");
        $query2 = mysqli_query($koneksi,"update produk set stock='$newstock' where idproduk='$idpr' ");

            if($query1&&$query2){
                header('location:view.php?idp='.$idorder);
            } else {
                //gagal
                echo'
                <script>alert("Gagal");
                window.location.href="view.php?idp='.$idorder.'"
                </script>
                ';
            }

    } else {
        //kalau lebih kecil
        //hitung selisih
        $selisih = $qtysekarang-$qty;
        $newstock = $stocksekarang+$selisih;

        $query1 = mysqli_query($koneksi,"update detailpesanan set qty='$qty' where iddetailpesanan='$iddp' ");
        $query2 = mysqli_query($koneksi,"update produk set stock='$newstock' where idproduk='$idpr'");
        
        if($query1&&$query2){
            header('location:view.php?idp='.$idorder);
        } else {
            //gagal
            echo'
            <script>alert("Gagal");
            window.location.href="view.php?idp='.$idorder.'"
            </script>
            ';
        }
    }  
}

?>