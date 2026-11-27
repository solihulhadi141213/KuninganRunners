<?php
  // Menyiapkan endpoint JSON untuk memuat poster event sesuai kebutuhan slide yang terlihat.
  session_start();
  header('Content-Type: application/json; charset=utf-8');

  // Membatasi endpoint ke request POST dengan ID event yang aman untuk query helper.
  if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id_event']) || !is_scalar($_POST['id_event']) || !preg_match('/^[A-Za-z0-9_-]+$/', (string) $_POST['id_event'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Permintaan poster tidak valid.']);
    exit;
  }

  // Mengambil detail event memakai token sesi dan helper API yang sudah tersedia.
  if (empty($_SESSION['xtoken'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Sesi telah berakhir.']);
    exit;
  }

  include '../../_Config/Connection.php';
  include '../../_Config/GlobalFunction.php';

  $eventId = (string) $_POST['id_event'];
  $eventResponse = json_decode(DetailEvent($url_server, $_SESSION['xtoken'], $eventId), true);

  // Memeriksa respons API sebelum mengambil data poster dari backend.
  if (!is_array($eventResponse) || ($eventResponse['response']['code'] ?? null) !== 200) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Poster event belum tersedia.']);
    exit;
  }

  $eventMetadata = is_array($eventResponse['metadata'] ?? null) ? $eventResponse['metadata'] : [];
  $posterUrl = $eventMetadata['poster'] ?? '';
  $posterScheme = is_string($posterUrl) ? strtolower((string) parse_url($posterUrl, PHP_URL_SCHEME)) : '';

  // Mengambil gambar di server agar poster tidak bergantung pada akses langsung browser ke host API.
  if (!filter_var($posterUrl, FILTER_VALIDATE_URL) || !in_array($posterScheme, ['http', 'https'], true)) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Poster event belum tersedia.']);
    exit;
  }

  $posterData = @file_get_contents($posterUrl);
  if ($posterData === false || $posterData === '') {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Poster event belum tersedia.']);
    exit;
  }

  // Menggunakan tipe gambar sebenarnya agar format poster selain PNG tetap tampil benar.
  $posterMime = 'image/jpeg';
  if (function_exists('finfo_open')) {
    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($fileInfo) {
      $detectedMime = finfo_buffer($fileInfo, $posterData);
      finfo_close($fileInfo);
      if (is_string($detectedMime) && strpos($detectedMime, 'image/') === 0) {
        $posterMime = $detectedMime;
      }
    }
  }

  echo json_encode(['success' => true, 'poster' => 'data:' . $posterMime . ';base64,' . base64_encode($posterData)]);
?>
