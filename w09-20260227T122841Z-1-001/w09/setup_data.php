<?php
require_once 'db.php';

try {
    // Clear existing data
    $pdo->exec("TRUNCATE TABLE items");
    
    // Insert data with correct encoding
    $stmt = $pdo->prepare("INSERT INTO items (logo, add_info, name_en, name_th) VALUES (?, ?, ?, ?)");
    
    $data = [
        // Row 1
        ['https://placehold.co/100x100/orange/white?text=1', '', 'Item 1', 'รายการที่ 1'],
        ['https://placehold.co/100x100/orange/white?text=2', '', 'Item 2', 'รายการที่ 2'],
        // Row 2
        ['https://placehold.co/100x100/orange/white?text=3', '', 'Item 3', 'รายการที่ 3'],
        ['https://placehold.co/100x100/orange/white?text=4', '', 'Item 4', 'รายการที่ 4'],
        // Row 3
        ['https://placehold.co/100x100/orange/white?text=5', '', 'Item 5', 'รายการที่ 5'],
        ['https://placehold.co/100x100/orange/white?text=6', '', 'Item 6', 'รายการที่ 6'],
        // Row 4
        ['https://placehold.co/100x100/orange/white?text=7', '', 'Item 7', 'รายการที่ 7'],
        ['https://placehold.co/100x100/orange/white?text=8', '', 'Item 8', 'รายการที่ 8'],
        // Row 5
        ['https://placehold.co/100x100/orange/white?text=9', '', 'Item 9', 'รายการที่ 9'],
        ['https://placehold.co/100x100/orange/white?text=10', '', 'Item 10', 'รายการที่ 10'],
        // Row 6 (1 col)
        ['https://placehold.co/100x100/blue/white?text=INNO', '', 'INNO', 'อินโนเวชั่น'],
        // Row 7 (1 col)
        ['https://placehold.co/100x100/green/white?text=ENG', '', 'eng', 'วิศวกรรม'],
    ];

    foreach ($data as $row) {
        $stmt->execute($row);
    }
    
    echo "Data inserted successfully with UTF-8 encoding.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
