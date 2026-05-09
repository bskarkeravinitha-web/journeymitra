<?php
require_once '../config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
    redirect('login.php');
}

if(isset($_GET['id'])) {
    $package_id = (int)$_GET['id'];
    
    if($package_id > 0) {
        // Get package to delete image
        $stmt = $conn->prepare("SELECT image FROM packages WHERE id = ?");
        $stmt->bind_param("i", $package_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $package = $result->fetch_assoc();
        $stmt->close();
        
        if($package) {
            // Delete image if not default
            if($package['image'] != 'default.jpg' && file_exists('../images/packages/' . $package['image'])) {
                unlink('../images/packages/' . $package['image']);
            }
            
            // Delete package
            $delete_stmt = $conn->prepare("DELETE FROM packages WHERE id = ?");
            $delete_stmt->bind_param("i", $package_id);
            
            if($delete_stmt->execute()) {
                $_SESSION['success'] = "Package deleted successfully!";
            } else {
                $_SESSION['error'] = "Error deleting package: " . $delete_stmt->error;
            }
            $delete_stmt->close();
        } else {
            $_SESSION['error'] = "Package not found";
        }
    } else {
        $_SESSION['error'] = "Invalid package ID";
    }
}

redirect('packages.php');
?>