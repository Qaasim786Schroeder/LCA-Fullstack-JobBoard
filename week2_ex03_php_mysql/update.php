prepare("UPDATE employees SET name = ?, email = ?, department = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $email, $department, $id);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $errorMsg = "Update failed: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch existing employee data using $_GET ID
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$employee) {
    die("Employee record not found.");
}
?>



    
    Edit Employee - TechVibe
    




    Edit Employee #

    
        
    

    
        

        
            Full Name
            
        

        
            Email Address
            
        

        
            Department
            
        

        Update Employee
        Cancel