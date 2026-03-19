<?php 

            //isset permet de verifier si une variable existe bien
            if (isset($_POST["firstname"]) && isset($_POST["lastname"])) {
                echo htmlspecialchars($_POST["firstname"]) . " " . htmlspecialchars($_POST["lastname"]);
            }
           
?>