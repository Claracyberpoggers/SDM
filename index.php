<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marmitas da Casa</title>
    <!-- Materialize CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <style>
        body {
            background-color: #fff5e1;
            font-family: 'Roboto', sans-serif;
        }
        .nav-wrapper {
            background-color: #ff9162ff;
        }
        .category-btn {
            background-color: #f9b652ff;
            margin: 10px;
        }
      /* From Uiverse.io by SachinKumar666 */ 
.card {
  --card-bg: #fadd99ff;
  --card-accent: #7c3aed;
  --card-text: #1e293b;
  --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);

  width: 290px;
  height: 450px;
  background: var(--card-bg);
  border-radius: 20px;
  position: relative;
  overflow: hidden;
  transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: var(--card-shadow);
  border: 1px solid rgba(255, 255, 255, 0.2);
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen,
    Ubuntu, Cantarell, sans-serif;
}

.card__image {
  width: 100%;
  height: 100px;
  background: linear-gradient(45deg, #a78bfa, #8b5cf6);
  border-radius: 12px;
  transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
  overflow: hidden;
}


/* Hover Effects */
.card:hover {
  transform: translateY(-10px);
  box-shadow:
    0 20px 25px -5px rgba(0, 0, 0, 0.1),
    0 10px 10px -5px rgba(0, 0, 0, 0.04);
  border-color: rgba(124, 58, 237, 0.2);
}





        .btn-add {
            background-color: #ff7043;
            color: white;
        }
        .label {
            background-color: #ffc671ff;
            padding: 5px 10px;
            border-radius: 10px;
            margin-right: 5px;
        }
    </style>
</head>
<body>
 
    <nav>
        <div class="nav-wrapper">
            <a href="#" class="brand-logo left"><img src="img/logo.png" alt="Logo" 
            style="height: 64px; padding-left: 50px;"></a>
            <a href="#" class="brand-logo center">Marmitas da Casa</a>
            <ul id="nav-mobile" class="right hide-on-med-and-down">
                <li><a href="marmitas.html">Marmitas</a></li>
                <li><a href="#modalLogin" class="modal-trigger">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Modal Structure -->
    <div id="modalLogin" class="modal">
        <div class="modal-content">
            <h4>Login</h4>
            <div class="row">
                <form class="col s12">
                    <div class="row">
                        <div class="input-field col s12">
                            <input id="email" type="email" class="validate">
                            <label for="email">E-mail</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="input-field col s12">
                            <input id="password" type="password" class="validate">
                            <label for="password">Senha</label>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect waves-green btn-flat">Cancelar</a>
            <a href="#!" class="modal-close waves-effect waves-green btn-flat">Entrar</a>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col s12 center-align">
                <button class="btn category-btn">Prato do Dia</button>
                <button class="btn category-btn">Kits</button>
          
                <button class="btn category-btn">Encomenda</button>
                <button class="btn category-btn">Performance</button>
                <button class="btn category-btn">Vegetarianas</button>
                <button class="btn category-btn">Especiais</button>
            </div>
        </div>

        <div class="row">
            <div class="col s12 m4">
                <div class="card">
                    <div class="card-image">
                        <img src="img/pf.jpg" alt="Prato Feito">
                    </div>
                    <div class="card-content">
                        <span class="label">Contém Glúten</span>
                        <span class="label">Contém Lactose</span>
                        <p>Prato Feito</p>
                        <p>318 kcal | 26g prot | 5.4g gord | 42g carb</p>
                        <p>RS 15,99</p>
                        <button class="btn btn-add">+ ADICIONAR</button>
                    </div>
                </div>
            </div>
            <div class="col s12 m4">
                <div class="card">
                    <div class="card-image">
                        <img src="img/escondidinho.jpg" alt="Escondidinho de Frango">
                    </div>
                    <div class="card-content">
                        <span class="label">Contém Glúten</span>
                        <span class="label">Contém Lactose</span>
                        <p>Escondidinho de Frango com Purê de Batata Doce</p>
                        <p>321 kcal | 24g prot | 8.7g gord | 36g carb</p>
                        <p>RS 16,99</p>
                        <button class="btn btn-add">+ ADICIONAR</button>
                    </div>
                </div>
            </div>
            <div class="col s12 m4">
                <div class="card">
                    <div class="card-image">
                        <img src="img/fileecoxa.jpg" alt="Coxa e Sobrecoxa">
                    </div>
                    <div class="card-content">
                        <span class="label">Contém Glúten</span>
                        <span class="label">Contém Lactose</span>
                        <p>Coxa e Sobrecoxa de Frango, Arroz, Feijão e Farofa</p>
                        <p>488 kcal | 36g prot | 16g gord | 51g carb</p>
                        <p>RS 16,99</p>
                        <button class="btn btn-add">+ ADICIONAR</button>
                    </div>
                </div>
            </div>
            <div class="col s12 m4">
                <div class="card">
                    <div class="card-image">
                        <img src="img/estrogonofe.avif" alt="Estrogonofe de Frango">
                    </div>
                    <div class="card-content">
                        <span class="label">Contém Glúten</span>
                        <span class="label">Contém Lactose</span>
                        <p>Estrogonofe de Frango, Arroz e Batata Assada</p>
                        <p>369 kcal | 23g prot | 12g gord | 42g carb</p>
                        <p>RS 17,99</p>
                        <button class="btn btn-add">+ ADICIONAR</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Materialize JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var elems = document.querySelectorAll('.modal');
            M.Modal.init(elems);
        });
    </script>
</body>
</html>