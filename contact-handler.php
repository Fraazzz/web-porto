<?php
header('Content-Type: application/json');

// Cek apakah request adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data dari request
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '';
    $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';
    
    // Validasi data
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Nama harus diisi';
    }
    
    if (empty($email)) {
        $errors[] = 'Email harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid';
    }
    
    if (empty($subject)) {
        $errors[] = 'Subjek harus diisi';
    }
    
    if (empty($message)) {
        $errors[] = 'Pesan harus diisi';
    }
    
    // Jika ada error
    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $errors
        ]);
        exit;
    }
    
    // Simulasi pengiriman email (ganti dengan kode email sebenarnya)
    // mail($to, $subject, $message, $headers);
    
    // Atau simpan ke database
    // $conn = new mysqli($servername, $username, $password, $dbname);
    // $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
    // $stmt->bind_param("ssss", $name, $email, $subject, $message);
    // $stmt->execute();
    
    // Response sukses
    echo json_encode([
        'success' => true,
        'message' => 'Terima kasih! Pesan Anda telah berhasil dikirim.',
        'data' => [
            'name' => $name,
            'email' => $email,
            'subject' => $subject
        ]
    ]);
    
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
}
?>