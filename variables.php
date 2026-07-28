PHP Fundamentals - Variables & Data Types
    



    Variables, Data Types & Operations

    
    
        Bio Paragraph
        Hi, I am {$name}, aged {$age}. My favourite colour is {$favColour} and I love spending my free time {$favHobby}.";
        ?>
    

    
    
        BMI Calculator
        = 18.5 && $bmi <= 24.9) {
                $category = "Normal weight";
            } elseif ($bmi >= 25 && $bmi <= 29.9) {
                $category = "Overweight";
            } else {
                $category = "Obese";
            }

            echo "Height: {$heightM}m | Weight: {$weightKg}kg";
            echo "Calculated BMI: {$bmiFormatted}";
            echo "Weight Category: {$category}";
        ?>

        BMI Reference Table
        
            CategoryBMI Range
            Underweight< 18.5
            Normal weight18.5 – 24.9
            Overweight25.0 – 29.9
            Obese30.0 or greater
        
    

    
    
        Float to Integer Conversion
        Original Float Value: {$floatVal}";
            echo "Converted Integer Value (via intval()): {$intVal}";
        ?>
    

    
    
        Data Type Inspection (gettype)
        ";
            echo "Value: {$varInt} — Type: " . gettype($varInt) . "";
            echo "Value: {$varFloat} — Type: " . gettype($varFloat) . "";
            echo "Value: \"{$varString}\" — Type: " . gettype($varString) . "";
            echo "Value: Array — Type: " . gettype($varArray) . "";
            echo "";
        ?>