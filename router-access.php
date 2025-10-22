<?php
if (!defined('APP_RUN')) die('Direct access not allowed');

use PEAR2\Net\RouterOS;

function customer_router_access_get_vendor($mac) {
    $vendor = @file_get_contents("https://api.macvendors.com/" . urlencode($mac));
    return $vendor ?: 'Unknown Vendor';
}

function customer_router_access_display() {
    global $db;
    $routers = $db->query("SELECT id, name, ip_address FROM tbl_routers");
    echo "<h3>Customer Router Access</h3>";
    echo "<table class='table table-bordered'><tr><th>Router Name</th><th>IP</th><th>Actions</th></tr>";
    foreach ($routers as $r) {
        echo "<tr><td>{$r['name']}</td><td>{$r['ip_address']}</td><td><a href='?_route=plugin/customer_router_access/connect&id={$r['id']}' class='btn btn-xs btn-success'>Access</a></td></tr>";
    }
    echo "</table>";
}

function customer_router_access_connect($id) {
    global $db;
    $router = $db->query("SELECT * FROM tbl_routers WHERE id='$id'")->fetch_assoc();
    if (!$router) {
        echo "Router not found.";
        return;
    }

    try {
        $client = new RouterOS\Client($router['ip_address'], $router['username'], $router['password']);
        $req = new RouterOS\Request('/interface/print');
        $resp = $client->sendSync($req);
        echo "<pre>";
        foreach ($resp as $r) {
            $mac = $r->getProperty('mac-address');
            $vendor = customer_router_access_get_vendor($mac);
            echo "Interface: {$r->getProperty('name')} | MAC: {$mac} | Vendor: {$vendor}\n";
        }
        echo "</pre>";
    } catch (Exception $e) {
        echo "Error connecting to router: " . $e->getMessage();
    }
}

if (isset($_GET['_route']) && $_GET['_route'] == 'plugin/customer_router_access/connect' && isset($_GET['id'])) {
    customer_router_access_connect($_GET['id']);
} else {
    customer_router_access_display();
}
?>