<?php
header("Content-Type: application/json");
require "db.php";

$action = $_REQUEST['action'] ?? '';

/**
 * ================================
 * GET LOGS (Student / Assessor)
 * ================================
 */
if ($action === "get_logs") {
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

    if ($user_id > 0) {
        // Student view: fetch only their logs
        $stmt = $conn->prepare("SELECT * FROM daily_logs WHERE user_id=? ORDER BY log_date DESC");
        $stmt->bind_param("i", $user_id);
    } else {
        // Assessor view: fetch all pending logs
        $stmt = $conn->prepare("SELECT daily_logs.*, users.username 
                                FROM daily_logs 
                                JOIN users ON daily_logs.user_id = users.id 
                                WHERE status='pending' 
                                ORDER BY log_date DESC");
    }

    $stmt->execute();
    $res = $stmt->get_result();
    echo json_encode($res->fetch_all(MYSQLI_ASSOC));
    exit;
}

/**
 * ================================
 * ADD LOG (Student)
 * ================================
 */
if ($action === "add_log") {
    $user_id   = intval($_POST['user_id']);
    $log_date  = $_POST['log_date'] ?? null;
    $hours     = $_POST['hours'] ?? 0;
    $location  = $_POST['location'] ?? null;
    $activities = $_POST['activities'] ?? null;
    $notes     = $_POST['notes'] ?? null;

    $stmt = $conn->prepare("INSERT INTO daily_logs (user_id, log_date, hours, location, activities, notes) 
                            VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("isdsss", $user_id, $log_date, $hours, $location, $activities, $notes);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $stmt->error]);
    }
    exit;
}

/**
 * ================================
 * APPROVE / REJECT LOG (Assessor)
 * ================================
 */
if ($action === "update_status") {
    $log_id = intval($_POST['log_id']);
    $status = $_POST['status'] ?? 'pending';

    if (!in_array($status, ['approved', 'rejected'])) {
        echo json_encode(["success" => false, "error" => "Invalid status"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE daily_logs SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $log_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $stmt->error]);
    }
    exit;
}

// fallback
echo json_encode(["success" => false, "error" => "Invalid action"]);
