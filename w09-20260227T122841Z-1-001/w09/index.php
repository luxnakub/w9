<?php
require_once 'db.php';

$collection = [];
$status_message = null;

try {
    $query = $pdo->query("SELECT * FROM items ORDER BY id ASC");
    $collection = $query->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $ex) {
    if (strpos($ex->getMessage(), "Table 'w10_db.items' doesn't exist") !== false) {
        $status_message = "ไม่พบตาราง 'items' กรุณานำเข้าไฟล์ database.sql";
    } elseif (strpos($ex->getMessage(), "Unknown database") !== false) {
        $status_message = "ไม่พบฐานข้อมูล 'w10_db' กรุณาสร้างฐานข้อมูลก่อน";
    } else {
        $status_message = "เกิดข้อผิดพลาด: " . $ex->getMessage();
    }
}

// Function to determine layout class
function getCardStyle($itemName) {
    $special = ['inno', 'eng'];
    return in_array(strtolower($itemName), $special) ? 'md:col-span-2 bg-gradient-to-r from-white to-blue-50' : 'bg-white';
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>6714421035 - Collections</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen p-6 md:p-12">

    <header class="max-w-5xl mx-auto mb-10 text-center">
        <h1 class="text-3xl font-bold text-gray-900">รายการข้อมูลพัสดุ/อุปกรณ์</h1>
        <p class="text-gray-500 mt-2">รหัสนักศึกษา: 6714421035</p>
    </header>

    <main class="max-w-5xl mx-auto">
        <?php if ($status_message): ?>
            <div class="bg-amber-50 border-l-4 border-amber-400 p-6 rounded-r-xl shadow-sm">
                <div class="flex items-center">
                    <span class="text-2xl mr-3">⚠️</span>
                    <div>
                        <h3 class="font-bold text-amber-800 text-lg">ต้องเตรียมการตั้งค่า</h3>
                        <p class="text-amber-700"><?= htmlspecialchars($status_message) ?></p>
                    </div>
                </div>
            </div>
        <?php elseif (empty($collection)): ?>
            <div class="text-center py-20 bg-white rounded-3xl shadow-inner border-2 border-dashed border-gray-200">
                <p class="text-gray-400 text-lg">ไม่พบข้อมูลในระบบ</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($collection as $row): ?>
                    <div class="<?= getCardStyle($row->name_en) ?> group relative overflow-hidden rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 p-6 flex items-center gap-6">
                        <div class="relative shrink-0">
                            <div class="absolute inset-0 bg-blue-100 rounded-full scale-110 opacity-0 group-hover:opacity-100 transition-all duration-300"></div>
                            <img src="<?= htmlspecialchars($row->logo) ?>" 
                                 alt="<?= htmlspecialchars($row->name_en) ?>" 
                                 class="relative z-10 w-20 h-20 object-contain rounded-xl bg-gray-50 p-2 border border-gray-100">
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <h2 class="text-2xl font-bold text-gray-800 tracking-tight group-hover:text-blue-700 transition-colors">
                                <?= htmlspecialchars($row->name_en) ?>
                            </h2>
                            <p class="text-gray-500 text-lg mt-1"><?= htmlspecialchars($row->name_th) ?></p>
                        </div>
                        
                        <div class="absolute top-4 right-4 text-xs font-bold text-gray-300 uppercase tracking-widest">
                            #<?= str_pad($row->id, 3, '0', STR_PAD_LEFT) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>
