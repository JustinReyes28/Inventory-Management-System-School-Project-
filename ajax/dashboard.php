<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Item.php';
require_once __DIR__ . '/../classes/ActivityLog.php';

requireLogin();

header('Content-Type: application/json');

$item = new Item();
$activityLog = new ActivityLog();

$stockByCategory = $item->getStockByCategory();
$chartLabels = [];
$chartData = [];
foreach ($stockByCategory as $row) {
    $chartLabels[] = $row['category_name'];
    $chartData[] = (int) $row['total_stock'];
}

$metrics = [
    'total_products' => $item->getTotalProducts(),
    'total_value'    => $item->getTotalInventoryValue(),
    'low_stock_count' => $item->getLowStockCount(),
    'near_expiry_count' => $item->getNearExpiryCount(),
];

$response = [
    'metrics'         => $metrics,
    'chart'           => [
        'labels' => $chartLabels,
        'data'   => $chartData,
    ],
    'recent_activity'  => $activityLog->getRecentLogs(10),
    'expiring_batches' => $item->getExpiringBatches(5),
];

echo json_encode($response);
