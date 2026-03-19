<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulaire</title>
</head>
<body>
    <?php
    include_once("./partials/header.php");
    
    ?>
    <main>
        <section>
            <h2>Presentation</h2>
            
        </section>
        <section>
            <form action="./display.php" method="POST">
                <div>
                    <label for="firstname">Prenom</label>
                    <input type="text" name="firstname" id="firstname">
                </div>
                <div>
                    <label for="lastname">Nom</label>
                    <input type="text" name="lastname" id="lastname">
                </div>
                 <div>
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" id="password">
                </div>

                <button>Valider</button>
            </form>


         
        </section>
    </main>


</body>
</html>