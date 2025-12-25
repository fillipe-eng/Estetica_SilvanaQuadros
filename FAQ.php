<?php session_start(); 
$seguranca = isset($_SESSION['ativa']) ? TRUE : header("location: login.php");
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="PT-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinica de estetica Silvana Quadros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      
        .card-procedimento {
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
            word-wrap: break-word;
        }
         .card-procedimento .p-3 {
            max-height: 100%;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        .faq-container {
            background-color: #f8f9fa;
            padding: 40px;
            border-radius: 12px;
        }
        .contato-box {
            margin-top: 50px;
            padding: 30px;
            background-color: #e9ecef;
            border-left: 5px solid #0d6efd;
            border-radius: 12px;
        }

    </style>
</head>
<body>
  <?php
    if ($seguranca) {
    ?>

  <header>
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark  data-bs-theme="dark"  mb-4">
        <div class="container">
          <a class="navbar-brand link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="inicio.php">Silvana Quadros</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="inicio.php">Início</a>
              </li>
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="perfil.php">Perfil</a>
              </li>
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" aria-current="page" href="FAQ.php">Informações</a>
              </li>
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="agendamentos.php">Agendar</a>
              </li>
              <li class="nav-item">
                <a class="nav-link link-warning link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="sair.php">Sair</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>  
  </header>

<main>
<div class="container">
  <h2 class="mb-4 text-center">Nossos Procedimentos</h2>


  <div class="row card-procedimento align-items-center">
    <div class="col-md-6">
      <img src="foto1-micro_sombrancelha.jpg" alt="Procedimento 1" class="img-fluid">
    </div>
    <div class="col-md-6">
      <div class="p-3">
        <h4>Micropigmentação de Sombrancelha</h4>
        <p>A micropigmentação de sobrancelhas consiste na aplicação de pigmentos na camada superficial da pele para preencher falhas, definir o formato e valorizar a expressão do olhar. Com técnicas como fio a fio ou shadow, o procedimento é personalizado de acordo com o rosto e estilo de cada cliente, garantindo um efeito harmonioso e natural.</p>
      </div>
    </div>
  </div>

  <div class="row card-procedimento align-items-center">
    <div class="col-md-6 order-md-2">
      <img src="foto2-micro_labial.jpg" alt="Procedimento 2" class="img-fluid">
    </div>
    <div class="col-md-6 order-md-1">
      <div class="p-3">
        <h4>Micropigmentação Labial</h4>
        <p>A micropigmentação labial é um procedimento estético que realça a cor natural dos lábios, corrige pequenas assimetrias e proporciona um contorno mais definido. Ideal para quem deseja lábios com aparência saudável, uniforme e mais viçosa, sem a necessidade de usar batom diariamente. O resultado é suave e natural, valorizando a beleza individual.</p>
      </div>
    </div>
  </div>

    <div class="row card-procedimento align-items-center">
    <div class="col-md-6 order-md-2">
      <img src="foto3-delineador.jpeg" alt="Procedimento 3" class="img-fluid">
    </div>
    <div class="col-md-6 order-md-1">
      <div class="p-3">
        <h4>Delineador de Olhos</h4>
        <p>A micropigmentação de delineador é uma técnica que simula o traço do delineado nos olhos, trazendo mais definição ao olhar sem a necessidade de maquiagem diária. O procedimento realça os cílios e proporciona um efeito de olhos marcantes e expressivos, com resultados duradouros e práticos para o dia a dia.</p>
      </div>
    </div>
  </div>

    <div class="row card-procedimento align-items-center">
    <div class="col-md-6 order-md-2">
      <img src="foto4-designe.jpg" alt="Procedimento 4" class="img-fluid">
    </div>
    <div class="col-md-6 order-md-1">
      <div class="p-3">
        <h4>Designe de Sombrancelhas</h4>
        <p>O alongamento de cílios é perfeito para quem deseja cílios mais longos, curvados e volumosos de forma natural e sofisticada. A técnica consiste na aplicação de fios sintéticos sobre os fios naturais, com diferentes estilos e volumes, adaptando-se ao formato dos olhos e ao gosto da cliente. Realce seu olhar com elegância e praticidade!</p>
      </div>
    </div>
  </div>

    <div class="row card-procedimento align-items-center">
    <div class="col-md-6 order-md-2">
      <img src="foto5-brow_lamination.webp" alt="Procedimento 5" class="img-fluid">
    </div>
    <div class="col-md-6 order-md-1">
      <div class="p-3">
        <h4>Brow Lamination</h4>
        <p>O Brow Lamination é um procedimento inovador que alinha e modela os fios da sobrancelha, deixando-os mais organizados, volumosos e com aspecto naturalmente preenchido. Ideal para quem tem fios rebeldes ou deseja um visual mais moderno e levantado. O efeito pode durar semanas e transforma o olhar com sutileza e sofisticação.</p>
      </div>
    </div>
  </div>

    <div class="row card-procedimento align-items-center">
    <div class="col-md-6 order-md-2">
      <img src="foto6-hidra_gloss.avif" alt="Procedimento 6" class="img-fluid">
    </div>
    <div class="col-md-6 order-md-1">
      <div class="p-3">
        <h4>Hidra Gloss</h4>
        <p>O Hidra Gloss é um tratamento labial que promove hidratação profunda e revitalização dos lábios. Utilizando ativos nutritivos e técnicas que estimulam a circulação, o procedimento deixa os lábios mais macios, com brilho natural e aparência saudável. Perfeito para quem busca lábios bonitos e bem cuidados.</p>
      </div>
    </div>
  </div>

</div>


<div class="container my-5 faq-container">
  <h3 class="mb-4 text-center">Perguntas Frequentes</h3>
  <div class="accordion" id="faqAccordion">
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq1">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#resposta1">
          1. Quanto tempo dura a micropigmentação na pele?
        </button>
      </h2>
      <div id="resposta1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Por volta de 1 a 3 anos, a depender do tipo de pele.
        </div>
      </div>
    </div>

        <div class="accordion-item">
      <h2 class="accordion-header" id="faq2">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#resposta2">
          2. A micropigmentação é tatuagem?
        </button>
      </h2>
      <div id="resposta2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Não, pois é realizada com pigmentos a base de água e glicerina e sai com o tempo.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq3">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#resposta3">
          3. O procedimento é doloroso?
        </button>
      </h2>
      <div id="resposta3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Em geral, os procedimentos são indolores ou causam leve desconforto, sendo aplicados com anestesia local, se necessário.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq4">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#resposta4">
          4. O procedimento é anestesiado?
        </button>
      </h2>
      <div id="resposta4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          É sim, zero dor no procedimento.
        </div>
      </div>
    </div>

        <div class="accordion-item">
      <h2 class="accordion-header" id="faq5">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#resposta5">
          5. Quais os cuidados após o procedimento?
        </button>
      </h2>
      <div id="resposta5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Evitar sol direto, manter a pele hidratada e seguir todas as orientações da equipe são cuidados fundamentais.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq6">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#resposta6">
          6. Com quanto tempo vejo resultado?
        </button>
      </h2>
      <div id="resposta6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Os resultados podem aparecer já nos primeiros dias, mas o efeito ideal é observado após 1 a 2 semanas.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header" id="faq7">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#resposta7">
          7. Como agendar um procedimento?
        </button>
      </h2>
      <div id="resposta7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Basta clicar no botão “Agendamento” na barra de navegação ou entrar em contato pelos nossos canais.
        </div>
      </div>
    </div>
  </div>

  <div class="contato-box mt-5">
    <h5>Não encontrou sua dúvida?</h5>
    <p>Entre em contato diretamente conosco para esclarecimentos:</p>
    <ul>
      <li><strong>Email:</strong> <a href="mailto:esteticasilvanaquadros@gmail.com">esteticasilvanaquadros@gmail.com</a></li>
      <li><strong>WhatsApp:</strong> <a href="https://wa.me/5561984623275">(61) 98462-3275</a></li>
    </ul>
  </div>
</div>


</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php }  ?>
</body>
</html>
