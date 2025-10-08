<?php



for ($i=1; $i <= 100; $i++) { 

    switch ($i) {
        case $i % 15 == 0;
            echo "Aulab \n";
            break;

        case $i % 3 == 0;
            echo "buongiorno max \n";
            break;


        case $i % 5 == 0;
            echo "mi chiamo chiara \n";
            break;


        default:

            echo "$i \n";
        
        
    }
}


?>