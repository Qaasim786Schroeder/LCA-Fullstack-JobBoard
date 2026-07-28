PHP Fundamentals - Variable Scope
    



    Variable Scope Demonstration

    
    
        1. Global Variable Scope
        Inside function accessing global variable: {$agencyName}";
            }

            displayAgency();
        ?>
    

    
    
        2. Local Variable Scope
        Inside function: {$localMessage}";
            }

            testLocalScope();

            // Attempting to access local variable outside function
            if (!isset($localMessage)) {
                echo "Outside function: $localMessage is not accessible outside testLocalScope() function.";
            }
        ?>
    

    
    
        3. Static Variable Scope
        Function call count: {$count}";
                $count++;
            }

            echo "Calling counter() 3 times:";
            counter(); // Call 1
            counter(); // Call 2
            counter(); // Call 3
        ?>