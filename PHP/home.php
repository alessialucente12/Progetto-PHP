
<?php
    session_start();   

    include("../comandi/fun_conn.php"); 

   
    if(!isset($_SESSION["Username"])){
        


        
        if((!isset($_POST["username"]) || empty($_POST["username"]))
        && (!isset($_POST["password"]) || empty($_POST["password"]))){

            header("Location:../comandi/login.php");
            exit;

        }else{
            
            $username = mysqli_real_escape_string($connessione,$_POST["username"]);
            $password = mysqli_real_escape_string($connessione,$_POST["password"]);

            $sql = "SELECT Username, Amministratore FROM Utenti WHERE Username = '$username' AND password='$password'";
                                                                        
            $risultato = mysqli_query($connessione, $sql) or die("<a href='../comandi/login.php'>Errore! Torna alla pagina di login</a>");  
                  



           
            if (mysqli_num_rows($risultato) > 0) {
               
                $row = mysqli_fetch_assoc($risultato);    

                
                $_SESSION['username']=$row['Username'];
                $_SESSION['amministratore']=$row['Amministratore'];



                mysqli_close($connessione);

            }else{
                
                echo "<a href='../comandi/login.php'>Credenziali errate! Torna alla pagina di login</a>";
                exit;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang=it>
	<head>
		<meta charset="UTF-8" />
		<title>Sito web di cucina</title>
		<meta name="keywords" content="cucina, antipasti, primi, dolci, contatti, shopping, html"/>
		<meta name="description" content="sito web di cucina"/>
		<meta name="author" content="Alessia Lucente"/>
		<link rel="stylesheet" type="text/css" href="style.css"/>
	</head>
<body>

	<header>
<a href="home.php">
<img src="../immagini/logo.png" alt="logo" title="logo" class="logo"/>
</a>

<h1> LA POESIA DEL GUSTO: UN VIAGGIO DI EMOZIONI ATTRAVERSO L'ARTE CULINARIA </h1>

<p> <strong> Benvenuti nel mio mondo culinario, sono Aurora Cavallo ma... voi mi conoscete come  COOKER GIRL! </strong> </p>

</header>
<nav>
<h2 style="text-align: center"> <strong>Scegli un ingrediente e noi ti consigliamo la ricetta: </strong> </h2> 
                 <form style="display: flex; justify-content: center;" action="scegli_ricetta.php" method="post">
        <select name="Ingredienti" required><br>
          <?php
          $sql = "SELECT DISTINCT Ingrediente_principale FROM Ricette";
          $risultato = mysqli_query($connessione, $sql);
          if (mysqli_num_rows($risultato) > 0)
          {
            while($riga = mysqli_fetch_assoc($risultato))
            {
              echo "<option value='" . $riga["Ingrediente_principale"] . "'>" . $riga["Ingrediente_principale"] . "</option>";
            }
          }
          else
          {
              echo "Nessun ingrediente trovato";
          }
          ?>
        </select>
        <br><input type="submit" value="Mostra ricette">
      </form>
			
      <h4 style="text-align: center"> <strong><a href="contatti.php">Contatti & Form</a></strong></h4>



<br/><br/><br/>
<img src="../immagini/auroracavallo.jpg" alt="aurora cavallo" title="aurora cavallo" id="foto"/>
<br/>
<article>
<h2> La mia storia...</h2>
<p> Sono Aurora Cavallo, clase 2001 e... piemontese doc!</p>

<p id="descrizione"> Sono originaria di Cuneo e sono iscritta all'Università di Scienze Gastronomiche di Pollenzo. Ho iniziato a cucinare che ero una ragazzina, a 15 anni per la precisione, perchè in casa nessuno aveva tempo di farlo, e io amo mangiare bene. Tutto è iniziato nel 2015 quando ho aperto la mia pagina Instagram, ma senza mostrarmi, ho scelto un nome di fantasia ed un grembiule rosso. Ho aperto il mio blog nel 2019 e sono sbarcata anche su Giallo Zafferano...! Quest'anno sono stata in America per lavorare in un ristorante di New York, ma adesso sono tornta per stare con voi! Seguitemi quotidianamente sui miei social per restare aggiornati, pubblicherò nuove ricette molto divertenti da fare in famiglia. </p>

<iframe width="800" height="500" src="https://www.youtube.com/embed/sdbAF6qmSbA?si=Sil75ZFtktYb4NKx" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen>
</iframe>

<h2> Prendi spunto dalle mie citazioni e... falle tue </h2>
<div class="relative"> La cucina ti scalda il cuore...</div>
<br/> <br/>
<div id="static"> Grandi classici...</div>
<div class="relative"> Questo...svolta il mondo </div>
</article>
<br/>

<aside>

<h2> EVENTI </h2>
<p> <em> Il 4 Gennaio del 2024 uscirà in tutte le librerie d'Italia il mio libro "Storie di Cucina"; in occasione abbiamo organizzato dei meet&great nelle seguentnti date: </em> </p>
<a href="https://www.lafeltrinelli.it/cucina-scaldacuore-storie-ricette-segreti-libro-cooker-girl/e/9788891586025" target="blank">
LINK PER ACQUISTARE IL MIO LIBRO DI CUCINA
</a>
<br/> <br/>
<div> 12 Gennaio 2024-->Vinovo (To), MondoJuve Shopping Village </div>
<div> 17 Gennaio 2024--> Monza (Mb), Rondò dei Pini </div>
<div> 23 Gennnaio 2024--> Novara (To), Parco Commerciale Nov'aria </div>
<div> 5 Febbraio 2024--> Genova (Ge), Centro Commerciale Europa </div>
<div> 16 Febbraio 2024--> Livorno (LI), Centro Commerciale Porta a Mare </div>
<div> 9 Marzo 2024--> Modena (Mo), Centro Commerciale I Portali </div>
<div> 27 aprile 2025--> Roma (Ro), Galleria Commerciale Porte di Roma </div>
</aside>

<br/><br/><br/>

<footer>
<img src="../immagini/instagram.png" alt="instagram" title="instagram" id="immagine-instagram" />
<img src="../immagini/facebook.jpg" alt="facebook" title="facebook" id="immagine-facebook" />

<img src="../immagini/tiktok.png" alt="tik-tok" title="tik-tok" id="immagine-tiktok"/>
<br/> <br/>
Sito web creato da Alessia Lucente, Martina Mantella, Letizia Pacilli
 <p>
<a href="http://jigsaw.w3.org/css-validator/check/referer">
    <img style="border:0;width:88px;height:31px"
        src="http://jigsaw.w3.org/css-validator/images/vcss-blue"
        alt="CSS Valido!" />
    </a>
</p>
      
</footer>
</body>
</html>

   
     
