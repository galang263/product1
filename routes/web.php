<?php
use App\Http\Controllers\PostController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\ProductController;
use App\Models\Siswa;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function (){
    return 'selamat datang di halaman about';
});

Route::get('/profil', function (){
    return 'selamat datang di halaman profil'; 
});

Route::get('/biodata/{nama_lengkap}/{tanggal_lahir}/{jenis_kelamin}/{tempat_lahir}/{alamat}/{agama}/{no_telpon}', function ($nama_lengkap, $tanggal_lahir, $jenis_kelamin, $tempat_lahir, $alamat, $agama, $no_telpon){
    return "<center><h1>biodata</h1><br>".
    "nama lengkap : $nama_lengkap<br>".
    "tanggal lahir : $tanggal_lahir<br>".
    "jenis kelamin : $jenis_kelamin<br>".
    "tempat lahir : $tempat_lahir<br>".
    "alamat : $alamat<br>".
    "agama : $agama<br>".
    "no telpon : $no_telpon </center>";
});

Route::get('/hitung/{bilangan_1}/{bilangan_2}', function ($bilangan_1, $bilangan_2){
    $hasil = $bilangan_1 + $bilangan_2;
    return "bilangan 1 : $bilangan_1<br>".
    "bilangan 2 : $bilangan_2<br>".
    "hasil penjumlahan = $hasil";
});

Route::get('/persegi/{sisi}', function ($sisi){
    $hasil = $sisi * $sisi;
    return "menghitung persegi<br>".
    "sisi persegi = $sisi<br>".
    "hasil persegi = $hasil";
});

Route::get('/persegi_panjang/{panjang}/{lebar}', function ($panjang, $lebar){
    $hasil = $panjang * $lebar;
    return "menghitung persegi panjang<br>".
    "panjang = $panjang<br>".
    "lebar = $lebar<br>".
    "hasil persegi panjang = $hasil";
});

Route::get('/segitiga/{alas}/{tinggi}', function ($alas, $tinggi){
    $hasil = 0.5 * $alas * $tinggi;
    return "menghitung segitiga<br>".
    "alas = $alas<br>".
    "tinggi = $tinggi<br>".
    "hasil segitiga = $hasil";
});

Route::get('/lingkaran/{jari}', function ($jari){
    $hasil = 0.14 * $jari ;
    return "menghitung lingkaran<br>".
    "jari jari = $jari<br>".
    "hasil lingkaran = $hasil";
});

Route::get('/assalallam_coffe/{nama}/{no_telp}/{tgl_beli}/{jenis}/{menu}/{jumlah}', function ($nama, $no_telp, $tgl_beli, $jenis, $menu, $jumlah){
    
     if($jenis == "makanan"){
        if($menu == "batagor"){
            $harga = 5000;
        }elseif($menu == "pentol"){
            $harga = 10000;
        }elseif($menu == "seblak"){
            $harga = 15000;
        }

    }elseif($jenis == "minuman"){
        if($menu == "kopi"){
            $harga = 25000;
        }elseif($menu == "susu"){
            $harga = 10000;
        }elseif($menu == "jus"){
            $harga = 5000;
        }
    }else{
        return "menu tidak tersedia";
    }

    $total = $harga * $jumlah;
    if($total > 50000){
        $diskon = $total * 0.10;
    }else{
        $diskon = 0;
    }
    $total_bayar = $total - $diskon;

    return "--assalallam coffe--<br>".
    "=================================<br>".
    "nama pemesan : $nama<br>".
    "no telp : $no_telp<br>".
    "tanggal beli : $tgl_beli<br>".
    "jenis : $jenis<br>".
    "menu : $menu<br>".
    "jumlah : $jumlah<br>".
    "=================================<br>".
    "total : $total<br>".
    "diskom 10% : $diskon<br>".
    "=================================<br>".
    "total bayar : $total_bayar<br>";
});

Route::get('halaman1', function (){
      $siswa = ["galang", "seo", "wonseok", "yook seongji", "gimyung"];
    return view('tampil1', compact('siswa'));
});

Route::get('halaman2', function (){
    $IDOL = ["karina", "giselle", "yeji", "chaeryong", "wonyoung", "liz yeyo", "kang haerin", "yunjin", "jiwo", "danielle"];
    return view('tampil2', compact('IDOL'));
});

Route::get('halaman3', function (){
    $game = ["apex", "gow", "elden ring", "tekken", "roblox", "peripayer", "dota", "jump force", "pes/fifa", "minecraft"];
    return view('tampil3', compact('game'));
});;


// Route::get('post',function (){

//     //menambahkan
//     $post = new Post;
//     $post->title = "galang:kamu udah makan apa belum?";
//     $post->content = "chaeryeong:udah ko aku udah makan, kamu? udah apa belum?";
//     $post->save();
//     return $post;

    //menghapus
    // $post = Post::find(1);
    // $post->delete();
    // return $post;

    //mengubah
    // $post = Post::find(1);
    // $post->content = "jagan lupa makan";
    // $post->save();
    // return $post;

//   return  $post = Post::all();
// $post = post::all();
// return view('halaman_post', compact('post'));
// });


Route::get('siswa',function (){
$siswa = siswa::all();
return view('halaman_siswa', compact('siswa'));
});

// Route::get('biodata',function (){
    
    // $biodata = new Biodata;
    // $biodata->nama_lengkap = "seong yohan";
    // $biodata->jenis_kelamin = "laki-laki";
    // $biodata->tanggal_lahir = "2007-6-15";
    // $biodata->tempat_lahir = "gangbuk";
    // $biodata->agama = "islam";
    // $biodata->alamat = "gangbuk utara";
    // $biodata->telpon = "08935431";
    // $biodata->email = "goddog666@gmail.com";
    // $biodata->save();
    // return $biodata;

    // $biodata = Biodata::find(11);
    // $biodata->id = "11";
    // $biodata->save();
    // return $biodata;

    // $biodata = Biodata::find(13);
    // $biodata->delete();
    // return $biodata;

// $biodata = Biodata::all();
// return view('halaman_biodata', compact('biodata'));
// });

Route::get('post', [PostController::class, 'tampil']);
Route::get('biodata', [BiodataController::class, 'menampilkan']);




Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/product', [ProductController::class, 'index'])->name('product');

