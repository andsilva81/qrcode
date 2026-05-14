<?php
	if (isset($_GET['c'])) {
		include 'qrlib.php';
		$c = urldecode($_GET['c']);
		header('Content-Type: image/png');
			
		// Gera o QR Code em um buffer de saída
		ob_start();
		QRcode::png($text, null, QR_ECLEVEL_L, 10);
		$imageString = ob_get_contents();
		ob_end_clean();

		// Codifica a imagem em base64
		echo base64_encode($imageString);
	}
	

	
	