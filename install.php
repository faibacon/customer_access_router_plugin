<?php
if (!defined('APP_RUN')) die('Direct access not allowed');
$db->query("CREATE TABLE IF NOT EXISTS tbl_customer_router_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    router_ip VARCHAR(64),
    mac_address VARCHAR(64),
    vendor VARCHAR(128),
    access_time DATETIME DEFAULT CURRENT_TIMESTAMP
)");
?>