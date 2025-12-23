<?php
session_start();

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$order = [
    'id' => $orderId,
    'status' => 'dikirim',
    'toko' => 'IKANKU.ID',
    'produk' => $_SESSION['cart'],

    // DATA PENERIMA
    'nama' => $_POST['nama'],
    'hp' => $_POST['hp'],
    'provinsi' => $_POST['provinsi'],
    'kota' => $_POST['kota'],
    'kecamatan' => $_POST['kecamatan'],
    'kode_pos' => $_POST['kode_pos'],
    'alamat' => $_POST['alamat'],
    'detail_alamat' => $_POST['detail_alamat'],
    'tipe_alamat' => $_POST['tipe_alamat'],

    // PEMBAYARAN
    'payment' => 'Midtrans',
    'subtotal' => $_POST['subtotal'],
    'ongkir' => $_POST['ongkir'],
    'biaya_layanan' => $_POST['biaya_layanan'],
    'total' => $_POST['total'],

    'tanggal' => date('d M Y H:i')
];


$_SESSION['orders'][] = $order;
unset($_SESSION['cart']);

header("Location: profil.php");
exit;

/* ================= MIDTRANS ================= */

$order_id = "IKANKU-" . time();
$total = $_POST['total'];

$params = [
    'transaction_details' => [
        'order_id' => $order_id,
        'gross_amount' => $total,
    ],
    'customer_details' => [
        'first_name' => $_POST['nama'],
        'phone' => $_POST['hp'],
        'shipping_address' => [
            'address' => $_POST['alamat']
        ]
    ]
];

$snapToken = \Midtrans\Snap::getSnapToken($params);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pembayaran</title>
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?= MIDTRANS_CLIENT_KEY ?>"></script>
</head>
<body>

<script>
snap.pay('<?= $snapToken ?>', {
    onSuccess: function(){
        alert('Pembayaran berhasil');
        window.location = 'success.php';
    },
    onPending: function(){
        alert('Menunggu pembayaran');
    },
    onError: function(){
        alert('Pembayaran gagal');
    }
});
</script>

</body>
</html>
