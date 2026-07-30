prepare("INSERT INTO employees (name, email, department) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $department);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $errorMsg = "Database Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>



    
    Add Employee - TechVibe
    




    Add New Employee

    
        
    

    
        
            Full Name
            
        

        
            Email Address
            
        

        
            Department
            
        

        Save Employee
        Cancel