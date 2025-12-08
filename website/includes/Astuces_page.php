<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NextLevel</title>
    <style>
         
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
           
        }
         .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
 /* Header */
        .nav {
    background: #ffffff;
    padding: -1px -1px;
    margin-bottom: 40px;
}

.nav_global  {
    display: flex;
    justify-content: flex-start; /* Changé de space-between à flex-start */
    align-items: center;
    max-width: 1600px;
    margin: 0 auto; /* Ajouté pour centrer le conteneur */
    padding: 20px 20px; /* Ajouté pour l'espacement latéral */
}
.brand__img {
    height: 40px;
    margin-right: 90px; /* Ajouté pour espacer le logo du menu */
}

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 100px;
            align-items: center;
        }

        .nav-menu a {
            color: #000000;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .profile-icon {
    width: 30px;
    height: 30px;
    background: #000000; 
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FFFFFF;
    cursor: pointer;
    font-size: 14px; 
}
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-container {
            max-width: 1200px;
            display: flex;
            align-items: center;
            gap: 20px;
             margin-left: auto;
            justify-content: center;
            margin-top: 0px;
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
         .search-box {
      display: flex;
      align-items: center;
      border: 1px solid #000000;
      border-radius: 4px;
      padding: 10px 8px;
      width: 1520px;
      border-radius: 20px;
      margin-bottom: 60px;
    }

    .search-box input {
      border: none;
      outline: none;
      font-size: 14px;
      width: 100%;
      padding: 15px;
      border-radius: 20px;
    }

    .search-icon {
      color: #ffffff;
      font-size: 18px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 20px;
      height: 20px;
    }
        .profile-icon {
            width: 30px;
            height: 30px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            cursor: pointer;
            font-size: 50px;
        }
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        } */
  .section-title {
            font-size: 35 px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 60px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
 .categories-title {
            font-size: 35px;
            color: #000000;
            margin-bottom: 85px;
            font-weight: normal;
            justify-content: center;
            display: flex;
            gap: 10px;
        }
        
         
        .liennavigation:hover{
            padding-left: 10px;
            padding-right: 10px;
            padding-bottom: 5px;
            padding-top: 5px;
            background-color: #FBBB67;
            border-radius: 59px;
            flex-wrap: wrap;
        }
        
        .top-section {
            margin-bottom: 0px;
            padding: 20px;
        }

        .top-games-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-bottom: 50px;
        }

        .top-game-card {
            background: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .top-game-card:hover {
            transform: translateY(-8px);
        }

        .top-game-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }
         .games-section {
            margin: 50px 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-header{
            margin-bottom: 30px;
            font-size: 20px;
        }

        .view-all {
            color: #FBBB67;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .games-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
        }

        .game-card {
            background: #FFFFFF;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .game-card:hover {
            transform: scale(1.05);
        }

        .game-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .game-info {
            padding: 12px;
            text-align: center;
        }

        .game-title {
            color: #000000;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .game-genre {
            color: #000000;
            font-size: 10px;
            opacity: 0.7;
        }
  /* Effet de lignes courbes en arrière-plan */
        .background-lines {
            position: absolute;
            right: -50px;
            top: 0;
            width: 200px;
            height: 100vh;
            opacity: 0.1;
            z-index: 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            position: relative;
            z-index: 1;
        }

        h3 {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 30px;
            letter-spacing: -0.5px;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #e1e5e9;
        }

        .table-header {
            background: #f8f9fa;
            padding: 16px 20px;
            border-bottom: 2px solid #e1e5e9;
            display: grid;
            grid-template-columns: 40px 1fr 120px 80px;
            gap: 15px;
            align-items: center;
            font-weight: 600;
            color: #495057;
            font-size: 14px;
        }

        .topic-row {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f3f4;
            display: grid;
            grid-template-columns: 40px 1fr 120px 80px;
            gap: 15px;
            align-items: center;
            transition: background-color 0.2s ease;
            cursor: pointer;
        }

        .topic-row:hover {
            background-color: #f8f9fa;
        }

        .topic-row:last-child {
            border-bottom: none;
        }

        .rank {
            font-weight: 700;
            color: #4a90e2;
            font-size: 16px;
        }

        .topic-title {
            color: #4a90e2;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            line-height: 1.4;
        }

        .topic-title:hover {
            text-decoration: underline;
        }

        .forum {
            color: #6c757d;
            font-size: 13px;
            font-weight: 500;
        }

        .messages {
            color: #495057;
            font-weight: 600;
            text-align: right;
            font-size: 14px;
        }

        .platform-xbox {
            color: #107c10;
        }

        .platform-playstation {
            color: #003087;
        }

       @media (max-width: 1024px) {
            .top-games-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .games-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            .featured-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
 @media (max-width: 768px) {
            .nav_global {
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-menu {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .top-games-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .games-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .categories-nav {
                gap: 15px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .top-games-grid {
                grid-template-columns: 1fr;
            }
            
            .games-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            
            .featured-section {
                padding: 25px;
            }
        }

    </style>
</head>
 <header class="nav">
        <div class="nav_global container">
            <a class="brand" href="index.php" aria-label="Retour à l'accueil">
                <img src="c:\Users\claud\Downloads\nextlevel-high-resolution-logo 1.png" alt="NextLevel Logo" class="brand__img">
            </a>
             <nav>
                <ul class="nav-menu">
                    <li class="liennavigation"><a href="#" >ACCUEIL</a></li>
                    <li class="liennavigation"><a href="#"class="active">JEUX</a></li>
                    <li class="liennavigation"><a href="#"><span><span>ACTU GAMING</span></span></a></li>
                    <li class="liennavigation"><a href="#">Astuces</a></li>
                </ul>
            </nav>
            <div class="search-container">
                <span class="search-icon"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f"><path d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z"/></svg></span>
                <div class="profile-icon"><img src="images/account.png" alt=""/></div>   <a href style="text-decoration: none;">Connexion</a> <div class="profile-icon"><img src="images/light.png" alt=""/></div>
            </div>
        </div>
    </header>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
         <div class="search-box">
    <input type="text" placeholder="Rechercher un forum">
    <span class="search-icon">
      <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#1f1f1f">
        <path d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z"/>
      </svg>
    </span>
  </div>
     <h1 class="categories-title"><span style="color:#0c33c2;">—</span> FORUMS DE JEUX <span style="color:#0c33c2">— </span></h2>
         
        <main>
        <div class="container">
            <!-- TOP 5 Section -->
            <section class="top-section">
                <h2 class="section-title">TOP FORUMS DE JEUX</h2><br><br>
        
                <div class="top-games-grid">
                    <div class="top-game-card">
                        <img src="images/img 5.jpeg" alt=""/>
                         <div class="game-info">
                            <div class="game-title">Genshin impact</div>
                            <div class="game-genre">ACTION</div>
                        </div>
                    </div>
                    <div class="top-game-card">
                        <img src="images/img 6.jpeg" alt=""/>
                         <div class="game-info">
                            <div class="game-title">Football Manager 2024</div>
                            <div class="game-genre">SPORT</div>
                        </div>
                    </div>
                    <div class="top-game-card">
                      <img src="images/img cd.jpeg" alt=""/>
                       <div class="game-info">
                            <div class="game-title">League of Legends</div>
                            <div class="game-genre">STEALTH</div>
                        </div>
                    </div>
                      <div class="top-game-card">
                     <img src="images/fortnite.jpeg" alt="">
                       <div class="game-info">
                            <div class="game-title">Fortnite</div>
                            <div class="game-genre">GAMEPLAY</div>
                        </div>
                    </div>
                      <div class="top-game-card">
                      <img src="images/Clash.jpeg" alt="">
                       <div class="game-info">
                            <div class="game-title">Clash of Clans</div>
                            <div class="game-genre">STRATÉGIE</div>
                        </div>
                    </div>
                </div>

         
            </section>
            <div class="background-lines">
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
    </div>

    <div class="container">
        <h1>SUJETS TENDANCES</h1> <br><br>
        
        <div class="table-container">
            <div class="table-header">
                <div></div>
                <div>Sujets</div>
                <div>Forums</div>
                <div>Msg</div>
            </div>

            <div class="topic-row">
                <div class="rank">1</div>
                <a href="#" class="topic-title">State of Play mercredi 24 septembre à 23h</a>
                <div class="forum platform-playstation">PlayStation 5</div>
                <div class="messages">444</div>
            </div>

            <div class="topic-row">
                <div class="rank">2</div>
                <a href="#" class="topic-title">[Officiel] Hades II</a>
                <div class="forum platform-playstation">PlayStation 5</div>
                <div class="messages">40</div>
            </div>

            <div class="topic-row">
                <div class="rank">3</div>
                <a href="#" class="topic-title">[Démat/💿] Propagande de PS à travers les médias JV ?</a>
                <div class="forum platform-playstation">PlayStation 5</div>
                <div class="messages">164</div>
            </div>

            <div class="topic-row">
                <div class="rank">4</div>
                <a href="#" class="topic-title">Votre dernier Platine</a>
                <div class="forum platform-playstation">PlayStation 5</div>
                <div class="messages">27886</div>
            </div>

            <div class="topic-row">
                <div class="rank">5</div>
                <a href="#" class="topic-title">[Officiel] Le blabla</a>
                <div class="forum platform-playstation">PlayStation 5</div>
                <div class="messages">11167</div>
            </div>

            <div class="topic-row">
                <div class="rank">6</div>
                <a href="#" class="topic-title">[Officiel] PS5 Pro</a>
                <div class="forum platform-playstation">PlayStation 5</div>
                <div class="messages">15662</div>
            </div>

            <div class="topic-row">
                <div class="rank">7</div>
                <a href="#" class="topic-title">ANANTA : nouveau jeu Gacha totalement DINGUE ! Jeu Animé type GTA 6</a>
                <div class="forum platform-playstation">PlayStation 5</div>
                <div class="messages">44</div>
            </div>

            <div class="topic-row">
                <div class="rank">8</div>
                <a href="#" class="topic-title">[Officiel] Blabla Xbox Series</a>
                <div class="forum platform-xbox">Xbox Series X</div>
                <div class="messages">19898</div>
            </div>

            <div class="topic-row">
                <div class="rank">9</div>
                <a href="#" class="topic-title">News & Rumeur Xbox</a>
                <div class="forum platform-xbox">Xbox Series X</div>
                <div class="messages">31936</div>
            </div>

            <div class="topic-row">
                <div class="rank">10</div>
                <a href="#" class="topic-title">[Officiel] Stellar Blade (Project Eve)</a>
                <div class="forum platform-playstation">PlayStation 5</div>
                <div class="messages">5195</div>
            </div>
        </div>
    </div>