<?php
require_once '../../../system/config.php';
$db->query("DELETE FROM tbl_customer_router_logs WHERE access_time < NOW() - INTERVAL 1 DAY");
?>