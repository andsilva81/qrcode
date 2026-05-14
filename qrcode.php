<?php
	http_response_code(200);
	if (isset($_GET['c'])) {
		include 'qrlib.php';
		$c = urldecode($_GET['c']);
		header('Content-Type: image/png');
		QRcode::png($c, null, QR_ECLEVEL_L, 10);
	}
	

	