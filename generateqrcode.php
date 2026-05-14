<?php
	if (isset($_GET['qr'])) {
		include 'qrlib.php';
		$c = urldecode($_GET['qr']);
		header('Content-Type: image/png');
		QRcode::png($c, null, QR_ECLEVEL_L, 10);
	}
	

	http_response_code(200);