<?php
class conePDO
{

	function conectar($selectYear = false)
	{
		// Por defecto
		$baseDeDatos = 'apicultorescontrol';
		// $baseDeDatos = 'resp_control';

		// Si la sesión ya está creada, entonces que tome el nombre de la base de datos de la sesión
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		if (isset($_SESSION['database'])) {
			$baseDeDatos = $_SESSION['database'];
		}
		session_write_close();

		// Por defecto: control
		/**OAXACA MIEL 2019 */
		// $baseDeDatos = 'apicultores2019';

		/**PASAS 2019 */
		// $baseDeDatos = 'erpasas2019';

		/**ERPOM 2019 */
		// $baseDeDatos = 'erpom2019';

		$logFile = __DIR__ . '/conexion_debug.log';
		$t0 = microtime(true);

		try {

// 			LOCAL
// 			$dsn = 'mysql:host=localhost;dbname=' . $baseDeDatos;
// 			$username = 'root';
// 			$password = '';
// 			DREAMHOST
// 			$dsn = 'mysql:host=mysql.apicultoresunidos.com;dbname=' . $baseDeDatos;
// 			$username = 'apicultores';
// 			$password = 'oaxacaMiel65';
// 			AMAZON - IP directa (bypass DNS DreamHost 2026-06-11)
			$dsn = 'mysql:host=3.13.152.128;dbname=' . $baseDeDatos;
			$username = 'root';
			$password = 'Oriente65';
// 			AMAZON - hostname (prueba 2026-07-28: fallo con 500 crudo, DNS cuelga bajo PHP - revertido)
// 			$dsn = 'mysql:host=dbpcoriente.ct5sef54k5xo.us-east-2.rds.amazonaws.com;dbname=' . $baseDeDatos;
// 			$username = 'root';
// 			$password = 'Oriente65';
// 			PRUEBAS DE DREAMHOST
// 			$dsn = 'mysql:host=178.62.105.229;dbname=' . $baseDeDatos;
// 			$username = 'pco';
// 			$password = 'Oriente65$';
			$pdo = new PDO($dsn, $username, $password, [
				PDO::ATTR_TIMEOUT => 5,
			]);
			$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$pdo->exec("SET NAMES 'UTF8'");

			$ms = round((microtime(true) - $t0) * 1000);
			error_log(date('Y-m-d H:i:s') . " OK duracion={$ms}ms database={$baseDeDatos} script=" . ($_SERVER['SCRIPT_NAME'] ?? '?') . PHP_EOL, 3, $logFile);

			return $pdo;
		} catch (PDOException $e) {
			$ms = round((microtime(true) - $t0) * 1000);
			error_log(date('Y-m-d H:i:s') . " FALLO duracion={$ms}ms database={$baseDeDatos} script=" . ($_SERVER['SCRIPT_NAME'] ?? '?') . " mensaje=" . $e->getMessage() . PHP_EOL, 3, $logFile);
			http_response_code(200);
			header('Content-Type: application/json');
			echo json_encode(['error' => true, 'message' => 'No se pudo conectar a la base de datos']);
			exit;
		}
	}
}
?>
