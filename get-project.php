<?php
header('Content-Type: application/json');

// Simulasi data projects (bisa diganti dengan query database)
$projects = [
    [
        'id' => 1,
        'title' => 'Company Profile',
        'description' => 'Website company profile untuk perusahaan teknologi dengan desain modern dan profesional.',
        'icon' => '🏢',
        'technologies' => ['HTML', 'CSS', 'JavaScript']
    ],
    [
        'id' => 2,
        'title' => 'E-Commerce Website',
        'description' => 'Platform toko online dengan fitur keranjang belanja dan sistem pembayaran.',
        'icon' => '🛒',
        'technologies' => ['HTML', 'CSS', 'PHP', 'MySQL']
    ],
    [
        'id' => 3,
        'title' => 'Blog Personal',
        'description' => 'Blog pribadi dengan desain minimalis dan fokus pada konten yang berkualitas.',
        'icon' => '📝',
        'technologies' => ['HTML', 'CSS', 'WordPress']
    ],
    [
        'id' => 4,
        'title' => 'Landing Page App',
        'description' => 'Landing page untuk aplikasi mobile dengan desain yang menarik dan responsif.',
        'icon' => '📱',
        'technologies' => ['HTML', 'CSS', 'Bootstrap']
    ],
    [
        'id' => 5,
        'title' => 'Portfolio Designer',
        'description' => 'Website portfolio untuk designer dengan galeri karya yang interaktif.',
        'icon' => '🎨',
        'technologies' => ['HTML', 'CSS', 'JavaScript']
    ],
    [
        'id' => 6,
        'title' => 'Dashboard Admin',
        'description' => 'Dashboard admin untuk mengelola data dengan visualisasi yang informatif.',
        'icon' => '📊',
        'technologies' => ['HTML', 'CSS', 'React']
    ]
];

// Simulasi delay untuk testing
// usleep(500000); // 0.5 detik

// Return data
echo json_encode([
    'success' => true,
    'message' => 'Projects loaded successfully',
    'projects' => $projects,
    'total' => count($projects)
]);
?>