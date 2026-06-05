<?php
// Debug script untuk cek login
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$dbname = 'webdonasi';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2>Database: $dbname</h2>";

    // Check users table
    $stmt = $pdo->query("SELECT id, nama, email, password, role FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h3>Users in Database:</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Password Hash</th><th>Test admin123</th><th>Test donatur123</th></tr>";

    foreach ($users as $user) {
        $testAdmin = password_verify('admin123', $user['password']) ? '✅ YES' : '❌ NO';
        $testDonatur = password_verify('donatur123', $user['password']) ? '✅ YES' : '❌ NO';

        echo "<tr>";
        echo "<td>{$user['id']}</td>";
        echo "<td>{$user['email']}</td>";
        echo "<td>{$user['nama']}</td>";
        echo "<td>{$user['role']}</td>";
        echo "<td>" . substr($user['password'], 0, 20) . "...</td>";
        echo "<td>$testAdmin</td>";
        echo "<td>$testDonatur</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Reset password option
    if (isset($_GET['reset'])) {
        $newHash = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@sigap.id'");
        $stmt->execute([$newHash]);

        $newHash2 = password_hash('donatur123', PASSWORD_BCRYPT);
        $stmt2 = $pdo->prepare("UPDATE users SET password = ? WHERE email IN ('budi@example.com', 'siti@example.com')");
        $stmt2->execute([$newHash2]);

        echo "<p style='color:green; font-weight:bold;'>✅ Password berhasil direset!</p>";
        echo "<p>Admin: admin@sigap.id / admin123</p>";
        echo "<p>Donatur: budi@example.com / donatur123</p>";
    } else {
        echo "<br><a href='?reset=1' style='background:red;color:white;padding:10px 20px;text-decoration:none;'>Reset All Passwords</a>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red;'>Database Error: " . $e->getMessage() . "</p>";
}
